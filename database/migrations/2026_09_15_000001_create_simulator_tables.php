<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simulator_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('mode', ['echo', 'custom'])->default('echo');
            $table->string('response_code', 2)->default('00');
            $table->string('response_mti', 4)->default('0210');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('simulator_profile_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('simulator_profiles')->cascadeOnDelete();
            $table->unsignedSmallInteger('bit');          // 2..128
            $table->text('value')->nullable();
            $table->boolean('enabled')->default(false);
            $table->timestamps();

            $table->unique(['profile_id', 'bit']);
        });

        Schema::create('simulator_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->nullable()->constrained('simulator_profiles')->nullOnDelete();
            $table->string('client_addr', 64);
            $table->string('mti', 4)->nullable();
            $table->text('request_raw');
            $table->json('request_parsed')->nullable();
            $table->text('response_raw')->nullable();
            $table->json('response_parsed')->nullable();
            $table->string('status', 20)->default('ok');   // ok | error
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simulator_logs');
        Schema::dropIfExists('simulator_profile_fields');
        Schema::dropIfExists('simulator_profiles');
    }
};