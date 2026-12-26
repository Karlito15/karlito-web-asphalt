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
    name: 'asphalt:asec:pattern',
    hidden: false
)]
class PatternCommand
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
        description: "Extrait les données des Patterns Blueprint",
        aliases: ['a:a:g:b'],
    )]
    public function extractBlueprints(InputInterface $input, OutputInterface $output): int
    {
        ### Init variables
        $io         = $this->initializeIO($input, $output);
        $rows       = [];
        $folder     = $this->getFolderRoot();
        $filenames  = $this->getFileList();

        ### On récupère le Header du CSV
        $rowsHeader     = $this->parameter->get('csv.header.pattern.blueprint');

        // shuffle($urls);
        $count      = 0;

        /** Datas */
        $io->title('Extrait les données des Patterns Blueprint');

        foreach ($filenames as $datas) {
            ### On récupère les données de la page
            $file   = $this->getFilePath($folder . DIRECTORY_SEPARATOR . $datas["filename"]);
            $string = $this->filesystem->readFile($file);

            try {
                ### On transfère le JSON au DTO
                $json   = $this->serializer->deserialize($string, CarDTO::class . '[]', 'json');
                /** @var CarDTO $carDTO */
                $carDTO = $json[0];

                /** Stats Datas */
                // Patterns Blueprint
                $rows[] = Asec::getBlueprintDatas($carDTO);

                /** Counts */
                $count++;
                // if ($count === 3) {break;}
            } catch (ExceptionInterface $e) {
                $this->logger->error($e->getMessage());
            }
        }

        ### CSV Export
        $csvDir = Directory::normalize($this->parameter->get('asec.folders.csv'));
        arsort($rows);
        $first  = ['SlugBpt' => '00-00-00-00-00-00|000', 'Star1' => '0', 'Star2' => '0', 'Star3' => '0', 'Star4' => '0', 'Star5' => '0', 'Star6' => '0', 'Total' => '000'];
        array_unshift($rows, $first);
        try {
            /** Cars Datas */
            CSV::toFile(
                filepath: $csvDir . 'pattern-blueprint.csv',
                header: $rowsHeader,
                records: Asec::unique_multi_array($rows, 'SlugBpt')
            );
        } catch (CannotInsertRecord|Throwable|Exception|UnavailableStream|InvalidArgument $e) {
            $this->logger->error($e->getMessage());
        }

        return Command::SUCCESS;
    }

    #[AsCommand(
        name: 'cost',
        description: "Extrait les données des Patterns Costs",
        aliases: ['a:a:g:b'],
    )]
    public function extractCosts(InputInterface $input, OutputInterface $output): int
    {
        ### Init variables
        $io         = $this->initializeIO($input, $output);
        $rows       = [];
        $folder     = $this->getFolderRoot();
        $filenames  = $this->getFileList();

        ### On récupère le Header du CSV
        $rowsHeader     = $this->parameter->get('csv.header.pattern.cost');

        // shuffle($urls);
        $count      = 0;

        /** Datas */
        $io->title('Extrait les données des Patterns Costs');

        foreach ($filenames as $datas) {
            ### On récupère les données de la page
            $file   = $this->getFilePath($folder . DIRECTORY_SEPARATOR . $datas["filename"]);
            $string = $this->filesystem->readFile($file);

            try {
                ### On transfère le JSON au DTO
                $json   = $this->serializer->deserialize($string, CarDTO::class . '[]', 'json');
                /** @var CarDTO $carDTO */
                $carDTO = $json[0];

                /** Stats Datas */
                // Car
                // Patterns Costs
                $rows[] = Asec::getCostDatas($carDTO);

                /** Counts */
                $count++;
                // if ($count === 3) {break;}
            } catch (ExceptionInterface $e) {
                $this->logger->error($e->getMessage());
            }
        }

        ### CSV Export
        $csvDir = Directory::normalize($this->parameter->get('asec.folders.csv'));
        arsort($rows);
        $first  = [
            'SlugCost' => '0-0-0000000',
            'Level01' => null, 'Level02' => null, 'Level03' => null, 'Level04' => null, 'Level05' => null,
            'Level06' => null, 'Level07' => null, 'Level08' => null, 'Level09' => null, 'Level10' => null,
            'Level11' => null, 'Level12' => null, 'Level13' => null,
            'Common' => null, 'Rare' => null, 'Epic' => null,
        ];
        array_unshift($rows, $first);
        try {
            /** Cars Datas */
            CSV::toFile(
                filepath: $csvDir . 'pattern-cost.csv',
                header: $rowsHeader,
                records: Asec::unique_multi_array($rows, 'SlugCost')
            );
        } catch (CannotInsertRecord|Throwable|Exception|UnavailableStream|InvalidArgument $e) {
            $this->logger->error($e->getMessage());
        }

        return Command::SUCCESS;
    }

    #[AsCommand(
        name: 'upgrade',
        description: "Extrait les données des Patterns Upgrades",
        aliases: ['a:a:g:b'],
    )]
    public function extractUpgrades(InputInterface $input, OutputInterface $output): int
    {
        ### Init variables
        $io         = $this->initializeIO($input, $output);
        $rows       = [];
        $folder     = $this->getFolderRoot();
        $filenames  = $this->getFileList();

        ### On récupère le Header du CSV
        $rowsHeader = $this->parameter->get('csv.header.pattern.upgrade');

        // shuffle($urls);
        $count      = 0;

        /** Datas */
        $io->title('Extrait les données des Patterns Upgrades');

        foreach ($filenames as $datas) {
            ### On récupère les données de la page
            $file   = $this->getFilePath($folder . DIRECTORY_SEPARATOR . $datas["filename"]);
            $string = $this->filesystem->readFile($file);

            try {
                ### On transfère le JSON au DTO
                $json   = $this->serializer->deserialize($string, CarDTO::class . '[]', 'json');
                /** @var CarDTO $carDTO */
                $carDTO = $json[0];

                /** Stats Datas */
                // Patterns Upgrades
                $rows[] = Asec::getUpgradeDatas($carDTO);

                /** Counts */
                $count++;
                // if ($count === 3) {break;}
            } catch (ExceptionInterface $e) {
                $this->logger->error($e->getMessage());
            }
        }

        ### CSV Export
        $csvDir = Directory::normalize($this->parameter->get('asec.folders.csv'));
        arsort($rows);
        $first  = [
            'SlugUpg'   => '0-0-00000000',
            'Star1'     => '------',
            'Star2'     => '------',
            'Star3'     => '------',
            'Star4'     => '------',
            'Star5'     => '------',
            'Star6'     => '------',
        ];
        array_unshift($rows, $first);
        try {
            /** Cars Datas */
            CSV::toFile(
                filepath: $csvDir . 'pattern-upgrade.csv',
                header: $rowsHeader,
                records: Asec::unique_multi_array($rows, 'SlugUpg')
//                records: $rows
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
