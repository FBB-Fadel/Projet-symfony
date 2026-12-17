<?php

// Dossier logique : src/Entity/
namespace App\Entity;

use App\Repository\TeamRepository;                  // la classe qui sert à chercher des équipes en base
use Doctrine\Common\Collections\ArrayCollection;    // une liste d'objets "concrète" (utilisée pour créer la liste vide)
use Doctrine\Common\Collections\Collection;         // le "type" liste d'objets de Doctrine (pour $players)
use Doctrine\ORM\Mapping as ORM;                    // les attributs #[ORM\...] ("as ORM" = alias plus court)
use Symfony\Component\Validator\Constraints as Assert; // les contraintes de validation #[Assert\...]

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
    #[Assert\NotBlank(message: 'Le nom de l\'équipe est obligatoire.')]
    #[Assert\Length(max: 100, maxMessage: 'Le nom ne doit pas dépasser {{ limit }} caractères.')]
    private ?string $name = null;

    // Catégorie d'âge : U13, U15, U17, U20 ou Senior → colonne VARCHAR(20) NOT NULL
    #[ORM\Column(length: 20)]
    // Choice = la valeur DOIT faire partie de cette liste (protège même si quelqu'un trafique le formulaire)
    #[Assert\Choice(choices: ['U13', 'U15', 'U17', 'U20', 'Senior'], message: 'Catégorie invalide.')]
    private ?string $category = null;

    // Le coach de l'équipe = un objet User
    // ManyToOne = PLUSIEURS équipes peuvent avoir UN MÊME coach
    // En base : Doctrine crée une colonne "coach_id" + une clé étrangère vers user.id
    // Pas de "nullable: false" → la colonne accepte NULL (une équipe peut ne pas encore avoir de coach)
    #[ORM\ManyToOne]
    private ?User $coach = null;

       // Les joueurs de l'équipe = une LISTE d'objets User
    // OneToMany = UNE équipe a PLUSIEURS joueurs (c'est l'inverse du ManyToOne "team" dans User)
    // mappedBy: 'team' = "le lien est stocké du côté User, dans sa propriété $team"
    //   → aucune colonne n'est créée dans la table team ; la colonne team_id est dans la table user
    /**
     * @var Collection<int, User>
     */
    #[ORM\OneToMany(targetEntity: User::class, mappedBy: 'team')]
    private Collection $players;

    // Le constructeur : appelé automatiquement à chaque "new Team()"
    public function __construct()
    {
        // On démarre avec une liste de joueurs vide (sinon $players vaudrait null et getPlayers() planterait)
        $this->players = new ArrayCollection();
    }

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

    /**
     * @return Collection<int, User>
     */
    public function getPlayers(): Collection
    {
        return $this->players;
    }

    public function addPlayer(User $player): static
    {
        if (!$this->players->contains($player)) {
            $this->players->add($player);
            $player->setTeam($this);
        }

        return $this;
    }

    public function removePlayer(User $player): static
    {
        if ($this->players->removeElement($player)) {
            // set the owning side to null (unless already changed)
            if ($player->getTeam() === $this) {
                $player->setTeam(null);
            }
        }

        return $this;
    }
    
    // Affichage d'une équipe sous forme de texte (dans les listes déroulantes d'EasyAdmin)
    public function __toString(): string
    {
        return $this->name.' ('.$this->category.')'; // ex : "U17 Garçons (U17)"
    }
}