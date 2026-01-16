<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class BooksList extends Authenticatable
{
    protected $table = 'books_lists';

    protected $primaryKey = 'book_id';
    public $incrementing = false;
    
    public $timestamps = false;
    
    protected $fillable = [
        'book_id',
        'accession_number',
        'book_title',
        'subtitle',
        'book_author',
        'author_origin',
        'book_genre',
        'book_yearpub',
        'book_isbn',
        'dewey_classification',
        'author_code',
        'copyright_year',
        'call_number',
        'total_copies',
        'copies_available',
        'book_status',
        'book_cimage',
        'book_dateadded',
        'book_custom_book_id',
    ];

    /**
     * Generate call number from dewey, author code, and copyright year
     */
    public function generateCallNumber()
    {
        $parts = [];
        if ($this->dewey_classification) $parts[] = $this->dewey_classification;
        if ($this->author_code) $parts[] = $this->author_code;
        if ($this->copyright_year) $parts[] = $this->copyright_year;
        
        return implode(' ', $parts);
    }

    /**
     * Get full title with subtitle
     */
    public function getFullTitleAttribute()
    {
        if ($this->subtitle) {
            return $this->book_title . ': ' . $this->subtitle;
        }
        return $this->book_title;
    }
}