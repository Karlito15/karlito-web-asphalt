<?php

declare(strict_types=1);

namespace App\Command\Event;

use App\Entity\GarageApp;
use App\Event\GarageBalanceEvent;
use App\Infrastructure\Trait\Command\InitializeCommand;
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
    description: 'Mets à jour les Dépenses des Voitures',
    hidden: false,
)]
class GarageBalanceCommand extends Command
{
    use InitializeCommand;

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
        $dispatcher = $this->dispatcher;

        ### Get Datas
        $garages   = $manager->getRepository(GarageApp::class)->findBy([], ['id' => 'ASC']);

        $io->newLine();
        foreach ($garages as $garage)
        {
            ### Event
            $dispatcher->dispatch(new GarageBalanceEvent($garage));
        }

        ### Flush
        $manager->flush();
        $manager->clear();

        $io->success('GarageBalance Success');

        return Command::SUCCESS;
    }
}
