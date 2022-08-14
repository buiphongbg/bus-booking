<?php
if (! function_exists('format_date')) {
    function format_date($format, $dateTime) {
        if (!empty($dateTime)) {
            return \Carbon\Carbon::parse($dateTime)->format($format);
        }
        return '';
    }
}
