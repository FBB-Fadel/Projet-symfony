<?php

// Dossier logique : src/Entity/
namespace App\Entity;

use App\Repository\CompetitionRepository;  // la classe qui sert à chercher des compétitions en base
use Doctrine\DBAL\Types\Types;             // la liste des types de colonnes Doctrine (DATE, TEXT, JSON...)
use Doctrine\ORM\Mapping as ORM;           // les attributs #[ORM\...]

// Cette classe est une entité → Doctrine la transforme en table "competition"
#[ORM\Entity(repositoryClass: CompetitionRepository::class)]
class Competition
{
    // Clé primaire auto-incrémentée
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Nom de la compétition, ex : "Tournoi de Noël" → VARCHAR(150)
    #[ORM\Column(length: 150)]
    private ?string $name = null;

    // Saison sportive, ex : "2026-2027" → VARCHAR(9) (9 caractères pile)
    #[ORM\Column(length: 9)]
    private ?string $season = null;

    // Date de la compétition → colonne DATE en MySQL
    // \DateTimeImmutable = objet date de PHP qui ne peut pas être modifié par erreur
    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $date = null;

    // Lieu, ex : "Gymnase Jean Moulin" → VARCHAR(150)
    #[ORM\Column(length: 150)]
    private ?string $location = null;

    // Catégorie d'âge concernée (U13 → Senior), comme pour les équipes → VARCHAR(20)
    #[ORM\Column(length: 20)]
    private ?string $category = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getSeason(): ?string
    {
        return $this->season;
    }

    public function setSeason(string $season): static
    {
        $this->season = $season;

        return $this;
    }

    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(\DateTimeImmutable $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function setLocation(string $location): static
    {
        $this->location = $location;

        return $this;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(string $category): static
    {
        $this->category = $category;

        return $this;
    }

    
    // Affichage d'une compétition sous forme de texte (listes déroulantes d'EasyAdmin)
    // format('d/m/Y') = transforme la date en texte "jour/mois/année"
    public function __toString(): string
    {
        return $this->name.' - '.$this->date?->format('d/m/Y');  // "?->" = ne plante pas si la date est null
    }
}
