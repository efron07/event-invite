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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('guest_id')->constrained()->onDelete('cascade');
            $table->foreignId('checked_by')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('status', ['checked_in', 'checked_out', 'no_show', 'late'])->default('checked_in');
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('checked_out_at')->nullable();
            $table->string('check_in_method')->default('qr_code'); // qr_code, manual, etc.
            $table->string('device_info')->nullable(); // Device used for check-in
            $table->string('location_info')->nullable(); // Location where check-in happened
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable(); // Additional attendance data
            $table->timestamps();
            
            $table->unique(['event_id', 'guest_id']); // One attendance record per guest per event
            $table->index(['event_id', 'status']);
            $table->index(['checked_in_at']);
            $table->index(['checked_by']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
