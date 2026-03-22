<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45);
            $table->string('path', 500);
            $table->string('method', 10)->default('GET');
            $table->string('user_agent', 1000)->nullable();
            $table->string('referer', 1000)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('region', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('isp', 200)->nullable();
            $table->string('device', 50)->nullable();
            $table->string('browser', 100)->nullable();
            $table->string('os', 100)->nullable();
            $table->timestamp('visited_at')->useCurrent();
            $table->index('ip');
            $table->index('visited_at');
            $table->index('path');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_logs');
    }
};
