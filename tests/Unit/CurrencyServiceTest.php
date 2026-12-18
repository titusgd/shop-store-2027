<?php

namespace Tests\Unit;

use App\Models\Currency;
use App\Services\CurrencyService;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CurrencyServiceTest extends TestCase
{
    #[DataProvider('roundingCases')]
    public function test_round_half_up(string $amount, int $precision, string $expected): void
    {
        $service = new CurrencyService;

        $this->assertSame($expected, $service->roundHalfUp($amount, $precision));
    }

    /**
     * @return array<string, array{0: string, 1: int, 2: string}>
     */
    public static function roundingCases(): array
    {
        return [
            'twd_half_up' => ['1280.5', 0, '1281'],
            'twd_half_down_boundary' => ['1280.4', 0, '1280'],
            'cny_two_decimals' => ['288.225', 2, '288.23'],
            'cny_exact' => ['288.220', 2, '288.22'],
        ];
    }

    public function test_convert_from_twd_uses_currency_rate_and_decimals(): void
    {
        $service = new CurrencyService;
        $cny = new Currency([
            'code' => 'CNY',
            'name' => '人民幣',
            'symbol' => '¥',
            'rate_from_twd' => '0.225000',
            'decimal_places' => 2,
            'is_base' => false,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $this->assertSame('288.00', $service->convertFromTwd('1280', $cny));
        $this->assertSame('¥ 288.00', $service->format('288', $cny));
    }
}
