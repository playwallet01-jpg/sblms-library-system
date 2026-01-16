<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookRecommendation extends Model
{
    protected $table = 'book_recommendations';

    protected $fillable = [
        'faculty_id',
        'book_title',
        'book_author',
        'book_isbn',
        'publisher',
        'publication_year',
        'reason',
        'status',
        'admin_notes',
    ];

    public function faculty()
    {
        return $this->belongsTo(RegisteredUsers::class, 'faculty_id');
    }
}
