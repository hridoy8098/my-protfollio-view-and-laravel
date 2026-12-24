<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->json('meta')->nullable();
            $table->json('hero')->nullable();
            $table->json('footer')->nullable();
            $table->json('section_subtitles')->nullable();
            $table->json('resume_labels')->nullable();
            $table->json('service_details')->nullable();
            $table->json('contact')->nullable();
            $table->timestamps();
        });

        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('accent', 20)->default('#149ddd');
            $table->string('accent_dark', 20)->default('#0f7fae');
            $table->string('accent_soft', 20)->default('#d7eefb');
            $table->string('navy', 20)->default('#040b14');
            $table->string('navy_light', 20)->default('#151f2b');
            $table->string('heading', 20)->default('#050d18');
            $table->string('body', 20)->default('#272829');
            $table->string('light', 20)->default('#f4fafd');
            $table->string('navm', 20)->default('#a8a9b4');
            $table->string('danger', 20)->default('#df1529');
            $table->string('success', 20)->default('#059652');
            $table->unsignedTinyInteger('hero_overlay_opacity')->default(30);
            $table->string('font_heading', 40)->default('raleway');
            $table->string('font_body', 40)->default('roboto');
            $table->string('font_nav', 40)->default('poppins');
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 190);
            $table->string('subject', 200);
            $table->text('message');
            $table->boolean('is_read')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('themes');
        Schema::dropIfExists('site_settings');
    }
};
