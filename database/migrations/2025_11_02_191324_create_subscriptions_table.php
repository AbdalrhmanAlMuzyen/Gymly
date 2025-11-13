<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId("member_id")->constrained("members")->onDelete("cascade");
            $table->enum("subscription_type",["yearly","monthly"]);//سنوي ولا شهري
            $table->integer("duration_count");//كم سنة او كم شهر
            $table->integer("days_per_week");//كم يوم بالاسبوع
            $table->date("start");
            $table->date("end");
            $table->decimal("price",10,5);
            $table->integer("remaining_days");//عدد الايام البقيانة
            $table->integer("total_allowed_days");//عدد الايام الاجمالية يلي بقدر يروح فيها   
            $table->enum("status",['active', 'expired'])->default("active");
            $table->timestamps();
        });
    }
};
