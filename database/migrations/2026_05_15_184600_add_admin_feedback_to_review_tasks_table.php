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
        $table->text('admin_feedback')->nullable()->after('analyst_response');
    });
}

public function down(): void
{
    Schema::table('review_tasks', function (Blueprint $table) {
        $table->dropColumn('admin_feedback');
    });
}
};
