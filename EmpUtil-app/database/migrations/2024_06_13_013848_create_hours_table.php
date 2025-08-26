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
        Schema::create('hours', function (Blueprint $table) {
            $table->id();
            $table->string('emp_id');
            $table->decimal('hours', 7, 5);
            $table->decimal('HourlyCost', 7, 5);
            $table->decimal('HourlyRate', 7, 5);
            $table->string('TaskID');
            $table->string('JobID');
            $table->string('Division');
            $table->date('PeriodStart');
            $table->date('PeriodEnd');
            $table->decimal('TotalHoursBilled', 7, 5);
            $table->string('TimesheetBatchID');
            $table->string('TimesheetID');
            $table->decimal('TotalHours', 7, 5);
            $table->string('PayType');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hours');
    }
};
