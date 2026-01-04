<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comic extends Model
{
    protected $fillable = [
        'judul',
        'category_id',
        'deskripsi',
        'stok',
        'cover'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
