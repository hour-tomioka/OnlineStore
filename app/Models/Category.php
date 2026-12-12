<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * A Bootstrap Icons name for the shop sidebar, guessed from the category name
     * (admins create categories freely, so unknown names get a plain tag).
     */
    public function icon(): string
    {
        $name = mb_strtolower($this->name);

        return match (true) {
            str_contains($name, 'case') => 'phone-flip',
            str_contains($name, 'charg'), str_contains($name, 'cable') => 'plug',
            str_contains($name, 'audio'), str_contains($name, 'headphone'), str_contains($name, 'earbud') => 'headphones',
            str_contains($name, 'power'), str_contains($name, 'batter') => 'battery-charging',
            str_contains($name, 'phone') => 'phone',
            str_contains($name, 'computer'), str_contains($name, 'laptop') => 'laptop',
            str_contains($name, 'watch') => 'smartwatch',
            str_contains($name, 'electronic') => 'cpu',
            default => 'tag',
        };
    }
}
