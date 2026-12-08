<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Slider extends Model
{
    protected $fillable = [
        'title','subtitle','image','link','sort_order','is_active'
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function imageUrl()
    {
        if (!$this->image) {
            return null;
        }

        $storagePath = 'sliders/'.$this->image;
        if (Storage::disk('public')->exists($storagePath)) {
            return Storage::disk('public')->url($storagePath);
        }

        return asset('images/sliders/'.$this->image);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order', 'asc');
    }
}
