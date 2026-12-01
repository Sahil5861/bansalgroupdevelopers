<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (! Schema::hasColumn('settings', 'theme_preset')) {
                $table->string('theme_preset')->default('bansal-classic')->after('footer_bottom_text');
            }
            if (! Schema::hasColumn('settings', 'theme_font')) {
                $table->string('theme_font')->default('classic-editorial')->after('theme_text');
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $drop = [];
            if (Schema::hasColumn('settings', 'theme_preset')) {
                $drop[] = 'theme_preset';
            }
            if (Schema::hasColumn('settings', 'theme_font')) {
                $drop[] = 'theme_font';
            }
            if ($drop !== []) {
                $table->dropColumn($drop);
            }
        });
    }
};
