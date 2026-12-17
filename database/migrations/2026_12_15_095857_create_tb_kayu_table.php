<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kayu', function (Blueprint $table) {
            $table->increments('id_kayu');
            $table->string('jeniskayu', 100);
            $table->decimal('medilin', 10, 2);
            $table->decimal('panjang', 10, 3);
            $table->decimal('volume', 12, 6)->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kayu');
    }
};
