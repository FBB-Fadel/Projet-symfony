<?php

// Dossier logique : src/Controller/Admin/
namespace App\Controller\Admin;

use App\Entity\Team;                                                    // l'entité gérée par ce CRUD
use Doctrine\ORM\QueryBuilder;                                          // l'outil Doctrine pour construire une requête
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;                        // configuration du CRUD (titres, tri...)
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;  // classe mère fournie par EasyAdmin
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;             // champ pour une RELATION vers une autre entité
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;                  // champ "liste de choix"
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

// CRUD des équipes : liste, création, modification, suppression
class TeamCrudController extends AbstractCrudController
{
    // Dit à EasyAdmin quelle entité ce CRUD gère
    public static function getEntityFqcn(): string
    {
        return Team::class;
    }

    // Textes en français et tri par défaut
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Équipe')
            ->setEntityLabelInPlural('Équipes')
            ->setPageTitle(Crud::PAGE_INDEX, 'Liste des équipes')
            ->setDefaultSort(['category' => 'ASC', 'name' => 'ASC']); // trié par catégorie, puis par nom
    }

    // Les champs affichés dans la liste et les formulaires
    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();                 // id visible dans la liste, pas dans le formulaire
        yield TextField::new('name', 'Nom de l\'équipe');       // \' = apostrophe à l'intérieur d'un texte entre '...'

        // La catégorie : une liste déroulante au lieu d'un champ texte libre (évite les fautes de frappe)
        yield ChoiceField::new('category', 'Catégorie')
            ->setChoices([                                      // 'texte affiché' => 'valeur enregistrée en base'
                'U13' => 'U13',
                'U15' => 'U15',
                'U17' => 'U17',
                'U20' => 'U20',
                'Senior' => 'Senior',
            ]);

        // Le coach : AssociationField = champ pour une relation (ici ManyToOne vers User)
        // EasyAdmin affiche une liste déroulante de User (grâce à leur __toString())
        yield AssociationField::new('coach', 'Coach')
            // On filtre la liste : seulement les utilisateurs qui ont le rôle COACH
            // "entity" = alias de la table user dans la requête générée par EasyAdmin
            ->setQueryBuilder(function (QueryBuilder $qb) {
                return $qb
                    ->andWhere('entity.roles LIKE :role')       // la colonne roles (JSON) contient...
                    ->setParameter('role', '%ROLE_COACH%');     // ...le texte ROLE_COACH (% = n'importe quoi avant/après)
            });
    }
}