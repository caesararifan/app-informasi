<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Add support for sending the CodeIgniter CSRF token in the
 * X-CSRF-Token header used by same-origin AJAX and fetch requests.
 */
class MY_Security extends CI_Security
{
    public function csrf_verify()
    {
        if (
            isset($_SERVER['REQUEST_METHOD'])
            && strtoupper($_SERVER['REQUEST_METHOD']) === 'POST'
            && isset($_SERVER['HTTP_X_CSRF_TOKEN'])
            && is_string($_SERVER['HTTP_X_CSRF_TOKEN'])
            && $_SERVER['HTTP_X_CSRF_TOKEN'] !== ''
        ) {
            $_POST[$this->get_csrf_token_name()] = $_SERVER['HTTP_X_CSRF_TOKEN'];
        }

        return parent::csrf_verify();
    }
}
