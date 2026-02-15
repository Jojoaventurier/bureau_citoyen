<?php

namespace App\Controller;

use App\Repository\ActorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PokedexController extends AbstractController
{

public function index(ActorRepository $actorRepository): Response
{
    return $this->render('actor/index.html.twig', [
        'actors' => $actorRepository->findAll(),
    ]);
}
}
