<?php

namespace App\Support;

/**
 * Perhitungan ongkos kirim sederhana berbasis kota.
 * Dipakai di server (sumber kebenaran) dan dikirim ke halaman checkout untuk tampilan.
 */
class Shipping
{
    /** Gratis ongkir (kurir reguler termurah) untuk subtotal setelah diskon di atas nilai ini. */
    public const FREE_THRESHOLD = 2000000;

    public const COURIERS = [
        'jne_reg'       => ['name' => 'JNE REG',       'eta' => '2-3 Hari', 'extra' => 0],
        'jnt_reg'       => ['name' => 'J&T Express',   'eta' => '2-4 Hari', 'extra' => 1000],
        'sicepat_reg'   => ['name' => 'SiCepat REG',   'eta' => '2-3 Hari', 'extra' => 2000],
        'anteraja'      => ['name' => 'AnterAja',      'eta' => '2-4 Hari', 'extra' => 1500],
        'ninja'         => ['name' => 'Ninja Xpress',  'eta' => '3-5 Hari', 'extra' => 500],
        'pos_indonesia' => ['name' => 'POS Indonesia', 'eta' => '3-6 Hari', 'extra' => 3000],
    ];

    /** Kata kunci kota => tarif dasar. Urutan menentukan prioritas. */
    public const RATES = [
        'jakarta'  => 10000,
        'bandung'  => 12000,
        'surabaya' => 18000,
        'medan'    => 25000,
        'makassar' => 25000,
        'papua'    => 45000,
        'jayapura' => 45000,
    ];

    public const DEFAULT_RATE = 15000;

    public static function baseRate(string $city): int
    {
        $city = strtolower($city);
        foreach (self::RATES as $keyword => $rate) {
            if (str_contains($city, $keyword)) return $rate;
        }
        return self::DEFAULT_RATE;
    }

    /** Ongkir untuk kurir tertentu; null jika kurir tidak dikenal. */
    public static function cost(string $city, string $courier, int $subtotalAfterDiscount): ?int
    {
        if (! isset(self::COURIERS[$courier])) return null;
        $cost = self::baseRate($city) + self::COURIERS[$courier]['extra'];
        return self::isFree($subtotalAfterDiscount) ? 0 : $cost;
    }

    public static function isFree(int $subtotalAfterDiscount): bool
    {
        return $subtotalAfterDiscount >= self::FREE_THRESHOLD;
    }

    /** Konfigurasi untuk JavaScript di halaman checkout. */
    public static function config(): array
    {
        return [
            'couriers' => self::COURIERS,
            'rates' => self::RATES,
            'defaultRate' => self::DEFAULT_RATE,
            'freeThreshold' => self::FREE_THRESHOLD,
        ];
    }
}
