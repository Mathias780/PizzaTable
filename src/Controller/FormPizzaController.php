<?php

namespace App\Controller;

use App\Entity\Pizzas;
use App\Form\PizzasFromType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FormPizzaController extends AbstractController
{
    #[Route('/pizza/new', name: 'pizza_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $pizza = new Pizzas();

        $form = $this->createForm(PizzasFromType::class, $pizza);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($pizza);
            $entityManager->flush();

            return $this->redirectToRoute('app_home');
        }

        return $this->render('form_pizza/form_pizza.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/pizza/{id}/edit', name: 'pizza_edit')]
    public function edit(
        int $id,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $pizza = $entityManager->getRepository(Pizzas::class)->find($id);

        if (!$pizza) {
            throw $this->createNotFoundException('Pizza not found');
        }

        $form = $this->createForm(PizzasFromType::class, $pizza);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_home');
        }

        return $this->render('form_pizza/form_pizza.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/pizza/{id}/delete', name: 'pizza_delete', methods: ['POST'])]
        public function delete(
        int $id,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $pizza = $entityManager->getRepository(Pizzas::class)->find($id);

        if (!$pizza) {
            throw $this->createNotFoundException('Pizza not found');
        }

        if ($this->isCsrfTokenValid('delete'.$pizza->getId(), $request->request->get('_token'))) {
            $entityManager->remove($pizza);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_home');
    }

}

