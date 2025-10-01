<?php

namespace App\Models;

use App\Enums\BookStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'released_year', 'status'];

    protected $casts = [
        'status' => BookStatus::class
    ];

    public function authors()
    {
        return $this->belongsToMany(Author::class);
    }

    public function scopeNameSearch($query, $name)
    {
        if ($name) {
            return $query->where('name', 'like',  $name . '%');
        }
        return $query;
    }
    public function scopeAuthorSearch($query, $author)
    {
        if ($author) {
            return $query->whereHas('authors', function ($q) use ($author) {
                $q->where('name', 'like', '%' . $author . '%');
            });
        }
        return $query;
    }
}
