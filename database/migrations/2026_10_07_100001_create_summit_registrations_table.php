<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('summit_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 40)->unique();
            $table->string('full_name');
            $table->string('organisation')->nullable();
            $table->string('designation')->nullable();
            $table->string('phone', 40);
            $table->string('email');
            $table->string('location');
            $table->string('category');
            $table->string('category_other')->nullable();
            $table->json('interests');
            $table->string('interest_other')->nullable();
            $table->boolean('has_showcase');
            $table->text('showcase_description')->nullable();
            $table->boolean('declaration');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('summit_registrations');
    }
};
