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
        Schema::create('menu', function (Blueprint $table) {
            $table->id();
            $table->string("name",1000);
            $table->string("link",1000);
            $table->enum("type",['custom','category','brand','topic','page'])->default('custom');
            $table->enum("position",['mainmenu','footermenu'])->default('mainmenu');
            $table->unsignedBigInteger("table_id")->nullable();
            $table->unsignedBigInteger("sort_order")->default(0);
            $table->unsignedBigInteger("parent_id")->default(0);
            $table->unsignedBigInteger("created_by");
            $table->unsignedBigInteger("updated_by")->nullable();
            $table->softDeletes("deleted_at");
            $table->unsignedBigInteger("status");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};
