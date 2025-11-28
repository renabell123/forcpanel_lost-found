<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddItemNumberToItemsTable extends Migration
{
    public function up()
    {
        Schema::table('found_items', function (Blueprint $table) {
            if (!Schema::hasColumn('found_items', 'item_number')) {
                $table->string('item_number')->nullable()->unique()->after('id');
            }
        });

        Schema::table('lost_items', function (Blueprint $table) {
            if (!Schema::hasColumn('lost_items', 'item_number')) {
                $table->string('item_number')->nullable()->unique()->after('id');
            }
        });
    }

    public function down()
    {
        Schema::table('found_items', function (Blueprint $table) {
            if (Schema::hasColumn('found_items', 'item_number')) {
                $table->dropUnique(['item_number']);
                $table->dropColumn('item_number');
            }
        });

        Schema::table('lost_items', function (Blueprint $table) {
            if (Schema::hasColumn('lost_items', 'item_number')) {
                $table->dropUnique(['item_number']);
                $table->dropColumn('item_number');
            }
        });
    }
}
