<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('formations', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title');
            $table->string('duration')->nullable()->after('title_en');
            $table->string('level')->nullable()->after('duration');
            $table->text('description_en')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('formations', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'duration', 'level', 'description_en']);
        });
    }
};