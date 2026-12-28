<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20270101000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE garage_app ADD uuid VARCHAR(255) DEFAULT NULL AFTER slug');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_B97F42D2D17F50A6 ON garage_app (uuid)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_B97F42D2D17F50A6 ON garage_app');
        $this->addSql('ALTER TABLE garage_app DROP uuid');
    }
}
