<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Patterns';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE pattern_blueprint (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                star1 SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                star2 SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                star3 SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                star4 SMALLINT UNSIGNED DEFAULT NULL,
                star5 SMALLINT UNSIGNED DEFAULT NULL,
                star6 SMALLINT UNSIGNED DEFAULT NULL,
                total SMALLINT UNSIGNED DEFAULT NULL,
                slug VARCHAR(64) NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_14CD405C989D9B62 (slug),
                INDEX pattern_blueprint_idx (slug),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE pattern_cost (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                name VARCHAR(32) NOT NULL,
                level01 INT UNSIGNED NOT NULL,
                level02 INT UNSIGNED NOT NULL,
                level03 INT UNSIGNED NOT NULL,
                level04 INT UNSIGNED NOT NULL,
                level05 INT UNSIGNED NOT NULL,
                level06 INT UNSIGNED NOT NULL,
                level07 INT UNSIGNED NOT NULL,
                level08 INT UNSIGNED NOT NULL,
                level09 INT UNSIGNED NOT NULL,
                level10 INT UNSIGNED NOT NULL,
                level11 INT UNSIGNED DEFAULT NULL,
                level12 INT UNSIGNED DEFAULT NULL,
                level13 INT UNSIGNED DEFAULT NULL,
                common INT UNSIGNED NOT NULL,
                rare INT UNSIGNED NOT NULL,
                epic INT UNSIGNED DEFAULT NULL,
                slug VARCHAR(32) NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_CE0BAB55989D9B62 (slug),
                INDEX pattern_cost_idx (slug),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE pattern_upgrade (
                id INT AUTO_INCREMENT NOT NULL,
                name VARCHAR(128) NOT NULL,
                star1 JSON NOT NULL,
                star2 JSON NOT NULL,
                star3 JSON NOT NULL,
                star4 JSON NOT NULL,
                star5 JSON NOT NULL,
                star6 JSON NOT NULL,
                slug VARCHAR(128) NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_7CCE646A989D9B62 (slug),
                INDEX pattern_upgrade_idx (slug),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE pattern_blueprint');
        $this->addSql('DROP TABLE pattern_cost');
        $this->addSql('DROP TABLE pattern_upgrade');
    }
}
