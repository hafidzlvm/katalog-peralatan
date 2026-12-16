<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    /**
     * Data contoh agar halaman daftar tidak kosong saat pertama dijalankan.
     *
     * @var list<array{code: string, name: string, category: string, status: string}>
     */
    private const array EQUIPMENT = [
        ['code' => 'EQ-0001', 'name' => 'Laptop ASUS 14"', 'category' => 'Elektronik', 'status' => 'aktif'],
        ['code' => 'EQ-0002', 'name' => 'Printer Canon LBP2900', 'category' => 'Elektronik', 'status' => 'aktif'],
        ['code' => 'EQ-0003', 'name' => 'Kursi Ergonomis', 'category' => 'Furniture', 'status' => 'aktif'],
        ['code' => 'EQ-0004', 'name' => 'Meja Kerja 120cm', 'category' => 'Furniture', 'status' => 'nonaktif'],
        ['code' => 'EQ-0005', 'name' => 'Pulpen Gel Setara', 'category' => 'Perkakas Tulis', 'status' => 'aktif'],
        ['code' => 'EQ-0006', 'name' => 'Router Wi-Fi', 'category' => 'Jaringan & Komunikasi', 'status' => 'aktif'],
    ];

    public function run(): void
    {
        foreach (self::EQUIPMENT as $item) {
            $category = Category::firstWhere('name', $item['category']);

            if ($category === null) {
                continue;
            }

            Equipment::firstOrCreate(
                ['code' => $item['code']],
                [
                    'name' => $item['name'],
                    'category_id' => $category->id,
                    'status' => $item['status'],
                ],
            );
        }
    }
}
