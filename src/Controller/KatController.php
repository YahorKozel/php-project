<?php

namespace App\Controller;

use App\Entity\Kat;
use App\Repository\SprzetRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/kategorie')]
class KatController extends AbstractController
{
    #[Route('/', name: 'app_kat_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        return $this->render('kat/index.html.twig', [
            'kats' => $em->getRepository(Kat::class)->findAll(),
        ]);
    }

    #[Route('/nowa', name: 'app_kat_new', methods: ['GET', 'POST'])]
    public function new(Request $req, EntityManagerInterface $em): Response
    {
        $kat = new Kat();
        $form = $this->createFormBuilder($kat)->add('naz', null, ['label' => 'Nazwa'])->getForm();
        $form->handleRequest($req);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($kat);
            $em->flush();
            $this->addFlash('success', 'Dodano kategorię!');
            return $this->redirectToRoute('app_kat_index');
        }

        return $this->render('kat/form.html.twig', ['form' => $form->createView(), 'title' => 'Nowa Kategoria']);
    }

    #[Route('/{id}/edit', name: 'app_kat_edit', methods: ['GET', 'POST'])]
    public function edit(Request $req, Kat $kat, EntityManagerInterface $em): Response
    {
        $form = $this->createFormBuilder($kat)->add('naz', null, ['label' => 'Nazwa'])->getForm();
        $form->handleRequest($req);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Zaktualizowano kategorię!');
            return $this->redirectToRoute('app_kat_index');
        }

        return $this->render('kat/form.html.twig', ['form' => $form->createView(), 'title' => 'Edycja Kategorii']);
    }

    #[Route('/{id}', name: 'app_kat_delete', methods: ['POST'])]
    public function delete(Request $req, Kat $kat, EntityManagerInterface $em, SprzetRepository $sprzetRepo): Response
    {
        if ($this->isCsrfTokenValid('delete'.$kat->getId(), $req->request->get('_token'))) {
            
            $count = $sprzetRepo->count(['kat' => $kat]);

            if ($count > 0) {
                $this->addFlash('danger', 'Nie można usunąć tej kategorii, ponieważ są do niej przypisane urządzenia (' . $count . ' szt.)!');
                return $this->redirectToRoute('app_kat_index');
            }

            $em->remove($kat);
            $em->flush();
            $this->addFlash('success', 'Kategoria została usunięta.');
        }

        return $this->redirectToRoute('app_kat_index');
    }
}