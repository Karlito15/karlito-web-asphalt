<?php

declare(strict_types=1);

namespace App\Command\Launcher;

use App\Infrastructure\Trait\Command\InitializeCommand;
use App\Infrastructure\Trait\Command\InteractCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Logger\ConsoleLogger;
use Symfony\Component\Console\Output\OutputInterface;
use Throwable;

#[AsCommand(
    name: 'asphalt:launcher:migration:import',
    description: 'Importe toutes les données de la Base de Données',
    hidden: false,
)]
class MigrationImportCommand extends Command
{
    use InitializeCommand, InteractCommand;

    protected static string $title    = '::::::::: Migration :::::::::';
    protected static string $help     = 'Importe de la Base de Données';

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $logger = new ConsoleLogger($output);

        $application = $this->getApplication();
        if ($application) {
            // Setter
            $application->setName('Imports');
            $application->setVersion('1.0.1');

            ### /!\ L'ordre des commandes doit être respecté /!\ ###
            $commands = [
                'asphalt:setting:brand:import',
                'asphalt:setting:task:import',
                'asphalt:setting:type:import',
                'asphalt:pattern:blueprint:import',
                'asphalt:pattern:cost:import',
                'asphalt:pattern:upgrade:import',
                'asphalt:race:mode:import',
                'asphalt:race:region:import',
                'asphalt:race:season:import',
                'asphalt:race:time:import',
                'asphalt:race:track:import',
                'asphalt:app:event:import',
                'asphalt:app:garage:import',
                'asphalt:app:inventory:import',
                'asphalt:app:mission:import',
                'asphalt:app:race:import',
                'asphalt:garage:status:import',
                'asphalt:garage:blueprint:import',
                'asphalt:garage:rank:import',
                'asphalt:garage:stat:import',
                'asphalt:garage:statmax:import',
                'asphalt:garage:statmin:import',
                'asphalt:garage:upgrade:import',
            ];

            foreach ($commands as $command) {
                ### the command name is passed as first argument
                $import = new ArrayInput(['command' => $command]);
                ### disable interactive behavior for the greet command
                $import->setInteractive(false);
                // Run
                try {
                    $application->doRun($import, $output);
                } catch (Throwable $e) {
                    $logger->error($e->getMessage());
                }
            }
        }

        return Command::SUCCESS;
    }
}
