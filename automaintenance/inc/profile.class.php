<?php

if (!defined('GLPI_ROOT')) {
    die("Sorry. You can't access this file directly");
}

class PluginAutomaintenanceProfile extends Profile
{
    public static $rightname = 'plugin_automaintenance';

    public function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
    {
        return self::createTabEntry(__('Auto Maintenance', 'automaintenance'));
    }

    public static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
    {
        $profile = new self();
        $profile->showForm($item->getID());
        return true;
    }

    public function showForm($profiles_id, array $options = [])
    {
        $profile = new Profile();
        if ($profiles_id) {
            $profile->getFromDB($profiles_id);
        }

        $rights = $this->getAllRights();
        $profile->displayRightsChoiceMatrix($rights, [
            'canedit' => Session::haveRightsOr(self::$rightname, [CREATE, UPDATE, PURGE]),
            'default_class' => 'tab_bg_2'
        ]);

        return true;
    }

    public static function getAllRights($interface = 'central')
    {
        return [
            [
                'itemtype' => 'PluginAutomaintenanceConfig',
                'label' => __('Auto Maintenance', 'automaintenance'),
                'field' => 'plugin_automaintenance'
            ]
        ];
    }

    public static function addDefaultProfileInfos($profiles_id, $rights, $drop_existing = false)
    {
        $profileRight = new ProfileRight();
        foreach ($rights as $right => $value) {
            if (!countElementsInTable(
                'glpi_profilerights',
                ['profiles_id' => $profiles_id, 'name' => $right]
            )) {
                $myright['profiles_id'] = $profiles_id;
                $myright['name'] = $right;
                $myright['rights'] = $value;
                $profileRight->add($myright);

                //Add right to the current session
                $_SESSION['glpiactiveprofile'][$right] = $value;
            }
        }
    }

    public static function createFirstAccess($profiles_id)
    {
        self::addDefaultProfileInfos($profiles_id, ['plugin_automaintenance' => ALLSTANDARDRIGHT], true);
    }

    public static function initProfile()
    {
        global $DB;
        $profile = new self();

        // For existing profiles
        foreach ($DB->request("SELECT * FROM glpi_profiles") as $data) {
            if (!countElementsInTable(
                'glpi_profilerights',
                ['profiles_id' => $data['id'], 'name' => 'plugin_automaintenance']
            )) {
                ProfileRight::addProfileRights(['plugin_automaintenance'], $data['id']);
            }
        }

        // For current session if profile loaded
        if (isset($_SESSION['glpiactiveprofile'])) {
            $_SESSION['glpiactiveprofile']['plugin_automaintenance'] = 0;
        }
    }
}