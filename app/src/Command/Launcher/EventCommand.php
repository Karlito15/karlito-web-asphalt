<?php

declare(strict_types=1);

namespace App\Command\Launcher;

use App\Infrastructure\Trait\Command\{InitializeCommand, InteractCommand};
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Logger\ConsoleLogger;
use Symfony\Component\Console\Output\OutputInterface;
use Throwable;

#[AsCommand(
    name: 'asphalt:launcher:event',
    description: 'Lance l\'ensemble des commandes Events',
    hidden: false,
    help: ''
)]
class EventCommand extends Command
{
    use InitializeCommand, InteractCommand;

    protected static string $title    = '::::: Event Garage :::::';
    protected static string $help     = 'Mets à jour les Voitures';

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $logger = new ConsoleLogger($output);

        $application = $this->getApplication();
        if ($application) {
            // Setter
            $application->setName('Events');
            $application->setVersion('1.0.1');

            $commands = [
                'asphalt:event:garage',
                'asphalt:event:balance',
                'asphalt:event:progress',
                'asphalt:event:status',
                'asphalt:event:setting:brand',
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
