<?php

namespace App\Command;

use App\Entity\GarageApp;
use App\Entity\GarageBlueprint;
use App\Entity\GarageStatCurrent;
use App\Entity\GarageUpgrade;
use App\Infrastructure\Helper\CSV;
use App\Infrastructure\Helper\Directory;
use App\Infrastructure\Trait\Command\ConfigureCommand;
use App\Infrastructure\Trait\Command\CSVCommand;
use App\Infrastructure\Trait\Command\DatabaseCommand;
use App\Infrastructure\Trait\Command\InitializeCommand;
use App\Infrastructure\Trait\Command\InteractCommand;
use App\Repository\GarageAppRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

#[AsCommand(
    name: 'A9:test',
    description: '',
)]
class TestCommand
{
    use ConfigureCommand, CSVCommand, DatabaseCommand, InitializeCommand, InteractCommand;

    public function __construct(
        private readonly ContainerInterface     $container,
        private readonly EntityManagerInterface $entityManager,
        private readonly LoggerInterface        $logger,
        private readonly ParameterBagInterface  $parameter,
        private readonly GarageAppRepository    $repository,
    )
    {}

    public function __invoke(SymfonyStyle $io): int
    {
        $A = $this->repository->countByClass('A');
        $B = $this->repository->countByClass('B');
        $C = $this->repository->countByClass('C');
        $D = $this->repository->countByClass('D');
        $S = $this->repository->countByClass('S');
        $T = $this->repository->countByClass('T');
        $io->write([$A, $B, $C, $D, $S, $T], true);

        return Command::SUCCESS;
    }
}
