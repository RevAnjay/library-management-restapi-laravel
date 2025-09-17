<?php

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasSlug;
    protected $fillable = [
        'title',
        'author',
        'stock'
    ];
}
