<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261207000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Garages';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE garage_app (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                pattern_blueprint_id INT UNSIGNED NOT NULL,
                pattern_cost_id INT UNSIGNED NOT NULL,
                pattern_upgrade_id INT NOT NULL,
                setting_brand_id INT UNSIGNED NOT NULL,
                stars SMALLINT UNSIGNED DEFAULT 3 NOT NULL,
                game_update SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                order_car SMALLINT UNSIGNED DEFAULT 200 NOT NULL,
                order_stat SMALLINT UNSIGNED DEFAULT 200 NOT NULL,
                level SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                epic SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                evo SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                model VARCHAR(128) NOT NULL,
                class VARCHAR(1) NOT NULL,
                slug VARCHAR(255) NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_B97F42D2989D9B62 (slug),
                INDEX garage_app_idx (slug),
                INDEX IDX_B97F42D2164BE3F8 (pattern_blueprint_id),
                INDEX IDX_B97F42D2D617950F (pattern_cost_id),
                INDEX IDX_B97F42D25E4CCAAE (pattern_upgrade_id),
                INDEX IDX_B97F42D2EA7CE8F2 (setting_brand_id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE garage_balance_amount (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                garage_id INT UNSIGNED DEFAULT NULL,
                level01 INT UNSIGNED DEFAULT NULL,
                level02 INT UNSIGNED DEFAULT NULL,
                level03 INT UNSIGNED DEFAULT NULL,
                level04 INT UNSIGNED DEFAULT NULL,
                level05 INT UNSIGNED DEFAULT NULL,
                level06 INT UNSIGNED DEFAULT NULL,
                level07 INT UNSIGNED DEFAULT NULL,
                level08 INT UNSIGNED DEFAULT NULL,
                level09 INT UNSIGNED DEFAULT NULL,
                level10 INT UNSIGNED DEFAULT NULL,
                level11 INT UNSIGNED DEFAULT NULL,
                level12 INT UNSIGNED DEFAULT NULL,
                level13 INT UNSIGNED DEFAULT NULL,
                common INT UNSIGNED DEFAULT NULL,
                rare INT UNSIGNED DEFAULT NULL,
                epic INT UNSIGNED DEFAULT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_15D52A40C4FFF555 (garage_id),
                INDEX garage_balance_amount_idx_idx (id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE garage_balance_due (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                garage_id INT UNSIGNED DEFAULT NULL,
                level01 INT UNSIGNED DEFAULT NULL,
                level02 INT UNSIGNED DEFAULT NULL,
                level03 INT UNSIGNED DEFAULT NULL,
                level04 INT UNSIGNED DEFAULT NULL,
                level05 INT UNSIGNED DEFAULT NULL,
                level06 INT UNSIGNED DEFAULT NULL,
                level07 INT UNSIGNED DEFAULT NULL,
                level08 INT UNSIGNED DEFAULT NULL,
                level09 INT UNSIGNED DEFAULT NULL,
                level10 INT UNSIGNED DEFAULT NULL,
                level11 INT UNSIGNED DEFAULT NULL,
                level12 INT UNSIGNED DEFAULT NULL,
                level13 INT UNSIGNED DEFAULT NULL,
                common INT UNSIGNED DEFAULT NULL,
                rare INT UNSIGNED DEFAULT NULL,
                epic INT UNSIGNED DEFAULT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_A50D54A3C4FFF555 (garage_id),
                INDEX garage_balance_due_idx (id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE garage_balance_paid (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                garage_id INT UNSIGNED DEFAULT NULL,
                level01 INT UNSIGNED DEFAULT NULL,
                level02 INT UNSIGNED DEFAULT NULL,
                level03 INT UNSIGNED DEFAULT NULL,
                level04 INT UNSIGNED DEFAULT NULL,
                level05 INT UNSIGNED DEFAULT NULL,
                level06 INT UNSIGNED DEFAULT NULL,
                level07 INT UNSIGNED DEFAULT NULL,
                level08 INT UNSIGNED DEFAULT NULL,
                level09 INT UNSIGNED DEFAULT NULL,
                level10 INT UNSIGNED DEFAULT NULL,
                level11 INT UNSIGNED DEFAULT NULL,
                level12 INT UNSIGNED DEFAULT NULL,
                level13 INT UNSIGNED DEFAULT NULL,
                common INT UNSIGNED DEFAULT NULL,
                rare INT UNSIGNED DEFAULT NULL,
                epic INT UNSIGNED DEFAULT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_BF4631A2C4FFF555 (garage_id),
                INDEX garage_balance_paid_idx_idx (id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE garage_blueprint (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                garage_id INT UNSIGNED DEFAULT NULL,
                star1 SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                star2 SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                star3 SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                star4 SMALLINT UNSIGNED DEFAULT NULL,
                star5 SMALLINT UNSIGNED DEFAULT NULL,
                star6 SMALLINT UNSIGNED DEFAULT NULL,
                total SMALLINT UNSIGNED DEFAULT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_FEB8406FC4FFF555 (garage_id),
                INDEX garage_blueprint_idx (id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE garage_gauntlet_rate (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                garage_id INT UNSIGNED DEFAULT NULL,
                speed SMALLINT UNSIGNED DEFAULT NULL,
                acceleration SMALLINT UNSIGNED DEFAULT NULL,
                handling SMALLINT UNSIGNED DEFAULT NULL,
                nitro SMALLINT UNSIGNED DEFAULT NULL,
                mark SMALLINT UNSIGNED DEFAULT NULL,
                division SMALLINT UNSIGNED DEFAULT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_266BC084C4FFF555 (garage_id),
                INDEX garage_gauntlet_idx (id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE garage_progress (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                garage_id INT UNSIGNED DEFAULT NULL,
                is_full_star1 TINYINT DEFAULT 0 NOT NULL,
                is_full_star2 TINYINT DEFAULT 0 NOT NULL,
                is_full_star3 TINYINT DEFAULT 0 NOT NULL,
                is_full_star4 TINYINT DEFAULT 0 NOT NULL,
                is_full_star5 TINYINT DEFAULT 0 NOT NULL,
                is_full_star6 TINYINT DEFAULT 0 NOT NULL,
                is_full_blueprint TINYINT DEFAULT 0 NOT NULL,
                is_to_install_speed TINYINT DEFAULT 0 NOT NULL,
                is_full_speed TINYINT DEFAULT 0 NOT NULL,
                is_to_install_acceleration TINYINT DEFAULT 0 NOT NULL,
                is_full_acceleration TINYINT DEFAULT 0 NOT NULL,
                is_to_install_handling TINYINT DEFAULT 0 NOT NULL,
                is_full_handling TINYINT DEFAULT 0 NOT NULL,
                is_to_install_nitro TINYINT DEFAULT 0 NOT NULL,
                is_full_nitro TINYINT DEFAULT 0 NOT NULL,
                is_to_install_upgrade TINYINT DEFAULT 0 NOT NULL,
                is_full_upgrade TINYINT DEFAULT 0 NOT NULL,
                is_to_install_common TINYINT DEFAULT 0 NOT NULL,
                is_full_common TINYINT DEFAULT 0 NOT NULL,
                is_to_install_rare TINYINT DEFAULT 0 NOT NULL,
                is_full_rare TINYINT DEFAULT 0 NOT NULL,
                is_to_install_epic TINYINT DEFAULT 0 NOT NULL,
                is_full_epic TINYINT DEFAULT 0 NOT NULL,
                is_to_install_import TINYINT DEFAULT 0 NOT NULL,
                is_full_import TINYINT DEFAULT 0 NOT NULL,
                is_to_gold TINYINT DEFAULT 0 NOT NULL,
                is_full_evo TINYINT DEFAULT 0 NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_D28821EEC4FFF555 (garage_id),
                INDEX garage_progress_idx (id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE garage_rank (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                garage_id INT UNSIGNED DEFAULT NULL,
                star0 SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                star1 SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                star2 SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                star3 SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                star4 SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                star5 SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                star6 SMALLINT UNSIGNED DEFAULT 0 NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_EB0F950EC4FFF555 (garage_id),
                INDEX garage_rank_idx (id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE garage_stat_current (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                garage_id INT UNSIGNED DEFAULT NULL,
                speed DOUBLE PRECISION NOT NULL,
                acceleration DOUBLE PRECISION NOT NULL,
                handling DOUBLE PRECISION NOT NULL,
                nitro DOUBLE PRECISION NOT NULL,
                average DOUBLE PRECISION NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_68E5280FC4FFF555 (garage_id),
                INDEX garage_stat_current_idx (id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE garage_stat_max (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                garage_id INT UNSIGNED DEFAULT NULL,
                speed DOUBLE PRECISION NOT NULL,
                acceleration DOUBLE PRECISION NOT NULL,
                handling DOUBLE PRECISION NOT NULL,
                nitro DOUBLE PRECISION NOT NULL,
                average DOUBLE PRECISION NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_91F01015C4FFF555 (garage_id),
                INDEX garage_stat_max_idx (id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE garage_stat_min (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                garage_id INT UNSIGNED DEFAULT NULL,
                speed DOUBLE PRECISION NOT NULL,
                acceleration DOUBLE PRECISION NOT NULL,
                handling DOUBLE PRECISION NOT NULL,
                nitro DOUBLE PRECISION NOT NULL,
                average DOUBLE PRECISION NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_ADFD2F4CC4FFF555 (garage_id),
                INDEX garage_stat_min_idx (id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE garage_status (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                garage_id INT UNSIGNED DEFAULT NULL,
                is_need_key TINYINT DEFAULT 0 NOT NULL,
                is_unblock TINYINT DEFAULT 0 NOT NULL,
                is_gold TINYINT DEFAULT 0 NOT NULL,
                is_to_upgrade TINYINT DEFAULT 0 NOT NULL,
                is_evo TINYINT DEFAULT 0 NOT NULL,
                is_event_class TINYINT DEFAULT 0 NOT NULL,
                is_archived TINYINT DEFAULT 0 NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_E83E21CCC4FFF555 (garage_id),
                INDEX garage_status_idx (id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE garage_upgrade (
                id INT UNSIGNED AUTO_INCREMENT NOT NULL,
                garage_id INT UNSIGNED DEFAULT NULL,
                speed SMALLINT UNSIGNED NOT NULL,
                acceleration SMALLINT UNSIGNED NOT NULL,
                handling SMALLINT UNSIGNED NOT NULL,
                nitro SMALLINT UNSIGNED NOT NULL,
                common SMALLINT UNSIGNED NOT NULL,
                rare SMALLINT UNSIGNED NOT NULL,
                epic SMALLINT UNSIGNED NOT NULL,
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                deleted_at DATETIME DEFAULT NULL,
                UNIQUE INDEX UNIQ_3126988AC4FFF555 (garage_id),
                INDEX garage_upgrade_idx (id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_app
            ADD
                CONSTRAINT FK_B97F42D2164BE3F8 FOREIGN KEY (pattern_blueprint_id) REFERENCES pattern_blueprint (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_app
            ADD
                CONSTRAINT FK_B97F42D2D617950F FOREIGN KEY (pattern_cost_id) REFERENCES pattern_cost (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_app
            ADD
                CONSTRAINT FK_B97F42D25E4CCAAE FOREIGN KEY (pattern_upgrade_id) REFERENCES pattern_upgrade (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_app
            ADD
                CONSTRAINT FK_B97F42D2EA7CE8F2 FOREIGN KEY (setting_brand_id) REFERENCES setting_brand (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_balance_amount
            ADD
                CONSTRAINT FK_15D52A40C4FFF555 FOREIGN KEY (garage_id) REFERENCES garage_app (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_balance_due
            ADD
                CONSTRAINT FK_A50D54A3C4FFF555 FOREIGN KEY (garage_id) REFERENCES garage_app (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_balance_paid
            ADD
                CONSTRAINT FK_BF4631A2C4FFF555 FOREIGN KEY (garage_id) REFERENCES garage_app (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_blueprint
            ADD
                CONSTRAINT FK_FEB8406FC4FFF555 FOREIGN KEY (garage_id) REFERENCES garage_app (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_gauntlet_rate
            ADD
                CONSTRAINT FK_266BC084C4FFF555 FOREIGN KEY (garage_id) REFERENCES garage_app (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_progress
            ADD
                CONSTRAINT FK_D28821EEC4FFF555 FOREIGN KEY (garage_id) REFERENCES garage_app (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_rank
            ADD
                CONSTRAINT FK_EB0F950EC4FFF555 FOREIGN KEY (garage_id) REFERENCES garage_app (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_stat_current
            ADD
                CONSTRAINT FK_68E5280FC4FFF555 FOREIGN KEY (garage_id) REFERENCES garage_app (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_stat_max
            ADD
                CONSTRAINT FK_91F01015C4FFF555 FOREIGN KEY (garage_id) REFERENCES garage_app (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_stat_min
            ADD
                CONSTRAINT FK_ADFD2F4CC4FFF555 FOREIGN KEY (garage_id) REFERENCES garage_app (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_status
            ADD
                CONSTRAINT FK_E83E21CCC4FFF555 FOREIGN KEY (garage_id) REFERENCES garage_app (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE
                garage_upgrade
            ADD
                CONSTRAINT FK_3126988AC4FFF555 FOREIGN KEY (garage_id) REFERENCES garage_app (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE garage_app DROP FOREIGN KEY FK_B97F42D2164BE3F8');
        $this->addSql('ALTER TABLE garage_app DROP FOREIGN KEY FK_B97F42D2D617950F');
        $this->addSql('ALTER TABLE garage_app DROP FOREIGN KEY FK_B97F42D25E4CCAAE');
        $this->addSql('ALTER TABLE garage_app DROP FOREIGN KEY FK_B97F42D2EA7CE8F2');
        $this->addSql('ALTER TABLE garage_balance_amount DROP FOREIGN KEY FK_15D52A40C4FFF555');
        $this->addSql('ALTER TABLE garage_balance_due DROP FOREIGN KEY FK_A50D54A3C4FFF555');
        $this->addSql('ALTER TABLE garage_balance_paid DROP FOREIGN KEY FK_BF4631A2C4FFF555');
        $this->addSql('ALTER TABLE garage_blueprint DROP FOREIGN KEY FK_FEB8406FC4FFF555');
        $this->addSql('ALTER TABLE garage_gauntlet_rate DROP FOREIGN KEY FK_266BC084C4FFF555');
        $this->addSql('ALTER TABLE garage_progress DROP FOREIGN KEY FK_D28821EEC4FFF555');
        $this->addSql('ALTER TABLE garage_rank DROP FOREIGN KEY FK_EB0F950EC4FFF555');
        $this->addSql('ALTER TABLE garage_stat_current DROP FOREIGN KEY FK_68E5280FC4FFF555');
        $this->addSql('ALTER TABLE garage_stat_max DROP FOREIGN KEY FK_91F01015C4FFF555');
        $this->addSql('ALTER TABLE garage_stat_min DROP FOREIGN KEY FK_ADFD2F4CC4FFF555');
        $this->addSql('ALTER TABLE garage_status DROP FOREIGN KEY FK_E83E21CCC4FFF555');
        $this->addSql('ALTER TABLE garage_upgrade DROP FOREIGN KEY FK_3126988AC4FFF555');
        $this->addSql('DROP TABLE garage_app');
        $this->addSql('DROP TABLE garage_balance_amount');
        $this->addSql('DROP TABLE garage_balance_due');
        $this->addSql('DROP TABLE garage_balance_paid');
        $this->addSql('DROP TABLE garage_blueprint');
        $this->addSql('DROP TABLE garage_gauntlet_rate');
        $this->addSql('DROP TABLE garage_progress');
        $this->addSql('DROP TABLE garage_rank');
        $this->addSql('DROP TABLE garage_stat_current');
        $this->addSql('DROP TABLE garage_stat_max');
        $this->addSql('DROP TABLE garage_stat_min');
        $this->addSql('DROP TABLE garage_status');
        $this->addSql('DROP TABLE garage_upgrade');
    }
}
