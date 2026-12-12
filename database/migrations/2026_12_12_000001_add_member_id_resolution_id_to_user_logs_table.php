<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('member_id')->nullable()->after('user_id');
            $table->unsignedBigInteger('resolution_id')->default(0)->after('member_id');
        });
    }

    public function down(): void
    {
        Schema::table('user_logs', function (Blueprint $table) {
            $table->dropColumn(['member_id', 'resolution_id']);
        });
    }
};
