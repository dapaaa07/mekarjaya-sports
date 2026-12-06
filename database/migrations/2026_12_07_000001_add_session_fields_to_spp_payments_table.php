<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spp_payments', function (Blueprint $table) {
            $table->foreignId('training_schedule_id')
                ->nullable()
                ->after('player_id')
                ->constrained('training_schedules')
                ->nullOnDelete();
            $table->date('session_date')
                ->nullable()
                ->after('training_schedule_id');
        });
    }

    public function down(): void
    {
        Schema::table('spp_payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('training_schedule_id');
            $table->dropColumn('session_date');
        });
    }
};
