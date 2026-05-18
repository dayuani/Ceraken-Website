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
    // 1. Antisipasi jika data dari ontologi bernilai null atau kosong
    if (is_null($text) || is_null($pattern)) return false;

    // 2. Ubah ke lowercase, hilangkan spasi di awal/akhir, dan bersihkan spasi ganda/karakter baris baru
    $text = mb_strtolower(trim($text), 'UTF-8');
    $text = preg_replace('/\s+/', ' ', $text); // Mengubah newline (\n) atau spasi ganda menjadi satu spasi biasa
    
    $pattern = mb_strtolower(trim($pattern), 'UTF-8');
    $pattern = preg_replace('/\s+/', ' ', $pattern);

    if (empty($pattern)) return true;
    if (empty($text)) return false;

    // 3. Pecah string menjadi array karakter UTF-8 secara presisi menggunakan mb_substr
    $text_len = mb_strlen($text, 'UTF-8');
    $pattern_len = mb_strlen($pattern, 'UTF-8');

    $text_chars = [];
    for ($i = 0; $i < $text_len; $i++) {
        $text_chars[] = mb_substr($text, $i, 1, 'UTF-8');
    }

    $pattern_chars = [];
    for ($i = 0; $i < $pattern_len; $i++) {
        $pattern_chars[] = mb_substr($pattern, $i, 1, 'UTF-8');
    }

    $n = count($text_chars);
    $m = count($pattern_chars);

    if ($n < $m) return false;

    // 4. Buat tabel Bad Character Heuristic
    $badChar = self::badCharHeuristic($pattern_chars);
    $s = 0; // Shift (Pergeseran)

    while ($s <= ($n - $m)) {
        $j = $m - 1;

        // Cocokkan pattern dari kanan ke kiri
        while ($j >= 0 && $pattern_chars[$j] === $text_chars[$s + $j]) {
            $j--;
        }

        // Jika pattern ditemukan (j bernilai -1)
        if ($j < 0) {
            return true; 
        } else {
            $mismatch_char = $text_chars[$s + $j];
            $last_pos = isset($badChar[$mismatch_char]) ? $badChar[$mismatch_char] : -1;
            
            $s += max(1, $j - $last_pos);
        }
    }

    return false;
}
}