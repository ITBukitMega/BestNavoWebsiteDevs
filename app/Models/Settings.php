<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    protected $table = 'Settings';
    protected $primaryKey = 'id';
    public $timestamps = true;
    
    protected $fillable = ['key', 'value', 'type', 'description'];

    /**
     * Get setting value by key with type casting
     */
    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        
        if (!$setting) {
            return $default;
        }

        // Convert value based on type
        switch ($setting->type) {
            case 'boolean':
                return (bool) (int) $setting->value;
            case 'integer':
                return (int) $setting->value;
            case 'json':
                return json_decode($setting->value, true);
            case 'datetime':
                return $setting->value;
            default:
                return $setting->value;
        }
    }

    /**
     * Set setting value by key
     */
    public static function set($key, $value)
    {
        $setting = self::where('key', $key)->first();
        
        // Convert value to string for storage
        if (is_array($value)) {
            $storedValue = json_encode($value);
            $type = 'json';
        } elseif (is_bool($value)) {
            $storedValue = $value ? '1' : '0';
            $type = 'boolean';
        } else {
            $storedValue = (string) $value;
            $type = 'string';
        }

        if (!$setting) {
            return self::create([
                'key' => $key,
                'value' => $storedValue,
                'type' => $type,
            ]);
        }

        $setting->update([
            'value' => $storedValue,
            'type' => $type,
            'updated_at' => now(),
        ]);

        return $setting;
    }

    /**
     * Get all settings as key-value array
     */
    public static function getAll()
    {
        $settings = self::all();
        $result = [];
        
        foreach ($settings as $setting) {
            $result[$setting->key] = self::get($setting->key);
        }
        
        return $result;
    }
}