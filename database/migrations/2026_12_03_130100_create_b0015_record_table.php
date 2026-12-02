<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0015_record', function (Blueprint $table) {
            $table->id();
            $table->string('counter_name');
            $table->string('sku_code');
            $table->string('aisle_code');
            $table->unsignedInteger('on_hand')->default(0);
            $table->dateTime('window_start')->nullable();
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0015_record');
    }
};
