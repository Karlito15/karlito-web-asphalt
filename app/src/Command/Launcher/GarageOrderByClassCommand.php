<?php

declare(strict_types=1);

namespace App\Command\Launcher;

use App\Entity\GarageApp;
use App\Infrastructure\Helper\CSV;
use App\Infrastructure\Helper\Directory;
use App\Infrastructure\Trait\Command\{ConfigureCommand, CSVCommand, DatabaseCommand, InitializeCommand, InteractCommand};
use Doctrine\ORM\EntityManagerInterface;
use League\Csv\Exception;
use League\Csv\InvalidArgument;
use League\Csv\UnavailableStream;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

#[AsCommand(
    name: 'asphalt:launcher:order:class',
    description: '',
    hidden: false,
    help: ''
)]
class GarageOrderByClassCommand
{
    use ConfigureCommand, CSVCommand, DatabaseCommand, InitializeCommand, InteractCommand;

    const array CLASSNAME = [
      'D',
      'C',
      'B',
      'A',
      'S',
    ];

    private string $folderRoot;

    public function __construct(
        private readonly ContainerInterface     $container,
        private readonly EntityManagerInterface $entityManager,
        private readonly LoggerInterface        $logger,
        private readonly ParameterBagInterface  $parameter,
    )
    {
        ### Init variables
        $this->folderRoot   = $this->parameter->get('database.folders.database.order');
    }

    /**
     * @throws \Doctrine\DBAL\Exception
     */
    public function __invoke(
        InputInterface $input,
        OutputInterface $output,
        #[Argument('Class Name')] string $arg = 'd',
    ): int
    {
        ### Init variables
        $result     = false;
        $io         = $this->initializeIO($input, $output);
        $fs         = $this->initializeFileSystem();
        $manager    = $this->entityManager;
        $letter     = strtoupper($arg);

        shell_exec('clear');

        if (in_array($letter, self::CLASSNAME)) {
            $filename = match ($letter) {
                'D' => 'class-d.csv',
                'C' => 'class-c.csv',
                'B' => 'class-b.csv',
                'A' => 'class-a.csv',
                'S' => 'class-s.csv',
            };
        } else {
            return Command::FAILURE;
        }

        ### Define Filepath
        $filepath   = Directory::canonicalize($this->folderRoot . $filename);

        /** Start Order */
        if ($fs->exists($filepath)) {
            ### Read CSV File
            try {
                $records = CSV::toArray($filepath);

                ### Handling
                foreach ($records as $record)
                {
                    ### Find Entity
                    $entity = $manager->getRepository(GarageApp::class)->findOneBy(['uuid' => $record['UUID']]);

                    if ($entity instanceof GarageApp) {
                        ### Set Data
                        $entity->setOrderCar((int) $record['Order']);

                        ### Persist Entity
                        $this->entityManager->persist($entity);
                    }
                }

                ### Transaction
                $result = $this->transaction($filepath);
                $io->newLine(2);
                $io->success("L'ordre des voitures pour la Class $letter est à jour !");
            } catch (InvalidArgument|UnavailableStream|Exception $e) {
                $this->logger->error($e->getMessage());
            }
        } else {
            $io->newLine(2);
            $io->error('CSV File does not exist');
            $io->error($filepath);
            $this->logger->error('CSV File does not exist');
            $this->logger->error($filepath);
        }
        /**   End Order */

        return ($result) ? Command::SUCCESS : Command::FAILURE;
    }
}
