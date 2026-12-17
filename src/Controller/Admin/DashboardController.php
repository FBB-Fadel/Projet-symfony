<?php

// Dossier logique : src/Controller/Admin/
namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;                     // attribut qui déclare ce contrôleur comme tableau de bord
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;                             // pour configurer le tableau de bord (titre...)
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;                              // pour créer les liens du menu de gauche
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;      // classe mère fournie par EasyAdmin
use Symfony\Component\HttpFoundation\Response;                                    // la réponse HTTP

// routePath: '/admin' = l'URL du tableau de bord ; routeName: 'admin' = son nom de route (utilisé dans security.yaml)
#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    // Page d'accueil de l'admin : on redirige directement vers la liste des utilisateurs
    // (la page par défaut d'EasyAdmin n'affiche pas le menu)
    public function index(): Response
    {
        // redirectToRoute() = envoie le navigateur vers une autre route
        // 'admin_user_index' = la route de la LISTE des utilisateurs (admin + user + index)
        return $this->redirectToRoute('admin_user_index');
    }

    // Réglages généraux du tableau de bord
    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('MTL Basket - Administration'); // titre affiché en haut à gauche
    }

    // Les liens du menu de gauche
    // "yield" = on renvoie les liens un par un (EasyAdmin les affiche dans l'ordre)
    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');          // lien vers l'accueil de l'admin (icône maison)

        yield MenuItem::section('Gestion du club');                                // petit titre de section dans le menu
        yield MenuItem::linkTo(UserCrudController::class, 'Utilisateurs', 'fa fa-users'); // lien vers le CRUD des utilisateurs
        yield MenuItem::linkTo(TeamCrudController::class, 'Équipes', 'fa fa-people-group'); // lien vers le CRUD des équipes
        yield MenuItem::linkTo(CompetitionCrudController::class, 'Compétitions', 'fa fa-trophy'); // lien vers le CRUD des compétitions

        yield MenuItem::section();                                                 // séparateur vide
        yield MenuItem::linkToLogout('Déconnexion', 'fa fa-sign-out');             // lien vers /logout
    }
}