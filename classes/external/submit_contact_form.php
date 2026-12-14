<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle. If not, see <https://www.gnu.org/licenses/>.

/**
 * Contact Form element: send the visitor's message to the site support contact.
 *
 * The recipient is never taken from the request: it is always the support user
 * (Site administration > Server > Support contact).
 *
 * @package   local_moon
 * @author    Moon Framework Team https://moonframe.work
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */

namespace local_moon\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;

/**
 * Web service that emails a contact form message to the site support contact.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */
class submit_contact_form extends external_api {

    /** Seconds a visitor (by IP) must wait between two messages. */
    const RATE_LIMIT_SECONDS = 60;

    /**
     * Signed token describing the phone field mode of a rendered form, so it cannot be tampered with.
     *
     * @param string $mode One of 'off', 'optional', 'required'.
     * @return string
     */
    public static function phone_token(string $mode): string {
        return hash_hmac('sha256', 'local_moon_contactform:' . $mode, get_site_identifier());
    }

    /**
     * Describes the parameters of execute().
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'firstname' => new external_value(PARAM_TEXT, 'First name'),
            'lastname'  => new external_value(PARAM_TEXT, 'Last name'),
            'email'     => new external_value(PARAM_RAW_TRIMMED, 'Email address'),
            'phone'     => new external_value(PARAM_TEXT, 'Phone', VALUE_DEFAULT, ''),
            'message'   => new external_value(PARAM_TEXT, 'Message'),
            'website'   => new external_value(PARAM_RAW, 'Honeypot, must stay empty', VALUE_DEFAULT, ''),
            'pageurl'   => new external_value(PARAM_LOCALURL, 'Page the form was sent from', VALUE_DEFAULT, ''),
            'phonemode' => new external_value(PARAM_ALPHA, 'Phone field mode: off, optional or required', VALUE_DEFAULT, 'required'),
            'phonetoken' => new external_value(PARAM_ALPHANUM, 'Signature of the phone mode', VALUE_DEFAULT, ''),
        ]);
    }

    /**
     * Validate and send a contact form message.
     *
     * @param string $firstname
     * @param string $lastname
     * @param string $email
     * @param string $phone
     * @param string $message
     * @param string $website Honeypot.
     * @param string $pageurl
     * @param string $phonemode off, optional or required.
     * @param string $phonetoken Signature of $phonemode.
     * @return array
     */
    public static function execute($firstname, $lastname, $email, $phone, $message, $website = '', $pageurl = '',
            $phonemode = 'required', $phonetoken = ''): array {
        global $CFG, $SITE, $PAGE;

        $params = self::validate_parameters(self::execute_parameters(), compact(
            'firstname', 'lastname', 'email', 'phone', 'message', 'website', 'pageurl', 'phonemode', 'phonetoken'));

        $context = \context_system::instance();
        if (isloggedin()) {
            self::validate_context($context);
        } else {
            // Visitors who are not logged in (service-nologin.php): validate_context() would call require_login().
            $PAGE->set_context($context);
        }
        require_capability('local/moon:view', $context);

        // Bots fill every field: pretend success so they learn nothing.
        if (trim($params['website']) !== '') {
            return ['status' => true, 'message' => get_string('contactform_success', 'local_moon')];
        }

        $errors = [];
        $firstname = trim(\core_text::substr($params['firstname'], 0, 100));
        $lastname  = trim(\core_text::substr($params['lastname'], 0, 100));
        $email     = trim($params['email']);
        $phone     = trim(\core_text::substr($params['phone'], 0, 40));
        $text      = trim(\core_text::substr($params['message'], 0, 5000));
        if ($firstname === '') {
            $errors[] = 'firstname';
        }
        if ($lastname === '') {
            $errors[] = 'lastname';
        }
        if ($email === '' || !validate_email($email)) {
            $errors[] = 'email';
        }
        // An unsigned or forged phone mode falls back to the strictest one.
        $mode = $params['phonemode'];
        if (!in_array($mode, ['off', 'optional', 'required'], true)
                || !hash_equals(self::phone_token($mode), (string) $params['phonetoken'])) {
            $mode = 'required';
        }
        if ($mode === 'off') {
            $phone = '';
        } else if ($mode === 'required' && $phone === '') {
            $errors[] = 'phone';
        }
        if ($phone !== '' && !preg_match('/^[0-9+().\-\s]{6,40}$/', $phone)) {
            $errors[] = 'phone';
        }
        if (\core_text::strlen($text) < 10) {
            $errors[] = 'message';
        }
        if ($errors) {
            return ['status' => false, 'message' => get_string('contactform_invalid', 'local_moon')];
        }

        $cache = \cache::make_from_params(\cache_store::MODE_APPLICATION, 'local_moon', 'contactform');
        $key = 'ip_' . md5(getremoteaddr());

        // The lock makes check, send and update atomic for one IP.
        $lockfactory = \core\lock\lock_config::get_lock_factory('local_moon_contactform');
        $lock = $lockfactory->get_lock($key, 5);
        if (!$lock) {
            return ['status' => false, 'message' => get_string('contactform_toosoon', 'local_moon')];
        }
        try {
            return self::send_message($cache, $key, $context, $firstname, $lastname, $email, $phone, $text, $params['pageurl']);
        } finally {
            $lock->release();
        }
    }

    /**
     * Rate limit check, email sending and timestamp update. Must be called while holding the IP lock.
     *
     * @param \cache $cache
     * @param string $key
     * @param \context $context
     * @param string $firstname
     * @param string $lastname
     * @param string $email
     * @param string $phone
     * @param string $text
     * @param string $pageurl
     * @return array
     */
    private static function send_message($cache, string $key, $context, string $firstname, string $lastname,
            string $email, string $phone, string $text, string $pageurl): array {
        global $CFG, $SITE;

        $last = (int) $cache->get($key);
        if ($last && (time() - $last) < self::RATE_LIMIT_SECONDS) {
            return ['status' => false, 'message' => get_string('contactform_toosoon', 'local_moon')];
        }

        $supportuser = \core_user::get_support_user();
        $noreply = \core_user::get_noreply_user();
        $fullname = $firstname . ' ' . $lastname;

        $a = (object) [
            'site'    => format_string($SITE->fullname, true, ['context' => $context]),
            'name'    => $fullname,
            'email'   => $email,
            'phone'   => $phone !== '' ? $phone : '-',
            'message' => $text,
            'page'    => $pageurl ? (new \moodle_url($pageurl))->out(false) : $CFG->wwwroot,
            'ip'      => getremoteaddr(),
        ];
        $subject = get_string('contactform_emailsubject', 'local_moon', $a);
        $body = get_string('contactform_emailbody', 'local_moon', $a);
        $bodyhtml = text_to_html(s($body), false, false, true);

        $sent = email_to_user($supportuser, $noreply, $subject, $body, $bodyhtml, '', '', true, $email, $fullname);
        if (!$sent) {
            return ['status' => false, 'message' => get_string('contactform_failed', 'local_moon')];
        }
        $cache->set($key, time());
        return ['status' => true, 'message' => get_string('contactform_success', 'local_moon')];
    }

    /**
     * Describes the return value of execute().
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'status'  => new external_value(PARAM_BOOL, 'True when the message was accepted'),
            'message' => new external_value(PARAM_TEXT, 'Message to show to the visitor'),
        ]);
    }
}
