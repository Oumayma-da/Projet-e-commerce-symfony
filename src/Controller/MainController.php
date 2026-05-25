<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Entity\Category;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('main/index.html.twig');
    }

    #[Route('/product/{id}', name: 'app_product_details')]
    public function productDetails(
        int $id,
        ProductRepository $productRepository
    ): Response {

        $product = $productRepository->find($id);

        if (!$product) {
            throw $this->createNotFoundException('Produit introuvable');
        }

        return $this->render('main/product_details.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/categories', name: 'app_categories')]
    public function browseCategories(
        CategoryRepository $categoryRepository
    ): Response {

        return $this->render('main/browse_categories.html.twig', [
            'categories' => $categoryRepository->findAll(),
        ]);
    }

    #[Route('/cart', name: 'app_cart')]
    public function cart(CartHandler $cartHandler): Response
    {
        return $this->render('main/cart.html.twig', [
            'cart' => $cartHandler->getCart(),
        ]);
    }

    #[Route('/category/{id}/products', name: 'app_products_by_category')]
    public function productsByCategory(Category $category): Response
    {
        return $this->render('main/products_by_category.html.twig', [
            'category' => $category,
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add')]
    public function addToCart(
        int $id,
        ProductRepository $productRepository,
        CartHandler $cartHandler
    ): RedirectResponse {

        $product = $productRepository->find($id);

        if (!$product) {
            throw $this->createNotFoundException('Produit introuvable');
        }

        $cartHandler->addProduct($product);

        return $this->redirectToRoute('app_cart');
    }
}