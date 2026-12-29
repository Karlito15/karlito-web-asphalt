<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\GarageApp;
use App\Entity\GarageBalanceAmount;
use App\Entity\GarageBalanceDue;
use App\Entity\GarageBalancePaid;
use App\Entity\GarageBlueprint;
use App\Entity\GarageGauntletRate;
use App\Entity\GarageProgress;
use App\Entity\GarageRank;
use App\Entity\GarageStatCurrent;
use App\Entity\GarageStatMax;
use App\Entity\GarageStatMin;
use App\Entity\GarageStatus;
use App\Entity\GarageUpgrade;
use App\Entity\PatternBlueprint;
use App\Entity\PatternCost;
use App\Entity\PatternUpgrade;
use App\Entity\SettingBrand;
use App\Enum\SettingClass;
use App\Infrastructure\DTO\Asec\CarDTO;
use App\Infrastructure\Helper\Asec;
use App\Infrastructure\Helper\CSV;
use App\Infrastructure\Helper\Directory;
use App\Infrastructure\Trait\Command\ConfigureCommand;
use App\Infrastructure\Trait\Command\DatabaseCommand;
use App\Infrastructure\Trait\Command\InitializeCommand;
use App\Infrastructure\Trait\Command\InteractCommand;
use Doctrine\DBAL\Exception;
use Doctrine\ORM\EntityManagerInterface;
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

#[AsCommand(
    name: 'asphalt:asec:migration',
    hidden: false
)]
class MigrationCommand extends Command
{
    use ConfigureCommand, DatabaseCommand, InitializeCommand, InteractCommand;

    protected static string $title = '::::: MigrationCommand :::::';
    protected static string $help  = 'on remplit la base de données';
    CONST array ARCHIVED = [
        'brabham-bt62',
        'inferno-automobili-inferno',
        'inferno-automobili-settimo-cerchio',
        'infinity-project-black-s',
        'mazzanti-evantra-millecavalli',
    ] ;

    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly Filesystem             $filesystem,
        private readonly LoggerInterface        $logger,
        private readonly ParameterBagInterface  $parameter,
        private readonly SerializerInterface    $serializer,
    ) {
        parent::__construct();
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     * @throws Exception
     * @throws InvalidArgument
     * @throws UnavailableStream
     * @throws \League\Csv\Exception
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        ### Init variables
        /** @var CarDTO $carDTO */
        $io         = $this->initializeIO($input, $output);
        $folder     = $this->getFolderRoot();
        $filenames  = $this->getFileList();

        ### Output
        $csvDir         = Directory::normalize('E:/Symfony/Karlito-Web/A9/documents/database/Migration/');
        $settingBrand   = $csvDir . 'migration-setting-brand.csv';
        $garage         = $csvDir . 'migration-garage.csv';

        /** BDD */
        system('clear');
        shell_exec("php bin/console doctrine:cache:clear-metadata");
        shell_exec("php bin/console doctrine:cache:clear-query");
        shell_exec("php bin/console doctrine:cache:clear-result");

        $io->title('On vide la BDD');
        $this->truncateDB();

        /** SettingBrand */
        $this->settingBrand($settingBrand, $filenames, $folder);

        /** Garage */
        $this->garage($garage, $filenames, $folder);

        /** Garage NAS DATAS */
        $this->updateGarageApp();
        $this->updateGarageStatus();
        $this->updateGarageBlueprint();
        $this->updateGarageStatCurrent();
        $this->updateGarageUpgrade();

        $io->success('Migration Terminée');

        return Command::SUCCESS;
    }

    /** PRIVATE METHOD */
    /**
     * @return void
     * @throws \League\Csv\Exception
     * @throws InvalidArgument
     * @throws UnavailableStream
     */
    private function updateGarageApp(): void
    {
        $this->io->title('Update GarageApp');

        $nas    = Directory::normalize('E:/Symfony/Karlito-Web/A9/documents/database/Migration/NAS-2026-12-17.csv');
        $datas  = CSV::toArray($nas, ";", '"', '\\');
        $count  = 0;

        foreach ($datas as $data) {
            // GarageApp
            $entity = $this->entityManager->getRepository(GarageApp::class)->findOneBy(['slug' => $data['Slug']]);
            if (is_null($entity)) {
                $this->io->writeln('Brand :: ' . $data['Brand']);
                $this->io->writeln('Model :: ' . $data['Model']);
                $this->io->writeln('Slug  :: ' . $data['Slug']);
                $this->io->writeln($data['Brand'] . ' ' . $data['Model'] . ' Not Found !');
                $this->io->newLine(2);
                $count++;
                continue;
            }
            $entity
                ->setGameUpdate((int) $data['GameUpdate'])
                ->setLevel((int) $data['Level'])
                ->setEpic((int) $data['Epic'])
                ->setEvo((int) $data['Evo'])
            ;
        }
        $this->entityManager->flush();
        $this->entityManager->clear();

        if ($count > 0) {
            $this->io->error((string)$count);
        }
        $this->io->block('Task : Update GarageApp Done');
    }

    /**
     * @return void
     * @throws \League\Csv\Exception
     * @throws InvalidArgument
     * @throws UnavailableStream
     */
    private function updateGarageBlueprint(): void
    {
        $this->io->title('Update GarageBlueprint');

        $nas    = Directory::normalize('E:/Symfony/Karlito-Web/A9/documents/database/Migration/NAS-2026-12-17.csv');
        $datas  = CSV::toArray($nas, ";", '"', '\\');
        $count  = 0;

        foreach ($datas as $data) {
            // GarageApp
            $entity = $this->entityManager->getRepository(GarageApp::class)->findOneBy(['slug' => $data['Slug']]);
            if (is_null($entity)) {
                $this->io->writeln('Brand :: ' . $data['Brand']);
                $this->io->writeln('Model :: ' . $data['Model']);
                $this->io->writeln('Slug  :: ' . $data['Slug']);
                $this->io->writeln($data['Brand'] . ' ' . $data['Model'] . ' Not Found !');
                $this->io->newLine(2);
                $count++;
                continue;
            }
            // GarageBlueprint
            if ($data["Star1"] === "Key") {
                $value = 1;
            } else {
                $value = (int) $data["Star1"];
            }
            $b = $this->entityManager->getRepository(GarageBlueprint::class)->findOneBy(['garage' => $entity]);
            $b
                ->setStar1($value)
                ->setStar2((int) $data["Star2"])
                ->setStar3((int) $data["Star3"])
                ->setStar4((int) $data["Star4"])
                ->setStar5((int) $data["Star5"])
                ->setStar6((int) $data["Star6"])
            ;
        }
        $this->entityManager->flush();
        $this->entityManager->clear();

        if ($count > 0) {
            $this->io->error((string)$count);
        }
        $this->io->block('Task : Update GarageBlueprint Done');
    }

    /**
     * @return void
     * @throws InvalidArgument
     * @throws UnavailableStream
     * @throws \League\Csv\Exception
     */
    private function updateGarageStatCurrent(): void
    {
        $this->io->title('Update GarageStatCurrent');

        $nas    = Directory::normalize('E:/Symfony/Karlito-Web/A9/documents/database/Migration/NAS-2026-12-17.csv');
        $datas  = CSV::toArray($nas, ";", '"', '\\');
        $count  = 0;

        foreach ($datas as $data) {
            // GarageApp
            $entity = $this->entityManager->getRepository(GarageApp::class)->findOneBy(['slug' => $data['Slug']]);
            if (is_null($entity)) {
                $this->io->writeln('Brand :: ' . $data['Brand']);
                $this->io->writeln('Model :: ' . $data['Model']);
                $this->io->writeln('Slug  :: ' . $data['Slug']);
                $this->io->writeln($data['Brand'] . ' ' . $data['Model'] . ' Not Found !');
                $this->io->newLine(2);
                $count++;
                continue;
            }
            // GarageStatCurrent
            $c = $this->entityManager->getRepository(GarageStatCurrent::class)->findOneBy(['garage' => $entity]);
            $c
                ->setSpeed((float) $data["CurrentSpeed"])
                ->setAcceleration((float) $data["CurrentAcceleration"])
                ->setHandling((float) $data["CurrentHandling"])
                ->setNitro((float) $data["CurrentNitro"])
            ;
        }
        $this->entityManager->flush();
        $this->entityManager->clear();

        if ($count > 0) {
            $this->io->error((string)$count);
        }
        $this->io->block('Task : Update GarageStatCurrent Done');
    }

    /**
     * @return void
     * @throws InvalidArgument
     * @throws UnavailableStream
     * @throws \League\Csv\Exception
     */
    private function updateGarageStatus(): void
    {
        $this->io->title('Update GarageStatus');

        $nas    = Directory::normalize('E:/Symfony/Karlito-Web/A9/documents/database/Migration/NAS-2026-12-17.csv');
        $datas  = CSV::toArray($nas, ";", '"', '\\');
        $count  = 0;

        foreach ($datas as $data) {
            // GarageApp
            $entity = $this->entityManager->getRepository(GarageApp::class)->findOneBy(['slug' => $data['Slug']]);
            if (is_null($entity)) {
                $this->io->writeln('Brand :: ' . $data['Brand']);
                $this->io->writeln('Model :: ' . $data['Model']);
                $this->io->writeln('Slug  :: ' . $data['Slug']);
                $this->io->writeln($data['Brand'] . ' ' . $data['Model'] . ' Not Found !');
                $this->io->newLine(2);
                $count++;
                continue;
            }
            // GarageStatus
            $s = $entity->getStatus();
            $s
                ->setIsToUpgrade((bool) $data["ToUpgrade"])
                ->setIsEventClass((bool) $data["EventClass"])
            ;

            if (in_array($entity->getSlug(), self::ARCHIVED, true)) {
                $s->setIsArchived(true);
            }
        }
        $this->entityManager->flush();
        $this->entityManager->clear();

        if ($count > 0) {
            $this->io->error((string)$count);
        }
        $this->io->block('Task : Update GarageStatus Done');
    }

    /**
     * @return void
     * @throws InvalidArgument
     * @throws UnavailableStream
     * @throws \League\Csv\Exception
     */
    private function updateGarageUpgrade(): void
    {
        $this->io->title('Update GarageUpgrade');

        $nas    = Directory::normalize('E:/Symfony/Karlito-Web/A9/documents/database/Migration/NAS-2026-12-17.csv');
        $datas  = CSV::toArray($nas, ";", '"', '\\');
        $count  = 0;

        foreach ($datas as $data) {
            // GarageApp
            $entity = $this->entityManager->getRepository(GarageApp::class)->findOneBy(['slug' => $data['Slug']]);
            if (is_null($entity)) {
                $this->io->writeln('Brand :: ' . $data['Brand']);
                $this->io->writeln('Model :: ' . $data['Model']);
                $this->io->writeln('Slug  :: ' . $data['Slug']);
                $this->io->writeln($data['Brand'] . ' ' . $data['Model'] . ' Not Found !');
                $this->io->newLine(2);
                $count++;
                continue;
            }
            // GarageUpgrade
            $u = $entity->getUpgrade();
            $u
                ->setSpeed((int) $data["UpgSpeed"])
                ->setAcceleration((int) $data["UpgAcceleration"])
                ->setHandling((int) $data["UpgHandling"])
                ->setNitro((int) $data["UpgNitro"])
                ->setCommon((int) $data["UpgCommon"])
                ->setRare((int) $data["UpgRare"])
                ->setEpic(self::dataStringToNull($data["UpgEpic"]))
            ;
        }
        $this->entityManager->flush();
        $this->entityManager->clear();

        if ($count > 0) {
            $this->io->error((string)$count);
        }
        $this->io->block('Task : Update GarageUpgrade Done');
    }

    private function garage(string $filename, array $filenames, string $folder): void
    {
        $this->io->title('Extrait les données des Garages');

        ### On génère le Header
        $header      = [
            // GarageApp
            'Brand',
            'Model',
            'GarageAppSlug',
            'Stars',
            'GameUpdate',
            'OrderCar',
            'OrderStat',
            'Level',
            'Epic',
            'Evo',
            'Class',
            // PatternBlueprint
            'BptStar1',
            'BptStar2',
            'BptStar3',
            'BptStar4',
            'BptStar5',
            'BptStar6',
            'BptTotal',
            'SlugBpt',
            // PatternCost
            'Level01',
            'Level02',
            'Level03',
            'Level04',
            'Level05',
            'Level06',
            'Level07',
            'Level08',
            'Level09',
            'Level10',
            'Level11',
            'Level12',
            'Level13',
            'Common',
            'Rare',
            'Epic',
            'SlugCost',
            // GarageRank
            'Rank0',
            'Rank1',
            'Rank2',
            'Rank3',
            'Rank4',
            'Rank5',
            'Rank6',
            // GarageStatMax
            'StatMaxSpeed',
            'StatMaxAcceleration',
            'StatMaxHandling',
            'StatMaxNitro',
            // GarageStatMin
            'StatMinSpeed',
            'StatMinAcceleration',
            'StatMinHandling',
            'StatMinNitro',
            // GarageStatus
            'isNeedKey',
            'isUnblock',
            'isGold',
            'isToUpgrade',
            'isEvo',
            'isEventClass',
            'isArchived',
            // PatternUpgrade
            'UpgStar1',
            'UpgStar2',
            'UpgStar3',
            'UpgStar4',
            'UpgStar5',
            'UpgStar6',
            'SlugUpg',
        ];

        ### GARAGE
        $rows = [];

        foreach ($filenames as $datas) {
            ### On récupère les données de la page
            $file   = $this->getFilePath($folder . DIRECTORY_SEPARATOR . $datas["filename"]);
            $string = $this->filesystem->readFile($file);
            try {
                ### On transfère le JSON au DTO
                $json   = $this->serializer->deserialize($string, CarDTO::class . '[]', 'json');
                $carDTO = $json[0];

                /** SettingBrands Datas */
                $rows[] = [
                    // GarageApp
                    'Brand' => $carDTO->getBrand(),
                    'Model' => $carDTO->getModel(),
                    'GarageAppSlug' => Asec::getGarageSlug($carDTO),
                    'Stars' => $carDTO->getMaxStars(),
                    'GameUpdate' => 0,
                    'OrderCar' => 0,
                    'OrderStat' => 0,
                    'Level' => 0,
                    'Epic' => 0,
                    'Evo' => 0,
                    'Class' => $carDTO->getClass(),
                    // PatternBlueprint
                    'BptStar1' => $carDTO->getStar1(),
                    'BptStar2' => $carDTO->getStar2(),
                    'BptStar3' => $carDTO->getStar3(),
                    'BptStar4' => $carDTO->getStar4(),
                    'BptStar5' => $carDTO->getStar5(),
                    'BptStar6' => $carDTO->getStar6(),
                    'BptTotal' => null,
                    'SlugBpt' => Asec::getBlueprintSlug($carDTO),
                    // PatternCost
                    'Level01' => $carDTO->getCostUpgrades()[0],
                    'Level02' => $carDTO->getCostUpgrades()[1],
                    'Level03' => $carDTO->getCostUpgrades()[2],
                    'Level04' => $carDTO->getCostUpgrades()[3],
                    'Level05' => $carDTO->getCostUpgrades()[4],
                    'Level06' => $carDTO->getCostUpgrades()[5],
                    'Level07' => $carDTO->getCostUpgrades()[6],
                    'Level08' => $carDTO->getCostUpgrades()[7],
                    'Level09' => $carDTO->getCostUpgrades()[8],
                    'Level10' => $carDTO->getCostUpgrades()[9],
                    'Level11' => (isset($carDTO->getCostUpgrades()[10])) ? $carDTO->getCostUpgrades()[10] : null,
                    'Level12' => (isset($carDTO->getCostUpgrades()[11])) ? $carDTO->getCostUpgrades()[11] : null,
                    'Level13' => (isset($carDTO->getCostUpgrades()[12])) ? $carDTO->getCostUpgrades()[12] : null,
                    'CostCommon' => $carDTO->getCostImports()[0],
                    'CostRare' => $carDTO->getCostImports()[1],
                    'CostEpic' => (isset($carDTO->getCostImports()[2])) ? $carDTO->getCostImports()[2] : null,
                    'SlugCost' => Asec::getCostSlug($carDTO),
                    // GarageRank
                    'Rank0' => $carDTO->getRankStock(),
                    'Rank1' => $carDTO->getRank1(),
                    'Rank2' => $carDTO->getRank2(),
                    'Rank3' => $carDTO->getRank3(),
                    'Rank4' => $carDTO->getRank4(),
                    'Rank5' => $carDTO->getRank5(),
                    'Rank6' => $carDTO->getRank6(),
                    // GarageStatMin
                    'StatMinSpeed' => $carDTO->getStatMinSpeed(),
                    'StatMinAcceleration' => $carDTO->getStatMinAcceleration(),
                    'StatMinHandling' => $carDTO->getStatMinHandling(),
                    'StatMinNitro' => $carDTO->getStatMinNitro(),
                    // GarageStatMax
                    'StatMaxSpeed' => $carDTO->getStatMaxSpeed(),
                    'StatMaxAcceleration' => $carDTO->getStatMaxAcceleration(),
                    'StatMaxHandling' => $carDTO->getStatMaxHandling(),
                    'StatMaxNitro' => $carDTO->getStatMaxNitro(),
                    // GarageStatus
                    'isNeedKey' => $carDTO->isNeedKey(),
                    'isUnblock' => false,
                    'isGold' => false,
                    'isToUpgrade' => false,
                    'isEvo' => $carDTO->isEvo(),
                    'isEventClass' => false,
                    'isArchived' => false,
                    // PatternUpgrade
                    'UpgStar1' => null, // $carDTO->getPatternStar1(),
                    'UpgStar2' => null, // $carDTO->getPatternStar2(),
                    'UpgStar3' => null, // $carDTO->getPatternStar3(),
                    'UpgStar4' => null, // $carDTO->getPatternStar4(),
                    'UpgStar5' => null, // $carDTO->getPatternStar5(),
                    'UpgStar6' => null, // $carDTO->getPatternStar6(),
                    'SlugUpg' => Asec::getUpgradeSlug($carDTO),
                ];
            } catch (ExceptionInterface $e) {
                $this->logger->error($e->getMessage());
            }
        }

        ### CSV Export
        $fichier = fopen($filename, 'wb+');
        fwrite($fichier, "\xEF\xBB\xBF");
        fputcsv($fichier, $header, ';');
        asort($rows);
        foreach ($rows as $row) {
            fputcsv($fichier, $row, ';');

            // Relation
            $brand = $this->entityManager->getRepository(SettingBrand::class)->findOneBy(['name' => $row['Brand']]);
            if (is_null($brand)) {
                exit($row['Model'] . ' Brand not found :: ' . $row['Brand']);
            }

            $blueprint = $this->entityManager->getRepository(PatternBlueprint::class)->findOneBy(['slug' => $row['SlugBpt']]);
            if (is_null($blueprint)) {
                exit($row['SlugBpt'] . ' Slug not found');
            }

            $cost = $this->entityManager->getRepository(PatternCost::class)->findOneBy(['slug' => $row['SlugCost']]);
            if (is_null($cost)) {
                exit($row['SlugCost'] . ' Slug not found');
            }

            $upgrade = $this->entityManager->getRepository(PatternUpgrade::class)->findOneBy(['slug' => $row['SlugUpg']]);
            if (is_null($upgrade)) {
                exit($row['SlugUpg'] . ' Slug not found');
            }

            // Garage Entity
            switch ($row['Class']):
                case 'D':
                    $class = SettingClass::D;
                    break;
                case 'C':
                    $class = SettingClass::C;
                    break;
                case 'B':
                    $class = SettingClass::B;
                    break;
                case 'A':
                    $class = SettingClass::A;
                    break;
                case 'S':
                    $class = SettingClass::S;
                    break;
            endswitch;
            $entity = new GarageApp();
            $entity
                ->setSettingBrand($brand)
                ->setModel($row['Model'])
                ->setStars((int) $row['Stars'])
                ->setClass($class)
                ->setPatternBlueprint($blueprint)
                ->setPatternCost($cost)
                ->setPatternUpgrade($upgrade)
            ;
            $this->entityManager->persist($entity);

            // Entity : GarageBalanceAmount
            $balanceamount = new GarageBalanceAmount();
            $balanceamount->setGarage($entity);
            // Entity : GarageBalanceDue
            $balancedue = new GarageBalanceDue();
            $balancedue->setGarage($entity);
            // Entity : GarageBalancePaid
            $balancepaid = new GarageBalancePaid();
            $balancepaid->setGarage($entity);
            // Entity : GarageBlueprint
            $blueprint = new GarageBlueprint();
            $blueprint->setGarage($entity);
            // Entity : GarageGauntletRate
            $gauntletrate = new GarageGauntletRate();
            $gauntletrate->setGarage($entity);
            // Entity : GarageProgress
            $progress = new GarageProgress();
            $progress->setGarage($entity);
            // Entity : GarageRank
            $rank = new GarageRank();
            $rank
                ->setStar0((int) $row['Rank0'])
                ->setStar1((int) $row['Rank1'])
                ->setStar2((int) $row['Rank2'])
                ->setStar3((int) $row['Rank3'])
                ->setStar4((int) ($row['Rank4']) ? $row['Rank4'] : 0)
                ->setStar5((int) ($row['Rank5']) ? $row['Rank5'] : 0)
                ->setStar6((int) ($row['Rank6']) ? $row['Rank6'] : 0)
            ;
            $rank->setGarage($entity);

            // Entity : GarageStatCurrent
            $statcurrent = new GarageStatCurrent();
            $statcurrent->setGarage($entity);
            // Entity : GarageStatMax
            $statmax = new GarageStatMax();
            $statmax
                ->setSpeed((float) $row['StatMaxSpeed'])
                ->setAcceleration((float) $row['StatMaxAcceleration'])
                ->setHandling((float) $row['StatMaxHandling'])
                ->setNitro((float) $row['StatMaxNitro'])
            ;
            $statmax->setGarage($entity);
            // Entity : GarageStatMin
            $statmin = new GarageStatMin();
            $statmin
                ->setSpeed((float) $row['StatMinSpeed'])
                ->setAcceleration((float) $row['StatMinAcceleration'])
                ->setHandling((float) $row['StatMinHandling'])
                ->setNitro((float) $row['StatMinNitro'])
            ;
            $statmin->setGarage($entity);
            // Entity : GarageStatus
            $status = new GarageStatus();
            $status
                ->setisNeedKey((bool) $row['isNeedKey'])
                ->setIsUnblock($row['isUnblock'])
                ->setisGold($row['isGold'])
                ->setisToUpgrade($row['isToUpgrade'])
                ->setisEvo((bool) $row['isEvo'])
                ->setisEventClass($row['isEventClass'])
                ->setisArchived($row['isArchived'])
            ;
            $status->setGarage($entity);
            // Entity : GarageUpgrade
            $upgrade = new GarageUpgrade();
            $upgrade->setGarage($entity);

            // Entity : GarageBalanceAmount
            $this->entityManager->persist($balanceamount);
            $this->entityManager->persist($balancedue);
            $this->entityManager->persist($balancepaid);
            $this->entityManager->persist($blueprint);
            $this->entityManager->persist($gauntletrate);
            $this->entityManager->persist($progress);
            $this->entityManager->persist($rank);
            $this->entityManager->persist($statcurrent);
            $this->entityManager->persist($statmax);
            $this->entityManager->persist($statmin);
            $this->entityManager->persist($status);
            $this->entityManager->persist($upgrade);
        }
        $this->entityManager->flush();
        $this->entityManager->clear();

        $this->io->block('Task : Garage Done');
    }

    private function settingBrand(string $filename, array $filenames, string $folder): void
    {
        $this->io->title('Extrait les données des SettingBrands');

        ### SETTINGBRAND
        $rows = [];
        foreach ($filenames as $datas) {
            ### On récupère les données de la page
            $file   = $this->getFilePath($folder . DIRECTORY_SEPARATOR . $datas["filename"]);
            $string = $this->filesystem->readFile($file);
            try {
                ### On transfère le JSON au DTO
                $json   = $this->serializer->deserialize($string, CarDTO::class . '[]', 'json');
                $carDTO = $json[0];

                /** SettingBrands Datas */
                $rows[]['Name'] = $carDTO->getBrand();
            } catch (ExceptionInterface $e) {
                $this->logger->error($e->getMessage());
            }
        }

        ### CSV Export
        $fichier = fopen($filename, 'wb+');
        fwrite($fichier, "\xEF\xBB\xBF");
        fputcsv($fichier, ['Name'], ';');
        asort($rows);
        $unique = Asec::unique_multi_array($rows, 'Name');
        foreach ($unique as $row) {
            fputcsv($fichier, $row, ';');
            $entity = new SettingBrand();
            $entity->setName($row['Name']);
            $this->entityManager->persist($entity);
        }
        $this->entityManager->flush();
        $this->entityManager->clear();

        $this->io->block('Task : SettingBrand Done');
    }

    /**
     * @return void
     * @throws Exception
     */
    private function truncateDB(): void
    {
        ### Init variables
        $io         = $this->io;
        $em         = $this->entityManager;
        $connection = $em->getConnection();

        ### TruncateCommand
        $connection->executeQuery('SET FOREIGN_KEY_CHECKS = 0');
        $this->truncateTable($io, GarageApp::class);
//        $this->truncateTable($io, PatternBlueprint::class);
//        $this->truncateTable($io, PatternCost::class);
//        $this->truncateTable($io, PatternUpgrade::class);
        $this->truncateTable($io, SettingBrand::class);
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
        $connection->executeQuery('SET FOREIGN_KEY_CHECKS = 1');
    }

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
    private function getFilePath(string $path): string
    {
        return Directory::canonicalize($path);
    }

    /**
     * @param string $value
     * @return int|null
     */
    private static function dataStringToNull(string $value): ?int
    {
        if ($value === 'NULL') {
            return null;
        }

        return (int) $value;
    }
}

