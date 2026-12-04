<?php

declare(strict_types=1);

namespace Softspring\CmsSyliusBundle\Menu;

use Softspring\CmsBundle\Config\CmsConfig;
use Softspring\CmsSyliusBundle\DependencyInjection\SfsCmsSyliusExtension;
use Sylius\Bundle\UiBundle\Menu\Event\MenuBuilderEvent;

final class CmsMenuBuilder
{
    /**
     * Sylius 2 renders Tabler icons. This maps the Semantic UI icon names used by Sylius 1.
     */
    private const TABLER_ICONS = [
        'cms' => 'tabler:layout-board',
        'file alternate' => 'tabler:file-text',
        'vertically file alternate' => 'tabler:file-text',
        'vertically linkify' => 'tabler:link',
        'linkify' => 'tabler:link',
        'th' => 'tabler:layout-grid',
        'puzzle piece' => 'tabler:puzzle',
        'bars' => 'tabler:menu-2',
        'image outline' => 'tabler:photo',
        'cube' => 'tabler:cube',
    ];

    private CmsConfig $cmsConfig;

    private string $adminUi;

    public function __construct(CmsConfig $cmsConfig, string $adminUi = SfsCmsSyliusExtension::ADMIN_UI_SYLIUS_1)
    {
        $this->cmsConfig = $cmsConfig;
        $this->adminUi = $adminUi;
    }

    public function buildMenu(MenuBuilderEvent $menuBuilderEvent): void
    {
        $menu = $menuBuilderEvent->getMenu();

        $cmsRootMenuItem = $menu
            ->addChild('sfs_cms')
            ->setLabel('sfs_sylius_cms_plugin.ui.cms')
        ;

        if ($this->isSylius2()) {
            $cmsRootMenuItem->setLabelAttribute('icon', self::TABLER_ICONS['cms']);
        }

        $order = array_values(array_intersect(['dashboard', 'catalog', 'sfs_cms', 'sales', 'customers', 'marketing'], array_keys($menu->getChildren())));
        $order = array_merge($order, array_diff(array_keys($menu->getChildren()), $order));
        $menu->reorderChildren($order);

        foreach ($this->cmsConfig->getContents() as $contentId => $contentConfig) {
            $cmsRootMenuItem
                ->addChild($contentId, [
                    'route' => "sfs_cms_admin_content_{$contentId}_list",
                    'extras' => ['routes' => [
                        ['route' => "sfs_cms_admin_content_{$contentId}_list"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_create"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_import"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_details"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_update"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_duplicate"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_routes"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_delete"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_unpublish"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_preview"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_content"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_content_from_version"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_versions"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_keep_version"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_unkeep_version"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_recompile_version"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_version_preview"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_publish_version"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_export_version"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_version_info"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_import_version"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_cleanup_versions"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_seo"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_seo_version"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_delete_version"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_translations"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_translations_export"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_translations_export_all"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_translations_import"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_diff"],
                        ['route' => "sfs_cms_admin_content_{$contentId}_clear_compiled_version"],
                    ]],
                ])
                ->setLabel("sfs_sylius_cms_plugin.ui.contents.{$contentId}")
                ->setLabelAttribute('icon', $this->icon($contentConfig['meta']['sylius']['icon'] ?? 'vertically file alternate'))
            ;
        }

        $cmsRootMenuItem
            ->addChild('routes', [
                'route' => 'sfs_cms_admin_routes_list',
                'extras' => ['routes' => [
                    ['route' => 'sfs_cms_admin_routes_list'],
                    ['route' => 'sfs_cms_admin_routes_create'],
                    ['route' => 'sfs_cms_admin_routes_update'],
                    ['route' => 'sfs_cms_admin_routes_delete'],
                    ['route' => 'sfs_cms_admin_routes_read'],
                ]],
            ])
            ->setLabel('sfs_sylius_cms_plugin.ui.routes')
            ->setLabelAttribute('icon', $this->icon('vertically linkify'))
        ;

        if ($this->cmsConfig->hasRegisteredPlugin('SfsCmsSectionsPlugin')) {
            $cmsRootMenuItem
                ->addChild('sections', [
                    'route' => 'sfs_cms_admin_sections_list',
                    'extras' => ['routes' => [
                        ['route' => 'sfs_cms_admin_sections_list'],
                        ['route' => 'sfs_cms_admin_sections_create'],
                        ['route' => 'sfs_cms_admin_sections_import'],
                        ['route' => 'sfs_cms_admin_sections_details'],
                        ['route' => 'sfs_cms_admin_sections_update'],
                        ['route' => 'sfs_cms_admin_sections_duplicate'],
                        ['route' => 'sfs_cms_admin_sections_routes'],
                        ['route' => 'sfs_cms_admin_sections_delete'],
                        ['route' => 'sfs_cms_admin_sections_unpublish'],
                        ['route' => 'sfs_cms_admin_sections_preview'],
                        ['route' => 'sfs_cms_admin_sections_content'],
                        ['route' => 'sfs_cms_admin_sections_content_from_version'],
                        ['route' => 'sfs_cms_admin_sections_versions'],
                        ['route' => 'sfs_cms_admin_sections_keep_version'],
                        ['route' => 'sfs_cms_admin_sections_unkeep_version'],
                        ['route' => 'sfs_cms_admin_sections_recompile_version'],
                        ['route' => 'sfs_cms_admin_sections_version_preview'],
                        ['route' => 'sfs_cms_admin_sections_publish_version'],
                        ['route' => 'sfs_cms_admin_sections_export_version'],
                        ['route' => 'sfs_cms_admin_sections_version_info'],
                        ['route' => 'sfs_cms_admin_sections_import_version'],
                        ['route' => 'sfs_cms_admin_sections_cleanup_versions'],
                        ['route' => 'sfs_cms_admin_sections_seo'],
                        ['route' => 'sfs_cms_admin_sections_seo_version'],
                        ['route' => 'sfs_cms_admin_sections_delete_version'],
                        ['route' => 'sfs_cms_admin_sections_translations'],
                        ['route' => 'sfs_cms_admin_sections_translations_export'],
                        ['route' => 'sfs_cms_admin_sections_translations_export_all'],
                        ['route' => 'sfs_cms_admin_sections_translations_import'],
                        ['route' => 'sfs_cms_admin_sections_clear_compiled_version'],
                    ]],
                ])
                ->setLabel('sfs_sylius_cms_plugin.ui.sections')
                ->setLabelAttribute('icon', $this->icon('th'));
        }

        $cmsRootMenuItem
            ->addChild('blocks', [
                'route' => 'sfs_cms_admin_blocks_list',
                'extras' => ['routes' => [
                    ['route' => 'sfs_cms_admin_blocks_list'],
                    ['route' => 'sfs_cms_admin_blocks_create'],
                    ['route' => 'sfs_cms_admin_blocks_update'],
                    ['route' => 'sfs_cms_admin_blocks_delete'],
                    ['route' => 'sfs_cms_admin_blocks_read'],
                ]],
            ])
            ->setLabel('sfs_sylius_cms_plugin.ui.blocks')
            ->setLabelAttribute('icon', $this->icon('puzzle piece'))
        ;

        $cmsRootMenuItem
            ->addChild('menus', [
                'route' => 'sfs_cms_admin_menus_list',
                'extras' => ['routes' => [
                    ['route' => 'sfs_cms_admin_menus_list'],
                    ['route' => 'sfs_cms_admin_menus_create'],
                    ['route' => 'sfs_cms_admin_menus_update'],
                    ['route' => 'sfs_cms_admin_menus_delete'],
                    ['route' => 'sfs_cms_admin_menus_read'],
                ]],
            ])
            ->setLabel('sfs_sylius_cms_plugin.ui.menus')
            ->setLabelAttribute('icon', $this->icon('bars'))
        ;

        $cmsRootMenuItem
            ->addChild('medias', [
                'route' => 'sfs_media_admin_medias_list',
                'extras' => ['routes' => [
                    ['route' => 'sfs_media_admin_medias_list'],
                    ['route' => 'sfs_media_admin_medias_create'],
                    ['route' => 'sfs_media_admin_medias_update'],
                    ['route' => 'sfs_media_admin_medias_delete'],
                    ['route' => 'sfs_media_admin_medias_read'],
                    ['route' => 'sfs_media_admin_medias_create_from'],
                    ['route' => 'sfs_media_admin_medias_migrate'],
                    ['route' => 'sfs_media_admin_medias_regenerate'],
                ]],
            ])
            ->setLabel('sfs_sylius_cms_plugin.ui.medias')
            ->setLabelAttribute('icon', $this->icon('image outline'))
        ;
    }

    private function isSylius2(): bool
    {
        return SfsCmsSyliusExtension::ADMIN_UI_SYLIUS_2 === $this->adminUi;
    }

    private function icon(string $icon): string
    {
        if (!$this->isSylius2() || str_contains($icon, ':')) {
            return $icon;
        }

        return self::TABLER_ICONS[$icon] ?? self::TABLER_ICONS['file alternate'];
    }
}
