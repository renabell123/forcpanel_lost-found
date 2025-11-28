<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSubscriptionFieldsToOrganizationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->enum('subscription_status', ['trial', 'active', 'expired', 'past_due'])
                ->default('trial')
                ->after('office_hours');
            $table->enum('subscription_type', ['monthly', 'yearly'])->nullable()->after('subscription_status');
            $table->timestamp('trial_ends_at')->nullable()->after('subscription_type');
            $table->string('gcash_reference')->nullable()->after('trial_ends_at');
            $table->string('gcash_receipt_path')->nullable()->after('gcash_reference');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn([
                'subscription_status',
                'subscription_type',
                'trial_ends_at',
                'gcash_reference',
                'gcash_receipt_path',
            ]);
        });
    }
}
