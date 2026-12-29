<?php

declare(strict_types=1);

namespace App\Infrastructure\Trait\Command;

use Doctrine\DBAL\Exception;
use Symfony\Component\Console\Style\SymfonyStyle;

trait DatabaseCommand
{
    /**
     * TruncateCommand a Table in Database
     *
     * @param SymfonyStyle $io
     * @param string $tableName
     * @return void
     * @throws Exception
     */
    protected function truncateTable(SymfonyStyle $io, string $tableName): void
    {
        $connection = $this->entityManager->getConnection();
        $dbPlatform = $connection->getDatabasePlatform();
        $connection->executeQuery(
            $dbPlatform->getTruncateTableSql(
                $this->entityManager->getClassMetadata($tableName)->getTableName()
            )
        );

        $message = '--- Table vidé : ' . $this->entityManager->getClassMetadata($tableName)->getTableName();
        $io->write($message, true);
    }
}
