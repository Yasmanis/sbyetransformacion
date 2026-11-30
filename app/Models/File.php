<?php

namespace App\Models;

use App\Traits\Recyclable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class File extends Model
{
    use HasFactory, Recyclable;

    protected $table = 'file';

    protected $fillable = [
        'name',
        'size',
        'path',
        'type',
        'category_id',
        'subcategory_id',
        'public_access',
        'public_date',
        'poster',
        'poster_2',
        'link',
        'fixed',
        'principal',
        'section_id',
        'user_id',
        'parent_id',

        'message',
        'name_to_show',
        'anonimous',
        'msg_to_admin',
        'amazon_image',
        'order',
        'book_volume',
        'fixed',
        'description'
    ];

    protected $appends = [
        'category_str',
        'subcategory_str',
        'size_str',
        'file',
        'is_after',
        'file_type'
    ];

    protected $casts = [
        'public_access' => 'boolean',
        'fixed' => 'boolean',
        'principal' => 'boolean',
        'public_date' => 'date'
    ];

    protected static function booted()
    {
        static::deleting(function ($obj) {
            $obj->deleteFileFromDisk();
        });
        static::created(function ($obj) {
            if ($obj->public_date) {
                $obj->public_access = true;
                $obj->save();
            } else if ($obj->public_access) {
                $obj->public_date = $obj->created_at;
                $obj->save();
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(PublicationSubcategory::class, 'subcategory_id')->orderBy('order', 'ASC');
    }

    public function section()
    {
        return $this->belongsTo(SchoolSection::class, 'section_id');
    }

    public function childs()
    {
        return $this->hasMany(File::class, 'parent_id');
    }

    public function chats(): MorphMany
    {
        return $this->morphMany(SchoolChat::class, 'topicable');
    }

    public function getCategoryStrAttribute()
    {
        return $this->category()->first()->name ?? '';
    }

    public function getSubcategoryStrAttribute()
    {
        return $this->subcategory()->first()->name ?? '';
    }

    public function getSizeStrAttribute()
    {
        $units = ['Bytes', 'Kb', 'Mb', 'Gb', 'Tb', 'Pb'];
        $bytes = $this->size;
        for ($i = 0; $bytes > 1024; $i++)
            $bytes /= 1024;
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getFileAttribute()
    {
        return $this->path;
    }

    public function getFileTypeAttribute()
    {
        return Str::before($this->type, '/');
    }

    public function getIsAfterAttribute()
    {
        $date = $this->public_date;
        if (!isset($date)) {
            return false;
        }
        return Carbon::parse($date)->gt(now());
    }

    public function scopeWhereCategory($query, $value)
    {
        return $query->whereHas('category', function ($query) use ($value) {
            $query->where('category_id', $value);
        });
    }

    public function scopeWhereSubcategory($query, $value)
    {
        return $query->whereHas('subcategory', function ($query) use ($value) {
            $query->where('subcategory_id', $value);
        });
    }

    public function scopeTypeOfFile($query, $args)
    {
        return $query->where('type', 'like', $args[0] . '%');
    }

    public function scopePublicAccess($query)
    {
        return $query->where('public_access', true)->whereDate('public_date', '<=', Carbon::today())->whereHas('category', function (Builder $query) {
            $query->where('public_access', true);
        });
    }

    public function scopeWherePrincipal($query, $val = true)
    {
        return $query->where('principal', $val);
    }

    public function deleteFileFromDisk()
    {
        $this->deletePosterFromDisk();
        Storage::delete('public/' . $this->path);
    }

    public function deletePosterFromDisk($public = true)
    {
        $poster = $public ? $this->poster : $this->poster_2;
        if (isset($poster)) {
            Storage::delete('public/' . $poster);
        }
    }
}
