<?php

namespace App\Helpers;

class TerbilangHelper
{
    /**
     * Convert number to Indonesian words
     */
    public static function terbilang($number)
    {
        $number = abs($number);
        $words = "";
        
        $units = [
            0 => 'nol',
            1 => 'satu',
            2 => 'dua',
            3 => 'tiga',
            4 => 'empat',
            5 => 'lima',
            6 => 'enam',
            7 => 'tujuh',
            8 => 'delapan',
            9 => 'sembilan',
            10 => 'sepuluh',
            11 => 'sebelas'
        ];
        
        if ($number < 12) {
            $words = $units[$number];
        } elseif ($number < 20) {
            $words = self::terbilang($number - 10) . ' belas';
        } elseif ($number < 100) {
            $words = self::terbilang($number / 10) . ' puluh ' . self::terbilang($number % 10);
        } elseif ($number < 200) {
            $words = 'seratus ' . self::terbilang($number - 100);
        } elseif ($number < 1000) {
            $words = self::terbilang($number / 100) . ' ratus ' . self::terbilang($number % 100);
        } elseif ($number < 2000) {
            $words = 'seribu ' . self::terbilang($number - 1000);
        } elseif ($number < 1000000) {
            $words = self::terbilang($number / 1000) . ' ribu ' . self::terbilang($number % 1000);
        } elseif ($number < 1000000000) {
            $words = self::terbilang($number / 1000000) . ' juta ' . self::terbilang($number % 1000000);
        } elseif ($number < 1000000000000) {
            $words = self::terbilang($number / 1000000000) . ' miliar ' . self::terbilang($number % 1000000000);
        } else {
            $words = self::terbilang($number / 1000000000000) . ' triliun ' . self::terbilang($number % 1000000000000);
        }
        
        return trim($words);
    }
}
