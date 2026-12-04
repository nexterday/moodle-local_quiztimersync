// This file is part of Moodle - http://moodle.org/

/**
 * Keeps the quiz countdown in step with the server so that time added
 * by an override appears immediately.
 *
 * @module     local_quiztimersync/sync
 */

import Ajax from 'core/ajax';

let timeoutId = null;

const timerReady = () => window.M && M.mod_quiz && M.mod_quiz.timer &&
    M.mod_quiz.timer.Y && typeof M.mod_quiz.timer.updateEndTime === 'function';

const poll = (attemptId, intervalMs) => {
    Ajax.call([{
        methodname: 'local_quiztimersync_get_time_left',
        args: {attemptid: attemptId},
    }])[0].then((result) => {
        if (result.finished) {
            return null;
        }
        if (result.timeleft >= 0 && timerReady()) {
            M.mod_quiz.timer.updateEndTime(result.timeleft);
        }
        timeoutId = setTimeout(() => poll(attemptId, intervalMs), intervalMs);
        return null;
    }).catch(() => {
        // Network blip or expired session: just try again later.
        timeoutId = setTimeout(() => poll(attemptId, intervalMs), intervalMs * 2);
    });
};

/**
 * @param {Number} attemptId
 * @param {Number} intervalSeconds
 */
export const init = (attemptId, intervalSeconds) => {
    if (timeoutId) {
        clearTimeout(timeoutId);
    }
    const intervalMs = Math.max(5, intervalSeconds) * 1000;
    timeoutId = setTimeout(() => poll(attemptId, intervalMs), intervalMs);
};
