<?php

namespace App\Controller;

use App\Repository\RessourceRepository;
use App\Repository\AnnonceRepository;
use App\Repository\EvenementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        RessourceRepository $ressourceRepository,
        AnnonceRepository $annonceRepository,
        EvenementRepository $evenementRepository
    ): Response {
        return $this->render('home/index.html.twig', [
            //render hethy bch twig ya5ou 3 variables w f index.html.twig tal9a {%for ressource in ressources%}
            'ressources' => $ressourceRepository->findBy([], ['id' => 'DESC'], 5),
            //[]ya3ni 3andiych condition mou3ayna jibli el kol ressource w 5ouhom bch ykounou sorted by id desc w limit 5
            'annonces' => $annonceRepository->findBy([], ['id' => 'DESC'], 5),
            'evenements' => $evenementRepository->findBy([], ['id' => 'DESC'], 5),
        ]);
    }
}
