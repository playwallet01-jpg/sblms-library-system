<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('books_lists', function (Blueprint $table) {
            $table->string('accession_number')->nullable()->after('book_id');
            $table->string('dewey_classification')->nullable()->after('book_isbn');
            $table->string('author_code')->nullable()->after('dewey_classification');
            $table->year('copyright_year')->nullable()->after('author_code');
            $table->string('call_number')->nullable()->after('copyright_year');
            $table->string('subtitle')->nullable()->after('book_title');
            $table->integer('total_copies')->default(1)->after('call_number');
            $table->integer('copies_available')->default(1)->after('total_copies');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books_lists', function (Blueprint $table) {
            $table->dropColumn([
                'accession_number',
                'dewey_classification',
                'author_code',
                'copyright_year',
                'call_number',
                'subtitle',
                'total_copies',
                'copies_available'
            ]);
        });
    }
};
