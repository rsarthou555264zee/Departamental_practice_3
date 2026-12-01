<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the books table.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('author');
            $table->string('category');               // Fiction, Nonfiction, Academic, Children's Books
            $table->decimal('unit_price', 10, 2);     // Philippine pesos, two decimal places
            $table->text('description');
            $table->string('availability_status');    // Available or Unavailable
            $table->timestamps();
        });
    }

    /**
     * Drop the books table.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};