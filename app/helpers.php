<?php

use App\Helpers\SettingsHelper;
use Carbon\Carbon;

if (!function_exists('user_timezone')) {
    /**
     * Get user's timezone
     */
    function user_timezone(): string
    {
        return SettingsHelper::getTimezone();
    }
}

if (!function_exists('user_date_format')) {
    /**
     * Get user's date format
     */
    function user_date_format(): string
    {
        return SettingsHelper::getDateFormat();
    }
}

if (!function_exists('format_user_date')) {
    /**
     * Format date according to user preference
     */
    function format_user_date($date, bool $includeTime = false): string
    {
        return SettingsHelper::formatDate($date, $includeTime);
    }
}

if (!function_exists('user_now')) {
    /**
     * Get current datetime in user's timezone
     */
    function user_now(): Carbon
    {
        return SettingsHelper::now();
    }
}

if (!function_exists('user_language')) {
    /**
     * Get user's language
     */
    function user_language(): string
    {
        return SettingsHelper::getLanguage();
    }
}
