<?php

// Dossier logique : src/Entity/
namespace App\Entity;

use App\Repository\UserRepository;                                              // la classe qui cherche des User en base
use Doctrine\ORM\Mapping as ORM;                                                // les attributs #[ORM\...]
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;                 // contrainte "valeur unique en base"
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;    // contrat : "j'ai un mot de passe"
use Symfony\Component\Security\Core\User\UserInterface;                         // contrat : "je peux me connecter"
use Symfony\Component\Validator\Constraints as Assert;                          // les contraintes de validation #[Assert\...]

// Entité → table "user"
#[ORM\Entity(repositoryClass: UserRepository::class)]
// Contrainte côté MySQL : index UNIQUE sur l'email (dernier rempart si la validation est contournée)
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
// Contrainte côté Symfony : vérifie AVANT l'enregistrement qu'aucun autre User n'a déjà cet email
// → affiche un message propre sous le champ au lieu d'une erreur 500
#[UniqueEntity(fields: ['email'], message: 'Cet email est déjà utilisé.')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    // Clé primaire auto-incrémentée
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Email = identifiant de connexion
    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'L\'email est obligatoire.')]          // pas vide
    #[Assert\Email(message: 'Cet email n\'est pas valide.')]           // format "x@y.z"
    private ?string $email = null;

    /**
     * Les rôles (stockés en JSON), ex : ["ROLE_COACH"]
     * @var list<string>
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * Le mot de passe HACHÉ (jamais en clair)
     * @var string
     */
    #[ORM\Column]
    private ?string $password = null;

    // Prénom
    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le prénom est obligatoire.')]
    #[Assert\Length(max: 100, maxMessage: 'Le prénom ne doit pas dépasser {{ limit }} caractères.')] // {{ limit }} = remplacé par 100
    private ?string $firstName = null;

    // Nom
    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    #[Assert\Length(max: 100, maxMessage: 'Le nom ne doit pas dépasser {{ limit }} caractères.')]
    private ?string $lastName = null;

    // Mot de passe EN CLAIR tapé dans le formulaire de l'admin.
    //  Pas de #[ORM\Column] → cette propriété n'est JAMAIS enregistrée en base.
    // Elle sert juste à transporter le mot de passe jusqu'au moment où on le hache.
    // Length ignore une valeur vide → en modification, on peut laisser le champ vide
    #[Assert\Length(min: 6, minMessage: 'Le mot de passe doit faire au moins {{ limit }} caractères.')]
    private ?string $plainPassword = null;

    // L'équipe du joueur = un objet Team
    // ManyToOne = PLUSIEURS joueurs dans UNE équipe
    // En base : colonne "team_id" dans la table user + clé étrangère vers team.id
    // inversedBy: 'players' = l'autre côté de la relation est la propriété $players de Team
    // Peut être NULL : un admin ou un coach n'a pas d'équipe de joueur
    #[ORM\ManyToOne(inversedBy: 'players')]
    private ?Team $team = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Ensure the session doesn't contain actual password hashes by CRC32C-hashing them, as supported since Symfony 7.3.
     */
    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0" . self::class . "\0password"] = hash('crc32c', $this->password);
        
        return $data;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    // Getter : renvoie le mot de passe en clair (ou null s'il n'a pas été saisi)
    public function getPlainPassword(): ?string
    {
        return $this->plainPassword;
    }

    // Setter : appelé par le formulaire quand on tape un mot de passe
    public function setPlainPassword(?string $plainPassword): static
    {
        $this->plainPassword = $plainPassword;

        return $this;
    }
    // __toString() = méthode "magique" de PHP : appelée quand on veut afficher l'objet comme du texte
    // EasyAdmin s'en sert pour afficher un User dans une liste déroulante ou dans un tableau
    public function __toString(): string
    {
        return $this->firstName.' '.$this->lastName; // ex : "Sam Greg" (le "." colle les textes ensemble)
    }

    public function getTeam(): ?Team
    {
        return $this->team;
    }

    public function setTeam(?Team $team): static
    {
        $this->team = $team;

        return $this;
    }
}
