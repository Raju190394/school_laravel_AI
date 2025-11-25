<?php

/**
 * Common date and time helper functions.
 */

if (!function_exists('format_date')) {
    /**
     * Format a given date string or DateTime instance.
     *
     * @param  \DateTime|string|null $date   The date to format.
     * @param  string                $format Desired format (default: DATE_FORMAT constant).
     * @return string|null
     */
    function format_date($date, $format = DATE_FORMAT)
    {
        if (is_null($date)) {
            return null;
        }
        if ($date instanceof \DateTime) {
            return $date->format($format);
        }
        // Assume string – try to create DateTime, fallback to original string if invalid
        try {
            $dt = new \DateTime($date);
            return $dt->format($format);
        } catch (\Exception $e) {
            return $date; // return as‑is if parsing fails
        }
    }
}

if (!function_exists('current_datetime')) {
    /**
     * Get the current date and time.
     *
     * @param  string $format Desired format (default: DATETIME_FORMAT constant).
     * @return string
     */
    function current_datetime($format = DATETIME_FORMAT)
    {
        return (new \DateTime())->format($format);
    }
}

// Define useful constants if they are not already defined.
if (!defined('DATE_FORMAT')) {
    define('DATE_FORMAT', 'Y-m-d');
}
if (!defined('DATETIME_FORMAT')) {
    define('DATETIME_FORMAT', 'Y-m-d H:i:s');
}

if (!function_exists('selected_if')) {
    /**
     * Return 'selected' attribute for a Blade select field based on old input.
     *
     * @param string $field The name of the input field.
     * @param mixed  $value The option value to compare against.
     * @return string
     */
    function selected_if($field, $value)
    {
        return old($field) == $value ? 'selected' : '';
    }
}
