<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'location', 'category',
        'image_path', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    // Image URL helper
    public function getImageUrlAttribute(): string
    {
        return asset('storage/' . $this->image_path);
    }

    // Scope: active/visible only
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    // Category options
    public static function categories(): array
    {
        return [
            'welding'     => 'Welding',
            'fabrication' => 'Fabrication',
            'colour'      => 'Colour Work',
            'gates'       => 'Gates & Grills',
            'industrial'  => 'Industrial',
        ];
    }
}
