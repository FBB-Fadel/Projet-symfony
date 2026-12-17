<?php

// Dossier logique : src/Controller/
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;  // classe mère : donne render(), redirectToRoute()...
use Symfony\Component\HttpFoundation\Response;                      // la réponse HTTP renvoyée au navigateur
use Symfony\Component\Routing\Attribute\Route;                      // l'attribut #[Route]

// Contrôleur de la page d'accueil du site
class HomeController extends AbstractController
{
    // URL "/" (la racine du site), nom de route "app_home" (utilisé dans path('app_home'))
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        // Affiche le template templates/home/index.html.twig
        return $this->render('home/index.html.twig');
    }
}