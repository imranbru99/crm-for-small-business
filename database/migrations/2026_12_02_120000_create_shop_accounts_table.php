<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('shop');
            $table->string('owner');
            $table->string('usual_order');
            $table->date('last_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_accounts');
    }
};
