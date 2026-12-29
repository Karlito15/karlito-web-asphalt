<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261203000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Events';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE event_app (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                started_at DATETIME NOT NULL,
                ended_at DATETIME NOT NULL,
                name VARCHAR(128) NOT NULL,
                step_number SMALLINT NOT NULL,
                configuration JSON DEFAULT NULL,
                slug VARCHAR(128) DEFAULT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_D8A1B51C989D9B62 (slug),
                INDEX event_app_idx (slug),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE event_app');
    }
}
