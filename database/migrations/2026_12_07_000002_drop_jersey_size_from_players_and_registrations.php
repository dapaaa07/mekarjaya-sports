<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('players', 'jersey_size')) {
            Schema::table('players', function (Blueprint $table) {
                $table->dropColumn('jersey_size');
            });
        }

        if (Schema::hasColumn('registrations', 'jersey_size')) {
            Schema::table('registrations', function (Blueprint $table) {
                $table->dropColumn('jersey_size');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('players', 'jersey_size')) {
            Schema::table('players', function (Blueprint $table) {
                $table->string('jersey_size', 10)->default('M')->after('position');
            });
        }

        if (! Schema::hasColumn('registrations', 'jersey_size')) {
            Schema::table('registrations', function (Blueprint $table) {
                $table->string('jersey_size', 10)->default('M')->after('position_preference');
            });
        }
    }
};
