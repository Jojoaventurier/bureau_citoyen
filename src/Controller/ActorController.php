<?php

namespace App\Controller;

use App\Entity\Actor;
use App\Repository\ActorRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ActorController extends AbstractController
{
    #[Route('/hemicycle', name: 'app_actor_hemicycle')]
    public function index(ActorRepository $actorRepository): Response
    {
        // On récupère tous les acteurs pour les afficher
        $actors = $actorRepository->findAll();

        return $this->render('actor/index.html.twig', [
            'actors' => $actors,
        ]);
    }

#[Route('/hemicycle/{slug}', name: 'app_actor_show')]
public function show(
    #[MapEntity(mapping: ['slug' => 'slug'])] Actor $actor
): Response {
    return $this->render('actor/show.html.twig', [
        'actor' => $actor,
    ]);
}
}