<?php

if (!function_exists('format_fcfa')) {
    /**
     * Format a number as FCFA currency
     *
     * @param float $amount
     * @param int $decimals
     * @return string
     */
    function format_fcfa($amount, $decimals = 0)
    {
        return number_format($amount, $decimals, ',', ' ') . ' FCFA';
    }
}

if (!function_exists('get_currency_symbol')) {
    /**
     * Get the current currency symbol
     *
     * @return string
     */
    function get_currency_symbol()
    {
        return 'FCFA';
    }
} 