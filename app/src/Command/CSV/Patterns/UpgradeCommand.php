<?php

declare(strict_types=1);

namespace App\Command\CSV\Patterns;

use App\Entity\PatternUpgrade;
use App\Infrastructure\Helper\CSV;
use App\Infrastructure\Helper\Directory;
use App\Infrastructure\Service\Entity\Patterns\Upgrade;
use App\Infrastructure\Trait\Command\{ConfigureCommand, CSVCommand, DatabaseCommand, InitializeCommand, InteractCommand};
use App\Repository\PatternUpgradeRepository;
use Doctrine\ORM\EntityManagerInterface;
use League\Csv\Exception;
use League\Csv\InvalidArgument;
use League\Csv\UnavailableStream;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Throwable;

#[AsCommand(
    name: 'asphalt:pattern:upgrade',
)]
class UpgradeCommand
{
    use ConfigureCommand, CSVCommand, DatabaseCommand, InitializeCommand, InteractCommand;

    private string $folderRoot;
    private string $folderTarget;
    private string $fileName;
    private array $header;

    public function __construct(
        private readonly ContainerInterface         $container,
        private readonly EntityManagerInterface     $entityManager,
        private readonly LoggerInterface            $logger,
        private readonly ParameterBagInterface      $parameter,
        private readonly PatternUpgradeRepository   $repository,
    )
    {
        ### Init variables
        $this->folderTarget = 'patterns';
        $this->header       = $this->parameter->get('csv.header.pattern.upgrade');
        $this->folderRoot   = $this->parameter->get('database.folders.database.datas');
        $this->fileName     = $this->parameter->get('csv.file.pattern.upgrade');
//        $this->fileName     = 'pattern-upgrade.csv';
//        $this->fileName     = 'pattern-upgrade-export-test.csv';
    }

    /**
     * @throws Throwable
     */
    #[AsCommand(
        name: 'export',
        description: 'Exporte les données pour les Upgrades',
        aliases: ['asphalt-pattern-upgrade-export'],
        hidden: false,
        help: 'Help export',
    )]
    public function export(InputInterface $input, OutputInterface $output):int
    {
        ### Init variables
        $io     = $this->initializeIO($input, $output);
        $result = false;

        ### Make Export
        try {
            ### Get Datas from Database
            // $rows   = $this->repository->export();
            $rows   = $this->entityManager->getRepository(PatternUpgrade::class)->findAll();

            ### Make Directory
            $path   = Directory::makeDirectory($this->folderRoot, $this->folderTarget, true);

            ### Get FilePath
            $csv    = Directory::normalize($path . $this->fileName);

            ### Make File
            $handle = fopen($csv, 'wb');

            // BOM UTF-8 optionnel : utile si vous ouvrez le fichier avec Excel en français
            fwrite($handle, "\xEF\xBB\xBF");

            $delimiter = ';';
            fputcsv($handle, $this->header, $delimiter);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->getSlug(),
                    $row->getStar1()['level'] . '-' . $row->getStar1()['common']['speed'] . '-' . $row->getStar1()['common']['acceleration'] . '-' . $row->getStar1()['rare']['speed'] . '-' . $row->getStar1()['rare']['acceleration'] . '-' . $row->getStar1()['epic']['speed'] . '-' . $row->getStar1()['epic']['acceleration'],
                    $row->getStar2()['level'] . '-' . $row->getStar2()['common']['speed'] . '-' . $row->getStar2()['common']['acceleration'] . '-' . $row->getStar2()['rare']['speed'] . '-' . $row->getStar2()['rare']['acceleration'] . '-' . $row->getStar2()['epic']['speed'] . '-' . $row->getStar2()['epic']['acceleration'],
                    $row->getStar3()['level'] . '-' . $row->getStar3()['common']['speed'] . '-' . $row->getStar3()['common']['acceleration'] . '-' . $row->getStar3()['rare']['speed'] . '-' . $row->getStar3()['rare']['acceleration'] . '-' . $row->getStar3()['epic']['speed'] . '-' . $row->getStar3()['epic']['acceleration'],
                    $row->getStar4()['level'] . '-' . $row->getStar4()['common']['speed'] . '-' . $row->getStar4()['common']['acceleration'] . '-' . $row->getStar4()['rare']['speed'] . '-' . $row->getStar4()['rare']['acceleration'] . '-' . $row->getStar4()['epic']['speed'] . '-' . $row->getStar4()['epic']['acceleration'],
                    $row->getStar5()['level'] . '-' . $row->getStar5()['common']['speed'] . '-' . $row->getStar5()['common']['acceleration'] . '-' . $row->getStar5()['rare']['speed'] . '-' . $row->getStar5()['rare']['acceleration'] . '-' . $row->getStar5()['epic']['speed'] . '-' . $row->getStar5()['epic']['acceleration'],
                    $row->getStar6()['level'] . '-' . $row->getStar6()['common']['speed'] . '-' . $row->getStar6()['common']['acceleration'] . '-' . $row->getStar6()['rare']['speed'] . '-' . $row->getStar6()['rare']['acceleration'] . '-' . $row->getStar6()['epic']['speed'] . '-' . $row->getStar6()['epic']['acceleration'],
                ], $delimiter);
            }

            fclose($handle);
            $result = true;
        } catch (Throwable $e) {
            $this->logger->error($e->getMessage());
        }

        $io->newLine(2);
        $io->success("Les données pour les Upgrades sont exportées");

        return ($result) ? Command::SUCCESS : Command::FAILURE;
    }

    /**
     * @throws \Doctrine\DBAL\Exception
     */
    #[AsCommand(
        name: 'import',
        description: 'Importe les données pour les Upgrades',
        aliases: ['asphalt-pattern-upgrade-import'],
        hidden: false,
        help: 'Help import',
    )]
    public function import(InputInterface $input, OutputInterface $output):int
    {
        ### Init variables
        $result     = false;
        $records    = 0;
        $io         = $this->initializeIO($input, $output);
        $fs         = $this->initializeFileSystem();

        ### Find Last Directory
        $folderRoot = Directory::getLastDirectory($this->folderRoot);

        ### Define Filepath
        $filepath   = Directory::normalize($folderRoot . $this->folderTarget . DIRECTORY_SEPARATOR . $this->fileName);

        /** Start Import */
        if ($fs->exists($filepath)) {
            ### Read CSV File
            try {
                $records = CSV::toArray($filepath);
            } catch (InvalidArgument|UnavailableStream|Exception $e) {
                $this->logger->error($e->getMessage());
            }

            ### Progress Bar Start
            $io->progressStart(count($records));

            ### Handling
            foreach ($records as $record)
            {
                ### Create Entity
                $entity = Upgrade::create($record);

                ### Persist Entity
                $this->entityManager->persist($entity);

                ### Progress Bar +1
                $io->progressAdvance();
            }

            ### Progress Bar Stop
            $io->progressFinish();

            ### Transaction
            $result = $this->transaction($filepath);
            $io->newLine(2);
            $io->success("Les données pour les Upgrades sont importées");
        } else {
            $io->newLine(2);
            $io->error('CSV File does not exist');
            $io->error($filepath);
            $this->logger->error('CSV File does not exist');
            $this->logger->error($filepath);
        }
        /**   End Import */

        return ($result) ? Command::SUCCESS : Command::FAILURE;
    }
}
