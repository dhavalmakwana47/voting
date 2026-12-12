<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resolution_details', function (Blueprint $table) {
            $table->integer('index')->default(0);
            $table->integer('min')->nullable();
            $table->integer('max')->nullable();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('resolution_details', function (Blueprint $table) {
            $table->dropColumn(['index', 'min', 'max']);
            $table->dropSoftDeletes();
        });
    }
};
