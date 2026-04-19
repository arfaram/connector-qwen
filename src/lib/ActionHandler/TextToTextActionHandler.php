<?php

declare(strict_types=1);

namespace ConnectorQwen\ActionHandler;

use ConnectorQwen\Contracts\ClientProviderInterface;
use Ibexa\Contracts\ConnectorAi\Action\DataType\Text;
use Ibexa\Contracts\ConnectorAi\Action\Response\TextResponse;
use Ibexa\Contracts\ConnectorAi\Action\TextToText\Action as TextToTextAction;
use Ibexa\Contracts\ConnectorAi\ActionInterface;
use Ibexa\Contracts\ConnectorAi\ActionResponseInterface;
use Ibexa\Contracts\ConnectorAi\PromptResolverInterface;
use Ibexa\Contracts\Core\Repository\LanguageResolver;
use InvalidArgumentException;
use RuntimeException;

final class TextToTextActionHandler extends AbstractActionHandler
{
    public const string INDEX = 'qwen-text-to-text';

    public function __construct(
        ClientProviderInterface $clientProvider,
        private readonly PromptResolverInterface $promptResolver,
        LanguageResolver $languageResolver,
    ) {
        parent::__construct($clientProvider, $languageResolver);
    }

    public function supports(ActionInterface $action): bool
    {
        return $action instanceof TextToTextAction;
    }

    public function handle(ActionInterface $action, array $context = []): ActionResponseInterface
    {
        if (!$action instanceof TextToTextAction) {
            throw new InvalidArgumentException('Action must be an instance of TextToTextAction.');
        }

        $options = $this->resolveOptions($action);
        $systemPrompt = $this->promptResolver->getPrompt($options);

        $messages = [];

        if (!empty($systemPrompt)) {
            $messages[] = ['role' => 'system', 'content' => $systemPrompt];
        }

        $messages[] = ['role' => 'user', 'content' => $action->getInput()->getText()];

        $response = $this->client->chat()->create([
            'model' => $options['model'] ?? $this->defaultModel,
            'messages' => $messages,
            'max_tokens' => $options['max_tokens'],
            'temperature' => $options['temperature'],
        ]);

        $output = $response->choices[0]->message->content ?? '';

        if ($output === '') {
            throw new RuntimeException('Qwen returned no text content.');
        }

        return new TextResponse(new Text([$output]));
    }

    public static function getIdentifier(): string
    {
        return self::INDEX;
    }
}

