<?php

declare(strict_types=1);

namespace Softspring\CmsSyliusBundle\DependencyInjection\Compiler;

use Softspring\CmsSyliusBundle\DependencyInjection\SfsCmsSyliusExtension;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Finder\Finder;

class AddTwigNamespacesPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        $twigFilesystemLoaderDefinition = $container->getDefinition('twig.loader.native_filesystem');

        $adminUi = $container->hasParameter(SfsCmsSyliusExtension::ADMIN_UI_PARAMETER) ? $container->getParameter(SfsCmsSyliusExtension::ADMIN_UI_PARAMETER) : SfsCmsSyliusExtension::ADMIN_UI_SYLIUS_1;
        $templatesPath = \dirname(__DIR__, 3).'/templates/'.(SfsCmsSyliusExtension::ADMIN_UI_SYLIUS_2 === $adminUi ? 'sylius2/bundles' : 'bundles');

        // register project namespaces before collections to allow overriding
        foreach ((new Finder())->in($templatesPath)->depth(0)->directories() as $directory) {
            $twigFilesystemLoaderDefinition->addMethodCall('prependPath', [$directory->getRealPath(), str_replace('Bundle', '', $directory->getBasename())]);
        }
    }
}
