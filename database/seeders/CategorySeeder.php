<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * @var list<string>
     */
    public const array NAMES = [
        'Phone Cases',
        'Chargers & Cables',
        'Audio',
        'Power Banks',
    ];

    public function run(): void
    {
        foreach (self::NAMES as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name],
            );
        }
    }
}
