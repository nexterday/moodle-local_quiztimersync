<?php
namespace local_quiztimersync;

use core\hook\output\before_footer_html_generation;

/**
 * Loads the sync JavaScript on the quiz attempt page.
 */
class hook_callbacks {

    public static function before_footer(before_footer_html_generation $hook): void {
        global $PAGE;

        if ($PAGE->pagetype !== 'mod-quiz-attempt') {
            return;
        }
        if (!get_config('local_quiztimersync', 'enabled')) {
            return;
        }
        $attemptid = optional_param('attempt', 0, PARAM_INT);
        if (!$attemptid) {
            return;
        }
        $interval = max(5, (int) get_config('local_quiztimersync', 'interval') ?: 15);

        $PAGE->requires->js_call_amd('local_quiztimersync/sync', 'init', [$attemptid, $interval]);
    }
}
