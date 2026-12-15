<?php

// 1. Membuat kontrak (abstraksi) menggunakan interface Diskon
// Ini memenuhi Dependency Inversion Principle (DIP) dan Open/Closed Principle (OCP)
interface Diskon
{
    public function hitung(float $total): float;
}

// 2. Implementasi diskon untuk Pelajar (potongan 10%)
class DiskonPelajar implements Diskon
{
    public function hitung(float $total): float
    {
        return $total * 0.9;
    }
}

// 3. Implementasi diskon untuk Member (potongan nominal 5.000)
class DiskonMember implements Diskon
{
    public function hitung(float $total): float
    {
        // Menggunakan max(0, ...) untuk mencegah hasil negatif jika total belanja < 5000
        return max(0, $total - 5000);
    }
}

// 4. Implementasi jika tidak ada diskon (Null Object Pattern)
class TanpaDiskon implements Diskon
{
    public function hitung(float $total): float
    {
        return $total;
    }
}

// 5. Class Kasir yang bergantung pada abstraksi interface Diskon
// Sekarang class Kasir tertutup untuk modifikasi jika ada jenis diskon baru (OCP)
class Kasir
{
    public function bayar(float $total, Diskon $d): float
    {
        return $d->hitung($total);
    }
}

// --- Contoh Pengujian (Sesuai kriteria Cek Otomatis) ---
$kasir = new Kasir();

echo "Pelajar (100.000): " . $kasir->bayar(100000, new DiskonPelajar()) . PHP_EOL;
echo "Member (100.000): " . $kasir->bayar(100000, new DiskonMember()) . PHP_EOL;
echo "Tanpa Diskon (100.000): " . $kasir->bayar(100000, new TanpaDiskon()) . PHP_EOL;