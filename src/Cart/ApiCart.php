<?php

namespace App\Cart;

use App\Dto\Cart;
use App\Entity\Product;

class ApiCart implements CartInterface
{
    public function getCart(): Cart
    {
        return new Cart();
    }

    public function addProduct(Product $product): void
    {
    }
}
