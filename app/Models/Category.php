<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description'];

    public function books()
    {
        return Book::where('category', $this->name);
    }

    public function getBooksCountAttribute(): int
    {
        return Book::where('category', $this->name)->count();
    }
}
