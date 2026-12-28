<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('wisatas', 'wisatawan_id')) {
            Schema::table('wisatas', function (Blueprint $table) {
                $table->unsignedBigInteger('wisatawan_id')->nullable()->after('id')->index();
            });
        }

        if (!Schema::hasColumn('penginapans', 'wisatawan_id')) {
            Schema::table('penginapans', function (Blueprint $table) {
                $table->unsignedBigInteger('wisatawan_id')->nullable()->after('id')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('wisatas', 'wisatawan_id')) {
            Schema::table('wisatas', function (Blueprint $table) {
                $table->dropIndex(['wisatawan_id']);
                $table->dropColumn('wisatawan_id');
            });
        }

        if (Schema::hasColumn('penginapans', 'wisatawan_id')) {
            Schema::table('penginapans', function (Blueprint $table) {
                $table->dropIndex(['wisatawan_id']);
                $table->dropColumn('wisatawan_id');
            });
        }
    }
};
