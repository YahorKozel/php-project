<?php

namespace App\Controller;

use App\Entity\Sprzet;
use App\Entity\Kat;
use App\Entity\Lok;
use App\Repository\SprzetRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/')]
#[IsGranted('ROLE_WORKER')]
class SprzetController extends AbstractController
{
    #[Route('/', name: 'app_dashboard', methods: ['GET'])]
    public function dashboard(SprzetRepository $rep): Response
    {
        $all = $rep->findAll();
        $totalValue = 0;
        $countRepair = 0;
        
        foreach ($all as $item) {
            $totalValue += $item->getCen();
            if ($item->getStat() && $item->getStat()->value === 'naprawa') {
                $countRepair++;
            }
        }

        $latest = array_slice(array_reverse($all), 0, 5);

        return $this->render('sprzet/dashboard.html.twig', [
            'count' => count($all),
            'value' => $totalValue,
            'repair' => $countRepair,
            'latest' => $latest
        ]);
    }

    #[Route('/lista', name: 'app_sprzet_index', methods: ['GET'])]
    public function index(Request $req, SprzetRepository $rep): Response
    {
        $q = $req->query->get('q');
        $list = $q ? $rep->szukaj($q) : $rep->findAll();

        return $this->render('sprzet/index.html.twig', [
            'lista' => $list,
            'q' => $q
        ]);
    }

    #[Route('/nowy', name: 'app_sprzet_new', methods: ['GET', 'POST'])]
    public function new(Request $req, EntityManagerInterface $em): Response
    {
        $sprzet = new Sprzet();
        $form = $this->createFormBuilder($sprzet)
            ->add('naz', null, ['label' => 'Nazwa urządzenia'])
            ->add('ser', null, ['label' => 'Numer Seryjny'])
            ->add('kat', EntityType::class, [
                'class' => Kat::class, 
                'choice_label' => 'naz', 
                'label' => 'Kategoria', 
                'placeholder' => 'Wybierz...'
            ])
            ->add('lok', EntityType::class, [
                'class' => Lok::class, 
                'choice_label' => 'naz', 
                'label' => 'Biuro', 
                'placeholder' => 'Wybierz...'
            ])
            ->add('stat', null, ['label' => 'Status'])
            ->add('cen', NumberType::class, [
                'label' => 'Cena (PLN)',
                'scale' => 2,
                'html5' => true,
                'attr' => ['step' => '0.01', 'placeholder' => '0.00']
            ])
            ->getForm();

        $form->handleRequest($req);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($sprzet);
            $em->flush();
            $this->addFlash('success', 'Dodano nowe urządzenie!');
            return $this->redirectToRoute('app_sprzet_index');
        }

        return $this->render('sprzet/form.html.twig', [
            'form' => $form->createView(),
            'title' => 'Dodaj Sprzęt'
        ]);
    }

    #[Route('/{id}/edycja', name: 'app_sprzet_edit', methods: ['GET', 'POST'])]
    public function edit(Request $req, Sprzet $sprzet, EntityManagerInterface $em): Response
    {
        $isManager = $this->isGranted('ROLE_MANAGER');
        $isDisabled = !$isManager;

        $builder = $this->createFormBuilder($sprzet)
            ->add('naz', null, ['label' => 'Nazwa urządzenia', 'disabled' => $isDisabled])
            ->add('ser', null, ['label' => 'Numer Seryjny', 'disabled' => $isDisabled])
            ->add('kat', EntityType::class, [
                'class' => Kat::class, 
                'choice_label' => 'naz', 
                'label' => 'Kategoria',
                'disabled' => $isDisabled
            ])
            ->add('lok', EntityType::class, [
                'class' => Lok::class, 
                'choice_label' => 'naz', 
                'label' => 'Biuro',
                'disabled' => $isDisabled
            ])
            ->add('stat', null, ['label' => 'Status', 'disabled' => false])
            ->add('cen', NumberType::class, [
                'label' => 'Cena (PLN)',
                'scale' => 2,
                'html5' => true,
                'attr' => ['step' => '0.01'],
                'disabled' => $isDisabled
            ]);

        $form = $builder->getForm();
        $form->handleRequest($req);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Zaktualizowano sprzęt!');
            return $this->redirectToRoute('app_sprzet_index');
        }

        return $this->render('sprzet/form.html.twig', [
            'form' => $form->createView(),
            'title' => $isManager ? 'Edycja Sprzętu' : 'Zmiana Statusu'
        ]);
    }

    #[Route('/{id}/del', name: 'app_sprzet_del')]
    #[IsGranted('ROLE_MANAGER')]
    public function delete(Sprzet $sprzet, EntityManagerInterface $em): Response
    {
        $em->remove($sprzet);
        $em->flush();
        $this->addFlash('success', 'Usunięto pomyślnie.');
        return $this->redirectToRoute('app_sprzet_index');
    }
}