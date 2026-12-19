<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('candidatures', function (Blueprint $table) {
            $table->unique(['user_id','offre_id']);
        });
        Schema::create('saved_offers', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('offre_id')->constrained()->cascadeOnDelete();
            $table->primary(['user_id','offre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_offers');
        Schema::table('candidatures', fn (Blueprint $table) => $table->dropUnique(['user_id','offre_id']));
    }
};
