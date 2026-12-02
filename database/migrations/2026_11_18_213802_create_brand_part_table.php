<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brand_part', function (Blueprint $table) {
            $table->id();

            $table->foreignId('brand_id')
                  ->constrained('brands')
                  ->cascadeOnDelete();

            $table->foreignId('part_id')
                  ->constrained('parts')
                  ->cascadeOnDelete();

            $table->timestamps();
            $table->unique(['brand_id', 'part_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brand_part');
    }
};
