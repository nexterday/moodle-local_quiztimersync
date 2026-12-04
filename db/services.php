<?php
defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_quiztimersync_get_time_left' => [
        'classname'     => \local_quiztimersync\external\get_time_left::class,
        'description'   => 'Returns the seconds left on the current user\'s in-progress quiz attempt, '
                         . 'with any user/group overrides applied.',
        'type'          => 'read',
        'ajax'          => true,
        'loginrequired' => true,
    ],
];
