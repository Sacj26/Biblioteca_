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
        Schema::table('libro', function (Blueprint $table) {
            $table->string('isbn', 13)->nullable()->unique()->after('nombre');
            $table->string('editorial', 100)->nullable()->after('isbn');
            $table->integer('año_publicacion')->nullable()->after('editorial');
            $table->string('genero', 50)->nullable()->after('año_publicacion');
            $table->integer('num_paginas')->nullable()->after('genero');
            $table->string('idioma', 20)->default('Español')->after('num_paginas');
            $table->decimal('precio', 8, 2)->nullable()->after('idioma');
            $table->integer('stock')->default(0)->after('precio');
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('libro', function (Blueprint $table) {
            $table->dropColumn([
                'isbn',
                'editorial',
                'año_publicacion',
                'genero',
                'num_paginas',
                'idioma',
                'precio',
                'stock',
                'created_at',
                'updated_at'
            ]);
        });
    }
};
