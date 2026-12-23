<?php

declare(strict_types=1);

namespace Manuxi\SuluAdditionalAccountDataBundle\Tests\Unit\DependencyInjection;

use Manuxi\SuluAdditionalAccountDataBundle\DependencyInjection\SuluAdditionalAccountDataExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\DependencyInjection\FrameworkExtension;
use Symfony\Component\Config\Definition\Processor;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class SuluAdditionalAccountDataExtensionTest extends TestCase
{
    public function testPrependKeepsTheDefaultLocaleAndTranslationsOfTheProject(): void
    {
        $config = $this->processFrameworkConfig([
            'default_locale' => 'de',
            'translator' => ['paths' => ['/project/translations']],
        ]);

        self::assertSame('de', $config['default_locale']);
        // later paths override earlier ones, so the project has to come after the bundle
        self::assertCount(2, $config['translator']['paths']);
        self::assertSame($this->bundleTranslations(), realpath($config['translator']['paths'][0]));
        self::assertSame('/project/translations', $config['translator']['paths'][1]);
    }

    public function testPrependSetsNoDefaultLocale(): void
    {
        $config = $this->processFrameworkConfig([]);

        self::assertSame('en', $config['default_locale']);
        self::assertCount(1, $config['translator']['paths']);
        self::assertSame($this->bundleTranslations(), realpath($config['translator']['paths'][0]));
    }

    /**
     * Merges the project config and the prepended bundle config like the kernel does.
     */
    private function processFrameworkConfig(array $projectConfig): array
    {
        $framework = new FrameworkExtension();
        $container = new ContainerBuilder();
        $container->setParameter('kernel.debug', false);
        $container->registerExtension($framework);
        // the project's config/packages are loaded before the bundles prepend theirs
        $container->loadFromExtension('framework', $projectConfig);

        (new SuluAdditionalAccountDataExtension())->prepend($container);

        $configs = $container->getExtensionConfig('framework');

        return (new Processor())->processConfiguration($framework->getConfiguration($configs, $container), $configs);
    }

    private function bundleTranslations(): string
    {
        return realpath(\dirname(__DIR__, 3).'/translations');
    }
}
