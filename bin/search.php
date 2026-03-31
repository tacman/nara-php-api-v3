<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use JoliCode\Nara\ClientFactory;

$application = new \Symfony\Component\Console\Application('NARA Catalog CLI');

$application->register('search')
    ->setDescription('Search the NARA Catalog')
    ->addArgument('query', InputArgument::OPTIONAL, 'Search query', '*')
    ->addOption('limit', 'l', InputOption::VALUE_REQUIRED, 'Number of results', 10)
    ->addOption('api-key', 'k', InputOption::VALUE_REQUIRED, 'API key (or set NARA_API_KEY env var)')
    ->addOption('transcription', 't', InputOption::VALUE_NONE, 'Filter to records with transcriptions')
    ->addOption('verbose', 'v', InputOption::VALUE_NONE, 'Show transcription text')
    ->addOption('verbose', 'vv', InputOption::VALUE_NONE, 'Show transcription contributions')
    ->setCode(function (InputInterface $input, OutputInterface $output): int {
        $apiKey = $input->getOption('api-key') ?: getenv('NARA_API_KEY');
        
        if (!$apiKey) {
            $output->writeln('<error>API key required. Use --api-key or set NARA_API_KEY env var.</error>');
            return Command::FAILURE;
        }

        $query = $input->getArgument('query');
        $limit = (int) $input->getOption('limit');
        $transcriptionOnly = $input->getOption('transcription');
        $verbose = $input->getOption('verbose');
        
        // Determine verbosity level
        $verbosity = 0;
        if ($output->isVerbose()) {
            $verbosity = 1;
        }
        // Check for -vv by counting verbose occurrences
        if ($input->getOption('verbose') === false && isset($argv)) {
            $vvCount = 0;
            foreach ($argv as $arg) {
                if (strpos($arg, '-vv') !== false || strpos($arg, '-v -v') !== false) {
                    $vvCount++;
                }
            }
            $verbosity = $vvCount >= 2 ? 2 : ($vvCount >= 1 ? 1 : 0);
        }

        $output->writeln("Searching for: {$query}" . ($transcriptionOnly ? " (transcriptions only)" : ""));

        $client = ClientFactory::create($apiKey);
        
        $params = [
            'q' => $query,
            'limit' => $limit,
        ];
        
        if ($transcriptionOnly) {
            $params['transcriptions_exist'] = true;
        }
        
        // For verbose output, request transcription field
        if ($verbosity > 0) {
            $params['sourceIncludes'] = 'publicContributions';
        }
        
        $results = $client->getV3RecordsSearch($params);

        if (!isset($results['body']['hits'])) {
            $output->writeln('<error>Error: ' . json_encode($results) . '</error>');
            return Command::FAILURE;
        }

        foreach ($results['body']['hits']['hits'] as $hit) {
            $record = $hit['_source']['record'] ?? [];
            $fields = $hit['fields'] ?? [];
            $title = $record['title'] ?? 'Untitled';
            $naId = $record['naId'] ?? 'N/A';
            $level = $record['levelOfDescription'] ?? 'N/A';
            
            $output->writeln("\n  {$title}");
            $output->writeln("    NA ID: {$naId} | Level: {$level}");
            
            // Show transcription or contributions
            if ($verbosity > 0) {
                $contributions = $record['publicContributions'] ?? [];
                if (!empty($contributions)) {
                    if ($verbosity >= 2) {
                        // Show full contributions
                        $output->writeln("    Contributions:");
                        foreach ($contributions as $type => $data) {
                            $output->writeln("      - {$type}");
                            if (is_array($data)) {
                                foreach ($data as $item) {
                                    if (isset($item['text'])) {
                                        $output->writeln("        Text: " . substr($item['text'], 0, 200) . (strlen($item['text']) > 200 ? '...' : ''));
                                    }
                                    if (isset($item['userId'])) {
                                        $output->writeln("        User: {$item['userId']}");
                                    }
                                }
                            }
                        }
                    } else {
                        // Show just transcription text
                        $transcription = $contributions['transcription'] ?? [];
                        if (!empty($transcription)) {
                            foreach ($transcription as $t) {
                                if (isset($t['text'])) {
                                    $output->writeln("    Transcription: " . substr($t['text'], 0, 200) . (strlen($t['text']) > 200 ? '...' : ''));
                                }
                            }
                        }
                    }
                }
            }
        }

        $output->writeln("\nTotal results: " . $results['body']['hits']['total']['value']);

        return Command::SUCCESS;
    });

$application->run();