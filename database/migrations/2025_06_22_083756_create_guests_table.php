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
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->enum('invite_type', ['single', 'double'])->default('single');
            $table->enum('platform', ['whatsapp', 'email', 'sms'])->default('email');
            $table->string('card_number')->unique(); // Auto-generated unique card number
            $table->text('qr_code')->nullable(); // QR code data
            $table->enum('invitation_status', ['pending', 'sent', 'delivered', 'failed'])->default('pending');
            $table->enum('rsvp_status', ['pending', 'confirmed', 'declined', 'maybe'])->default('pending');
            $table->enum('attendance_status', ['not_attended', 'attended', 'late'])->default('not_attended');
            $table->timestamp('invitation_sent_at')->nullable();
            $table->timestamp('rsvp_responded_at')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->text('notes')->nullable();
            $table->json('additional_info')->nullable(); // For any additional guest information
            $table->timestamps();
            
            $table->index(['event_id', 'invitation_status']);
            $table->index(['event_id', 'rsvp_status']);
            $table->index(['event_id', 'attendance_status']);
            $table->index(['card_number']);
            $table->index(['email']);
            $table->index(['phone']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};
