<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->longText('content');
            $table->string('language')->default('en');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('summaries'); }
};
