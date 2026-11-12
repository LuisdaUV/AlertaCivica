<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Repara instalaciones donde la migración original de alerts quedó
     * registrada, pero la tabla no contiene todas las columnas necesarias.
     * Las columnas se agregan como nullable para no perder reportes previos.
     */
    public function up(): void
    {
        if (! Schema::hasTable('alerts')) {
            Schema::create('alerts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('category_id');
                $table->string('title', 150);
                $table->text('description');
                $table->string('address', 500)->nullable();
                $table->decimal('latitude', 10, 8);
                $table->decimal('longitude', 11, 8);
                $table->string('status')->default('pending');
                $table->timestamps();

                $table->index('user_id');
                $table->index('category_id');
            });

            return;
        }

        Schema::table('alerts', function (Blueprint $table) {
            if (! Schema::hasColumn('alerts', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable();
            }
            if (! Schema::hasColumn('alerts', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable();
            }
            if (! Schema::hasColumn('alerts', 'title')) {
                $table->string('title', 150)->nullable();
            }
            if (! Schema::hasColumn('alerts', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('alerts', 'address')) {
                $table->string('address', 500)->nullable();
            }
            if (! Schema::hasColumn('alerts', 'latitude')) {
                $table->decimal('latitude', 10, 8)->nullable();
            }
            if (! Schema::hasColumn('alerts', 'longitude')) {
                $table->decimal('longitude', 11, 8)->nullable();
            }
            if (! Schema::hasColumn('alerts', 'status')) {
                $table->string('status')->default('pending');
            }
        });
    }

    public function down(): void
    {
        // No se revierten columnas de datos automáticamente para evitar
        // eliminar información de reportes que ya se haya registrado.
    }
};
