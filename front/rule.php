<?php

include ('../../../inc/includes.php');

//Session::checkRight("plugin_automaintenance", READ);

Html::header(
    PluginAutomaintenanceRule::getTypeName(Session::getPluralNumber()),
    $_SERVER['PHP_SELF'],
    "tools",
    "pluginautomaintenancerule"
);

Search::show('PluginAutomaintenanceRule');

Html::footer();