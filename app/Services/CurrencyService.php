<?php

namespace App\Services;

use App\Models\Currency;
use InvalidArgumentException;
use RuntimeException;

class CurrencyService
{
    /**
     * Convert a TWD amount into the target currency using ROUND_HALF_UP.
     */
    public function convertFromTwd(string|float|int $amountTwd, Currency|string $currency): string
    {
        $currency = $this->resolveCurrency($currency);
        $amount = $this->normalizeAmount($amountTwd);
        $rate = $this->normalizeAmount($currency->rate_from_twd);
        $converted = bcmul($amount, $rate, 8);

        return $this->roundHalfUp($converted, $currency->decimal_places);
    }

    public function format(string|float|int $amount, Currency|string $currency, bool $withSymbol = true): string
    {
        $currency = $this->resolveCurrency($currency);
        $normalized = $this->normalizeAmount($amount);
        $rounded = $this->roundHalfUp($normalized, $currency->decimal_places);
        $formatted = number_format(
            (float) $rounded,
            $currency->decimal_places,
            '.',
            ',',
        );

        return $withSymbol
            ? trim($currency->symbol.' '.$formatted)
            : $formatted;
    }

    public function roundHalfUp(string $amount, int $precision): string
    {
        if ($precision < 0) {
            throw new InvalidArgumentException('Precision must be zero or greater.');
        }

        $normalized = $this->normalizeAmount($amount);
        $factor = bcpow('10', (string) $precision, 0);
        $scaled = bcmul($normalized, $factor, 8);
        $sign = bccomp($scaled, '0', 8) < 0 ? '-' : '';
        $absolute = ltrim($scaled, '+-');

        if (! str_contains($absolute, '.')) {
            return bcdiv($sign.$absolute, $factor, $precision);
        }

        [$integer, $fraction] = explode('.', $absolute, 2);
        $firstFractionDigit = (int) substr($fraction.'0', 0, 1);
        $roundedInteger = $firstFractionDigit >= 5
            ? bcadd($integer, '1', 0)
            : $integer;

        return bcdiv($sign.$roundedInteger, $factor, $precision);
    }

    private function resolveCurrency(Currency|string $currency): Currency
    {
        if ($currency instanceof Currency) {
            return $currency;
        }

        $resolved = Currency::query()->where('code', strtoupper($currency))->first();

        if ($resolved === null) {
            throw new RuntimeException("Currency [{$currency}] was not found.");
        }

        return $resolved;
    }

    private function normalizeAmount(string|float|int $amount): string
    {
        if (is_string($amount)) {
            $amount = trim($amount);
        }

        if (! is_numeric($amount)) {
            throw new InvalidArgumentException('Amount must be numeric.');
        }

        return number_format((float) $amount, 8, '.', '');
    }
}
