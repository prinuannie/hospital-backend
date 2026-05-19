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
    Schema::create('reports', function ($table) {

        $table->id();

        $table->unsignedBigInteger('patient_id');

        $table->string('report_name');

        $table->string('report_type')->nullable();

        $table->string('file');

        $table->text('notes')->nullable();

        $table->timestamps();

    });
}
};
