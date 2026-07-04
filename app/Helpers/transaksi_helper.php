<?php

/**
 * Hitung biaya admin berdasarkan total harga pembelian
 * <= Rp 20.000.000 → 0.5%
 * >  Rp 20.000.000 → 0.75%
 */
function hitung_biaya_admin($total_harga): float
{
    if ($total_harga <= 20000000) {
        return round($total_harga * 0.005);
    } else {
        return round($total_harga * 0.0075);
    }
}

/**
 * Hitung diskon kupon berdasarkan kode kupon
 * HEMAT → 15%, SUPER → 20%, kode lain → 0
 */
function hitung_diskon_kupon($total_harga, $kupon_code): float
{
    $kupon_code = strtoupper(trim($kupon_code));

    $kupon = [
        'HEMAT' => 0.15,
        'SUPER' => 0.20,
    ];

    if (array_key_exists($kupon_code, $kupon)) {
        return $total_harga * $kupon[$kupon_code];
    }

    return 0;
}

/**
 * Hitung cashback 2% jika total harga > Rp 10.000.000
 * Jika <= Rp 10.000.000 → cashback = 0
 */
function hitung_cashback($total_harga): float
{
    if ($total_harga > 10000000) {
        return $total_harga * 0.02;
    }

    return 0;
}