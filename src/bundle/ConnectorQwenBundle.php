<?php

declare(strict_types=1);

namespace ConnectorQwenBundle;

use ConnectorQwenBundle\DependencyInjection\Configuration\SiteAccessAware\ConnectorQwenParser;
use ConnectorQwenBundle\DependencyInjection\ConnectorQwenExtension;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\Bundle;

final class ConnectorQwenBundle extends Bundle
{
    public function getContainerExtension(): ExtensionInterface
    {
        return new ConnectorQwenExtension();
    }

    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        /** @var \Ibexa\Bundle\Core\DependencyInjection\IbexaCoreExtension $ibexaExtension */
        $ibexaExtension = $container->getExtension('ibexa');
        $ibexaExtension->addConfigParser(new ConnectorQwenParser());
        $ibexaExtension->addDefaultSettings(__DIR__ . '/Resources/config', ['default_settings.yaml']);
    }
}

