<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'author', 'year', 'cover', 'category_id', 'isbn', 'publisher', 'total_copies', 'available_copies'];
    public function category() { return $this->belongsTo(Category::class); }
    public function loans() { return $this->hasMany(Loan::class); }
}
