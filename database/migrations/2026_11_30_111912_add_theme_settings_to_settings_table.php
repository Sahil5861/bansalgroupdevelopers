<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('theme_primary')->default('#1e4466');
            $table->string('theme_accent')->default('#2f8f8a');
            $table->string('theme_background')->default('#fcfbf7');
            $table->string('theme_text')->default('#23384c');
            $table->string('theme_layout')->default('full');
            $table->string('theme_mode')->default('light');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'theme_primary',
                'theme_accent',
                'theme_background',
                'theme_text',
                'theme_layout',
                'theme_mode',
            ]);
        });
    }
};