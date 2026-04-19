<?php

declare(strict_types=1);

namespace ConnectorQwen\Contracts;

use OpenAI\Client;

interface ClientProviderInterface
{
    public function getClient(): Client;
}

