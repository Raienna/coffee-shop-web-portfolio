<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class footers extends Model
{
    protected $table = 'footers';
    protected $fillable = ['key_name', 'value'];

    /**
     * Get footer data as key-value pairs
     */
    public static function getFooterData()
    {
        return Cache::remember('footer_data', 3600, function () {
            return self::pluck('value', 'key_name')->toArray();
        });
    }

    /**
     * Get specific footer value by key
     */
    public static function getFooterValue($key, $default = null)
    {
        $footerData = self::getFooterData();
        return $footerData[$key] ?? $default;
    }

    /**
     * Clear footer cache when data is updated
     */
    protected static function boot()
    {
        parent::boot();

        static::saved(function () {
            Cache::forget('footer_data');
        });

        static::deleted(function () {
            Cache::forget('footer_data');
        });
    }
}
