<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MstTracking extends Model
{
    public $table = "MstTracking";
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['blnumber', 'type', 'sealine', 'sealine_name', 'status', 'status_BM', 'syncTime', 'shipsgo_id'];

    // [ShipsGo] `status` sengaja disimpan MENTAH, apa adanya dari sumbernya masing-masing -
    // SeaRates lama (PLANNED/IN_TRANSIT/DELIVERED/PENDING) atau ShipsGo (NEW/BOOKED/INPROGRESS/
    // SAILING/DISCHARGED/UNTRACKED) - TIDAK ditranslasi/ditimpa. Konstanta di bawah ini cuma
    // buat nge-bucket dua vocab itu ke 3 kategori umum dipakai filter/laporan (Ocean Shipments
    // badge, IODP pending-list, dst), tanpa mengubah nilai asli di kolom status sama sekali.
    // Taxonomy sama persis dengan getStatusGradient() di dashboard-db.blade.php.
    public const DELIVERED_STATUSES = ['DELIVERED', 'DISCHARGED'];
    public const IN_TRANSIT_STATUSES = ['IN_TRANSIT', 'SAILING'];
    // INPROGRESS = ShipsGo masih ngumpulin data shipment-nya (contoh response di Postman: status
    // INPROGRESS dengan route null & containers kosong), BUKAN kapal lagi berlayar - makanya
    // masuk PLANNED, bukan IN_TRANSIT.
    public const PLANNED_STATUSES = ['PLANNED', 'PENDING', 'BOOKED', 'NEW', 'INPROGRESS'];

    // Status ShipsGo yang tidak perlu di-refresh lagi oleh cron shipsgo:refresh:
    // DISCHARGED = sudah sampai, UNTRACKED = ShipsGo sudah menyerah melacak (tidak akan ada
    // update baru, cuma buang 2 request tiap 30 menit). Booking UNTRACKED yang dibuka lagi di
    // Dashboard DB tetap di-fetch live - kalau ternyata status-nya berubah, otomatis ikut
    // cron lagi.
    public const SHIPSGO_FINAL_STATUSES = ['DISCHARGED', 'UNTRACKED'];

    // Status ShipsGo yang artinya data rute BELUM ada (persistToLegacyTables di-skip) - kalau
    // ada baris di API_Route, itu masih sisa data SeaRates lama, bukan dari ShipsGo.
    public const SHIPSGO_NO_ROUTE_STATUSES = ['NEW', 'INPROGRESS', 'UNTRACKED'];

    // Vocab status SeaRates lama - booking ber-shipsgo_id yang status-nya masih salah satu ini
    // berarti belum pernah di-fetch ke ShipsGo sama sekali (status belum ketimpa).
    public const SEARATES_STATUSES = ['PLANNED', 'IN_TRANSIT', 'DELIVERED', 'PENDING'];

    // Booking number placeholder dari user (booking-nya belum jadi) - tetap disimpan ke
    // Xls_OceanShipmentFix, tapi TIDAK boleh di-POST/GET ke ShipsGo (buang credit, dan semua
    // baris "TBA" bakal nyangkut ke satu shipment yang sama).
    public const PLACEHOLDER_BOOKING_NUMBERS = ['TBA'];

    public static function isPlaceholderBooking(?string $bookingNumber): bool
    {
        return in_array(strtoupper(trim((string) $bookingNumber)), self::PLACEHOLDER_BOOKING_NUMBERS, true);
    }

    /**
     * Apakah status ini hasil fetch ShipsGo yang sudah punya data rute (jadi baris API_Route
     * booking ini memang dari ShipsGo, bukan sisa SeaRates). Dipakai badge "Completed" di
     * Ocean Shipments.
     */
    public static function hasShipsgoRouteData(?string $status): bool
    {
        return $status !== null
            && !in_array($status, self::SHIPSGO_NO_ROUTE_STATUSES, true)
            && !in_array($status, self::SEARATES_STATUSES, true);
    }

    /**
     * Bucket satu nilai status (raw, vocab apa saja) ke salah satu dari 3 kategori umum.
     * Status yang tidak dikenal (mis. "UNTRACKED", atau null) sengaja fallback ke PLANNED -
     * anggap "belum final/masih perlu perhatian" daripada diam-diam hilang dari hitungan.
     */
    public static function statusBucket(?string $status): string
    {
        if ($status && in_array($status, self::DELIVERED_STATUSES, true)) {
            return 'DELIVERED';
        }
        if ($status && in_array($status, self::IN_TRANSIT_STATUSES, true)) {
            return 'IN_TRANSIT';
        }
        return 'PLANNED';
    }
}
