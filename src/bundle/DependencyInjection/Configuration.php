<?php

declare(strict_types=1);

namespace ConnectorQwenBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

final class Configuration implements ConfigurationInterface
{
    /**
     * Qwen model generations (as of April 2026):
     *
     * RETIRED (do not use):
     *   - qwen-max, qwen-plus, qwen-turbo, qwen2.5-* series
     *
     * CURRENT models:
     *   - Qwen 3.6: qwen3.6-plus, qwen3.6-flash (proprietary)
     *   - Qwen 3.5: qwen3.5-plus, qwen3.5-flash (proprietary)
     *   - Qwen 3:   qwen3-max (proprietary)
     *   - Vision:   qwen3-vl-plus (proprietary)
     *   - Open-source: qwen3.6-35b-a3b, qwen3.5-35b-a3b
     *
     * Use alias names (e.g. qwen3.6-plus) for latest or dated versions for pinning.
     */
    public const array QWEN_TEXT_MODELS = [
        // Qwen 3.6 series
        'qwen3.6-plus' => 'Qwen 3.6 Plus (latest)',
        'qwen3.6-plus-2026-04-02' => 'Qwen 3.6 Plus (2026-04-02)',
        'qwen3.6-flash' => 'Qwen 3.6 Flash (latest)',
        'qwen3.6-flash-2026-04-16' => 'Qwen 3.6 Flash (2026-04-16)',
        // Qwen 3.5 series
        'qwen3.5-plus' => 'Qwen 3.5 Plus (latest)',
        'qwen3.5-flash' => 'Qwen 3.5 Flash (latest)',
        // Qwen 3 series
        'qwen3-max' => 'Qwen 3 Max (latest)',
        // Open-source models (free tier)
        'qwen3.6-35b-a3b' => 'Qwen 3.6 Open Source (35B-A3B)',
        'qwen3.5-35b-a3b' => 'Qwen 3.5 Open Source (35B-A3B)',
        // Legacy (still available but retiring)
        'qwen-long' => 'Qwen Long (latest) [LEGACY]',
    ];

    public const array QWEN_VISION_MODELS = [
        // Qwen 3 vision (dedicated VL models)
        'qwen3-vl-plus' => 'Qwen 3 VL Plus (latest)',
        'qwen3-vl-plus-2025-09-23' => 'Qwen 3 VL Plus (2025-09-23)',
        // Qwen 3.6 (multimodal capable)
        'qwen3.6-plus' => 'Qwen 3.6 Plus (latest)',
        'qwen3.6-flash' => 'Qwen 3.6 Flash (latest)',
        // Qwen 3.5 (multimodal capable)
        'qwen3.5-plus' => 'Qwen 3.5 Plus (latest)',
        'qwen3.5-flash' => 'Qwen 3.5 Flash (latest)',
        // Open-source
        'qwen3.6-35b-a3b' => 'Qwen 3.6 Open Source (35B-A3B)',
        'qwen3.5-35b-a3b' => 'Qwen 3.5 Open Source (35B-A3B)',
    ];

    public function getConfigTreeBuilder(): TreeBuilder
    {
        $builder = new TreeBuilder(ConnectorQwenExtension::EXTENSION_NAME);

        $rootNode = $builder->getRootNode();
        $rootNode
            ->children()
                ->append($this->getActionConfigurationNode('text_to_text', self::QWEN_TEXT_MODELS, 'qwen3.6-flash'))
                ->append($this->getActionConfigurationNode('image_to_text', self::QWEN_VISION_MODELS, 'qwen3-vl-plus'))
            ->end();

        return $builder;
    }

    /**
     * @param array<string, string> $models
     */
    private function getActionConfigurationNode(string $name, array $models, string $defaultModel): ArrayNodeDefinition
    {
        $builder = new TreeBuilder($name);

        $rootNode = $builder->getRootNode();
        $rootNode
            ->addDefaultsIfNotSet()
            ->children()
                ->variableNode('models')
                    ->defaultValue($models)
                ->end()
                ->scalarNode('default_model')
                    ->defaultValue($defaultModel)
                    ->info('Default model identifier.')
                ->end()
                ->integerNode('default_max_tokens')
                    ->defaultValue(4000)
                    ->info('Default maximum number of tokens that can be generated.')
                ->end()
                ->floatNode('default_temperature')
                    ->defaultValue(1.0)
                    ->min(0.0)
                    ->max(2.0)
                    ->info('Default sampling temperature to use, between 0 and 2.')
                ->end()
            ->end();

        return $rootNode;
    }
}

