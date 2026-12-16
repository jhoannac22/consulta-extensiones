<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('external_id')->unique();
            $table->string('full_name');
            $table->string('position')->nullable();
            $table->foreignId('organizational_unit_id')->nullable()->constrained()->nullOnDelete();
            $table->string('extension_api')->nullable();
            $table->string('extension_override')->nullable();
            $table->string('direction_name')->nullable();
            $table->string('dependency_name')->nullable();
            $table->string('dependency_type')->nullable();
            $table->boolean('active')->default(true)->index();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
