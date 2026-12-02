<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parts', function (Blueprint $table) {
            $table->unsignedInteger('cantidad')->nullable()->after('precio');
            $table->decimal('precio_compra', 10, 2)->nullable()->after('cantidad');
            $table->decimal('precio', 10, 2)->nullable()->change();
            $table->boolean('disponible')->default(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('parts', function (Blueprint $table) {
            $table->dropColumn(['cantidad', 'precio_compra']);
            $table->decimal('precio', 10, 2)->nullable(false)->change();
            $table->boolean('disponible')->default(true)->change();
        });
    }
};
