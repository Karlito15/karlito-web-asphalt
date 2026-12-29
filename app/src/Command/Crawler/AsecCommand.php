<?php

declare(strict_types=1);

namespace App\Command\Crawler;

use App\Infrastructure\Helper\Directory;
use App\Infrastructure\Trait\Command\InitializeCommand;
use Psr\Log\LoggerInterface;
use Random\RandomException;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Yaml\Yaml;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Throwable;

#[AsCommand(
    name: 'asphalt:crawler:asec',
)]
class AsecCommand
{
    use InitializeCommand;

    CONST int MIN = 5;
    CONST int MAX = 10;

    public function __construct(
        private readonly HttpClientInterface    $httpClient,
        private readonly Filesystem             $filesystem,
        private readonly LoggerInterface        $logger,
        private readonly ParameterBagInterface  $parameter,
    ) {}

    /**
     * @throws RandomException
     */
    #[AsCommand(
        name: 'code',
        description: "Récupère le contenu d'une URL et en extrait des données via DomCrawler",
    )]
    public function getCodeSource(InputInterface $input, OutputInterface $output): int
    {
        ### Init variables
        $io         = $this->initializeIO($input, $output);

        ### On récupère la liste d'Urls
        $urls       = $this->parameter->get('asec.url.files');

        ### On crée le dossier de sauvegarde
        $filePath   = $this->parameter->get('asec.folders.html');
        try {
            $this->filesystem->mkdir($filePath);
        } catch (Throwable $e) {
            $this->logger->error($e->getMessage());
        }

        ## On crawler les urls
        foreach ($urls as $datas) {
            $io->title(sprintf('Scraping de : %s', $datas['url']));

            ### On récupère le code source de la page
            try {
                $response = $this->httpClient->request('GET', $datas['url'], [
                    'timeout' => 10,
                ]);

                $statusCode = $response->getStatusCode();
                if ($statusCode !== 200) {
                    $io->error(sprintf('Réponse HTTP inattendue : %d', $statusCode));
                    return Command::FAILURE;
                }

                $html = $response->getContent();
            } catch (Throwable $e) {
                $io->error(sprintf('Erreur réseau lors de la requête : %s', $e->getMessage()));
                return Command::FAILURE;
            }

            ### On récupère les données de la page
            $crawler    = new Crawler($html, $datas['url']);
            $body       = "body";
            $nodes      = $crawler->filter($body);

            ### On stocke les données dans le dossier
            $this->filesystem->dumpFile($filePath . $datas['filename'], $nodes->html());
            $io->writeln(sprintf('Fichier créé : %s', $filePath . $datas['filename']));

            sleep(random_int(self::MIN, self::MAX));
        }

        return Command::SUCCESS;
    }

    #[AsCommand(
        name: 'yaml',
        description: "Récupère le contenu d'une URL et en extrait des données via DomCrawler",
    )]
    public function getJsonToYaml(InputInterface $input, OutputInterface $output): int
    {
        ### Init variables
        $io         = $this->initializeIO($input, $output);

        $files      = $this->parameter->get('asec.url.files');

        ### XXXXX
        $filePath = Directory::canonicalize($this->parameter->get('asec.folders.html'));

        ### On transforme les datas Json en Yaml
        foreach ($files as $datas) {
            $io->title(sprintf('Json to Yaml : %s', $datas['filename']));

            try {
                ### On récupère les données de la page
                $file = $filePath . DIRECTORY_SEPARATOR . $datas['filename'];
                $json = $this->filesystem->readFile($file);
                $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
                ### On ajoute un uuid
                $uuid = Uuid::v7();
                $data[0]['uuid'] = $uuid->toString();
                $yaml = Yaml::dump($data, 4, 2);

                ### On stocke les données dans le dossier
                $outputPath = Directory::canonicalize($this->parameter->get('asec.folders.yaml'));
                $output     = str_replace('.html', '.yaml', $datas['filename']);
                $this->filesystem->dumpFile($outputPath . DIRECTORY_SEPARATOR . $output, $yaml);
                $io->writeln(sprintf('Fichier créé : %s', $outputPath . DIRECTORY_SEPARATOR . $output));
            } catch (Throwable $e) {
                $io->error(sprintf('Erreur réseau lors de la requête : %s', $e->getMessage()));
                return Command::FAILURE;
            }
        }

        return Command::SUCCESS;
    }
}
