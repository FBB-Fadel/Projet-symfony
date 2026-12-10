<?php

// Dossier logique : src/Entity/
namespace App\Entity;

use App\Repository\TeamRepository;   // la classe qui sert à chercher des équipes en base
use Doctrine\ORM\Mapping as ORM;     // les attributs #[ORM\...] ("as ORM" = alias plus court)

// Cette classe est une entité → Doctrine la transforme en table "team"
#[ORM\Entity(repositoryClass: TeamRepository::class)]
class Team
{
    // Clé primaire, générée automatiquement par MySQL (AUTO_INCREMENT)
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Nom de l'équipe, ex : "U17 Garçons" → colonne VARCHAR(100) NOT NULL
    #[ORM\Column(length: 100)]
    private ?string $name = null;

    // Catégorie d'âge : U13, U15, U17, U20 ou Senior → colonne VARCHAR(20) NOT NULL
    #[ORM\Column(length: 20)]
    private ?string $category = null;

    // Le coach de l'équipe = un objet User
    // ManyToOne = PLUSIEURS équipes peuvent avoir UN MÊME coach
    // En base : Doctrine crée une colonne "coach_id" + une clé étrangère vers user.id
    // Pas de "nullable: false" → la colonne accepte NULL (une équipe peut ne pas encore avoir de coach)
    #[ORM\ManyToOne]
    private ?User $coach = null;

    // --- Getters et setters ---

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

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(string $category): static
    {
        $this->category = $category;

        return $this;
    }

    // Renvoie l'objet User complet du coach (pas juste son id !)
    public function getCoach(): ?User
    {
        return $this->coach;
    }

    // "?User" = on peut passer un User ou null (pour retirer le coach)
    public function setCoach(?User $coach): static
    {
        $this->coach = $coach;

        return $this;
    }
}