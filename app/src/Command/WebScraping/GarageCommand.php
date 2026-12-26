<?php

declare(strict_types=1);

namespace App\Command\WebScraping;

use App\Infrastructure\DTO\Asec\CarDTO;
use App\Infrastructure\Helper\Asec;
use App\Infrastructure\Helper\CSV;
use App\Infrastructure\Helper\Directory;
use App\Infrastructure\Trait\Command\InitializeCommand;
use League\Csv\CannotInsertRecord;
use League\Csv\Exception;
use League\Csv\InvalidArgument;
use League\Csv\UnavailableStream;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Serializer\Exception\ExceptionInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Throwable;

#[AsCommand(
    name: 'asphalt:asec:garage',
    hidden: false
)]
class GarageCommand
{
    use InitializeCommand;

    public function __construct(
        private readonly Filesystem             $filesystem,
        private readonly LoggerInterface        $logger,
        private readonly ParameterBagInterface  $parameter,
        private readonly SerializerInterface    $serializer,
    ) {}

    #[AsCommand(
        name: 'blueprint',
        description: "Extrait les données des Blueprints",
        aliases: ['a:a:g:b'],
    )]
    public function extractBlueprints(InputInterface $input, OutputInterface $output): int
    {
        ### Init variables
        $io         = $this->initializeIO($input, $output);
        $rows       = [];
        $carHeader  = ['Slug', 'Brand', 'Model'];
        $folder     = $this->getFolderRoot();
        $filenames  = $this->getFileList();

        ### On récupère le Header du CSV
        $Header  = $this->parameter->get('csv.header.pattern.blueprint');
        $rowsHeader = array_merge($carHeader, $Header);

        $count      = 0;

        /** Datas */
        $io->title('Extrait les données des Blueprints');

        foreach ($filenames as $datas) {
            ### On récupère les données de la page
            $file   = $this->getFilePath($folder . DIRECTORY_SEPARATOR . $datas["filename"]);
            $string = $this->filesystem->readFile($file);

            try {
                ### On transfère le JSON au DTO
                $json = $this->serializer->deserialize($string, CarDTO::class . '[]', 'json');
                /** @var CarDTO $carDTO */
                $carDTO = $json[0];

                /** Stats Datas */
                // Car
                $car    = [Asec::getGarageSlug($carDTO), $carDTO->getBrand(), $carDTO->getModel()];
                // Blueprints
                $datas  = Asec::getBlueprintDatas($carDTO);
                $rows[] = array_merge($car, $datas);

                /** Counts */
                $count++;
                // if ($count === 3) {break;}
            } catch (ExceptionInterface $e) {
                $this->logger->error($e->getMessage());
            }
        }

        ### CSV Export
        $csvDir = Directory::normalize($this->parameter->get('asec.folders.csv'));
        asort($rows);
        try {
            /** Cars Datas */
            CSV::toFile(
                filepath: $csvDir . 'garage-blueprint.csv',
                header: $rowsHeader,
                records: $rows
            );
        } catch (CannotInsertRecord|Throwable|Exception|UnavailableStream|InvalidArgument $e) {
            $this->logger->error($e->getMessage());
        }

        return Command::SUCCESS;
    }

    #[AsCommand(
        name: 'cost',
        description: "Extrait les données des Costs",
        aliases: ['a:a:g:b'],
    )]
    public function extractCosts(InputInterface $input, OutputInterface $output): int
    {
        ### Init variables
        $io         = $this->initializeIO($input, $output);
        $rows       = [];
        $carHeader  = ['Slug', 'Brand', 'Model'];
        $folder     = $this->getFolderRoot();
        $filenames  = $this->getFileList();

        ### On récupère le Header du CSV
        $Header  = $this->parameter->get('csv.header.pattern.cost');
        $rowsHeader = array_merge($carHeader, $Header);

        $count      = 0;

        /** Datas */
        $io->title('Extrait les données des Costs');

        foreach ($filenames as $datas) {
            ### On récupère les données de la page
            $file   = $this->getFilePath($folder . DIRECTORY_SEPARATOR . $datas["filename"]);
            $string = $this->filesystem->readFile($file);

            try {
                ### On transfère le JSON au DTO
                $json = $this->serializer->deserialize($string, CarDTO::class . '[]', 'json');
                /** @var CarDTO $carDTO */
                $carDTO = $json[0];

                /** Stats Datas */
                // Car
                $car    = [Asec::getGarageSlug($carDTO), $carDTO->getBrand(), $carDTO->getModel()];
                // Costs
                $datas  = Asec::getCostDatas($carDTO);
                $rows[] = array_merge($car, $datas);

                /** Counts */
                $count++;
                // if ($count === 3) {break;}
            } catch (ExceptionInterface $e) {
                $this->logger->error($e->getMessage());
            }
        }

        ### CSV Export
        $csvDir = Directory::normalize($this->parameter->get('asec.folders.csv'));
        asort($rows);
        try {
            /** Cars Datas */
            CSV::toFile(
                filepath: $csvDir . 'garage-cost.csv',
                header: $rowsHeader,
                records: $rows
            );
        } catch (CannotInsertRecord|Throwable|Exception|UnavailableStream|InvalidArgument $e) {
            $this->logger->error($e->getMessage());
        }

        return Command::SUCCESS;
    }

    #[AsCommand(
        name: 'rank',
        description: "Extrait les données des Ranks",
        aliases: ['a:a:g:b'],
    )]
    public function extractRanks(InputInterface $input, OutputInterface $output): int
    {
        ### Init variables
        $io         = $this->initializeIO($input, $output);
        $rows       = [];
        $carHeader  = ['Slug', 'Brand', 'Model'];
        $folder     = $this->getFolderRoot();
        $filenames  = $this->getFileList();

        ### On récupère le Header du CSV
        $Header  = $this->parameter->get('csv.header.pattern.rank');
        $rowsHeader = array_merge($carHeader, $Header);

        $count      = 0;

        /** Datas */
        $io->title('Extrait les données des Ranks');

        foreach ($filenames as $datas) {
            ### On récupère les données de la page
            $file   = $this->getFilePath($folder . DIRECTORY_SEPARATOR . $datas["filename"]);
            $string = $this->filesystem->readFile($file);

            try {
                ### On transfère le JSON au DTO
                $json = $this->serializer->deserialize($string, CarDTO::class . '[]', 'json');
                /** @var CarDTO $carDTO */
                $carDTO = $json[0];

                /** Stats Datas */
                // Car
                $car    = [Asec::getGarageSlug($carDTO), $carDTO->getBrand(), $carDTO->getModel()];
                // Ranks
                $datas  = Asec::getRankDatas($carDTO);
                $rows[] = array_merge($car, $datas);

                /** Counts */
                $count++;
                // if ($count === 3) {break;}
            } catch (ExceptionInterface $e) {
                $this->logger->error($e->getMessage());
            }
        }

        ### CSV Export
        $csvDir = Directory::normalize($this->parameter->get('asec.folders.csv'));
        asort($rows);
        try {
            /** Cars Datas */
            CSV::toFile(
                filepath: $csvDir . 'garage-rank.csv',
                header: $rowsHeader,
                records: $rows
            );
        } catch (CannotInsertRecord|Throwable|Exception|UnavailableStream|InvalidArgument $e) {
            $this->logger->error($e->getMessage());
        }

        return Command::SUCCESS;
    }

    #[AsCommand(
        name: 'stat',
        description: "Extrait les données des Stats",
        aliases: ['a:a:g:b'],
    )]
    public function extractStats(InputInterface $input, OutputInterface $output): int
    {
        ### Init variables
        $io         = $this->initializeIO($input, $output);
        $rows       = [];
        $carHeader  = ['Slug', 'Brand', 'Model'];
        $folder     = $this->getFolderRoot();
        $filenames  = $this->getFileList();

        ### On récupère le Header du CSV
        $minHeader  = ['MinSpeed', 'MinAcceleration', 'MinHandling', 'MinNitro',];
        $maxHeader  = ['MaxSpeed', 'MaxAcceleration', 'MaxHandling', 'MaxNitro',];
        $rowsHeader = array_merge($carHeader, $minHeader, $maxHeader);

        $count      = 0;

        /** Datas */
        $io->title('Extrait les données des Stats');

        foreach ($filenames as $datas) {
            ### On récupère les données de la page
            $file   = $this->getFilePath($folder . DIRECTORY_SEPARATOR . $datas["filename"]);
            $string = $this->filesystem->readFile($file);

            try {
                ### On transfère le JSON au DTO
                $json = $this->serializer->deserialize($string, CarDTO::class . '[]', 'json');
                /** @var CarDTO $carDTO */
                $carDTO = $json[0];

                /** Stats Datas */
                // Car
                $car    = [Asec::getGarageSlug($carDTO), $carDTO->getBrand(), $carDTO->getModel()];
                // Stat Min
                $min    = Asec::getStatMinDatas($carDTO);
                // Stat Max
                $max    = Asec::getStatMaxDatas($carDTO);
                $rows[] = array_merge($car, $min, $max);

                /** Counts */
                $count++;
                // if ($count === 3) {break;}
            } catch (ExceptionInterface $e) {
                $this->logger->error($e->getMessage());
            }
        }

        ### CSV Export
        $csvDir = Directory::normalize($this->parameter->get('asec.folders.csv'));
        asort($rows);
        try {
            /** Cars Datas */
            CSV::toFile(
                filepath: $csvDir . 'garage-stats.csv',
                header: $rowsHeader,
                records: $rows
            );
        } catch (CannotInsertRecord|Throwable|Exception|UnavailableStream|InvalidArgument $e) {
            $this->logger->error($e->getMessage());
        }

        return Command::SUCCESS;
    }

    #[AsCommand(
        name: 'upgrade',
        description: "Extrait les données des Upgrades",
        aliases: ['a:a:g:b'],
    )]
    public function extractUpgrades(InputInterface $input, OutputInterface $output): int
    {
        ### Init variables
        $io         = $this->initializeIO($input, $output);
        $rows       = [];
        $carHeader  = ['Slug', 'Brand', 'Model'];
        $folder     = $this->getFolderRoot();
        $filenames  = $this->getFileList();

        ### On récupère le Header du CSV
        $Header     = $this->parameter->get('csv.header.pattern.upgrade');
        $rowsHeader = array_merge($carHeader, $Header);

        $count      = 0;

        /** Datas */
        $io->title('Extrait les données des Upgrades');

        foreach ($filenames as $datas) {
            ### On récupère les données de la page
            $file   = $this->getFilePath($folder . DIRECTORY_SEPARATOR . $datas["filename"]);
            $string = $this->filesystem->readFile($file);

            try {
                ### On transfère le JSON au DTO
                $json = $this->serializer->deserialize($string, CarDTO::class . '[]', 'json');
                /** @var CarDTO $carDTO */
                $carDTO = $json[0];

                /** Stats Datas */
                // Car
                $car    = [Asec::getGarageSlug($carDTO), $carDTO->getBrand(), $carDTO->getModel()];
                // Upgrades
                $datas  = Asec::getUpgradeDatas($carDTO);
                $rows[] = array_merge($car, $datas);

                /** Counts */
                $count++;
                // if ($count === 3) {break;}
            } catch (ExceptionInterface $e) {
                $this->logger->error($e->getMessage());
            }
        }

        ### CSV Export
        $csvDir = Directory::normalize($this->parameter->get('asec.folders.csv'));
        asort($rows);
        try {
            /** Cars Datas */
            CSV::toFile(
                filepath: $csvDir . 'garage-upgrade.csv',
                header: $rowsHeader,
                records: $rows
            );
        } catch (CannotInsertRecord|Throwable|Exception|UnavailableStream|InvalidArgument $e) {
            $this->logger->error($e->getMessage());
        }

        return Command::SUCCESS;
    }

    /** PRIVATE METHOD */

    /**
     * On récupère le dossier des datas
     *
     * @return string
     */
    private function getFolderRoot(): string
    {
        return Directory::canonicalize($this->parameter->get('asec.folders.html'));
    }

    /**
     * On récupère la liste des fichiers
     *
     * @return array
     */
    private function getFileList(): array
    {
        return $this->parameter->get('asec.url.files');
    }

    /**
     * On récupère la liste des fichiers
     *
     * @param string $path
     *
     * @return string
     */
    private function getFilePath($path): string
    {
        return Directory::canonicalize($path);
    }
}
