<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'teknologi',
        'image',
        'release_year',
        'platform',
    ];

    public function getImageUrlAttribute(): string
    {
        if (blank($this->image)) {
            return asset('images/Toge-Pixel-Long.jpg');
        }

        return Str::contains($this->image, '/')
            ? Storage::disk('public')->url($this->image)
            : asset('images/'.$this->image);
    }
}
