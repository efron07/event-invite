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
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('guest_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('template_id')->nullable(); // Will add foreign key later
            $table->enum('platform', ['whatsapp', 'email', 'sms']);
            $table->enum('status', ['pending', 'sent', 'delivered', 'failed', 'opened'])->default('pending');
            $table->text('content'); // The actual invitation content
            $table->string('subject')->nullable(); // For email invitations
            $table->string('message_id')->nullable(); // External message ID for tracking
            $table->string('delivery_receipt')->nullable(); // Delivery confirmation
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->text('error_message')->nullable(); // If sending failed
            $table->integer('retry_count')->default(0);
            $table->timestamp('last_retry_at')->nullable();
            $table->json('metadata')->nullable(); // Additional data like tracking info
            $table->timestamps();
            
            $table->index(['event_id', 'status']);
            $table->index(['guest_id', 'status']);
            $table->index(['platform', 'status']);
            $table->index(['sent_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
