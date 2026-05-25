<?php

namespace App\Cart;

use App\Dto\Cart;
use App\Dto\CartItem;
use App\Entity\Product;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    public function __construct(
        private RequestStack $requestStack
    ) {
    }

    public function getCart(): Cart
    {
        $session = $this->requestStack->getSession();

        $cart = new Cart();

        $items = $session->get('cart', []);

        foreach ($items as $item) {
            $cart->items[] = new CartItem(
                $item['product'],
                $item['quantity']
            );
        }

        return $cart;
    }

    public function addProduct(Product $product): void
    {
        $session = $this->requestStack->getSession();

        $items = $session->get('cart', []);

        $items[] = [
            'product' => $product,
            'quantity' => 1
        ];

        $session->set('cart', $items);
    }
}
