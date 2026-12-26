<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261202000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Settings';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE setting_brand (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                name VARCHAR(64) NOT NULL,
                number SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                slug VARCHAR(64) NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_55FA0A395E237E06 (name),
                UNIQUE INDEX UNIQ_55FA0A39989D9B62 (slug),
                INDEX setting_brand_idx (slug),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE setting_task (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                name VARCHAR(64) NOT NULL,
                slug VARCHAR(64) NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_93CAF7C35E237E06 (name),
                UNIQUE INDEX UNIQ_93CAF7C3989D9B62 (slug),
                INDEX setting_task_idx (slug),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE setting_type (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                name VARCHAR(64) NOT NULL,
                slug VARCHAR(64) NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_4D6A7BCF5E237E06 (name),
                UNIQUE INDEX UNIQ_4D6A7BCF989D9B62 (slug),
                INDEX setting_type_idx (slug),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE setting_brand');
        $this->addSql('DROP TABLE setting_task');
        $this->addSql('DROP TABLE setting_type');
    }
}
