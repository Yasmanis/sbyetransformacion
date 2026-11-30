<?php

namespace App\Models;

use App\Traits\Recyclable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory, Recyclable;

    protected $table = 'category';

    protected $fillable = [
        'name',
        'subtitle',
        'description',
        'public_access',
        'private_area',
        'sort_files'
    ];

    protected $casts = [
        'public_access' => 'boolean',
        'private_area' => 'boolean'
    ];

    protected static function booted()
    {
        static::deleting(function ($category) {
            foreach ($category->files as $f) {
                $f->deleteFileFromDisk();
            }
        });
    }

    public function files()
    {
        return $this->hasMany(File::class)->orderBy('fixed', 'DESC')->orderBy('order', 'ASC');
    }

    public function subcategories()
    {
        return $this->hasMany(PublicationSubcategory::class, 'category_id')->orderBy('order', 'asc');
    }

    public function families()
    {
        return $this->hasMany(Family::class, 'category_id')->orderBy('order', 'ASC');
    }

    public function scopePublicAccess($query)
    {
        return $query->where('public_access', true);
    }
}
