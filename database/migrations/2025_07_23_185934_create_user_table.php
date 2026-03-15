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
        Schema::create('user', function (Blueprint $table) {
            $table->id();
            $table->string("username",255);
            $table->string("password",255);
            $table->string("fullname",15);
            $table->string("gende",1000); 
            $table->string("thumbnail",1000);
            $table->string("email",1000);     
            $table->string("phone",1000);   
            $table->string("address",1000);               
            $table->enum("roles",['admin','customer'])->default('customer');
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
        Schema::dropIfExists('user');
    }
};
