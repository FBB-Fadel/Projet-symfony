<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 100)]
    private ?string $firstName = null;

    #[ORM\Column(length: 100)]
    private ?string $lastName = null;

        // Mot de passe EN CLAIR tapé dans le formulaire de l'admin.
    // ⚠️ Pas de #[ORM\Column] → cette propriété n'est JAMAIS enregistrée en base.
    // Elle sert juste à transporter le mot de passe jusqu'au moment où on le hache.
    private ?string $plainPassword = null;

      // L'équipe du joueur = un objet Team
    // ManyToOne = PLUSIEURS joueurs dans UNE équipe
    // En base : Doctrine crée une colonne "team_id" dans la table user + une clé étrangère vers team.id
    // inversedBy: 'players' = "l'autre côté de cette relation est la propriété $players de Team"
    // Pas de "nullable: false" → peut être NULL (un admin ou un coach n'a pas d'équipe de joueur)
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
