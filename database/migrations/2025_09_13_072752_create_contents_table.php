<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('video_source_type')->nullable(); // e.g., youtube, vimeo, upload
            $table->string('video_url')->nullable();
            $table->string('video_path')->nullable(); // for stored uploads
            $table->string('length')->nullable(); // HH:MM:SS or minutes
            $table->integer('position')->default(0);
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('contents');
    }
};
