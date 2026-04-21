<?php

namespace App\Models;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schemas\Blueprint;
use Illuminate\Support\Fascades\Schema;

return new class extends Migration {
    
    Public function up() : void 
    {
        Schema::create('categories', function (Blueprint $table){
            $table->id();
            $table->string('name');
            $table->date('created_at');
            $table->date('update_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExist('categories');
    }
};
