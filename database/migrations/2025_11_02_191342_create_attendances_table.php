<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId("member_id")->constrained("members")->onDelete("cascade");
            $table->foreignId("subscription_id")->constrained("subscriptions")->onDelete("cascade");
            $table->date("date");
            $table->timestamps();
        });
    }
};
