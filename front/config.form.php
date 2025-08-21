<?php

include ('../../../inc/includes.php');

//Session::checkRight("plugin_automaintenance", UPDATE);

if (isset($_POST['update_config'])) {
    Config::setConfigurationValues('plugin:Automaintenance', [
        'enabled' => $_POST['plugin_enabled'] ?? 0,
        'default_team' => $_POST['default_team'] ?? 0
    ]);
    
    Session::addMessageAfterRedirect(__('Configuration updated successfully', 'automaintenance'));
    Html::back();
} else {
    Html::displayErrorAndDie(__('Invalid action'));
}