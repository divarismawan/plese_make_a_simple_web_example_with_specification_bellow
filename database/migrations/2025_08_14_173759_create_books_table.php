<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void{
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('book_title');
            $table->date('book_release');
            $table->unsignedBigInteger('book_author');
            $table->unsignedBigInteger('book_category');
            $table->decimal('avg_rating', 4, 2)->default(0);
            $table->unsignedInteger('voters')->default(0);
            $table->timestamps();
            $table->softDeletes(); 

            $table->foreign('book_author')
                  ->references('id')
                  ->on('authors');
                  
            $table->foreign('book_category')
                  ->references('id')
                  ->on('book_categories');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};

