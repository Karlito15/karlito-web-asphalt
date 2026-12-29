<?php

declare(strict_types=1);

namespace App\Command\Launcher;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'asphalt:launcher:migration',
    description: 'Exporte ou Importe les données en BDD',
    hidden: false,
)]
class MigrationCommand
{
    #[AsCommand(
        name: 'export',
        description: 'Exporte toutes les données de la Base de Données',
        hidden: false,
        help: 'Help Export',
    )]
    public function export(OutputInterface $output): int
    {
        shell_exec('clear');
        exec('php bin/console asphalt:app:event:export', $out);
        exec('php bin/console asphalt:app:garage:export', $out);
        exec('php bin/console asphalt:app:inventory:export', $out);
        exec('php bin/console asphalt:app:mission:export', $out);
        exec('php bin/console asphalt:app:race:export', $out);
        exec('php bin/console asphalt:garage:blueprint:export', $out);
        exec('php bin/console asphalt:garage:rank:export', $out);
        exec('php bin/console asphalt:garage:stat:export', $out);
        exec('php bin/console asphalt:garage:statmax:export', $out);
        exec('php bin/console asphalt:garage:statmin:export', $out);
        exec('php bin/console asphalt:garage:status:export', $out);
        exec('php bin/console asphalt:garage:upgrade:export', $out);
        $output->writeln('Pattern Part');
        exec('php bin/console asphalt:pattern:blueprint:export', $out);
        exec('php bin/console asphalt:pattern:cost:export', $out);
        exec('php bin/console asphalt:pattern:upgrade:export', $out);
        $output->writeln('Race Part');
        exec('php bin/console asphalt:race:mode:export', $out);
        exec('php bin/console asphalt:race:region:export', $out);
        exec('php bin/console asphalt:race:season:export', $out);
        exec('php bin/console asphalt:race:time:export', $out);
        exec('php bin/console asphalt:race:track:export', $out);
        $output->writeln('Setting Part');
        exec('php bin/console asphalt:setting:brand:export', $out);
        exec('php bin/console asphalt:setting:task:export', $out);
        exec('php bin/console asphalt:setting:type:export', $out);
        $output->writeln($out);

        return Command::SUCCESS;
    }

    #[AsCommand(
        name: 'import',
        description: 'Importe toutes les données dans la Base de Données',
        hidden: false,
        help: 'Help Import',
    )]
    public function import(OutputInterface $output): int
    {
        shell_exec('clear');
        exec('php bin/console asphalt:setting:brand:import', $out);
        exec('php bin/console asphalt:setting:task:import', $out);
        exec('php bin/console asphalt:setting:type:import', $out);
        exec('php bin/console asphalt:pattern:blueprint:import', $out);
        exec('php bin/console asphalt:pattern:cost:import', $out);
        exec('php bin/console asphalt:pattern:upgrade:import', $out);
        exec('php bin/console asphalt:race:mode:import', $out);
        exec('php bin/console asphalt:race:region:import', $out);
        exec('php bin/console asphalt:race:season:import', $out);
        exec('php bin/console asphalt:race:time:import', $out);
        exec('php bin/console asphalt:race:track:import', $out);
        exec('php bin/console asphalt:app:event:import', $out);
        exec('php bin/console asphalt:app:garage:import', $out);
        exec('php bin/console asphalt:app:inventory:import', $out);
        exec('php bin/console asphalt:app:mission:import', $out);
        exec('php bin/console asphalt:app:race:import', $out);
        exec('php bin/console asphalt:garage:blueprint:import', $out);
        exec('php bin/console asphalt:garage:rank:import', $out);
        exec('php bin/console asphalt:garage:stat:import', $out);
        exec('php bin/console asphalt:garage:statmax:import', $out);
        exec('php bin/console asphalt:garage:statmin:import', $out);
        exec('php bin/console asphalt:garage:status:import', $out);
        exec('php bin/console asphalt:garage:upgrade:import', $out);
        $output->writeln($out);

        return Command::SUCCESS;
    }
}
