<?php

declare(strict_types=1);

namespace App\Command\Database;

use App\Entity\EventApp;
use App\Entity\{GarageApp, GarageBalanceAmount, GarageBalanceDue, GarageBalancePaid, GarageBlueprint, GarageGauntletRate,
    GarageProgress, GarageRank, GarageStatCurrent, GarageStatMax, GarageStatMin, GarageStatus, GarageUpgrade};
use App\Entity\InventoryApp;
use App\Entity\MissionApp;
use App\Entity\{PatternBlueprint, PatternCost, PatternUpgrade};
use App\Entity\{RaceApp, RaceMode, RaceRegion, RaceSeason, RaceTime, RaceTrack};
use App\Entity\{SettingBrand, SettingTask, SettingType};
use App\Infrastructure\Trait\Command\{ConfigureCommand, DatabaseCommand, InitializeCommand, InteractCommand};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'asphalt:database:truncate',
    description: 'Vide la base de données',
    aliases: ['asphalt-database-truncate'],
    hidden: false,
)]
class TruncateCommand extends Command
{
    use ConfigureCommand, DatabaseCommand, InitializeCommand, InteractCommand;

    protected static string $title = '::::: TruncateCommand Tables :::::';
    protected static string $help  = 'Vide la base de données';


    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    )
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        ### Init variables
        $io         = new SymfonyStyle($input, $output);
        $em         = $this->entityManager;
        $connection = $em->getConnection();

        ### Execution time : start
        $this->stopwatch->start(self::$title);

        ### TruncateCommand
        $connection->executeQuery('SET FOREIGN_KEY_CHECKS = 0');
        $this->truncateTable($io, GarageApp::class);
        $this->truncateTable($io, EventApp::class);
        $this->truncateTable($io, InventoryApp::class);
        $this->truncateTable($io, MissionApp::class);
        $this->truncateTable($io, RaceApp::class);
        $this->truncateTable($io, RaceMode::class);
        $this->truncateTable($io, RaceRegion::class);
        $this->truncateTable($io, RaceSeason::class);
        $this->truncateTable($io, RaceTime::class);
        $this->truncateTable($io, RaceTrack::class);
        $this->truncateTable($io, PatternBlueprint::class);
        $this->truncateTable($io, PatternCost::class);
        $this->truncateTable($io, PatternUpgrade::class);
        $this->truncateTable($io, SettingBrand::class);
        $this->truncateTable($io, SettingTask::class);
        $this->truncateTable($io, SettingType::class);
        $this->truncateTable($io, GarageBalanceAmount::class);
        $this->truncateTable($io, GarageBalanceDue::class);
        $this->truncateTable($io, GarageBalancePaid::class);
        $this->truncateTable($io, GarageBlueprint::class);
        $this->truncateTable($io, GarageGauntletRate::class);
        $this->truncateTable($io, GarageProgress::class);
        $this->truncateTable($io, GarageRank::class);
        $this->truncateTable($io, GarageStatCurrent::class);
        $this->truncateTable($io, GarageStatMax::class);
        $this->truncateTable($io, GarageStatMin::class);
        $this->truncateTable($io, GarageStatus::class);
        $this->truncateTable($io, GarageUpgrade::class);
//        $this->truncateTable($io, StatisticalGarage::class);
//        $this->truncateTable($io, StatisticalRace::class);
        $connection->executeQuery('SET FOREIGN_KEY_CHECKS = 1');

        ### Execution time : stop
        $event      = $this->stopwatch->stop(self::$title);
        $duration   = $event->getDuration() / 1000;

        ### Resume
        // self::resume($this->io, $duration);

        ### Conclusion
        $io->comment('Execution Time : ' . $duration);
        $io->success('La base de données est vide');

        return Command::SUCCESS;
    }
}
