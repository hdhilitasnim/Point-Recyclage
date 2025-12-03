<?php

namespace App\Controller;

use App\Entity\PointRecyclage;
use App\Form\PointRecyclageType;
use App\Repository\PointRecyclageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/point/recyclage')]
final class PointRecyclageController extends AbstractController
{
    #[Route(name: 'app_point_recyclage_index', methods: ['GET'])]
    public function index(PointRecyclageRepository $pointRecyclageRepository): Response
    {
        return $this->render('point_recyclage/index.html.twig', [
            'point_recyclages' => $pointRecyclageRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_point_recyclage_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $pointRecyclage = new PointRecyclage();
        $form = $this->createForm(PointRecyclageType::class, $pointRecyclage);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($pointRecyclage);
            $entityManager->flush();

            return $this->redirectToRoute('app_point_recyclage_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('point_recyclage/new.html.twig', [
            'point_recyclage' => $pointRecyclage,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_point_recyclage_show', methods: ['GET'])]
    public function show(PointRecyclage $pointRecyclage): Response
    {
        return $this->render('point_recyclage/show.html.twig', [
            'point_recyclage' => $pointRecyclage,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_point_recyclage_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, PointRecyclage $pointRecyclage, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PointRecyclageType::class, $pointRecyclage);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_point_recyclage_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('point_recyclage/edit.html.twig', [
            'point_recyclage' => $pointRecyclage,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_point_recyclage_delete', methods: ['POST'])]
    public function delete(Request $request, PointRecyclage $pointRecyclage, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$pointRecyclage->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($pointRecyclage);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_point_recyclage_index', [], Response::HTTP_SEE_OTHER);
    }
}
