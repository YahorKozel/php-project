<?php

namespace App\Controller;

use App\Entity\Lok;
use App\Repository\SprzetRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/biura')]
class LokController extends AbstractController
{
    #[Route('/', name: 'app_lok_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        return $this->render('lok/index.html.twig', [
            'loks' => $em->getRepository(Lok::class)->findAll()
        ]);
    }

    #[Route('/nowe', name: 'app_lok_new', methods: ['GET', 'POST'])]
    public function new(Request $req, EntityManagerInterface $em): Response
    {
        $lok = new Lok();
        $form = $this->createFormBuilder($lok)->add('naz', null, ['label' => 'Nazwa Biura'])->getForm();
        $form->handleRequest($req);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($lok);
            $em->flush();
            $this->addFlash('success', 'Dodano nową lokalizację!');
            return $this->redirectToRoute('app_lok_index');
        }

        return $this->render('lok/form.html.twig', ['form' => $form->createView(), 'title' => 'Nowa Lokalizacja']);
    }

    #[Route('/{id}/edit', name: 'app_lok_edit', methods: ['GET', 'POST'])]
    public function edit(Request $req, Lok $lok, EntityManagerInterface $em): Response
    {
        $form = $this->createFormBuilder($lok)->add('naz', null, ['label' => 'Nazwa Biura'])->getForm();
        $form->handleRequest($req);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Zaktualizowano dane biura!');
            return $this->redirectToRoute('app_lok_index');
        }

        return $this->render('lok/form.html.twig', ['form' => $form->createView(), 'title' => 'Edycja Lokalizacji']);
    }

    #[Route('/{id}', name: 'app_lok_delete', methods: ['POST'])]
    public function delete(Request $req, Lok $lok, EntityManagerInterface $em, SprzetRepository $sprzetRepo): Response
    {
        if ($this->isCsrfTokenValid('delete'.$lok->getId(), $req->request->get('_token'))) {
            
            $count = $sprzetRepo->count(['lok' => $lok]);

            if ($count > 0) {
                $this->addFlash('danger', 'Nie można usunąć tej lokalizacji! Przypisanych urządzeń: ' . $count);
                return $this->redirectToRoute('app_lok_index');
            }

            $em->remove($lok);
            $em->flush();
            $this->addFlash('success', 'Lokalizacja została usunięta.');
        }
        return $this->redirectToRoute('app_lok_index');
    }
}