<?php

declare(strict_types=1);

namespace ConnectorQwen\ActionHandler;

use ConnectorQwen\Contracts\ClientProviderInterface;
use Ibexa\Contracts\ConnectorAi\Action\ActionHandlerInterface;
use Ibexa\Contracts\ConnectorAi\ActionInterface;
use Ibexa\Contracts\ConnectorAi\DataType;
use Ibexa\Contracts\Core\Repository\LanguageResolver;
use OpenAI\Client;
use RuntimeException;
use Symfony\Component\OptionsResolver\OptionsResolver;

abstract class AbstractActionHandler implements ActionHandlerInterface
{
    protected Client $client;

    protected string $defaultModel = 'qwen3.6-plus';

    protected int $defaultMaxTokens = 4000;

    protected float $defaultTemperature = 1.0;

    public function __construct(
        ClientProviderInterface $clientProvider,
        private readonly LanguageResolver $languageResolver,
    ) {
        $this->client = $clientProvider->getClient();
    }

    abstract public static function getIdentifier(): string;

    protected function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->define('prompt')->allowedTypes('string');
        $resolver->define('action_type_identifier')
            ->required()
            ->default(null)
            ->allowedTypes('string');

        $resolver->define('action_handler_identifier')
            ->required()
            ->default(static::getIdentifier())
            ->allowedTypes('string');

        $resolver->define('languageCode')
            ->required()
            ->default($this->getDefaultLanguageCode())
            ->allowedTypes('null', 'string');

        $resolver->define('max_tokens')
            ->required()
            ->default($this->defaultMaxTokens)
            ->allowedTypes('int');

        $resolver->define('model')
            ->required()
            ->default($this->defaultModel)
            ->allowedTypes('string');

        $resolver->define('temperature')
            ->required()
            ->default($this->defaultTemperature)
            ->allowedTypes('numeric');

        $resolver->define('action_input')
            ->allowedTypes(DataType::class);
    }

    /**
     * @return array<mixed>
     */
    protected function resolveOptions(ActionInterface $action): array
    {
        $resolver = new OptionsResolver();

        $this->configureOptions($resolver);

        return $resolver->resolve($action->getAllOptions());
    }

    private function getDefaultLanguageCode(): string
    {
        $prioritizedLanguages = $this->languageResolver->getPrioritizedLanguages();
        $defaultLanguageCode = reset($prioritizedLanguages);

        if ($defaultLanguageCode === false) {
            throw new RuntimeException('Unable to load default language code');
        }

        return $defaultLanguageCode;
    }

    public function setDefaultModel(string $defaultModel): void
    {
        $this->defaultModel = $defaultModel;
    }

    public function setDefaultMaxTokens(int $defaultMaxTokens): void
    {
        $this->defaultMaxTokens = $defaultMaxTokens;
    }

    public function setDefaultTemperature(float $defaultTemperature): void
    {
        $this->defaultTemperature = $defaultTemperature;
    }
}
