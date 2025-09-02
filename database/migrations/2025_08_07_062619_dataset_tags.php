<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('dataset_tags', function (Blueprint $table) {
    $table->uuid('dataset_id');
    $table->uuid('tag_id');

    $table->primary(['dataset_id', 'tag_id']);

    $table->foreign('dataset_id')->references('id')->on('datasets')->cascadeOnDelete();
    $table->foreign('tag_id')->references('id')->on('tags')->cascadeOnDelete();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('dataset_tags');
    }
};
