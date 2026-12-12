<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('optinon_voting_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('resolution_id');
            $table->foreign('resolution_id')->references('id')->on('resolutions')->onDelete('cascade');
            $table->unsignedBigInteger('resolution_details_id');
            $table->foreign('resolution_details_id')->references('id')->on('resolution_details')->onDelete('cascade');
            $table->string('label');
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('optinon_votings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('resolution_id');
            $table->foreign('resolution_id')->references('id')->on('resolutions')->onDelete('cascade');
            $table->unsignedBigInteger('resolution_details_id');
            $table->foreign('resolution_details_id')->references('id')->on('resolution_details')->onDelete('cascade');
            $table->unsignedBigInteger('member_id');
            $table->foreign('member_id')->references('id')->on('members')->onDelete('cascade');
            $table->unsignedBigInteger('option_id');
            $table->foreign('option_id')->references('id')->on('optinon_voting_details')->onDelete('cascade');
            $table->dateTime('voting_date')->nullable();
            $table->string('ipaddress')->nullable();
            $table->text('instr_comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('optinon_votings');
        Schema::dropIfExists('optinon_voting_details');
    }
};
