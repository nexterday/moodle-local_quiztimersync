<?php
defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Quiz timer sync';
$string['enabled'] = 'Enable live timer sync';
$string['enabled_desc'] = 'While a student is on a quiz attempt page, poll the server so that time extensions from user or group overrides appear on their timer without a page reload.';
$string['interval'] = 'Poll interval (seconds)';
$string['interval_desc'] = 'How often the attempt page checks the server. Minimum 5. Lower values update faster but add server load during busy exams.';
$string['notyourattempt'] = 'You can only check the timer of your own attempt.';
$string['privacy:metadata'] = 'The Quiz timer sync plugin does not store any personal data.';
