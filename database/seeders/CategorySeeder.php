<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Daftar kategori bawaan yang dipilih lewat dropdown pada form.
     *
     * @var list<string>
     */
    private const array CATEGORIES = [
        'Elektronik',
        'Perkakas Tulis',
        'Furniture',
        'Peralatan Kantor',
        'Jaringan & Komunikasi',
    ];

    public function run(): void
    {
        foreach (self::CATEGORIES as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
