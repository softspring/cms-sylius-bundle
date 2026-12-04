<?php

declare(strict_types=1);

namespace Softspring\CmsSyliusBundle\Tests\Unit\DependencyInjection\Compiler;

use PHPUnit\Framework\TestCase;
use Softspring\CmsSyliusBundle\DependencyInjection\Compiler\AddTwigNamespacesPass;
use Softspring\CmsSyliusBundle\DependencyInjection\SfsCmsSyliusExtension;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;

class AddTwigNamespacesPassTest extends TestCase
{
    public function testItPrependsTemplateNamespaces(): void
    {
        $definition = new Definition();
        $container = new ContainerBuilder();
        $container->setDefinition('twig.loader.native_filesystem', $definition);

        (new AddTwigNamespacesPass())->process($container);

        $methodCalls = $definition->getMethodCalls();
        $namespaces = array_map(fn (array $call): string => $call[1][1], $methodCalls);

        self::assertContains('SfsCms', $namespaces);
        self::assertContains('SfsMedia', $namespaces);
        self::assertContains('SfsCmsSectionsPlugin', $namespaces);
        self::assertContains('SfsCmsDataPlugin', $namespaces);
    }

    public function testItPrependsTheSylius2TemplatesForTheSylius2Admin(): void
    {
        $definition = new Definition();
        $container = new ContainerBuilder();
        $container->setDefinition('twig.loader.native_filesystem', $definition);
        $container->setParameter(SfsCmsSyliusExtension::ADMIN_UI_PARAMETER, SfsCmsSyliusExtension::ADMIN_UI_SYLIUS_2);

        (new AddTwigNamespacesPass())->process($container);

        $paths = [];
        foreach ($definition->getMethodCalls() as $call) {
            $paths[$call[1][1]] = $call[1][0];
        }

        self::assertArrayHasKey('SfsCms', $paths);
        self::assertArrayHasKey('SfsMedia', $paths);
        self::assertArrayNotHasKey('SfsCmsSectionsPlugin', $paths);
        self::assertStringContainsString('/templates/sylius2/bundles/', $paths['SfsCms']);
    }
}
