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
    Schema::create('vulnerabilities', function (Blueprint $table) {
        $table->id();
        $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
        $table->string('vulnerability_name');
        $table->text('description');
        $table->string('severity');
        $table->string('status')->default('Open');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vulnerabilities');
    }
};
