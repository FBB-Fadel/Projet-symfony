<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261210130514 extends AbstractMigration
{
    // Petite description affichée dans doctrine:migrations:status
    public function getDescription(): string
    {
        return 'Convertit les tables existantes de MyISAM vers InnoDB';
    }

    // up() = ce qui est exécuté quand on applique la migration
    public function up(Schema $schema): void
    {
        // ALTER TABLE = modifier une table existante ; ENGINE = InnoDB = changer son moteur
        $this->addSql('ALTER TABLE user ENGINE = InnoDB');                        // notre table des utilisateurs
        $this->addSql('ALTER TABLE messenger_messages ENGINE = InnoDB');          // table interne de Symfony Messenger
        $this->addSql('ALTER TABLE doctrine_migration_versions ENGINE = InnoDB'); // table où Doctrine note les migrations jouées
    }

    // down() = l'inverse, pour annuler la migration si besoin
    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user ENGINE = MyISAM');
        $this->addSql('ALTER TABLE messenger_messages ENGINE = MyISAM');
        $this->addSql('ALTER TABLE doctrine_migration_versions ENGINE = MyISAM');
    }
}
