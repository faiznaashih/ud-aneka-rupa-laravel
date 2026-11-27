<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'category', 'description',
        'price', 'stock', 'berat_gram', 'image', 'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    protected static function boot(): void
    {
        parent::boot();

        // Jalan saat produk ditambah maupun diedit
        static::saving(function (Product $product) {
            $base = Str::slug($product->name);

            // Slug dianggap sesuai jika formatnya: nama-produk + "-" + 5 karakter acak
            $sesuai = !empty($product->slug)
                && Str::startsWith($product->slug, $base . '-')
                && strlen($product->slug) === strlen($base) + 6;

            if (! $sesuai) {
                $product->slug = $base . '-' . Str::random(5);
            }
        });
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}