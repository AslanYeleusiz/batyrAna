<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('batyr_ana_posts', function (Blueprint $table) {
            $table->unsignedInteger('reading_time_minutes')->default(5);
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('thanks_count')->default(0);
        });

        Schema::table('batyr_ana_comments', function (Blueprint $table) {
            $table->string('display_name')->nullable();
            $table->unsignedInteger('helpful_count')->default(0);
            $table->timestamp('published_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('batyr_ana_comments', function (Blueprint $table) {
            $table->dropColumn(['display_name', 'helpful_count', 'published_at']);
        });

        Schema::table('batyr_ana_posts', function (Blueprint $table) {
            $table->dropColumn(['reading_time_minutes', 'views_count', 'thanks_count']);
        });
    }
};
