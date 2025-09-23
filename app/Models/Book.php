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

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
