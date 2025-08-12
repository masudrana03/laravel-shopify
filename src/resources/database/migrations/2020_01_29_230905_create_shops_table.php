<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Osiset\ShopifyApp\Util;

class CreateShopsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create(Util::getShopsTable(), function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('store_id')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('access_token')->nullable();
            $table->string('api_key')->nullable();
            $table->string('api_secret_key')->nullable();
            $table->string('myshopify_domain')->unique()->nullable();
            $table->string('phone')->nullable();
            $table->string('address1')->nullable();
            $table->string('address2')->nullable();
            $table->string('zip')->nullable();
            $table->text('fulfillment_service_response')->nullable();
            $table->tinyInteger('fulfillment_service')->nullable();
            $table->tinyInteger('fulfillment_orders_opt_in')->nullable();
            $table->string('currency')->nullable();
            $table->double('webhook_status')->default(0);
            $table->text('response')->nullable();

            $table->boolean('shopify_grandfathered')->default(false);
            $table->string('shopify_namespace')->nullable(true)->default(null);
            $table->boolean('shopify_freemium')->default(false);
            $table->integer('plan_id')->unsigned()->nullable();

            if (! Schema::hasColumn(Util::getShopsTable(), 'deleted_at')) {
                $table->softDeletes();
            }

            $table->timestamps();

            $table->foreign('plan_id')->references('id')->on(Util::getShopifyConfig('table_names.plans', 'plans'));
        });

        Schema::table(Util::getShopifyConfig('shop_auth_provider'), function (Blueprint $table) {
            $table->unsignedBigInteger('shopify_store_id')->nullable();
            $table->string('myshopify_domain')->nullable();
            $table->unique(['email', 'myshopify_domain']);
            $table->foreign('shopify_store_id')->references('id')->on(Util::getShopifyConfig('shop_auth_provider'));
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        // Drop foreign key and column from shop_auth_provider table (e.g., users)
        Schema::table(Util::getShopifyConfig('shop_auth_provider'), function (Blueprint $table) {
            $table->dropForeign([
                'shopify_store_id', // foreign key name is based on column name by default
            ]);
            $table->dropColumn('shopify_store_id');
        });

        // Drop foreign key on plan_id and columns from shops table
        Schema::table(Util::getShopsTable(), function (Blueprint $table) {
            $table->dropForeign([Util::getShopsTable() . '_plan_id_foreign']);
        });

        // Drop the shops table itself
        Schema::dropIfExists(Util::getShopsTable());
    }
}
