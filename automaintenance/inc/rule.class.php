<?php

if (!defined('GLPI_ROOT')) {
    die("Sorry. You can't access this file directly");
}

class PluginAutomaintenanceRule extends CommonDBTM
{
    public static $rightname = 'plugin_automaintenance';

    public static function getTypeName($nb = 0)
    {
        return _n('Maintenance Rule', 'Maintenance Rules', $nb, 'automaintenance');
    }

    public function defineTabs($options = [])
    {
        $ong = [];
        $this->addDefaultFormTab($ong);
        return $ong;
    }

    public function showForm($ID, array $options = [])
    {
        $this->initForm($ID, $options);
        $this->showFormHeader($options);

        echo "<tr class='tab_bg_1'>";
        echo "<td>" . __('Name') . "</td>";
        echo "<td>";
        echo Html::input('name', ['value' => $this->fields['name'], 'size' => 50]);
        echo "</td>";
        echo "<td>" . __('Active') . "</td>";
        echo "<td>";
        Dropdown::showYesNo('is_active', $this->fields['is_active']);
        echo "</td></tr>";

        echo "<tr class='tab_bg_1'>";
        echo "<td>" . __('Asset Type') . "</td>";
        echo "<td>";
        $itemtypes = [
            'Computer' => __('Computers'),
            'Printer' => __('Printers'),
            'NetworkEquipment' => __('Network Equipment'),
            'Phone' => __('Phones'),
            'Monitor' => __('Monitors')
        ];
        Dropdown::showFromArray('itemtype', $itemtypes, [
            'value' => $this->fields['itemtype']
        ]);
        echo "</td>";
        echo "<td>" . __('Frequency (days)') . "</td>";
        echo "<td>";
        echo Html::input('frequency_days', ['value' => $this->fields['frequency_days'], 'type' => 'number', 'min' => 1]);
        echo "</td></tr>";

        echo "<tr class='tab_bg_1'>";
        echo "<td>" . __('Maintenance Type') . "</td>";
        echo "<td>";
        $maintenance_types = [
            'antivirus_update' => __('Antivirus Update', 'automaintenance'),
            'hardware_inspection' => __('Hardware Inspection', 'automaintenance'),
            'software_update' => __('Software Update', 'automaintenance'),
            'cleaning' => __('Physical Cleaning', 'automaintenance'),
            'backup_check' => __('Backup Check', 'automaintenance'),
            'performance_check' => __('Performance Check', 'automaintenance')
        ];
        Dropdown::showFromArray('maintenance_type', $maintenance_types, [
            'value' => $this->fields['maintenance_type']
        ]);
        echo "</td>";
        echo "<td>" . __('Target Entity') . "</td>";
        echo "<td>";
        Entity::dropdown(['value' => $this->fields['target_entity']]);
        echo "</td></tr>";

        $this->showFormButtons($options);
        return true;
    }

    public function getEmpty()
    {
        parent::getEmpty();
        $this->fields['frequency_days'] = 30;
        $this->fields['is_active'] = 1;
        $this->fields['target_entity'] = 0;
    }

    public function prepareInputForAdd($input)
    {
        if (!isset($input['name']) || empty($input['name'])) {
            Session::addMessageAfterRedirect(__('Name is mandatory', 'automaintenance'), false, ERROR);
            return false;
        }

        if (!isset($input['itemtype']) || empty($input['itemtype'])) {
            Session::addMessageAfterRedirect(__('Asset type is mandatory', 'automaintenance'), false, ERROR);
            return false;
        }

        $input['date_creation'] = date('Y-m-d H:i:s');
        return $input;
    }

    public function prepareInputForUpdate($input)
    {
        $input['date_mod'] = date('Y-m-d H:i:s');
        return $input;
    }
}