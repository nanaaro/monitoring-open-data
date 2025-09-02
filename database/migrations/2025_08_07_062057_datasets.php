<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('datasets', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('name');
    $table->string('title');
    $table->text('notes')->nullable();
    $table->string('author')->nullable();
    $table->string('author_email')->nullable();
    $table->uuid('creator_user_id')->nullable();
    $table->boolean('isopen')->default(false);
    $table->string('license_id')->nullable();
    $table->string('license_title')->nullable();
    $table->string('maintainer')->nullable();
    $table->string('maintainer_email')->nullable();
    $table->timestamp('metadata_created')->nullable(); // dari API
    $table->timestamp('metadata_modified')->nullable(); // dari API
    $table->integer('num_resources')->default(0);
    $table->integer('num_tags')->default(0);
    $table->boolean('private')->default(false);
    $table->string('state')->nullable();
    $table->uuid('organization_id')->nullable();
    $table->uuid('owner_org')->nullable();
    $table->string('type')->nullable();
    $table->text('url')->nullable();
    $table->string('version')->nullable();

    $table->foreign('organization_id')->references('id')->on('organizations')->nullOnDelete();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('datasets');
    }
};
