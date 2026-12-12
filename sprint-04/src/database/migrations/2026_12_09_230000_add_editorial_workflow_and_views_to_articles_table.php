<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('status', 20)->default('draft')->index()->after('is_published');
            $table->text('rejection_reason')->nullable()->after('status');
            $table->unsignedInteger('views_count')->default(0)->after('reading_time');
        });

        DB::table('articles')
            ->where('is_published', true)
            ->update(['status' => 'published']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['status', 'rejection_reason', 'views_count']);
        });
    }
};
