<?php

/**
 * Plugin install process
 *
 * @return boolean
 */
function plugin_automaintenance_install()
{
    global $DB;

    // Create plugin tables
    $query = "CREATE TABLE IF NOT EXISTS `glpi_plugin_automaintenance_configs` (
        `id` int unsigned NOT NULL AUTO_INCREMENT,
        `name` varchar(255) NOT NULL DEFAULT '',
        `itemtype` varchar(100) NOT NULL DEFAULT '',
        `frequency_days` int NOT NULL DEFAULT '30',
        `maintenance_type` varchar(255) NOT NULL DEFAULT '',
        `target_entity` int NOT NULL DEFAULT '0',
        `is_active` tinyint NOT NULL DEFAULT '1',
        `last_run` datetime DEFAULT NULL,
        `date_creation` datetime DEFAULT NULL,
        `date_mod` datetime DEFAULT NULL,
        PRIMARY KEY (`id`),
        KEY `itemtype` (`itemtype`),
        KEY `is_active` (`is_active`),
        KEY `target_entity` (`target_entity`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $DB->queryOrDie($query, $DB->error());

    // Create logs table
    $query = "CREATE TABLE IF NOT EXISTS `glpi_plugin_automaintenance_logs` (
        `id` int unsigned NOT NULL AUTO_INCREMENT,
        `config_id` int unsigned NOT NULL DEFAULT '0',
        `item_id` int unsigned NOT NULL DEFAULT '0',
        `itemtype` varchar(100) NOT NULL DEFAULT '',
        `ticket_id` int unsigned NOT NULL DEFAULT '0',
        `action` varchar(255) NOT NULL DEFAULT '',
        `result` text,
        `date_creation` datetime DEFAULT NULL,
        PRIMARY KEY (`id`),
        KEY `config_id` (`config_id`),
        KEY `item_id_itemtype` (`item_id`, `itemtype`),
        KEY `ticket_id` (`ticket_id`),
        KEY `date_creation` (`date_creation`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $DB->queryOrDie($query, $DB->error());

    // Insert default configuration values
    Config::setConfigurationValues('plugin:Automaintenance', [
        'enabled' => 0,
        'default_team' => 0,
        'version' => PLUGIN_AUTOMAINTENANCE_VERSION
    ]);

    // Insert sample maintenance rules
    $sample_rules = [
        [
            'name' => 'Monthly Computer Antivirus Update',
            'itemtype' => 'Computer',
            'frequency_days' => 30,
            'maintenance_type' => 'antivirus_update',
            'target_entity' => 0,
            'is_active' => 1,
            'date_creation' => date('Y-m-d H:i:s')
        ],
        [
            'name' => 'Quarterly Printer Maintenance',
            'itemtype' => 'Printer', 
            'frequency_days' => 90,
            'maintenance_type' => 'hardware_inspection',
            'target_entity' => 0,
            'is_active' => 1,
            'date_creation' => date('Y-m-d H:i:s')
        ],
        [
            'name' => 'Weekly Network Equipment Check',
            'itemtype' => 'NetworkEquipment',
            'frequency_days' => 7,
            'maintenance_type' => 'performance_check',
            'target_entity' => 0,
            'is_active' => 1,
            'date_creation' => date('Y-m-d H:i:s')
        ]
    ];

    foreach ($sample_rules as $rule) {
        $DB->insertOrDie('glpi_plugin_automaintenance_configs', $rule);
    }

    // Register cron task
    CronTask::register('PluginAutomaintenanceConfig', 'automaintenance', HOUR_TIMESTAMP, [
        'comment' => __('Check and create automatic maintenance tasks', 'automaintenance'),
        'mode'    => CronTask::MODE_EXTERNAL
    ]);

    return true;
}

/**
 * Plugin uninstall process
 *
 * @return boolean
 */
function plugin_automaintenance_uninstall()
{
    global $DB;

    // Remove configuration values
    Config::deleteConfigurationValues('plugin:Automaintenance', [
        'enabled', 'default_team', 'version'
    ]);

    // Remove tables
    $tables = [
        'glpi_plugin_automaintenance_configs',
        'glpi_plugin_automaintenance_logs'
    ];

    foreach ($tables as $table) {
        $query = "DROP TABLE IF EXISTS `$table`";
        $DB->queryOrDie($query, $DB->error());
    }

    // Remove cron tasks
    $cron = new CronTask();
    $cron->deleteByCriteria(['itemtype' => 'PluginAutomaintenanceConfig']);

    return true;
}

