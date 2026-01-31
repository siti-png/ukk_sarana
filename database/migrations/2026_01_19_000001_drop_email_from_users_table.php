<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'email')) {
            Schema::table('users', function (Blueprint $table) {
                // try to drop unique index if it exists
                try {
                    $table->dropUnique('users_email_unique');
                } catch (\Throwable $e) {
                    // ignore if index doesn't exist
                }

                // drop email and email_verified_at if present
                $cols = [];
                if (Schema::hasColumn('users', 'email')) $cols[] = 'email';
                if (Schema::hasColumn('users', 'email_verified_at')) $cols[] = 'email_verified_at';
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'email')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('email')->nullable()->unique()->after('name');
                $table->timestamp('email_verified_at')->nullable()->after('email');
            });
        }
    }
};
