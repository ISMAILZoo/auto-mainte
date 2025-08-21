<?php

if (!defined('GLPI_ROOT')) {
    die("Sorry. You can't access this file directly");
}

class PluginAutomaintenanceLog extends CommonDBTM
{
    public static $rightname = 'plugin_automaintenance';

    public static function getTypeName($nb = 0)
    {
        return _n('Maintenance Log', 'Maintenance Logs', $nb, 'automaintenance');
    }

    public function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
    {
        if ($item instanceof PluginAutomaintenanceConfig) {
            return self::createTabEntry(self::getTypeName(Session::getPluralNumber()));
        }
        return '';
    }

    public static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
    {
        if ($item instanceof PluginAutomaintenanceConfig) {
            self::showForConfig($item);
        }
        return true;
    }

    public static function showForConfig(PluginAutomaintenanceConfig $config)
    {
        global $DB;

        $iterator = $DB->request([
            'FROM' => 'glpi_plugin_automaintenance_logs',
            'ORDER' => 'date_creation DESC',
            'LIMIT' => 50
        ]);

        echo "<div class='center'>";
        echo "<table class='tab_cadre_fixehov'>";
        echo "<tr>";
        echo "<th>" . __('Date') . "</th>";
        echo "<th>" . __('Asset') . "</th>";
        echo "<th>" . __('Ticket') . "</th>";
        echo "<th>" . __('Action') . "</th>";
        echo "<th>" . __('Result') . "</th>";
        echo "</tr>";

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

        echo "</table>";
        echo "</div>";
    }
}