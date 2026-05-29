<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batyr_ana_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title')->nullable();
            $table->string('slug')->unique();
            $table->string('category')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('body');
            $table->string('image')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->string('status')->default('pending');
            $table->unsignedInteger('comments_count')->default(0);
            $table->timestamps();
        });

        Schema::create('batyr_ana_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batyr_ana_post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->boolean('is_anonymous')->default(false);
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('anonymous_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('category');
            $table->string('question');
            $table->text('answer')->nullable();
            $table->string('expert_name')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->timestamp('starts_at')->nullable();
            $table->string('location');
            $table->string('facilitator');
            $table->unsignedInteger('capacity')->default(20);
            $table->string('status')->default('published');
            $table->timestamps();
        });

        Schema::create('tour_destinations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category');
            $table->text('excerpt');
            $table->longText('description');
            $table->string('history')->nullable();
            $table->string('image')->nullable();
            $table->string('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('visit_time')->nullable();
            $table->string('price')->nullable();
            $table->boolean('is_accessible')->default(false);
            $table->decimal('rating', 3, 2)->default(0);
            $table->json('nearby_services')->nullable();
            $table->string('status')->default('approved');
            $table->timestamps();
        });

        Schema::create('tour_routes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('duration');
            $table->string('distance');
            $table->string('estimated_cost')->nullable();
            $table->string('transport')->nullable();
            $table->string('difficulty')->default('easy');
            $table->boolean('is_inclusive')->default(false);
            $table->json('recommendations')->nullable();
            $table->string('status')->default('published');
            $table->timestamps();
        });

        Schema::create('tour_route_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_route_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tour_destination_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('type');
            $table->text('description');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('partner_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('price')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->nullableMorphs('reviewable');
            $table->unsignedTinyInteger('rating');
            $table->text('body');
            $table->string('status')->default('approved');
            $table->timestamps();
        });

        Schema::create('volunteer_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('direction');
            $table->text('excerpt');
            $table->longText('description');
            $table->string('image')->nullable();
            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable();
            $table->string('location');
            $table->unsignedInteger('capacity')->default(30);
            $table->unsignedInteger('registered_count')->default(0);
            $table->unsignedInteger('hours')->default(2);
            $table->json('requirements')->nullable();
            $table->string('status')->default('registration_open');
            $table->timestamps();
        });

        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('volunteer_event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('registered');
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
            $table->unique(['volunteer_event_id', 'user_id']);
        });

        Schema::create('volunteer_hours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('volunteer_event_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('hours');
            $table->string('source')->default('event');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('volunteer_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('volunteer_event_id')->nullable()->constrained()->nullOnDelete();
            $table->string('certificate_number')->unique();
            $table->unsignedInteger('hours');
            $table->string('organizer');
            $table->string('qr_payload');
            $table->timestamp('issued_at');
            $table->timestamps();
        });

        Schema::create('eco_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('image')->nullable();
            $table->string('pollution_type');
            $table->string('severity')->default('medium');
            $table->string('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('eco_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eco_location_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('organizer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->timestamp('starts_at');
            $table->string('location');
            $table->unsignedInteger('capacity')->default(40);
            $table->unsignedInteger('participants_count')->default(0);
            $table->json('tools_needed')->nullable();
            $table->text('safety_rules')->nullable();
            $table->string('before_image')->nullable();
            $table->string('after_image')->nullable();
            $table->string('status')->default('registration_open');
            $table->timestamps();
        });

        Schema::create('eco_event_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eco_event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('registered');
            $table->timestamps();
            $table->unique(['eco_event_id', 'user_id']);
        });

        Schema::create('eco_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eco_event_id')->constrained()->cascadeOnDelete();
            $table->text('summary');
            $table->decimal('waste_collected_kg', 8, 2)->default(0);
            $table->unsignedInteger('participants_count')->default(0);
            $table->json('before_photos')->nullable();
            $table->json('after_photos')->nullable();
            $table->string('status')->default('approved');
            $table->timestamps();
        });

        Schema::create('moderation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('moderator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->nullableMorphs('moderatable');
            $table->string('action');
            $table->text('comment')->nullable();
            $table->timestamps();
        });

        if (! Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('type');
                $table->morphs('notifiable');
                $table->text('data');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('moderation_logs');
        Schema::dropIfExists('eco_reports');
        Schema::dropIfExists('eco_event_participants');
        Schema::dropIfExists('eco_events');
        Schema::dropIfExists('eco_locations');
        Schema::dropIfExists('volunteer_certificates');
        Schema::dropIfExists('volunteer_hours');
        Schema::dropIfExists('event_registrations');
        Schema::dropIfExists('volunteer_events');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('partner_services');
        Schema::dropIfExists('partners');
        Schema::dropIfExists('tour_route_points');
        Schema::dropIfExists('tour_routes');
        Schema::dropIfExists('tour_destinations');
        Schema::dropIfExists('trainings');
        Schema::dropIfExists('anonymous_questions');
        Schema::dropIfExists('batyr_ana_comments');
        Schema::dropIfExists('batyr_ana_posts');
    }
};
