<?php

namespace App\Helpers;

class CurrencyFormatter
{

    public static $currencySymbols = [
        'EUR' => '€',   // Euro
        'USD' => '$',   // US Dollar
        'GBP' => '£',   // British Pound
        'JPY' => '¥',   // Japanese Yen
        'AUD' => 'A$',  // Australian Dollar
        'CAD' => 'C$',  // Canadian Dollar
        'CHF' => 'CHF', // Swiss Franc
        'CNY' => '¥',   // Chinese Yuan
        'INR' => '₹',   // Indian Rupee
        'MXN' => 'MX$', // Mexican Peso
        'BRL' => 'R$',  // Brazilian Real
        'RUB' => '₽',   // Russian Ruble
        'ZAR' => 'R',   // South African Rand
        'NZD' => 'NZ$', // New Zealand Dollar
        'SEK' => 'kr',  // Swedish Krona
        'NOK' => 'kr',  // Norwegian Krone
        'SGD' => 'S$',  // Singapore Dollar
        'HKD' => 'HK$', // Hong Kong Dollar
        'KRW' => '₩',   // South Korean Won
        'TRY' => '₺',   // Turkish Lira
        'AED' => 'د.إ', // United Arab Emirates Dirham
        'COP' => '$',   // Colombian Peso
        'PHP' => '₱',   // Philippine Peso
        'THB' => '฿',   // Thai Baht
        'IDR' => 'Rp',  // Indonesian Rupiah
        'MYR' => 'RM',  // Malaysian Ringgit
        'PLN' => 'zł',  // Polish Zloty
    ];

    /**
     * Format the price with the currency ticker.
     *
     * @param float $price The price value
     * @param string $currency The currency code (EUR or REST)
     * @return string
     */
    public static function formatPrice($price, $currency)
    {
        $currencySymbol = self::getCurrencySymbol($currency);
        if ($currency === 'EUR') {
            // EUR has the ticker on the right
            return number_format($price, 2) . "$currencySymbol";
        }

        if ($price < 0) {
            return "-$currencySymbol" . number_format(abs($price), 2);
        }

        return "$currencySymbol" . number_format($price, 2);
    }

    public static function getCurrencySymbol($currency)
    {
        return self::$currencySymbols[$currency] ?? $currency;
    }

    public static function getCurrencyData($currency)
    {
        if ($currency) {
            return [
                'currency' => $currency,
                'symbol' => self::$currencySymbols[$currency] ?? null
            ];
        } else {
            return [
                'currency' => 'EUR',
                'symbol' => self::$currencySymbols['EUR']
            ];
        }
    }
}
