<?php

namespace App\Controller;

use App\Entity\Scrutin;
use App\Repository\ScrutinRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ScrutinController extends AbstractController
{
    #[Route('/assemblee', name: 'app_scrutin_index')]
    public function index(ScrutinRepository $scrutinRepo): Response
    {
        return $this->render('scrutin/index.html.twig', [
            'scrutins' => $scrutinRepo->findBy([], ['date' => 'DESC']),
        ]);
    }

    #[Route('/assemblee/vote/{id}', name: 'app_scrutin_show')]
    public function show(Scrutin $scrutin): Response
    {
        return $this->render('scrutin/show.html.twig', [
            'scrutin' => $scrutin,
        ]);
    }
}
