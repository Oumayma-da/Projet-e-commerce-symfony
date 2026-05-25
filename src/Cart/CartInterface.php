<?php

namespace App\Cart;

use App\Dto\Cart;
use App\Entity\Product;

interface CartInterface
{
    public function getCart(): Cart;

    public function addProduct(Product $product): void;
}
