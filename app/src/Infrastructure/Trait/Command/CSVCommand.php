<?php

declare(strict_types=1);

namespace App\Infrastructure\Trait\Command;

use App\Infrastructure\Helper\CSV;
use App\Infrastructure\Helper\Directory;
use App\Repository\GarageAppRepository;
use Doctrine\DBAL\Exception;
use RuntimeException;
use Throwable;

trait CSVCommand
{
    /**
     * @param string $filepath
     * @return bool
     * @throws Exception
     */
    public function transaction(string $filepath): bool
    {
        $connection = $this->entityManager->getConnection();
        $connection->beginTransaction();
        try {
            ### Flush
            $this->entityManager->flush();
            $this->entityManager->clear();
            $connection->commit();
            return true;
        } catch (RuntimeException $e) {
            ### Rollback
            $connection->rollback();
            $this->logger->error('Erreur lors du flush');
            $this->logger->error($filepath);
            $this->logger->error($e->getMessage());
        }

        return false;
    }

    /**
     * @param string $root
     * @return bool
     * @throws Throwable
     */
    public function exportFromDBtoCSV(string $root): bool
    {
        ### Export
        try {
            ### Get Datas from Database
            $rows   = $this->repository->export();
            if ($this->repository instanceof GarageAppRepository) {
                foreach ($rows as $k => $v)
                {
                    $rows[$k]['Class'] = $v['Class']->value;
                }
            }

            ### Make Directory
            $path   = Directory::makeDirectory($root, $this->folderTarget, true);

            ### Get FilePath
            $csv    = Directory::normalize($path . $this->fileName);

            ### Make File
            try {
                CSV::toFile($csv, $this->header, $rows);
                return true;
            } catch (RuntimeException $e) {
                $this->logger->error('Erreur lors de la création du CSV');
                $this->logger->error($csv);
                $this->logger->error($e->getMessage());
            }
        } catch (Throwable $e) {
            $this->logger->error($e->getMessage());
        }

        return false;
    }
}
