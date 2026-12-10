<?php

// Le "namespace" = le dossier logique de la classe (App\ = dossier src/)
namespace App\Controller;

// "use" = on importe les classes dont on a besoin dans ce fichier
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;         // classe mère : donne render(), generateUrl()...
use Symfony\Component\HttpFoundation\Response;                             // la réponse HTTP renvoyée au navigateur
use Symfony\Component\Routing\Attribute\Route;                             // l'attribut #[Route] pour lier une URL à une méthode
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;    // récupère l'erreur de connexion et le dernier email tapé

// Contrôleur qui gère la connexion et la déconnexion
class SecurityController extends AbstractController
{
    // Quand on va sur /login, Symfony appelle cette méthode
    // name: 'app_login' = nom de la route (utilisé dans security.yaml)
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response // Symfony nous "injecte" AuthenticationUtils
    {
        // Erreur de la dernière tentative ratée (ex : mauvais mot de passe), ou null
        $error = $authenticationUtils->getLastAuthenticationError();

        // Dernier email tapé, pour le réafficher dans le champ
        $lastUsername = $authenticationUtils->getLastUsername();

        // On affiche le template de connexion fourni par EasyAdmin (déjà stylé)
        // "@EasyAdmin/" = cherche le template dans le bundle EasyAdmin, pas dans notre dossier templates/
        return $this->render('@EasyAdmin/page/login.html.twig', [
            'error' => $error,                          // message d'erreur à afficher
            'last_username' => $lastUsername,           // email pré-rempli
            'page_title' => 'MTL Basket',               // titre affiché en haut de la page
            'csrf_token_intention' => 'authenticate',   // active le champ caché anti-CSRF (même nom que dans security.yaml)
            'target_path' => $this->generateUrl('admin'), // page où aller après connexion : la route "admin" (/admin)
            'username_label' => 'Email',                // texte au-dessus du champ email
            'password_label' => 'Mot de passe',         // texte au-dessus du champ mot de passe
            'sign_in_label' => 'Se connecter',          // texte du bouton
        ]);
    }

    // Route /logout : la méthode reste vide exprès
    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        // On n'arrive jamais ici : le firewall (clé "logout" dans security.yaml) intercepte /logout avant
        // et déconnecte l'utilisateur tout seul.
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}