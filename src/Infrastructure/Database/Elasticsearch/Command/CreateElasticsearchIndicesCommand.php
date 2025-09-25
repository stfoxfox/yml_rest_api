<?php

namespace App\Infrastructure\Database\Elasticsearch\Command;

use App\Infrastructure\Database\Elasticsearch\Exception\ElasticsearchException;
use App\Infrastructure\Database\Elasticsearch\Service\CreateIndexServiceInterface;
use App\Infrastructure\Database\Elasticsearch\Service\ExistIndexServiceInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

#[AsCommand(name: "elasticsearch:create-indices", description: "Create Elasticsearch indices if not exists")]
final class CreateElasticsearchIndicesCommand extends Command
{
    public function __construct(
        private readonly CreateIndexServiceInterface $createIndexService,
        private readonly ExistIndexServiceInterface $existIndexService,
        private readonly ParameterBagInterface $parameterBag,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        if (!$this->parameterBag->has('elasticsearch.indices')) {
            $output->writeln("Define elasticsearch parameter: elasticsearch.indices in services.yaml");
            return Command::FAILURE;
        }

        $indices = $this->parameterBag->get('elasticsearch.indices');

        foreach ($indices as $key => $index) {
            if ($this->existIndexService->exist($index['name'])) {
                $output->writeln(sprintf("Index %s already exist", $index['name']));
                continue;
            }

            try {
                $this->createIndexService->create($index['name'], file_get_contents($index['settings']));
                $output->writeln(sprintf("Index for %s \"%s\" has been created", $key, $index['name']));
            } catch (ElasticsearchException $e) {
                $output->writeln($e->getMessage());
                return Command::FAILURE;
            }
        }

        $output->writeln("Elasticsearch indices created successfully");
        return Command::SUCCESS;
    }
}
