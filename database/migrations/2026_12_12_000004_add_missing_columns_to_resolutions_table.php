<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resolutions', function (Blueprint $table) {
            $table->date('meeting_date')->nullable();
            $table->boolean('is_updated')->default(0);
            $table->boolean('is_modifiable')->default(0);
            $table->boolean('comment_mode')->default(0);
            $table->text('meeting_details')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('resolutions', function (Blueprint $table) {
            $table->dropColumn(['meeting_date', 'is_updated', 'is_modifiable', 'comment_mode', 'meeting_details']);
        });
    }
};
