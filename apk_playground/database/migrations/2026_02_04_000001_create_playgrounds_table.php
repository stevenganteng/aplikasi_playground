<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('playgrounds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('price_per_hour', 10, 2);
            $table->time('open_time');
            $table->time('close_time');
            $table->boolean('is_featured')->default(false);
            $table->string('type')->nullable(); // jenis playground (indoor, outdoor, dll)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playgrounds');
    }
};

