<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    protected $fillable = [
        'name', 'slug', 'category_id', 'description',
        'price', 'image', 'is_available'
    ];

    // Accessor untuk image_url
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return $this->getDefaultImageUrl();
        }
        
        // Cek jika gambar ada di public/images/products/
        $publicPath = public_path('images/products/' . $this->image);
        if (file_exists($publicPath)) {
            return asset('images/products/' . $this->image);
        }
        
        // Cek jika gambar ada di storage
        if (Storage::exists('public/' . $this->image)) {
            return Storage::url($this->image);
        }
        
        // Return gambar default jika tidak ditemukan
        return $this->getDefaultImageUrl();
    }
    
    // Method untuk mendapatkan URL gambar default
    protected function getDefaultImageUrl()
    {
        if (file_exists(public_path('images/default-menu.jpg'))) {
            return asset('images/default-menu.jpg');
        }
        
        // Fallback ke Font Awesome icon
        return 'https://via.placeholder.com/300x200/667eea/ffffff?text=' . urlencode($this->name);
    }

    public function category():belongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}