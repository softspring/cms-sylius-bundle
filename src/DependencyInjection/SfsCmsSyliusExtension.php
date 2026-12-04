<?php

namespace Softspring\CmsSyliusBundle\DependencyInjection;

use Composer\InstalledVersions;
use Symfony\Component\AssetMapper\AssetMapperInterface;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

class SfsCmsSyliusExtension extends Extension implements PrependExtensionInterface
{
    public const ADMIN_UI_PARAMETER = 'sfs_cms_sylius.admin_ui';
    public const ADMIN_UI_SYLIUS_1 = 'sylius1';
    public const ADMIN_UI_SYLIUS_2 = 'sylius2';

    public function load(array $configs, ContainerBuilder $container): void
    {
        $container->setParameter(self::ADMIN_UI_PARAMETER, self::detectAdminUi());

        $loader = new YamlFileLoader($container, new FileLocator(__DIR__.'/../../config/services'));
        $loader->load('services.yaml');
    }

    public function prepend(ContainerBuilder $container): void
    {
        $assetsPath = \dirname(__DIR__, 2).'/assets';
        $assetsDistPath = $assetsPath.'/dist';
        $version = InstalledVersions::getVersion('softspring/cms-sylius-bundle');
        if (str_ends_with($version, '-dev')) {
            $version = InstalledVersions::getPrettyVersion('softspring/cms-sylius-bundle');
        }
        $adminUi = self::detectAdminUi();

        $globals = [
            'sfs_cms_sylius_bundle' => [
                'version' => $version,
                'version_branch' => str_ends_with($version, '-dev') ? str_replace('.x-dev', '', $version) : false,
                'admin_ui' => $adminUi,
            ],
        ];

        if (self::ADMIN_UI_SYLIUS_2 === $adminUi) {
            // The Sylius 2 admin uses Bootstrap 5, so the Softspring packages render their Bootstrap 5 templates.
            $globals['sfs_components_theme'] = 'bootstrap5';
        }

        $container->prependExtensionConfig('twig', ['globals' => $globals]);

        if (interface_exists(AssetMapperInterface::class)) {
            $container->prependExtensionConfig('framework', [
                'asset_mapper' => [
                    'paths' => [
                        $assetsDistPath => '@softspring/cms-sylius-bundle',
                    ],
                ],
            ]);
        }
    }

    public static function detectAdminUi(): string
    {
        $coreBundleClass = 'Sylius\Bundle\CoreBundle\SyliusCoreBundle';
        if (class_exists($coreBundleClass)) {
            return (int) \constant($coreBundleClass.'::MAJOR_VERSION') >= 2 ? self::ADMIN_UI_SYLIUS_2 : self::ADMIN_UI_SYLIUS_1;
        }

        // Without the core bundle, the Sylius 2 UI is the one that depends on Twig Hooks.
        return class_exists('Sylius\TwigHooks\SyliusTwigHooksBundle') ? self::ADMIN_UI_SYLIUS_2 : self::ADMIN_UI_SYLIUS_1;
    }
}
