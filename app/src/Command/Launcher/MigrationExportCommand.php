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
    name: 'asphalt:launcher:migration:export',
    description: 'Exporte toutes les données de la Base de Données',
    hidden: false,
)]
class MigrationExportCommand extends Command
{
    use InitializeCommand, InteractCommand;

    protected static string $title    = '::::::::: Migration :::::::::';
    protected static string $help     = 'Exporte de la Base de Données';

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $logger = new ConsoleLogger($output);

        $application = $this->getApplication();
        if ($application) {
            // Setter
            $application->setName('Exports');
            $application->setVersion('1.0.1');

            $commands = [
                'asphalt:app:event:export',
                'asphalt:app:garage:export',
                'asphalt:app:inventory:export',
                'asphalt:app:mission:export',
                'asphalt:app:race:export',
                'asphalt:garage:blueprint:export',
                'asphalt:garage:rank:export',
                'asphalt:garage:stat:export',
                'asphalt:garage:statmax:export',
                'asphalt:garage:statmin:export',
                'asphalt:garage:status:export',
                'asphalt:garage:upgrade:export',
                'asphalt:pattern:blueprint:export',
                'asphalt:pattern:cost:export',
                'asphalt:pattern:upgrade:export',
                'asphalt:race:mode:export',
                'asphalt:race:region:export',
                'asphalt:race:season:export',
                'asphalt:race:time:export',
                'asphalt:race:track:export',
                'asphalt:setting:brand:export',
                'asphalt:setting:task:export',
                'asphalt:setting:type:export'
            ];

            foreach ($commands as $command) {
                ### the command name is passed as first argument
                $export = new ArrayInput(['command' => $command]);
                ### disable interactive behavior for the greet command
                $export->setInteractive(false);
                // Run
                try {
                    $application->doRun($export, $output);
                } catch (Throwable $e) {
                    $logger->error($e->getMessage());
                }
            }
        }

        return Command::SUCCESS;
    }
}
