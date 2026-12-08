<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('branch_lockout_trails', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_lockout_id');
            $table->unsignedInteger('lockedout_count')->default(0);
            $table->decimal('penalty_charged', 10, 2)->default(0);
            $table->text('reason')->nullable();
            $table->string('status', 20)->default('unpaid');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('branch_lockout_id')
                ->references('id')
                ->on('branch_lockouts')
                ->onDelete('cascade');

            $table->index(['branch_lockout_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('branch_lockout_trails');
    }
};
