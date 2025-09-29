<?php

// database/migrations/xxxx_xx_xx_create_books_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBooksTable extends Migration
{
    public function up()
    {
        Schema::create('books', function (Blueprint $table) {
            $table->bigIncrements('id_book');                    // pk bigint
            $table->string('book_name');                         // varchar
            $table->string('book_author_name');                  // varchar
            $table->double('book_price', 8, 2)->default(0);      // double
            $table->integer('book_stock')->default(0);           // integer
            $table->boolean('book_status')->default(true);       // boolean
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('books');
    }
}

