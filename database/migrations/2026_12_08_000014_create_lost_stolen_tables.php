<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('incident_reports', function (Blueprint $t) {
            $t->id();
            $t->string('report_number')->unique()->index(); // LST-2026-000154
            $t->foreignId('origin_certificate_id')->constrained('origin_certificates')->cascadeOnDelete();
            $t->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $t->enum('incident_type', ['lost', 'stolen'])->index();
            $t->enum('status', [
                'draft', 'initial_registered', 'pending_review', 'needs_documents',
                'internal_approved', 'rejected', 'reported_to_authorities', 'in_progress',
                'found', 'delivered_to_verified_owner', 'closed'
            ])->default('draft')->index();
            $t->date('incident_date')->nullable();
            $t->time('incident_time')->nullable();
            $t->string('province')->nullable();
            $t->string('city')->nullable();
            $t->string('area')->nullable();
            $t->text('exact_address')->nullable();
            $t->text('geolocation')->nullable(); // lat,lng JSON
            $t->text('incident_description')->nullable();
            $t->text('circumstances')->nullable();
            $t->text('last_seen_location')->nullable();
            $t->decimal('approximate_value',15,2)->nullable();
            $t->string('reporter_name')->nullable();
            $t->string('reporter_phone')->nullable();
            $t->string('judicial_ref')->nullable();
            $t->string('police_station')->nullable();
            $t->string('police_report_number')->nullable();
            $t->text('additional_notes')->nullable();
            $t->boolean('is_draft')->default(true);
            $t->boolean('is_duplicate_check_passed')->default(false);
            $t->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('reviewed_at')->nullable();
            $t->text('review_reason')->nullable();
            $t->timestamps();
            $t->index(['origin_certificate_id','status']);
            $t->index(['reporter_id','status']);
            $t->index(['incident_type','status']);
            $t->index('created_at');
        });
        Schema::create('incident_report_attachments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('incident_report_id')->constrained('incident_reports')->cascadeOnDelete();
            $t->string('original_filename');
            $t->string('stored_filename')->unique();
            $t->string('mime_type');
            $t->string('file_path')->index(); // secure path outside public
            $t->unsignedInteger('file_size')->default(0); // bytes
            $t->string('sha256_hash')->unique()->index();
            $t->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $t->timestamp('uploaded_at')->useCurrent();
            $t->enum('attachment_type', [
                'police_report','complaint','judicial_report','product_photos',
                'incident_scene_photos','invoice','certificate_photo','other'
            ])->default('other')->index();
            $t->string('verification_status')->default('pending'); // pending, verified, rejected
            $t->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('verified_at')->nullable();
            $t->boolean('is_permanent_deletion_blocked')->default(true);
            $t->timestamps();
            $t->index(['incident_report_id','attachment_type']);
        });
        Schema::create('incident_report_status_histories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('incident_report_id')->constrained('incident_reports')->cascadeOnDelete();
            $t->string('from_status')->nullable();
            $t->string('to_status')->index();
            $t->foreignId('changed_by')->constrained('users')->cascadeOnDelete();
            $t->text('reason')->nullable();
            $t->string('ip_address')->nullable();
            $t->string('user_agent')->nullable();
            $t->timestamps();
            $t->index(['incident_report_id','to_status']);
            $t->index('created_at');
        });
        Schema::create('incident_report_reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('incident_report_id')->constrained('incident_reports')->cascadeOnDelete();
            $t->foreignId('reviewer_id')->constrained('users')->cascadeOnDelete();
            $t->enum('review_type', ['initial','document','internal','final'])->index();
            $t->enum('result', ['pending','approved','rejected','needs_documents'])->default('pending')->index();
            $t->text('comments')->nullable();
            $t->timestamps();
            $t->index(['incident_report_id','review_type','result']);
        });
        Schema::create('incident_report_locations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('incident_report_id')->constrained('incident_reports')->cascadeOnDelete();
            $t->string('province')->nullable();
            $t->string('city')->nullable();
            $t->string('area')->nullable();
            $t->text('address')->nullable();
            $t->text('geolocation')->nullable();
            $t->string('location_type')->default('incident'); // incident, found, delivery
            $t->timestamp('recorded_at')->useCurrent();
            $t->timestamps();
            $t->index(['incident_report_id','location_type']);
        });
        Schema::create('incident_report_access_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('incident_report_id')->constrained('incident_reports')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('action')->index(); // view, download, edit, review, approve
            $t->string('ip_address')->nullable();
            $t->string('user_agent')->nullable();
            $t->text('details')->nullable();
            $t->timestamps();
            $t->index(['incident_report_id','user_id','action']);
            $t->index('created_at');
        });
        Schema::create('incident_report_notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('incident_report_id')->constrained('incident_reports')->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('type')->index(); // new_report, approved, rejected, needs_docs, status_change, found, delivered
            $t->string('title');
            $t->text('message');
            $t->string('channel')->default('panel'); // panel, sms, email
            $t->boolean('is_read')->default(false);
            $t->timestamps();
            $t->index(['user_id','is_read']);
            $t->index(['incident_report_id','type']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('incident_report_notifications');
        Schema::dropIfExists('incident_report_access_logs');
        Schema::dropIfExists('incident_report_locations');
        Schema::dropIfExists('incident_report_reviews');
        Schema::dropIfExists('incident_report_status_histories');
        Schema::dropIfExists('incident_report_attachments');
        Schema::dropIfExists('incident_reports');
    }
};
