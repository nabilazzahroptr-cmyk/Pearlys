<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = ['id'];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function productCategory()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function avgRating()
    {
        return round($this->reviews()->avg('rating') ?? 5, 1);
    }

    public function getDisplayCategoryNameAttribute(): string
    {
        $general = $this->category->name ?? null;
        $storeCat = $this->productCategory->name ?? null;

        if ($general && $storeCat) {
            return $general . ' • ' . $storeCat;
        }

        return $general ?? $storeCat ?? 'Tanpa Kategori';
    }
}
