<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAttendanceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
    Schema::create('attendances', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->date('date');
        $table->time('start_time')->nullable();
        $table->time('end_time')->nullable();
        $table->integer('rest_minutes')->default(0);
        $table->text('detail')->nullable();

        /**
         * 0: 通常（編集可）
         * 1: 修正申請中（編集不可・承認待ち）
         * 2: 承認済み（必要なら編集不可にする）
         */
        $table->tinyInteger('status')->default(0); 

        $table->timestamps();
        
        // 同じユーザーが同じ日に2件登録できないように制約
        $table->unique(['user_id', 'date']);
    });
}

    

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('attendance');
    }
}
