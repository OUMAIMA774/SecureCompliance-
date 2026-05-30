<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('review_tasks', function (Blueprint $table) {
        $table->timestamp('analyst_closed_seen_at')->nullable();
    });
}

public function down(): void
{
    Schema::table('review_tasks', function (Blueprint $table) {
        $table->dropColumn('analyst_closed_seen_at');
    });
}
};
