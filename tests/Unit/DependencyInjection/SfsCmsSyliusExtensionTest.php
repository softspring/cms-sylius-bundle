<?php

declare(strict_types=1);

namespace Softspring\CmsSyliusBundle\Tests\Unit\DependencyInjection;

use PHPUnit\Framework\TestCase;
use Softspring\CmsSyliusBundle\DependencyInjection\SfsCmsSyliusExtension;
use Softspring\CmsSyliusBundle\Menu\CmsMenuBuilder;
use Symfony\Component\AssetMapper\AssetMapperInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class SfsCmsSyliusExtensionTest extends TestCase
{
    public function testItLoadsServices(): void
    {
        $container = new ContainerBuilder();

        (new SfsCmsSyliusExtension())->load([], $container);

        self::assertTrue($container->hasDefinition(CmsMenuBuilder::class));
        self::assertSame(SfsCmsSyliusExtension::detectAdminUi(), $container->getParameter(SfsCmsSyliusExtension::ADMIN_UI_PARAMETER));
        self::assertContains($container->getParameter(SfsCmsSyliusExtension::ADMIN_UI_PARAMETER), [SfsCmsSyliusExtension::ADMIN_UI_SYLIUS_1, SfsCmsSyliusExtension::ADMIN_UI_SYLIUS_2]);
    }

    public function testItSetsTheBootstrapThemeOnlyForTheSylius2Admin(): void
    {
        $container = new ContainerBuilder();

        (new SfsCmsSyliusExtension())->prepend($container);

        $globals = $container->getExtensionConfig('twig')[0]['globals'];
        self::assertSame(SfsCmsSyliusExtension::detectAdminUi(), $globals['sfs_cms_sylius_bundle']['admin_ui']);

        if (SfsCmsSyliusExtension::ADMIN_UI_SYLIUS_2 === SfsCmsSyliusExtension::detectAdminUi()) {
            self::assertSame('bootstrap5', $globals['sfs_components_theme']);
        } else {
            self::assertArrayNotHasKey('sfs_components_theme', $globals);
        }
    }

    public function testItPrependsTwigAndAssetMapperConfiguration(): void
    {
        $container = new ContainerBuilder();

        (new SfsCmsSyliusExtension())->prepend($container);

        $twigConfig = $container->getExtensionConfig('twig')[0];
        self::assertArrayHasKey('sfs_cms_sylius_bundle', $twigConfig['globals']);
        self::assertArrayHasKey('version', $twigConfig['globals']['sfs_cms_sylius_bundle']);

        if (interface_exists(AssetMapperInterface::class)) {
            $frameworkConfig = $container->getExtensionConfig('framework')[0];
            self::assertArrayHasKey('asset_mapper', $frameworkConfig);
            self::assertSame('@softspring/cms-sylius-bundle', array_values($frameworkConfig['asset_mapper']['paths'])[0]);
        } else {
            self::assertSame([], $container->getExtensionConfig('framework'));
        }
    }
}
