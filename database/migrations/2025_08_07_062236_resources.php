<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->uuid('package_id');
    $table->string('name');
    $table->text('description')->nullable();
    $table->string('format')->nullable();
    $table->string('mimetype')->nullable();
    $table->text('url')->nullable();
    $table->integer('size')->nullable();
    $table->integer('position')->nullable();
    $table->string('state')->nullable();
    $table->timestamp('created')->nullable();
    $table->timestamp('last_modified')->nullable();
    $table->timestamp('metadata_modified')->nullable();
    $table->string('url_type')->nullable();

    $table->foreign('package_id')->references('id')->on('datasets')->cascadeOnDelete();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};
