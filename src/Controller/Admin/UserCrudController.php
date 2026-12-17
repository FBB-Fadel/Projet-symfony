<?php

// Dossier logique : src/Controller/Admin/
namespace App\Controller\Admin;

use App\Entity\User;                                                          // l'entité gérée par ce CRUD
use Doctrine\ORM\EntityManagerInterface;                                      // l'outil Doctrine qui enregistre en base
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;                              // pour configurer le CRUD (titres, tri...)
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;        // classe mère fournie par EasyAdmin
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;                        // champ "liste de choix"
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;                         // champ email (vérifie le format)
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;                            // champ id
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;                          // champ texte simple
use Symfony\Component\Form\Extension\Core\Type\PasswordType;                  // type de champ HTML "mot de passe" (caractères masqués)
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;      // le service qui hache les mots de passe
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;     // champ pour une RELATION vers une autre entité

// CRUD des utilisateurs : liste, création, modification, suppression
class UserCrudController extends AbstractCrudController
{
    // Le constructeur : Symfony nous "injecte" automatiquement le service de hachage
    // "private" devant le paramètre = crée directement la propriété $this->passwordHasher
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    // Dit à EasyAdmin quelle entité ce CRUD gère
    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    // Réglages généraux du CRUD : textes en français et tri
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Utilisateur')       // ex : bouton "Créer Utilisateur"
            ->setEntityLabelInPlural('Utilisateurs')        // ex : titre de la liste
            ->setPageTitle(Crud::PAGE_INDEX, 'Liste des utilisateurs')
            ->setDefaultSort(['lastName' => 'ASC']);        // liste triée par nom, de A à Z
    }

    // Les champs affichés dans la liste et les formulaires
    // $pageName = la page en cours (index = liste, new = création, edit = modification, detail = fiche)
    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();             // l'id s'affiche dans la liste mais pas dans le formulaire (généré par MySQL)
        yield TextField::new('lastName', 'Nom');            // 'lastName' = propriété de l'entité ; 'Nom' = texte affiché
        yield TextField::new('firstName', 'Prénom');
        yield EmailField::new('email', 'Email');

        // Les rôles : liste de cases à cocher, affichés sous forme de badges dans la liste
        yield ChoiceField::new('roles', 'Rôles')
            ->setChoices([                                  // 'texte affiché' => 'valeur enregistrée'
                'Joueur' => 'ROLE_JOUEUR',
                'Coach' => 'ROLE_COACH',
                'Administrateur' => 'ROLE_ADMIN',
            ])
            ->allowMultipleChoices()                        // plusieurs rôles possibles (c'est un tableau)
            ->renderExpanded()                              // cases à cocher au lieu d'une liste déroulante
            ->renderAsBadges(); 
        
        // L'équipe du joueur : liste déroulante des équipes (relation ManyToOne vers Team)
        yield AssociationField::new('team', 'Équipe')
            ->setRequired(false);                               // facultatif : un admin ou un coach n'a pas d'équipe                            // petites étiquettes colorées dans la liste

        // Le mot de passe : seulement dans les formulaires, jamais affiché dans la liste
        yield TextField::new('plainPassword', 'Mot de passe')
            ->setFormType(PasswordType::class)              // champ HTML type="password" (caractères masqués)
            ->onlyOnForms()                                 // visible uniquement en création/modification
            ->setRequired($pageName === Crud::PAGE_NEW)     // obligatoire à la création, facultatif en modification
            ->setHelp('En modification : laisser vide pour garder le mot de passe actuel.');
    }

    // Appelée par EasyAdmin juste avant d'enregistrer un NOUVEL utilisateur
    public function persistEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        $this->hashPassword($entityInstance);               // on hache le mot de passe d'abord
        parent::persistEntity($entityManager, $entityInstance); // puis on laisse EasyAdmin enregistrer normalement
    }

    // Appelée par EasyAdmin juste avant d'enregistrer une MODIFICATION
    public function updateEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        $this->hashPassword($entityInstance);
        parent::updateEntity($entityManager, $entityInstance);
    }

    // Notre méthode à nous : hache le mot de passe en clair s'il a été saisi
    private function hashPassword(User $user): void
    {
        $plainPassword = $user->getPlainPassword();

        // Si le champ est vide (modification sans changer le mot de passe) → on ne touche à rien
        if (!$plainPassword) {
            return;
        }

        // On hache le mot de passe et on met le résultat dans la vraie colonne "password"
        $user->setPassword($this->passwordHasher->hashPassword($user, $plainPassword));

        // On efface le mot de passe en clair de la mémoire, par sécurité
        $user->setPlainPassword(null);
    }
}