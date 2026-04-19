<?php

declare(strict_types=1);

namespace ConnectorQwen;

use ConnectorQwen\Contracts\ClientProviderInterface;
use Ibexa\Contracts\Core\SiteAccess\ConfigResolverInterface;
use OpenAI;
use OpenAI\Client;

final class ClientProvider implements ClientProviderInterface
{
    public function __construct(
        private readonly ConfigResolverInterface $configResolver,
    ) {
    }

    public function getClient(): Client
    {
        $apiKey = $this->configResolver->getParameter('connector_qwen.qwen.api_key');
        $baseUri = $this->configResolver->getParameter('connector_qwen.qwen.base_uri');

        return OpenAI::factory()
            ->withApiKey($apiKey)
            ->withBaseUri($baseUri)
            ->make();
    }
}

