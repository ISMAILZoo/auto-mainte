<?php

if (!defined('GLPI_ROOT')) {
    die("Sorry. You can't access this file directly");
}

class PluginAutomaintenanceConfig extends CommonDBTM
{
    public static $rightname = 'plugin_automaintenance';

    public static function getTypeName($nb = 0)
    {
        return _n('Auto Maintenance Configuration', 'Auto Maintenance Configurations', $nb, 'automaintenance');
    }

    public function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
    {
        if ($item->getType() == 'Config') {
            return __('Auto Maintenance', 'automaintenance');
        }
        return '';
    }

    public static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
    {
        if ($item->getType() == 'Config') {
            self::showConfigForm($item);
        }
        return true;
    }

    public static function showConfigForm(Config $config)
    {
        global $CFG_GLPI, $DB;
        

        /*if ( !Session::haveRight(self::$rightname, READ)) {
            echo "<div class='center'>";
            echo "<p>" . __('ismail', 'automaintenance') . "</p>";
            echo "</div>";
            return false;
        }*/

        echo "<div class='center'>";
        echo "<form method='post' action='" . Plugin::getWebDir('automaintenance') . "/front/config.form.php'>";
        echo "<table class='tab_cadre_fixe'>";

        echo "<tr><th colspan='2'>" . __('Auto Maintenance Plugin Configuration', 'automaintenance') . "</th></tr>";

        // Plugin status
        $plugin_enabled = Config::getConfigurationValue('plugin:Automaintenance', 'enabled', 0);
        echo "<tr class='tab_bg_2'>";
        echo "<td><label for='plugin_enabled'>" . __('Enable Plugin', 'automaintenance') . "</label></td>";
        echo "<td>";
        Dropdown::showYesNo('plugin_enabled', $plugin_enabled);
        echo "</td></tr>";

        // Default maintenance team
        $default_team = Config::getConfigurationValue('plugin:Automaintenance', 'default_team', 0);
        echo "<tr class='tab_bg_2'>";
        echo "<td><label for='default_team'>" . __('Default Maintenance Team', 'automaintenance') . "</label></td>";
        echo "<td>";
        Group::dropdown(['name' => 'default_team', 'value' => $default_team]);
        echo "</td></tr>";

        // Plugin statistics
        if ($DB->tableExists('glpi_plugin_automaintenance_configs')) {
            $total_rules = countElementsInTable('glpi_plugin_automaintenance_configs');
            $active_rules = countElementsInTable('glpi_plugin_automaintenance_configs', ['is_active' => 1]);
            $total_logs = countElementsInTable('glpi_plugin_automaintenance_logs');

            echo "<tr class='tab_bg_2'>";
            echo "<td>" . __('Statistics', 'automaintenance') . "</td>";
            echo "<td>";
            echo sprintf(__('Total Rules: %d | Active Rules: %d | Total Logs: %d', 'automaintenance'), 
                        $total_rules, $active_rules, $total_logs);
            echo "</td></tr>";
        }

        //if (Session::haveRight(self::$rightname, UPDATE)) {
            echo "<tr class='tab_bg_2'>";
            echo "<td class='center' colspan='2'>";
            echo "<input type='submit' name='update_config' value='" . _sx('button', 'Save') . "' class='btn btn-primary'>";
            echo "</td></tr>";
        //}

        echo "</table>";
        Html::closeForm();
        echo "</div>";

        // Show maintenance rules
        self::showMaintenanceRules();

        // Show maintenance logs
        self::showMaintenanceLogs();

        return true;
    }

    public static function showMaintenanceRules()
    {
        global $DB, $CFG_GLPI;

        //if (!Session::haveRight('plugin_automaintenance', READ)) {
          // return false;
        //}

        echo "<br>";
        echo "<div class='center'>";
        echo "<table class='tab_cadre_fixehov'>";
        echo "<tr><th colspan='8'>" . __('Maintenance Rules', 'automaintenance') . "</th></tr>";

        echo "<tr>";
        echo "<th>" . __('Name') . "</th>";
        echo "<th>" . __('Asset Type') . "</th>";
        echo "<th>" . __('Frequency (days)') . "</th>";
        echo "<th>" . __('Maintenance Type') . "</th>";
        echo "<th>" . __('Entity') . "</th>";
        echo "<th>" . __('Active') . "</th>";
        echo "<th>" . __('Last Run') . "</th>";
        echo "<th>" . __('Actions') . "</th>";
        echo "</tr>";

        // Check if table exists
        if ($DB->tableExists('glpi_plugin_automaintenance_configs')) {
            $iterator = $DB->request([
                'FROM' => 'glpi_plugin_automaintenance_configs',
                'ORDER' => 'name'
            ]);

            $maintenance_types = [
                'antivirus_update' => __('Antivirus Update', 'automaintenance'),
                'hardware_inspection' => __('Hardware Inspection', 'automaintenance'),
                'software_update' => __('Software Update', 'automaintenance'),
                'cleaning' => __('Physical Cleaning', 'automaintenance'),
                'backup_check' => __('Backup Check', 'automaintenance'),
                'performance_check' => __('Performance Check', 'automaintenance')
            ];

            foreach ($iterator as $data) {
                echo "<tr class='tab_bg_2'>";
                echo "<td>" . $data['name'] . "</td>";
                echo "<td>" . $data['itemtype'] . "</td>";
                echo "<td>" . $data['frequency_days'] . "</td>";
                echo "<td>" . ($maintenance_types[$data['maintenance_type']] ?? $data['maintenance_type']) . "</td>";
                echo "<td>" . Dropdown::getDropdownName('glpi_entities', $data['target_entity']) . "</td>";
                echo "<td>" . Dropdown::getYesNo($data['is_active']) . "</td>";
                echo "<td>" . ($data['last_run'] ? Html::convDateTime($data['last_run']) : __('Never')) . "</td>";
                echo "<td>";
                //if (Session::haveRight('plugin_automaintenance', UPDATE)) {
                    echo "<a href='" . Plugin::getWebDir('automaintenance') . "/front/rule.form.php?id=" . $data['id'] . "'>" . __('Edit') . "</a>";
                    //if (Session::haveRight('plugin_automaintenance', PURGE)) {
                        echo " | <a href='#' onclick='if(confirm(\"" . __('Are you sure you want to delete this rule?', 'automaintenance') . "\")) { window.location=\"" . Plugin::getWebDir('automaintenance') . "/front/rule.form.php?id=" . $data['id'] . "&purge=1\"; }'>" . __('Delete') . "</a>";
                    //}
                //} else //{
                    echo __('oussama');
                //}
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr class='tab_bg_2'>";
            echo "<td colspan='8' class='center'>" . __('Database tables not found. Please reinstall the plugin.', 'automaintenance') . "</td>";
            echo "</tr>";
        }

        echo "</table>";

        // Add new rule button
        //if (Session::haveRight('plugin_automaintenance', UPDATE)) {
            echo "<br>";
            echo "<a href='" . Plugin::getWebDir('automaintenance') . "/front/rule.form.php?id=-1' class='btn btn-primary'>";
            echo __('Add New Rule', 'automaintenance');
            echo "</a>";
        //}

        echo "</div>";
    }

    public static function showMaintenanceLogs()
    {
        global $DB;

        if (!Session::haveRight('plugin_automaintenance', READ)) {
            return false;
        }

        echo "<br>";
        echo "<div class='center'>";
        echo "<table class='tab_cadre_fixehov'>";
        echo "<tr><th colspan='5'>" . __('Recent Maintenance Logs', 'automaintenance') . "</th></tr>";

        echo "<tr>";
        echo "<th>" . __('Date') . "</th>";
        echo "<th>" . __('Asset') . "</th>";
        echo "<th>" . __('Ticket') . "</th>";
        echo "<th>" . __('Action') . "</th>";
        echo "<th>" . __('Result') . "</th>";
        echo "</tr>";

        if ($DB->tableExists('glpi_plugin_automaintenance_logs')) {
            $iterator = $DB->request([
                'FROM' => 'glpi_plugin_automaintenance_logs',
                'ORDER' => 'date_creation DESC',
                'LIMIT' => 10
            ]);

            foreach ($iterator as $data) {
                echo "<tr class='tab_bg_2'>";
                echo "<td>" . Html::convDateTime($data['date_creation']) . "</td>";
                
                // Asset link
                if (class_exists($data['itemtype'])) {
                    $item = new $data['itemtype']();
                    if ($item->getFromDB($data['item_id'])) {
                        echo "<td>" . $item->getLink() . "</td>";
                    } else {
                        echo "<td>" . $data['itemtype'] . " #" . $data['item_id'] . " (deleted)</td>";
                    }
                } else {
                    echo "<td>" . $data['itemtype'] . " #" . $data['item_id'] . "</td>";
                }
                
                // Ticket link
                if ($data['ticket_id'] > 0) {
                    $ticket = new Ticket();
                    if ($ticket->getFromDB($data['ticket_id'])) {
                        echo "<td>" . $ticket->getLink() . "</td>";
                    } else {
                        echo "<td>Ticket #" . $data['ticket_id'] . " (deleted)</td>";
                    }
                } else {
                    echo "<td>-</td>";
                }
                
                echo "<td>" . $data['action'] . "</td>";
                echo "<td>" . $data['result'] . "</td>";
                echo "</tr>";
            }

            if (count($iterator) == 0) {
                echo "<tr class='tab_bg_2'>";
                echo "<td colspan='5' class='center'>" . __('No logs found', 'automaintenance') . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr class='tab_bg_2'>";
            echo "<td colspan='5' class='center'>" . __('Database tables not found. Please reinstall the plugin.', 'automaintenance') . "</td>";
            echo "</tr>";
        }

        echo "</table>";
        echo "</div>";
    }

    /**
     * Execute automatic maintenance cron task
     *
     * @param CronTask $task
     * @return int
     */
    public static function cronAutomaintenance($task)
    {
        global $DB;

        $plugin_enabled = Config::getConfigurationValue('plugin:Automaintenance', 'enabled', 0);
        if (!$plugin_enabled) {
            $task->log("Plugin is disabled");
            return 0;
        }

        $processed = 0;
        $errors = 0;

        // Get active maintenance rules
        $iterator = $DB->request([
            'FROM' => 'glpi_plugin_automaintenance_configs',
            'WHERE' => ['is_active' => 1]
        ]);

        foreach ($iterator as $config) {
            try {
                $result = self::processMaintenanceRule($config);
                if ($result > 0) {
                    $processed += $result;
                    $task->log("Processed {$result} items for rule: {$config['name']}");
                    
                    // Update last run timestamp
                    $DB->update(
                        'glpi_plugin_automaintenance_configs',
                        ['last_run' => date('Y-m-d H:i:s')],
                        ['id' => $config['id']]
                    );
                }
            } catch (Exception $e) {
                $errors++;
                $task->log("Error processing rule {$config['name']}: " . $e->getMessage());
            }
        }

        if ($errors > 0) {
            $task->log("Completed with {$errors} errors. Processed {$processed} maintenance tasks.");
            return -1;
        }

        $task->log("Successfully processed {$processed} maintenance tasks.");
        return 1;
    }

    /**
     * Process a single maintenance rule
     *
     * @param array $config
     * @return int Number of processed items
     */
    private static function processMaintenanceRule($config)
    {
        global $DB;

        $processed = 0;
        $itemtype = $config['itemtype'];

        if (!class_exists($itemtype)) {
            throw new Exception("Invalid itemtype: {$itemtype}");
        }

        // Calculate due date
        $due_date = date('Y-m-d', strtotime("-{$config['frequency_days']} days"));

        // Find items that need maintenance
        $item = new $itemtype();
        $table = $item->getTable();

        // Get items that haven't had maintenance recently
        $iterator = $DB->request([
            'SELECT' => ['id', 'name'],
            'FROM' => $table,
            'WHERE' => [
                'entities_id' => $config['target_entity'],
                'is_deleted' => 0
            ]
        ]);

        foreach ($iterator as $item_data) {
            // Check if maintenance is due for this item
            if (self::isMaintenanceDue($item_data['id'], $itemtype, $config)) {
                $ticket_id = self::createMaintenanceTicket($item_data, $config);
                if ($ticket_id > 0) {
                    self::logMaintenanceAction($config['id'], $item_data['id'], $itemtype, $ticket_id, 'created');
                    $processed++;
                }
            }
        }

        return $processed;
    }

    /**
     * Check if maintenance is due for an item
     *
     * @param int $item_id
     * @param string $itemtype
     * @param array $config
     * @return bool
     */
    private static function isMaintenanceDue($item_id, $itemtype, $config)
    {
        global $DB;

        $frequency_days = $config['frequency_days'];
        $due_date = date('Y-m-d H:i:s', strtotime("-{$frequency_days} days"));

        // Check if there's a recent maintenance log
        $iterator = $DB->request([
            'FROM' => 'glpi_plugin_automaintenance_logs',
            'WHERE' => [
                'config_id' => $config['id'],
                'item_id' => $item_id,
                'itemtype' => $itemtype,
                'date_creation' => ['>', $due_date]
            ],
            'LIMIT' => 1
        ]);

        return count($iterator) === 0;
    }

    /**
     * Create a maintenance ticket
     *
     * @param array $item_data
     * @param array $config
     * @return int Ticket ID
     */
    private static function createMaintenanceTicket($item_data, $config)
    {
        $ticket = new Ticket();
        
        $default_team = Config::getConfigurationValue('plugin:Automaintenance', 'default_team', 0);

        $input = [
            'name' => sprintf(__('Scheduled Maintenance: %s - %s', 'automaintenance'), 
                            $config['maintenance_type'], $item_data['name']),
            'content' => sprintf(__('Automatic maintenance task created for %s.\nMaintenance Type: %s\nAsset: %s', 'automaintenance'),
                               $config['itemtype'], $config['maintenance_type'], $item_data['name']),
            'status' => CommonITILObject::INCOMING,
            'urgency' => 2,
            'impact' => 2,
            'priority' => CommonITILObject::computePriority(2, 2),
            'entities_id' => $config['target_entity'],
            'itilcategories_id' => 0,
            'type' => Ticket::DEMAND_TYPE,
            '_groups_id_assign' => $default_team
        ];

        $ticket_id = $ticket->add($input);
        
        if ($ticket_id > 0) {
            // Link the asset to the ticket
            $item_ticket = new Item_Ticket();
            $item_ticket->add([
                'tickets_id' => $ticket_id,
                'items_id' => $item_data['id'],
                'itemtype' => $config['itemtype']
            ]);
        }

        return $ticket_id;
    }

    /**
     * Log maintenance action
     *
     * @param int $config_id
     * @param int $item_id
     * @param string $itemtype
     * @param int $ticket_id
     * @param string $action
     */
    private static function logMaintenanceAction($config_id, $item_id, $itemtype, $ticket_id, $action)
    {
        global $DB;

        $DB->insert('glpi_plugin_automaintenance_logs', [
            'config_id' => $config_id,
            'item_id' => $item_id,
            'itemtype' => $itemtype,
            'ticket_id' => $ticket_id,
            'action' => $action,
            'result' => 'success',
            'date_creation' => date('Y-m-d H:i:s')
        ]);
    }
}