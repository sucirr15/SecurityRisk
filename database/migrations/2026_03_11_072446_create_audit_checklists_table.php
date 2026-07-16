<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vulnerability_id')->constrained()->onDelete('cascade');
            $table->string('control_name');
            $table->text('check_item');
            $table->enum('status', ['Compliant', 'Non-Compliant'])->default('Non-Compliant');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_checklists');
    }
};