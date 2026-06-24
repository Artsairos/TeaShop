<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('promocodes', function (Blueprint $table) {
            $table->integer('max_uses')->default(999999)->change();
            $table->integer('used_count')->default(0)->change();
        });
    }

    public function down()
    {
        Schema::table('promocodes', function (Blueprint $table) {
            $table->integer('max_uses')->default(1)->change();
            $table->integer('used_count')->default(0)->change();
        });
    }
};