<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('concerts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('genre', 80);
            $table->text('description');
            $table->string('poster')->nullable();
            $table->string('venue');
            $table->text('address');
            $table->string('city', 80);
            $table->string('map_url')->nullable();
            $table->dateTime('start_at');
            $table->dateTime('end_at')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->json('rundown')->nullable();
            $table->json('faqs')->nullable();
            $table->text('terms')->nullable();
            $table->timestamps();

            $table->index(['status', 'start_at']);
            $table->index('city');
            $table->index('genre');
        });

        Schema::create('artists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('concert_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('photo')->nullable();
            $table->dateTime('perform_at')->nullable();
            $table->timestamps();

            $table->index(['concert_id', 'perform_at']);
        });

        Schema::create('ticket_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('concert_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('stock');
            $table->dateTime('sale_start')->nullable();
            $table->dateTime('sale_end')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['concert_id', 'sale_start']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_categories');
        Schema::dropIfExists('artists');
        Schema::dropIfExists('concerts');
    }
};
