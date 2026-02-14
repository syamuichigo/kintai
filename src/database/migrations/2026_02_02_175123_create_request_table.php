<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    
    public function up()
{
    Schema::create('attendance_requests', function (Blueprint $table) {
        $table->id();
        $table->foreignId('attendance_id')->constrained()->onDelete('cascade');
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        // 修正後の希望時間
        $table->time('requested_start_time');
        $table->time('requested_end_time');
        $table->integer('requested_rest_minutes');
        
        $table->text('reason'); // 修正理由
        
        /**
         * status: 0(待機中), 1(承認), 2(却下)
         */
        $table->tinyInteger('approval_status')->default(0);
        $table->foreignId('approved_by')->nullable()->constrained('users'); // 誰が承認したか
        
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('request');
    }
}
