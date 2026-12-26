<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261205000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Missions';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE mission_app (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                task_id INT UNSIGNED NOT NULL,
                type_id INT UNSIGNED NOT NULL,
                week SMALLINT UNSIGNED NOT NULL,
                class JSON DEFAULT NULL,
                region JSON DEFAULT NULL,
                track JSON DEFAULT NULL,
                brand VARCHAR(64) DEFAULT NULL,
                description VARCHAR(32) DEFAULT NULL,
                success SMALLINT UNSIGNED NOT NULL,
                target SMALLINT UNSIGNED NOT NULL,
                points SMALLINT UNSIGNED NOT NULL,
                is_finished TINYINT NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                INDEX mission_app_idx (id),
                INDEX IDX_520BE7B68DB60186 (task_id),
                INDEX IDX_520BE7B6C54C8C93 (type_id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                mission_app
            ADD
                CONSTRAINT FK_520BE7B68DB60186 FOREIGN KEY (task_id) REFERENCES setting_task (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                mission_app
            ADD
                CONSTRAINT FK_520BE7B6C54C8C93 FOREIGN KEY (type_id) REFERENCES setting_type (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE mission_app DROP FOREIGN KEY FK_520BE7B68DB60186');
        $this->addSql('ALTER TABLE mission_app DROP FOREIGN KEY FK_520BE7B6C54C8C93');
        $this->addSql('DROP TABLE mission_app');
    }
}
