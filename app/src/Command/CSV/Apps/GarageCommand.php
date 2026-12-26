<?php

declare(strict_types=1);

namespace App\Command\CSV\Apps;

use App\Infrastructure\Helper\CSV;
use App\Infrastructure\Helper\Directory;
use App\Infrastructure\Service\Entity\Apps\Garage;
use App\Infrastructure\Trait\Command\{ConfigureCommand, CSVCommand, DatabaseCommand, InitializeCommand, InteractCommand};
use App\Repository\GarageAppRepository;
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

#[AsCommand(name: 'asphalt:app:garage')]
class GarageCommand
{
    use ConfigureCommand, CSVCommand, DatabaseCommand, InitializeCommand, InteractCommand;

    private string $folderRoot;
    private string $folderTarget;
    private string $fileName;
    private array $header;

    public function __construct(
        private readonly ContainerInterface     $container,
        private readonly EntityManagerInterface $entityManager,
        private readonly LoggerInterface        $logger,
        private readonly ParameterBagInterface  $parameter,
        private readonly GarageAppRepository    $repository,
    )
    {
        ### Init variables
        $this->folderTarget = 'apps';
        $this->header       = $this->parameter->get('csv.header.app.garage');
        $this->folderRoot   = $this->parameter->get('database.folders.database.datas');
        $this->fileName     = $this->parameter->get('csv.file.app.garage');
    }

    /**
     * @throws Throwable
     */
    #[AsCommand(
        name: 'export',
        description: 'Exporte les données pour les Garages',
        aliases: ['asphalt-app-garage-export'],
        hidden: false,
        help: 'Help export',
    )]
    public function export(InputInterface $input, OutputInterface $output):int
    {
        ### Init variables
        $io     = $this->initializeIO($input, $output);

        ### Make Export
        $result = $this->exportFromDBtoCSV($this->folderRoot);
        $io->newLine(2);
        $io->success("Les données pour le Garage sont exportées");

        return ($result) ? Command::SUCCESS : Command::FAILURE;
    }

    /**
     * @throws \Doctrine\DBAL\Exception
     */
    #[AsCommand(
        name: 'import',
        description: 'Importe les données pour les Garages',
        aliases: ['asphalt-app-garage-import'],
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

            ### Garage App
            ### Progress Bar Start
            $io->progressStart(count($records));
            ### Handling
            foreach ($records as $record)
            {
                ### Create Entity
                $entity = Garage::createGarage($this->entityManager, $record);

                ### Persist Entity
                $this->entityManager->persist($entity);

                ### Progress Bar +1
                $io->progressAdvance();
            }
            ### Progress Bar Stop
            $io->progressFinish();
            ### Transaction
            $this->transaction($filepath);

            ### Balance
            ### Progress Bar Start
            $io->progressStart(count($records));
            foreach ($records as $record)
            {
                ### Create Entity
                $Amount     = Garage::createBalanceAmount($this->entityManager, $record);
                $Due        = Garage::createBalanceDue($this->entityManager, $record);
                $Paid       = Garage::createBalancePaid($this->entityManager, $record);
                $Gauntlet   = Garage::createGauntlet($this->entityManager, $record);
                $Progress   = Garage::createProgress($this->entityManager, $record);

                ### Persist Entity
                $this->entityManager->persist($Amount);
                $this->entityManager->persist($Due);
                $this->entityManager->persist($Paid);
                $this->entityManager->persist($Gauntlet);
                $this->entityManager->persist($Progress);

                ### Progress Bar +1
                $io->progressAdvance();
            }
            ### Progress Bar Stop
            $io->progressFinish();
            ### Transaction
            $result = $this->transaction($filepath);

            $io->newLine(2);
            $io->success("Les données pour le Garage sont importées");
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
