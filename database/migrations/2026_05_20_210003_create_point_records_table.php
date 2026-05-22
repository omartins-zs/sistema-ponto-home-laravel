<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('point_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->string('employee_code', 20);
            $table->string('employee_name');
            $table->dateTime('recorded_at');
            $table->unsignedTinyInteger('status');
            $table->timestamps();

            $table->index(['user_id', 'recorded_at']);
            $table->index(['department_id', 'recorded_at']);
            $table->index(['status', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_records');
    }
};
