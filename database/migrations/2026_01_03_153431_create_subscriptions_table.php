<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

//            $table->foreignId('plan_id')
//                ->constrained('subscription_plans')
//                ->cascadeOnDelete();

            $table->tinyInteger('status')->default(1)->comment('0=inactive, 1=active, 2=expired, 3=cancelled, 4=suspended');


            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->date('trial_end_date')->nullable();

            $table->decimal('price', 10, 2);
            $table->enum('billing_cycle', ['monthly', 'yearly', 'lifetime']);

            $table->tinyInteger('payment_status')->default(0);
            /*
              0 = pending
              1 = paid
              2 = failed
            */

            $table->string('payment_method')->nullable();
            $table->string('transaction_id')->nullable();

            $table->boolean('auto_renew')->default(false);

            $table->timestamp('last_payment_at')->nullable();
            $table->timestamp('next_billing_at')->nullable();

            $table->timestamps();

        });
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
