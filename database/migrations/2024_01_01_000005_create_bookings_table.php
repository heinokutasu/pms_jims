<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->onDelete('restrict');
            $table->foreignId('guest_id')->constrained()->onDelete('restrict');
            $table->foreignId('user_id')->constrained()->onDelete('restrict'); // admin who created
            $table->date('check_in');
            $table->date('check_out');
            $table->enum('duration_type', ['daily', 'weekly', 'monthly'])->default('monthly');
            $table->integer('duration_value')->default(1); // e.g. 1 month, 2 weeks
            $table->decimal('total_price', 12, 2);
            $table->enum('discount_type', ['none', 'percentage', 'fixed'])->default('none')->after('total_price');
            $table->decimal('discount_value', 12, 2)->default(0)->after('discount_type');  // % or Rp
            $table->decimal('discount_amount', 12, 2)->default(0)->after('discount_value'); // actual Rp deducted
            $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');
            $table->text('notes')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->decimal('refund_amount', 12, 2)->default(0);
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
