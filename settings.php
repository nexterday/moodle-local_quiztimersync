<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_quiztimersync',
        get_string('pluginname', 'local_quiztimersync'));
    $ADMIN->add('localplugins', $settings);

    $settings->add(new admin_setting_configcheckbox('local_quiztimersync/enabled',
        get_string('enabled', 'local_quiztimersync'),
        get_string('enabled_desc', 'local_quiztimersync'), 1));

    $settings->add(new admin_setting_configtext('local_quiztimersync/interval',
        get_string('interval', 'local_quiztimersync'),
        get_string('interval_desc', 'local_quiztimersync'), 15, PARAM_INT));
}
