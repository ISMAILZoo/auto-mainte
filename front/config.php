<?php

include ('../../../inc/includes.php');

//Session::checkRight("plugin_automaintenance", READ);

Html::header(
    __('Auto Maintenance Configuration', 'automaintenance'),
    $_SERVER['PHP_SELF'],
    "tools",
    "pluginautomaintenanceconfig"
);

$config = new Config();
$config->showFormHeader();

$plugin_config = new PluginAutomaintenanceConfig();
$plugin_config->displayTabContentForItem($config);

Html::footer();