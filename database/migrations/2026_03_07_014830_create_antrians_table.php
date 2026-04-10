<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

public function up(): void
{
Schema::create('antrians', function (Blueprint $table) {

$table->id();

$table->unsignedBigInteger('id_warga');

$table->string('no_antrian');
$table->string('status')->default('menunggu');
$table->date('tanggal');

$table->timestamps();

$table->foreign('id_warga')->references('id')->on('wargas')->onDelete('cascade');

});
}

public function down(): void
{
Schema::dropIfExists('antrians');
}

};