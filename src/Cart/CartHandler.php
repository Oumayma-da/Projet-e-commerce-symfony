<?php

namespace App\Cart;

use App\Entity\Product;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class CartHandler
{
    public function __construct(
        #[Autowire(service: SessionCart::class)]
        private CartInterface $cart
    ) {
    }

    public function addProduct(Product $product): void
    {
        $this->cart->addProduct($product);
    }

    public function getCart()
    {
        return $this->cart->getCart();
    }
}
