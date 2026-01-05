<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class SettingsHelper
{
    /**
     * Get current timezone from session or default
     */
    public static function getTimezone(): string
    {
        return Session::get('timezone', config('app.timezone', 'Asia/Jakarta'));
    }

    /**
     * Get current date format from session or default
     */
    public static function getDateFormat(): string
    {
        return Session::get('date_format', 'd/m/Y');
    }

    /**
     * Get current language from session or default
     */
    public static function getLanguage(): string
    {
        return Session::get('language', 'id');
    }

    /**
     * Format a date according to user preference
     */
    public static function formatDate($date, $includeTime = false): string
    {
        if (!$date) {
            return '-';
        }

        $timezone = self::getTimezone();
        $format = self::getDateFormat();

        try {
            $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);
            $carbon->setTimezone($timezone);

            if ($includeTime) {
                return $carbon->format($format . ' H:i:s');
            }

            return $carbon->format($format);
        } catch (\Exception $e) {
            return '-';
        }
    }

    /**
     * Get current datetime in user's timezone
     */
    public static function now(): Carbon
    {
        $timezone = self::getTimezone();
        return Carbon::now($timezone);
    }

    /**
     * Get timezone name for display
     */
    public static function getTimezoneName(): string
    {
        $timezone = self::getTimezone();
        $names = [
            'Asia/Jakarta' => 'WIB - Waktu Indonesia Barat',
            'Asia/Makassar' => 'WITA - Waktu Indonesia Tengah',
            'Asia/Jayapura' => 'WIT - Waktu Indonesia Timur',
        ];

        return $names[$timezone] ?? $timezone;
    }

    /**
     * Check if auto refresh is enabled
     */
    public static function isAutoRefreshEnabled(): bool
    {
        return Session::get('refresh_auto', false);
    }

    /**
     * Get auto refresh interval in seconds
     */
    public static function getAutoRefreshInterval(): int
    {
        return 30; // 30 seconds default
    }
}
