<?php

namespace App\Controller;

use App\Entity\Product;
use App\Form\ProductType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    #[Route('/product', name: 'app_product')]
    public function index(Request $request): Response
    {
        // 1. Crée le produit avec les données du TP
        $product = new Product();
        $product->setName('Premium Wireless Headphones');
        $product->setPrice(129.99);
        $product->setDescription('Experience superior sound quality with our premium wireless headphones. Features active noise cancellation, 30-hour battery life, and premium comfort padding.');
        $product->setBrand('AudioTech');
        $product->setColor('Matte Black');
        $product->setConnectivity('Bluetooth 5.0');
        $product->setBatteryLife('30 hours');
        $product->setImageUrl('https://images.pexels.com/photos/90946/pexels-photo-90946.jpeg?auto=compress&cs=tinysrgb&w=800');
        
        // 2. Crée le formulaire
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);
        
        // 3. Gère la soumission
        if ($form->isSubmitted() && $form->isValid()) {
            // Redirige vers la page panier
            return $this->redirectToRoute('app_cart', [
                'quantity' => $product->getQuantity(),
                'color' => $product->getColor()
            ]);
        }
        
        // 4. Affiche la page
        return $this->render('product/index.html.twig', [
            'product' => $product,
            'form' => $form->createView(),
        ]);
    }
    
    #[Route('/cart', name: 'app_cart')]
    public function cart(Request $request): Response
    {
        // Récupère les données du formulaire
        $quantity = $request->query->get('quantity', 1);
        $color = $request->query->get('color', 'black');
        
        return $this->render('product/cart.html.twig', [
            'quantity' => $quantity,
            'color' => $color,
        ]);
    }
}