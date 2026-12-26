<?php

declare(strict_types=1);

namespace App\Command\Event;

use App\Entity\GarageApp;
use App\Event\GarageBalanceEvent;
use App\Infrastructure\Trait\Command\{ConfigureCommand, InitializeCommand, InteractCommand};
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

#[AsCommand(
    name: 'asphalt:event:balance',
    description: 'Mets à jour les Voitures',
    aliases: ['asphalt-event-balance'],
    hidden: false,
)]
class GarageBalanceCommand extends Command
{
    use ConfigureCommand, InitializeCommand, InteractCommand;

    protected static string $title    = '::::: Event Status :::::';
    protected static string $help     = 'Mets à jour les Voitures';

    public function __construct(
        private readonly ContainerInterface         $container,
        private readonly EntityManagerInterface     $entityManager,
        private readonly EventDispatcherInterface   $dispatcher,
        private readonly LoggerInterface            $logger,
        private readonly ParameterBagInterface      $parameter,
    )
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        ### Init variables
        $io         = $this->io;
        $manager    = $this->entityManager;
        $stopwatch  = $this->stopwatch;
        $dispatcher = $this->dispatcher;

        ### Execution time : start
        $stopwatch->start(self::$title);

        ### Get Datas
        $garages   = $manager->getRepository(GarageApp::class)->findBy([], ['id' => 'ASC']);

        $io->newLine();
        foreach ($garages as $garage)
        {
            ### Event
            $dispatcher->dispatch(new GarageBalanceEvent($garage, $output));
        }

        ### Flush
        $manager->flush();
        $manager->clear();

        $io->success('Mise à Jour des Voitures Terminée !');

        return Command::SUCCESS;
    }
}
