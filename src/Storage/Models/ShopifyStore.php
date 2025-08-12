<?php

namespace Osiset\ShopifyApp\Storage\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Osiset\ShopifyApp\Util;


class ShopifyStore extends Model
{
    use SoftDeletes;

    protected $cast = [
        'response' => 'json',
    ];
    protected $guarded = [];

    public function hasRegisteredForFulfillmentService(): bool
    {
        return $this->fulfillment_service === 1 || $this->fulfillment_service === true;
    }

    public function getUser():HasOne
    {
        return $this->hasOne(Util::getShopifyConfig('user_model'), 'shopify_store_id', 'store_id');
    }
}
