<?php

include ('../../../inc/includes.php');

header("Content-Type: text/html; charset=UTF-8");
Html::header_nocache();

//Session::checkRight("plugin_automaintenance", READ);

if (isset($_GET['id'])) {
    $rule = new PluginAutomaintenanceRule();
    if ($_GET['id'] > 0) {
        $rule->getFromDB($_GET['id']);
    }
    
    echo "<form method='post' action='" . Plugin::getWebDir('automaintenance') . "/front/rule.form.php'>";
    echo "<input type='hidden' name='id' value='" . $_GET['id'] . "'>";
    
    echo "<table class='tab_cadre_fixe'>";
    echo "<tr><th colspan='4'>" . PluginAutomaintenanceRule::getTypeName(1) . "</th></tr>";
    
    $rule->showForm($_GET['id'], ['candel' => false]);
    
    echo "</table>";
    Html::closeForm();
}