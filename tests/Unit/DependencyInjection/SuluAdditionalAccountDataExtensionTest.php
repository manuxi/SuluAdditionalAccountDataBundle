<?php

declare(strict_types=1);

namespace Manuxi\SuluAdditionalAccountDataBundle\Tests\Unit\DependencyInjection;

use Manuxi\SuluAdditionalAccountDataBundle\DependencyInjection\SuluAdditionalAccountDataExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;

class SuluAdditionalAccountDataExtensionTest extends TestCase
{
    public function testPrependKeepsTheDefaultLocaleOfTheProject(): void
    {
        $container = $this->prependWithProjectConfig(['default_locale' => 'de']);

        $configs = $container->getExtensionConfig('framework');
        $projectConfig = \array_pop($configs);

        $this->assertSame(['default_locale' => 'de'], $projectConfig, 'the project config comes last and wins');

        foreach ($configs as $config) {
            $this->assertArrayNotHasKey('default_locale', $config, 'the bundle must not set the default locale');
        }
    }

    public function testPrependStillAddsTheTranslations(): void
    {
        $container = $this->prependWithProjectConfig([]);

        $paths = [];
        foreach ($container->getExtensionConfig('framework') as $config) {
            foreach ($config['translator']['paths'] ?? [] as $path) {
                $paths[] = \realpath($path);
            }
        }

        $this->assertContains(\realpath(\dirname(__DIR__, 3) . '/translations'), $paths);
    }

    private function prependWithProjectConfig(array $projectConfig): ContainerBuilder
    {
        $container = new ContainerBuilder();
        $container->registerExtension($this->extensionStub('framework'));
        // the project's config/packages are loaded before the bundles prepend theirs
        $container->loadFromExtension('framework', $projectConfig);

        (new SuluAdditionalAccountDataExtension())->prepend($container);

        return $container;
    }

    private function extensionStub(string $alias): Extension
    {
        return new class($alias) extends Extension {
            private $alias;

            public function __construct(string $alias)
            {
                $this->alias = $alias;
            }

            public function load(array $configs, ContainerBuilder $container): void
            {
            }

            public function getAlias(): string
            {
                return $this->alias;
            }
        };
    }
}
