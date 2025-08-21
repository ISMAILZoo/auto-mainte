<?php

include ('../../../inc/includes.php');

//Session::checkRight("plugin_automaintenance", READ);

$rule = new PluginAutomaintenanceRule();

if (isset($_POST["add"])) {
    $rule->check(-1, CREATE, $_POST);
    if ($rule->add($_POST)) {
        Session::addMessageAfterRedirect(__('Rule added successfully', 'automaintenance'));
    } else {
        Session::addMessageAfterRedirect(__('Error adding rule', 'automaintenance'), false, ERROR);
    }
    Html::back();

} else if (isset($_POST["update"])) {
    $rule->check($_POST['id'], UPDATE);
    if ($rule->update($_POST)) {
        Session::addMessageAfterRedirect(__('Rule updated successfully', 'automaintenance'));
    } else {
        Session::addMessageAfterRedirect(__('Error updating rule', 'automaintenance'), false, ERROR);
    }
    Html::back();

} else if (isset($_POST["purge"])) {
    $rule->check($_POST['id'], PURGE);
    if ($rule->delete($_POST, 1)) {
        Session::addMessageAfterRedirect(__('Rule deleted successfully', 'automaintenance'));
    } else {
        Session::addMessageAfterRedirect(__('Error deleting rule', 'automaintenance'), false, ERROR);
    }
    $rule->redirectToList();

} else {
    Html::header(
        PluginAutomaintenanceRule::getTypeName(1),
        $_SERVER['PHP_SELF'],
        "tools",
        "pluginautomaintenancerule"
    );

    $rule->display([
        'id' => $_GET["id"] ?? -1,
        'formoptions' => "data-track-changes=true"
    ]);

    Html::footer();
}