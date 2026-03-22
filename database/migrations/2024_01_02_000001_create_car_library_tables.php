<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_brands', function (Blueprint $table) {
            $table->id();
            $table->string('key', 50)->unique()->comment('英文标识，如 toyota');
            $table->string('name', 50)->comment('中文名，如 丰田');
            $table->string('region', 20)->default('')->comment('地区，如 日系、德系');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('car_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_brand_id')->constrained('car_brands')->cascadeOnDelete();
            $table->string('key', 50)->comment('英文标识，如 camry');
            $table->string('name', 80)->comment('中文名，如 凯美瑞');
            $table->string('image', 255)->nullable()->comment('图片路径，相对uploads');
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['car_brand_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_models');
        Schema::dropIfExists('car_brands');
    }
};
