<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('branch_lockouts')) {
            return;
        }

        $indexes = Schema::getConnection()
            ->getDoctrineConnection()
            ->createSchemaManager()
            ->listTableIndexes('branch_lockouts');

        if (isset($indexes['unique_office_month'])) {
            Schema::table('branch_lockouts', function (Blueprint $table) {
                $table->dropUnique('unique_office_month');
            });
        }
    }

    public function down()
    {
        if (!Schema::hasTable('branch_lockouts')) {
            return;
        }

        $indexes = Schema::getConnection()
            ->getDoctrineConnection()
            ->createSchemaManager()
            ->listTableIndexes('branch_lockouts');

        if (!isset($indexes['unique_office_month'])) {
            Schema::table('branch_lockouts', function (Blueprint $table) {
                $table->unique(['office_id', 'month'], 'unique_office_month');
            });
        }
    }
};
