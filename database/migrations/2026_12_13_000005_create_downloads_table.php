<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('filename');
            $table->string('original_name');
            $table->string('mime_type')->nullable();
            $table->bigInteger('size')->default(0);
            $table->string('path');
            $table->string('sha256', 64)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique('path');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('downloads');
    }
};
