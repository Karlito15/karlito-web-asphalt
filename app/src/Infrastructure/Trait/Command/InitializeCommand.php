<?php

declare(strict_types=1);

namespace App\Infrastructure\Trait\Command;

use DateTimeImmutable;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Stopwatch\Stopwatch;

trait InitializeCommand
{
    private DateTimeImmutable $date;
    private Filesystem $fs;
    private Stopwatch $stopwatch;
    private SymfonyStyle $io;

    /**
     * Initialise la commande, les variable $io, $stopwatch & $date
     *
     * @param InputInterface  $input
     * @param OutputInterface $output
     */
    protected function initialize(InputInterface $input, OutputInterface $output): void
    {
        /** PHP Config */
        ini_set("memory_limit", "-1");
        set_time_limit(0);

        /** Init Variables */
        $this->io           = new SymfonyStyle($input, $output);
        $this->stopwatch    = new Stopwatch(true);
        $this->date         = new DateTimeImmutable();
    }

    public function initializeIO(InputInterface $input, OutputInterface $output): SymfonyStyle
    {
        return $this->io = new SymfonyStyle($input, $output);
    }

    public function initializeStopWatch(): Stopwatch
    {
        return $this->stopwatch = new Stopwatch(true);
    }

    public function initializeFileSystem(): Filesystem
    {
        return $this->fs = new Filesystem();
    }

    public function initializeDateTimeImmutable(): DateTimeImmutable
    {
       return  $this->date = new DateTimeImmutable();
    }
}
