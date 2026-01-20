<?php

namespace App\Controller;

use App\Repository\PizzasRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(PizzasRepository $pizzasRepository): Response
    {
        $pizzas = $pizzasRepository->findAll();

        return $this->render('home/home.html.twig', [
            'pizzas' => $pizzas,
        ]);
    }
}

