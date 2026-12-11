<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('handover_records', function (Blueprint $table) {
            $table->id();
            $table->string('handover_code')->unique();
            $table->foreignId('laporan_id')->nullable()->constrained('laporan')->nullOnDelete();
            $table->unsignedBigInteger('item_id')->nullable()->index();
            $table->unsignedBigInteger('claim_id')->nullable()->index();
            $table->string('item_name');
            $table->string('recipient_name');
            $table->string('recipient_identity');
            $table->string('recipient_phone', 30)->nullable();
            $table->string('handover_location');
            $table->dateTime('handover_date');
            $table->foreignId('handed_over_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('proof_photo_path')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['completed', 'cancelled'])->default('completed');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('handover_records');
    }
};