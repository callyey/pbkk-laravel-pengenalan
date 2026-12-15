<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('category', 80);
            $table->unsignedInteger('price');
            $table->unsignedInteger('stock')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('registrants', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->string('nrp', 30)->unique();
            $table->string('email', 120)->unique();
            $table->string('kelas', 20);
            $table->string('telepon', 25);
            $table->string('password');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('registrants');
        Schema::dropIfExists('products');
    }
};
