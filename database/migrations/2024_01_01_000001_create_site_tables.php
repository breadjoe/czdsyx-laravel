<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->default(0)->index();
            $table->string('name', 100);
            $table->string('slug', 100)->nullable()->index();
            // 类型: news=新闻资讯, case=改装案例, product=产品中心, page=单页
            $table->string('type', 30)->default('news');
            $table->string('image', 255)->nullable();
            $table->tinyInteger('is_nav')->default(1)->comment('是否显示在导航');
            $table->integer('sort_order')->default(0);
            $table->string('seo_title', 255)->nullable();
            $table->string('seo_keywords', 255)->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->default(0)->index();
            $table->string('title', 255);
            $table->string('image', 255)->nullable();
            $table->text('summary')->nullable();
            $table->longText('content');
            $table->string('seo_title', 255)->nullable();
            $table->string('seo_keywords', 255)->nullable();
            $table->text('seo_description')->nullable();
            $table->tinyInteger('is_published')->default(1);
            $table->integer('sort_order')->default(0);
            $table->unsignedInteger('view_count')->default(0);
            $table->string('source', 100)->nullable();
            $table->string('external_url', 500)->nullable();
            $table->json('thumbnail_params')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('site_configs', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->string('label', 100)->nullable();
            $table->text('value')->nullable();
            $table->string('type', 30)->default('input')->comment('input|file|textarea');
            $table->tinyInteger('is_hidden')->default(0);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('friend_links', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('url', 500);
            $table->string('logo', 255)->nullable();
            $table->integer('sort_order')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('car_brand', 100)->nullable();
            $table->text('content');
            $table->string('ip', 45)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100)->nullable();
            $table->string('image', 255);
            $table->string('link', 500)->nullable();
            $table->string('position', 30)->default('home')->comment('home|inner');
            $table->integer('sort_order')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('friend_links');
        Schema::dropIfExists('site_configs');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('categories');
    }
};
