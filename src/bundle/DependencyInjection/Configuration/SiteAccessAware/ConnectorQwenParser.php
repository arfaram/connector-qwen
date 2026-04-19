<?php

declare(strict_types=1);

namespace ConnectorQwenBundle\DependencyInjection\Configuration\SiteAccessAware;

use Ibexa\Bundle\Core\DependencyInjection\Configuration\AbstractParser;
use Ibexa\Bundle\Core\DependencyInjection\Configuration\SiteAccessAware\ContextualizerInterface;
use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\Config\Definition\Builder\NodeBuilder;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;

final class ConnectorQwenParser extends AbstractParser
{
    /**
     * @param array<mixed> $scopeSettings
     */
    public function mapConfig(array &$scopeSettings, $currentScope, ContextualizerInterface $contextualizer): void
    {
        if (!isset($scopeSettings['connector_qwen'])) {
            return;
        }

        $settings = $scopeSettings['connector_qwen'];

        $this->addApiKeyParameters($settings, $currentScope, $contextualizer);
    }

    public function addSemanticConfig(NodeBuilder $nodeBuilder): void
    {
        $rootConnectorNode = $nodeBuilder->arrayNode('connector_qwen');
        $rootConnectorNode->append($this->addQwenConfiguration());
    }

    private function addQwenConfiguration(): ArrayNodeDefinition
    {
        $treeBuilder = new TreeBuilder('qwen');
        $node = $treeBuilder->getRootNode();

        $node
            ->children()
                ->scalarNode('api_key')
                    ->isRequired()
                ->end()
                ->scalarNode('base_uri')
                    ->defaultValue('https://dashscope-intl.aliyuncs.com/compatible-mode/v1')
                    ->info('DashScope API base URI. Use dashscope-intl.aliyuncs.com for international or dashscope.aliyuncs.com for China region.')
                ->end()
            ->end();

        return $node;
    }

    /**
     * @param array<string, mixed> $settings
     */
    private function addApiKeyParameters(
        array $settings,
        string $currentScope,
        ContextualizerInterface $contextualizer
    ): void {
        $names = [
            'api_key',
            'base_uri',
        ];

        foreach ($names as $name) {
            if (isset($settings['qwen'][$name])) {
                $contextualizer->setContextualParameter(
                    'connector_qwen.qwen.' . $name,
                    $currentScope,
                    $settings['qwen'][$name]
                );
            }
        }
    }
}

