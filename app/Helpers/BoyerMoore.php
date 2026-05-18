<?php

namespace App\Helpers;

class BoyerMoore
{
    /**
     * Membuat tabel pergeseran Bad Character yang mendukung UTF-8 secara dinamis menggunakan Array Asosiatif
     */
    private static function badCharHeuristic($pattern_chars)
    {
        $m = count($pattern_chars);
        $badChar = [];

        // Isi posisi terakhir kemunculan setiap karakter unik dalam pattern
        for ($i = 0; $i < $m; $i++) {
            $char = $pattern_chars[$i];
            $badChar[$char] = $i;
        }

        return $badChar;
    }

    /**
     * Fungsi pencarian String menggunakan algoritma Boyer-Moore (UTF-8 & Case-Insensitive)
     * Mengembalikan true jika pattern ditemukan di dalam text
     */
    public static function search($text, $pattern)
    {
        // 1. Ubah ke lowercase secara aman untuk UTF-8, lalu hilangkan spasi berlebih
        $text = mb_strtolower(trim($text), 'UTF-8');
        $pattern = mb_strtolower(trim($pattern), 'UTF-8');

        if (empty($pattern)) return true;
        if (empty($text)) return false;

        // 2. Pecah string menjadi array karakter UTF-8 (bukan byte)
        $text_chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
        $pattern_chars = preg_split('//u', $pattern, -1, PREG_SPLIT_NO_EMPTY);

        $n = count($text_chars);
        $m = count($pattern_chars);

        if ($n < $m) return false;

        // 3. Buat tabel Bad Character Heuristic
        $badChar = self::badCharHeuristic($pattern_chars);
        $s = 0; // Pergeseran (shift)

        while ($s <= ($n - $m)) {
            $j = $m - 1;

            // Cocokkan pattern dari kanan ke kiri
            while ($j >= 0 && $pattern_chars[$j] === $text_chars[$s + $j]) {
                $j--;
            }

            // Jika pattern ditemukan
            if ($j < 0) {
                return true; 
            } else {
                // Karakter yang tidak cocok di dalam teks
                $mismatch_char = $text_chars[$s + $j];
                
                // Cari posisi karakter tersebut di tabel pergeseran
                $last_pos = isset($badChar[$mismatch_char]) ? $badChar[$mismatch_char] : -1;
                
                // Geser pattern secara aman
                $s += max(1, $j - $last_pos);
            }
        }

        return false;
    }
}