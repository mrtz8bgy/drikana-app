<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        return $this->image ? asset('images/sliders/'.$this->image) : null;
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order', 'asc');
    }
}
