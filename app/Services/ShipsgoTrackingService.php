<?php

namespace App\Services;

use App\Models\API_Container;
use App\Models\API_Events;
use App\Models\API_Locations;
use App\Models\API_Route;
use App\Models\MstTracking;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * [ShipsGo] Logic bersama buat create/fetch/persist shipment ShipsGo - dipakai baik dari
 * DashboardDbController (on-demand, pas user search BL) maupun RefreshShipsgoShipments
 * (cron 30 menit, refresh booking yang statusnya belum final). Disatukan di sini supaya dua
 * consumer itu tidak duplikat logic sendiri-sendiri dan gampang drift kalau salah satu
 * diubah tanpa yang lain (pernah kejadian sebelum refactor ini - lihat riwayat code review).
 */
class ShipsgoTrackingService
{
    private string $token;
    private string $baseUrl;

    // Maks detik nunggu per retry kalau kena 429. Rate limit ShipsGo per jendela 1 menit,
    // jadi proses background (cron, import Excel) boleh nunggu sampai jendela reset (maks
    // 60 detik) biar booking tidak gagal. Request web interaktif (Dashboard DB) cukup
    // sebentar saja, jangan bikin user nunggu semenit.
    private int $maxRateLimitWait;

    public function __construct(bool $background = false)
    {
        $this->token = (string) config('services.shipsgo.token');
        $this->baseUrl = rtrim((string) config('services.shipsgo.base_url'), '/');
        $this->maxRateLimitWait = $background ? 60 : 3;
    }

    /**
     * Berapa detik harus nunggu setelah kena 429 - pakai header X-RateLimit-Reset (epoch UTC
     * kapan jendela rate limit reset) dari ShipsGo kalau ada, dibatasi $maxRateLimitWait.
     */
    private function rateLimitWaitSeconds(\Illuminate\Http\Client\Response $response): int
    {
        $reset = (int) $response->header('X-RateLimit-Reset');
        $wait = $reset > 0 ? $reset - time() + 1 : 3;

        return max(1, min($wait, $this->maxRateLimitWait));
    }

    public function hasToken(): bool
    {
        return $this->token !== '';
    }

    /**
     * STEP 1: POST create/register shipment baru ke ShipsGo (idempotent - 409 ALREADY_EXISTS
     * juga dianggap sukses, sama-sama punya shipment.id, gratis tidak kena credit). Retry
     * ringan kalau kena 429 (rate limit).
     *
     * Return: ['ok' => bool, 'shipsgo_id' => ?int, 'http_status' => int, 'error' => ?string]
     */
    public function createShipment(string $blNumber): array
    {
        $attempt = 0;
        $maxRetries = 3;

        do {
            $attempt++;

            $response = Http::withHeaders(['X-Shipsgo-User-Token' => $this->token])
                ->timeout(30)
                ->post("{$this->baseUrl}/ocean/shipments", [
                    'reference' => $blNumber,
                    'booking_number' => $blNumber,
                ]);

            $status = $response->status();

            if ($status === 429 && $attempt < $maxRetries) {
                $wait = $this->rateLimitWaitSeconds($response);
                Log::warning("[ShipsGo] Rate limit saat create BL {$blNumber}, percobaan ke-{$attempt}. Tunggu {$wait} detik...");
                sleep($wait);
                continue;
            }

            break;
        } while (true);

        $body = $response->json();

        if (in_array($status, [200, 409]) && isset($body['shipment']['id'])) {
            $shipsgoId = $body['shipment']['id'];

            MstTracking::updateOrCreate(
                ['blnumber' => $blNumber],
                ['shipsgo_id' => $shipsgoId]
            );

            Log::info("[ShipsGo] Shipment id didapat untuk BL {$blNumber}: {$shipsgoId} (HTTP {$status})");

            return ['ok' => true, 'shipsgo_id' => $shipsgoId, 'http_status' => $status, 'error' => null];
        }

        if ($status === 402) {
            Log::error("[ShipsGo] Kredit habis saat create shipment untuk BL {$blNumber}");
            return ['ok' => false, 'shipsgo_id' => null, 'http_status' => 402, 'error' => 'Kredit ShipsGo habis'];
        }

        Log::error("[ShipsGo] Gagal create shipment untuk BL {$blNumber}: HTTP {$status} - " . $response->body());
        return ['ok' => false, 'shipsgo_id' => null, 'http_status' => $status, 'error' => "HTTP {$status}"];
    }

    /**
     * GET ke ShipsGo dengan retry kalau kena 429 (rate limit 100 req/menit dipakai bareng
     * satu company: cron + Dashboard DB + import Excel). Pola sama dengan createShipment() -
     * maks 3 percobaan, jeda sesuai rateLimitWaitSeconds().
     */
    private function getWithRetry(string $url, string $blNumber): \Illuminate\Http\Client\Response
    {
        $attempt = 0;
        $maxRetries = 3;

        do {
            $attempt++;

            $response = Http::withHeaders(['X-Shipsgo-User-Token' => $this->token])
                ->timeout(30)
                ->get($url);

            if ($response->status() === 429 && $attempt < $maxRetries) {
                $wait = $this->rateLimitWaitSeconds($response);
                Log::warning("[ShipsGo] Rate limit saat GET (BL {$blNumber}), percobaan ke-{$attempt}. Tunggu {$wait} detik...");
                sleep($wait);
                continue;
            }

            return $response;
        } while (true);
    }

    /**
     * STEP 2: GET detail + geojson buat shipsgo_id yang sudah ada (baru dibuat atau lama),
     * lalu update MstTracking dan backfill tabel lama (API_Container/API_Route/API_Locations).
     * Dipakai baik setelah createShipment() baru (Dashboard DB) maupun buat booking yang
     * sudah lama punya shipsgo_id (cron refresh 30 menit).
     *
     * Return: ['ok' => bool, 'shipment' => ?array, 'geojson' => ?array, 'error' => ?string]
     */
    public function fetchAndPersist(string $blNumber, $shipsgoId): array
    {
        $detailResponse = $this->getWithRetry("{$this->baseUrl}/ocean/shipments/{$shipsgoId}", $blNumber);

        if (!$detailResponse->successful()) {
            Log::error("[ShipsGo] Gagal ambil detail shipment {$shipsgoId} (BL {$blNumber}): HTTP " . $detailResponse->status());
            return ['ok' => false, 'shipment' => null, 'geojson' => null, 'error' => "HTTP {$detailResponse->status()}"];
        }

        $shipment = $detailResponse->json('shipment') ?? [];

        // HTTP 200 tapi body-nya kosong/rusak (bukan error HTTP, tapi tetap tidak valid) -
        // jangan lanjut nimpa MstTracking pakai null semua, mending gagal jelas drpd diam-diam
        // ngosongin status/sealine yang sebelumnya sudah benar.
        if (empty($shipment)) {
            Log::error("[ShipsGo] Response detail shipment {$shipsgoId} (BL {$blNumber}) kosong/tidak valid walau HTTP sukses.");
            return ['ok' => false, 'shipment' => null, 'geojson' => null, 'error' => 'Response kosong dari ShipsGo'];
        }

        // Simpan status mentah dulu (belum ditranslasi ke vocabulary PLANNED/IN_TRANSIT/DELIVERED)
        MstTracking::updateOrCreate(
            ['blnumber' => $blNumber],
            [
                'shipsgo_id' => $shipsgoId,
                'status' => $shipment['status'] ?? null,
                'sealine' => $shipment['carrier']['scac'] ?? null,
                'sealine_name' => $shipment['carrier']['name'] ?? null,
                'syncTime' => now('Asia/Jakarta'),
            ]
        );

        // [ShipsGo] Ambil geojson route (buat render peta Leaflet) - endpoint TERPISAH dari
        // detail shipment, karena shipment detail ShipsGo sama sekali tidak taruh lat/lng.
        // Non-fatal: kalau gagal, peta cuma kosong, data lain tetap tampil normal.
        $geojson = null;
        try {
            $geojsonResponse = $this->getWithRetry("{$this->baseUrl}/ocean/shipments/{$shipsgoId}/geojson", $blNumber);

            if ($geojsonResponse->successful()) {
                $geojson = $geojsonResponse->json('geojson');
            } else {
                Log::warning("[ShipsGo] Gagal ambil geojson shipment {$shipsgoId} (BL {$blNumber}): HTTP " . $geojsonResponse->status());
            }
        } catch (\Exception $e) {
            Log::warning("[ShipsGo] Error ambil geojson (BL {$blNumber}): " . $e->getMessage());
        }

        // [ShipsGo] Backfill tabel lama supaya Ocean Shipments/Calendar/IODP ikut kebantu,
        // bukan cuma Dashboard DB yang pass-through langsung dari respons API. Non-fatal.
        try {
            $this->persistToLegacyTables($blNumber, $shipment, $geojson);
        } catch (\Exception $e) {
            Log::warning("[ShipsGo] Gagal backfill tabel lama untuk BL {$blNumber}: " . $e->getMessage());
        }

        return ['ok' => true, 'shipment' => $shipment, 'geojson' => $geojson, 'error' => null];
    }

    /**
     * [ShipsGo] Simpan data ShipsGo ke tabel lama (API_Container/API_Route/API_Locations)
     * supaya halaman lain yang query langsung ke tabel itu (Ocean Shipments container count,
     * Calendar departure/arrival, IODP/Reports ATD-ATA) ikut kebantu, bukan cuma Dashboard DB.
     *
     * Sengaja SKIP total kalau status masih NEW - ShipsGo belum mulai narik data sama sekali,
     * semua bakal kosong percuma disimpan.
     *
     * API_Events cuma diisi event keberangkatan dari pelabuhan transhipment (DEPA di lokasi
     * selain POL/POD), disimpan dgn event_code 'DEPA' + status 'VDT' - bentuk persis yang
     * dibaca kolom "Depart Transhipment" di IODP (ReportsController::iodp), samain dengan
     * kode status SeaRates lama (VDT = Vessel Departure from Transhipment). Event lain tidak
     * disimpan karena tidak ada halaman yang baca. API_Vessel sengaja tidak diisi sama sekali.
     *
     * api_id di API_Locations dibikin sequential per booking (1, 2, ...), bukan id asli dari
     * ShipsGo (mereka tidak punya konsep id numerik untuk lokasi) - aman karena semua query
     * yang join ke tabel ini juga selalu discope per blnumber.
     *
     * actual flag di API_Route: ShipsGo tidak kasih flag actual/predicted eksplisit per leg
     * kayak SeaRates, jadi didekati dari status shipment - pol dianggap actual selama status
     * sudah lewat NEW (berarti kapal pasti sudah berangkat), pod dianggap actual HANYA kalau
     * status sudah DISCHARGED (selain itu masih ETA/predicted, bukan tanggal final).
     */
    public function persistToLegacyTables(string $blNumber, array $shipment, ?array $geojson): void
    {
        $status = $shipment['status'] ?? 'NEW';
        if ($status === 'NEW') {
            return;
        }

        $route = $shipment['route'] ?? null;
        if (!$route) {
            return;
        }

        $pol = $route['port_of_loading'] ?? null;
        $pod = $route['port_of_discharge'] ?? null;

        // Cocokkan lokasi ke koordinat asli dari geojson (kalau tersedia) via locode,
        // biar API_Locations.lat/lng ikut keisi (dipakai peta lama & Calendar)
        $coordsByCode = [];
        foreach ($geojson['features'] ?? [] as $feature) {
            if (($feature['geometry']['type'] ?? null) === 'Point') {
                $code = $feature['properties']['location']['code'] ?? null;
                $coords = $feature['geometry']['coordinates'] ?? null; // urutan geojson: [lng, lat]
                if ($code && $coords) {
                    $coordsByCode[$code] = $coords;
                }
            }
        }

        // Fallback ke koordinat yang sudah tersimpan dari run sebelumnya - kalau request geojson
        // kali ini gagal (non-fatal), jangan sampai delete+create di bawah ngosongin lat/lng
        // yang sebelumnya sudah benar. Koordinat dari geojson terbaru tetap diutamakan.
        $savedLocations = API_Locations::where('blnumber', $blNumber)
            ->whereNotNull('locode')
            ->whereNotNull('lat')
            ->whereNotNull('lng')
            ->get(['locode', 'lat', 'lng']);
        foreach ($savedLocations as $saved) {
            $coordsByCode[$saved->locode] ??= [(float) $saved->lng, (float) $saved->lat];
        }

        DB::transaction(function () use ($blNumber, $pol, $pod, $status, $shipment, $coordsByCode) {
            // Hapus data lama biar tidak numpuk/campur sama data SeaRates lama
            API_Locations::where('blnumber', $blNumber)->delete();
            API_Route::where('blnumber', $blNumber)->delete();
            API_Container::where('blnumber', $blNumber)->delete();
            API_Events::where('blnumber', $blNumber)->delete();

            $apiId = 0;
            $locationIdByCode = [];

            $insertLocation = function (?array $location) use ($blNumber, &$apiId, &$locationIdByCode, $coordsByCode) {
                if (!$location) {
                    return null;
                }

                $code = $location['code'] ?? null;
                if ($code && isset($locationIdByCode[$code])) {
                    return $locationIdByCode[$code];
                }

                $apiId++;
                $coords = $code ? ($coordsByCode[$code] ?? null) : null;

                API_Locations::create([
                    'api_id' => $apiId,
                    'blnumber' => $blNumber,
                    'name' => $location['name'] ?? null,
                    'state' => null,
                    'country' => $location['country']['name'] ?? null,
                    'country_code' => $location['country']['code'] ?? null,
                    'locode' => $code,
                    'lat' => $coords[1] ?? null,
                    'lng' => $coords[0] ?? null,
                    'timezone' => $location['timezone'] ?? null,
                    'syncTime' => now('Asia/Jakarta'),
                ]);

                if ($code) {
                    $locationIdByCode[$code] = $apiId;
                }

                return $apiId;
            };

            if ($pol) {
                $polLocationId = $insertLocation($pol['location'] ?? null);
                if ($polLocationId) {
                    API_Route::create([
                        'blnumber' => $blNumber,
                        'route_type' => 'pol',
                        'location' => $polLocationId,
                        'date' => $pol['date_of_loading'] ?? null,
                        'actual' => '1',
                        'predictive_eta' => null,
                    ]);
                }
            }

            if ($pod) {
                $podLocationId = $insertLocation($pod['location'] ?? null);
                if ($podLocationId) {
                    $podIsActual = $status === 'DISCHARGED';
                    API_Route::create([
                        'blnumber' => $blNumber,
                        'route_type' => 'pod',
                        'location' => $podLocationId,
                        'date' => $pod['date_of_discharge'] ?? $pod['date_of_discharge_predicted'] ?? null,
                        'actual' => $podIsActual ? '1' : '0',
                        'predictive_eta' => $pod['date_of_discharge_predicted'] ?? null,
                    ]);
                }
            }

            foreach ($shipment['containers'] ?? [] as $container) {
                $sizeType = trim(($container['size'] ?? '') . ' ' . ($container['type'] ?? ''));

                API_Container::create([
                    'blnumber' => $blNumber,
                    'number' => $container['number'] ?? null,
                    'iso_code' => null,
                    'size_type' => $sizeType !== '' ? $sizeType : null,
                    'status' => $container['status'] ?? null,
                    'syncTime' => now('Asia/Jakarta'),
                ]);
            }

            // Depart Transhipment: DEPA di pelabuhan selain POL/POD. Semua container satu BL
            // biasanya naik kapal yang sama, jadi event-nya dobel per container - di-dedup per
            // lokasi+waktu biar tidak numpuk.
            $polCode = $pol['location']['code'] ?? null;
            $podCode = $pod['location']['code'] ?? null;
            $seenTranshipments = [];

            foreach ($shipment['containers'] ?? [] as $container) {
                foreach ($container['movements'] ?? [] as $movement) {
                    $code = $movement['location']['code'] ?? null;
                    $timestamp = $movement['timestamp'] ?? null;

                    if (($movement['event'] ?? null) !== 'DEPA' || !$code || !$timestamp
                        || $code === $polCode || $code === $podCode) {
                        continue;
                    }

                    $key = $code . '|' . $timestamp;
                    if (isset($seenTranshipments[$key])) {
                        continue;
                    }
                    $seenTranshipments[$key] = true;

                    // no_container & order_id kolomnya NOT NULL di DB - order_id diisi urutan
                    // event (1, 2, ...) per BL, mirip urutan event SeaRates dulu
                    API_Events::create([
                        'blnumber' => $blNumber,
                        'no_container' => $container['number'] ?? '',
                        'order_id' => (string) count($seenTranshipments),
                        'location' => $insertLocation($movement['location']),
                        'description' => 'Vessel Departure from Transhipment',
                        'event_type' => 'transport',
                        'event_code' => 'DEPA',
                        'status' => 'VDT',
                        // Kolom date bertipe datetime - SQL Server nolak string ISO ber-offset
                        // (+08:00), jadi diformat dulu. Jam lokal pelabuhan dipertahankan,
                        // sama seperti data SeaRates lama.
                        'date' => Carbon::parse($timestamp)->format('Y-m-d H:i:s'),
                        'actual' => ($movement['status'] ?? null) === 'ACT' ? '1' : '0',
                        'voyage' => $movement['voyage'] ?? null,
                    ]);
                }
            }
        });
    }
}
