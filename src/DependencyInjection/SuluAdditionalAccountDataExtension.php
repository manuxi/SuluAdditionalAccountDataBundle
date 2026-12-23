<?php

declare(strict_types=1);

namespace Manuxi\SuluAdditionalAccountDataBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\XmlFileLoader;

class SuluAdditionalAccountDataExtension extends Extension implements PrependExtensionInterface
{
    public function prepend(ContainerBuilder $container): void
    {
        if ($container->hasExtension('sulu_admin')) {
            $container->prependExtensionConfig('sulu_admin', [
                'forms' => [
                    'directories' => [
                        __DIR__.'/../../config/forms',
                    ],
                ],
                'resources' => [
                    'additional_account_data' => [
                        'routes' => [
                            'detail' => 'sulu_additional_account_data.get',
                        ],
                    ],
                ],
            ]);
        }

        if ($container->hasExtension('sulu_contact')) {
            $container->prependExtensionConfig('sulu_contact', [
                'objects' => [
                    'account' => [
                        'model' => 'Manuxi\SuluAdditionalAccountDataBundle\Entity\Account',
                    ],
                ],
            ]);
        }

        // Prepend, so the project's own framework config (default_locale, translator) keeps winning.
        $container->prependExtensionConfig('framework', [
            'translator' => ['paths' => [__DIR__.'/../../translations/']],
        ]);
    }

    public function load(array $configs, ContainerBuilder $container): void
    {
        $this->processConfiguration(new Configuration(), $configs);

        $loader = new XmlFileLoader($container, new FileLocator(__DIR__.'/../../config'));
        $loader->load('services.xml');
    }
}
