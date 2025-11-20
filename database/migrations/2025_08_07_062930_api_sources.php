<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_sources', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('organization_id');
    $table->string('name');
    $table->text('api_url');
    $table->timestamps();

    $table->foreign('organization_id')->references('id')->on('organizations')->cascadeOnDelete();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('api_sources');
    }
};
