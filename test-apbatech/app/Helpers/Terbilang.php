<?php

if (!function_exists('terbilang')) {
    function terbilang($angka)
    {
        $angka = abs($angka);
        $huruf = [
            '', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan',
            'Sepuluh', 'Sebelas'
        ];

        if ($angka < 0) {
            return 'Minus ' . terbilang(abs($angka));
        }

        if ($angka < 12) {
            return $huruf[$angka];
        } elseif ($angka < 20) {
            return terbilang($angka - 10) . ' Belas';
        } elseif ($angka < 100) {
            return terbilang(intval($angka / 10)) . ' Puluh' . ($angka % 10 ? ' ' . terbilang($angka % 10) : '');
        } elseif ($angka < 200) {
            return 'Seratus' . ($angka % 100 ? ' ' . terbilang($angka % 100) : '');
        } elseif ($angka < 1000) {
            return terbilang(intval($angka / 100)) . ' Ratus' . ($angka % 100 ? ' ' . terbilang($angka % 100) : '');
        } elseif ($angka < 2000) {
            return 'Seribu' . ($angka % 1000 ? ' ' . terbilang($angka % 1000) : '');
        } elseif ($angka < 1000000) {
            return terbilang(intval($angka / 1000)) . ' Ribu' . ($angka % 1000 ? ' ' . terbilang($angka % 1000) : '');
        } elseif ($angka < 1000000000) {
            return terbilang(intval($angka / 1000000)) . ' Juta' . ($angka % 1000000 ? ' ' . terbilang($angka % 1000000) : '');
        } elseif ($angka < 1000000000000) {
            return terbilang(intval($angka / 1000000000)) . ' Miliar' . ($angka % 1000000000 ? ' ' . terbilang($angka % 1000000000) : '');
        } elseif ($angka < 1000000000000000) {
            return terbilang(intval($angka / 1000000000000)) . ' Triliun' . ($angka % 1000000000000 ? ' ' . terbilang($angka % 1000000000000) : '');
        }

        return 'Angka terlalu besar';
    }
}
