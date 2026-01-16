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
            $table->string('author_origin')->nullable()->after('book_author');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books_lists', function (Blueprint $table) {
            $table->dropColumn('author_origin');
        });
    }
};
