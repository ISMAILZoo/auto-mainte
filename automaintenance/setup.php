<?php

define('PLUGIN_AUTOMAINTENANCE_VERSION', '1.0.0');

/**
 * Plugin initialization function
 */
function plugin_init_automaintenance()
{
    global $PLUGIN_HOOKS;

    $PLUGIN_HOOKS['csrf_compliant']['automaintenance'] = true;
    $PLUGIN_HOOKS['change_profile']['automaintenance'] = ['PluginAutomaintenanceProfile', 'initProfile'];

    if (Session::getLoginUserID()) {
        // Add menu item
        Plugin::registerClass('PluginAutomaintenanceConfig', [
            'addtabon' => 'Config'
        ]);

        // Register cron tasks
        $PLUGIN_HOOKS['cron']['automaintenance'] = 1;

        // Add configuration tab
        $PLUGIN_HOOKS['config_page']['automaintenance'] = 'front/config.php';
        
        // Add menu entry
        $PLUGIN_HOOKS['menu_toadd']['automaintenance'] = [
            'tools' => 'PluginAutomaintenanceConfig'
        ];

        // Add direct menu item
        $PLUGIN_HOOKS['menu_entry']['automaintenance'] = 'front/config.php';

        // Display hook
        $PLUGIN_HOOKS['display_login']['automaintenance'] = false;
    }
}

/**
 * Plugin version
 */
function plugin_version_automaintenance()
{
    return [
        'name'           => __('Auto Maintenance', 'automaintenance'),
        'version'        => PLUGIN_AUTOMAINTENANCE_VERSION,
        'author'         => 'BEN ZBAIR Ismail',
        'license'        => 'GPLv2+',
        'homepage'       => '***',
        'requirements'   => [
            'glpi' => [
                'min' => '10.0.0',
                'max' => '10.1.0',
            ],
            'php' => [
                'min' => '7.4',
            ]
        ]
    ];
}

/**
 * Check plugin prerequisites before installation
 */
function plugin_automaintenance_check_prerequisites()
{
    if (version_compare(GLPI_VERSION, '10.0.0', 'lt') || version_compare(GLPI_VERSION, '10.1.0', 'ge')) {
        if (method_exists('Plugin', 'messageIncompatible')) {
            echo Plugin::messageIncompatible('core', '10.0.0', '10.1.0');
        }
        return false;
    }

    if (version_compare(PHP_VERSION, '7.4', 'lt')) {
        if (method_exists('Plugin', 'messageIncompatible')) {
            echo Plugin::messageIncompatible('php', '7.4');
        }
        return false;
    }

    return true;
}

/**
 * Check plugin configuration
 */
function plugin_automaintenance_check_config()
{
    return true;
}