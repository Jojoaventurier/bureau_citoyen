<?php

namespace App\Controller;

use App\Repository\ActorRepository;
use App\Repository\ScrutinRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ActorRepository $actorRepo, ScrutinRepository $scrutinRepo): Response
    {
        return $this->render('home/index.html.twig', [
            'total_actors' => $actorRepo->count([]),
            'total_scrutins' => $scrutinRepo->count([]),
        ]);
    }
}
