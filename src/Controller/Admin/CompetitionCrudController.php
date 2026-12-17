<?php

// Dossier logique : src/Controller/Admin/
namespace App\Controller\Admin;

use App\Entity\Competition;                                             // l'entité gérée par ce CRUD
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;                        // configuration du CRUD
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;  // classe mère EasyAdmin
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;                  // liste de choix
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;                    // champ date (avec calendrier)
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

// CRUD des compétitions : liste, création, modification, suppression
class CompetitionCrudController extends AbstractCrudController
{
    // L'entité gérée par ce CRUD
    public static function getEntityFqcn(): string
    {
        return Competition::class;
    }

    // Textes en français et tri par défaut
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Compétition')
            ->setEntityLabelInPlural('Compétitions')
            ->setPageTitle(Crud::PAGE_INDEX, 'Liste des compétitions')
            ->setDefaultSort(['date' => 'ASC'])              // les plus proches en premier
            ->setDateFormat('dd/MM/yyyy');                    // affichage des dates à la française
    }

    // Les champs de la liste et des formulaires
    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('name', 'Nom');
        yield DateField::new('date', 'Date');                 // dans le formulaire : un sélecteur de date
        yield TextField::new('location', 'Lieu');

        // La saison : liste de choix pour éviter les fautes de frappe ("2026/2027", "26-27"...)
        yield ChoiceField::new('season', 'Saison')
            ->setChoices([
                '2025-2026' => '2025-2026',
                '2026-2027' => '2026-2027',
                '2027-2028' => '2027-2028',
            ]);

        // La catégorie : même liste que pour les équipes
        yield ChoiceField::new('category', 'Catégorie')
            ->setChoices([
                'U13' => 'U13',
                'U15' => 'U15',
                'U17' => 'U17',
                'U20' => 'U20',
                'Senior' => 'Senior',
            ]);
    }
}