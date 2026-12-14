<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            // ja produktu izdzēš, izdzēšas arī tā partijas
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('number')->unique();
            $table->date('produced_at');
            $table->integer('liters');
            $table->string('status');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};
