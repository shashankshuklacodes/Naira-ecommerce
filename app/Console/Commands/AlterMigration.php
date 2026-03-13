<?php

namespace App\Console\Commands;

use App;
use Illuminate\Console\Command;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterMigration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'alter:migrate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('address_line1')->after('password');
            $table->string('address_line2')->after('address_line1');
            $table->string('city')->after('address_line2');
            $table->string('state')->after('city');
            $table->string('pincode')->after('state');
        });

        // App\Models\CartItem

        Schema::table('cart_items', function (Blueprint $table) {
            $table->string('address_line1')->after('quantity');
            $table->string('address_line2')->after('address_line1');
            $table->string('city')->after('address_line2');
            $table->string('state')->after('city');
            $table->string('pincode')->after('state');
            $table->dropColumn('status');
            $table->enum('status', ['cart', 'order_pending', 'order_shipped', 'order_delivered'])->default('cart')->after('thumbnail');
            $table->string('order_id')->nullable()->after('product_id');
        });

        $this->info('migration run successful');
    }
}
