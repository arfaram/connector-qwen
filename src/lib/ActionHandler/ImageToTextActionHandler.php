<?php

declare(strict_types=1);

namespace ConnectorQwen\ActionHandler;

use ConnectorQwen\Contracts\ClientProviderInterface;
use Ibexa\Contracts\ConnectorAi\Action\DataType\Text;
use Ibexa\Contracts\ConnectorAi\Action\ImageToText\Action as ImageToTextAction;
use Ibexa\Contracts\ConnectorAi\Action\Response\TextResponse;
use Ibexa\Contracts\ConnectorAi\ActionInterface;
use Ibexa\Contracts\ConnectorAi\ActionResponseInterface;
use Ibexa\Contracts\ConnectorAi\PromptResolverInterface;
use Ibexa\Contracts\Core\Repository\LanguageResolver;
use InvalidArgumentException;
use RuntimeException;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ImageToTextActionHandler extends AbstractActionHandler
{
    public const string INDEX = 'qwen-image-to-text';

    public function __construct(
        ClientProviderInterface $clientProvider,
        private readonly PromptResolverInterface $promptResolver,
        LanguageResolver $languageResolver,
    ) {
        parent::__construct($clientProvider, $languageResolver);
    }

    public function supports(ActionInterface $action): bool
    {
        return $action instanceof ImageToTextAction;
    }

    public function handle(ActionInterface $action, array $context = []): ActionResponseInterface
    {
        if (!$action instanceof ImageToTextAction) {
            throw new InvalidArgumentException(sprintf(
                'Action must be an instance of %s, got: %s',
                ImageToTextAction::class,
                get_debug_type($action)
            ));
        }

        $options = $this->resolveOptions($action);
        $systemPrompt = $this->promptResolver->getPrompt($options);

        $base64Uri = $action->getInput()->getBase64();

        // Qwen VL models accept image_url with data URIs via the OpenAI-compatible API
        $imageUrl = $base64Uri;
        if (!str_starts_with($base64Uri, 'data:')) {
            $imageUrl = 'data:image/png;base64,' . $base64Uri;
        }

        $messages = [];

        if (!empty($systemPrompt)) {
            $messages[] = ['role' => 'system', 'content' => $systemPrompt];
        }

        $messages[] = [
            'role' => 'user',
            'content' => [
                [
                    'type' => 'image_url',
                    'image_url' => [
                        'url' => $imageUrl,
                    ],
                ],
            ],
        ];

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

    protected function configureOptions(OptionsResolver $resolver): void
    {
        parent::configureOptions($resolver);

        $resolver->define('max_length')->allowedTypes('int');
    }
}

