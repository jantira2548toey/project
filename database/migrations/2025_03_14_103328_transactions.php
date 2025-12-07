<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('title');          // หัวข้อรายการ
            $table->enum('type', ['income', 'expense']); // ประเภท (รายรับ/รายจ่าย)
            $table->decimal('amount', 10, 2); // จำนวนเงิน
            $table->date('transaction_date'); // วันที่ทำรายการ
            $table->text('note')->nullable(); // หมายเหตุ (ไม่จำเป็นต้องใส่)
            $table->timestamps();             // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

