<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('branch_lockouts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('office_id');
            $table->string('month', 7);
            $table->unsignedInteger('lockout_count')->default(0);
            $table->decimal('penalty_amount', 10, 2)->default(0);
            $table->timestamp('locked_at')->nullable();
            $table->timestamp('unlocked_at')->nullable();
            $table->unsignedBigInteger('unlocked_by')->nullable();
            $table->timestamps();

            $table->unique(['office_id', 'month'], 'unique_office_month');
            $table->index(['office_id', 'locked_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('branch_lockouts');
    }
};