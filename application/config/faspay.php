<?php
// application/config/faspay.php
// Konfigurasi kredensial dan endpoint Faspay

defined('BASEPATH') || exit('No direct script access allowed');

$private_secrets = array();
$private_secrets_path = APPPATH . 'config/secrets.php';
if (is_file($private_secrets_path)) {
    $loaded_private_secrets = require $private_secrets_path;
    if (is_array($loaded_private_secrets)) {
        $private_secrets = $loaded_private_secrets;
    }
}

$config['faspay_user_id'] = isset($private_secrets['faspay_user_id']) ? $private_secrets['faspay_user_id'] : (getenv('FASPAY_USER_ID') ?: '');
$config['faspay_password'] = isset($private_secrets['faspay_password']) ? $private_secrets['faspay_password'] : (getenv('FASPAY_PASSWORD') ?: '');
$config['faspay_merchant_id'] = isset($private_secrets['faspay_merchant_id']) ? $private_secrets['faspay_merchant_id'] : (getenv('FASPAY_MERCHANT_ID') ?: '');
$config['faspay_merchant_name'] = isset($private_secrets['faspay_merchant_name']) ? $private_secrets['faspay_merchant_name'] : (getenv('FASPAY_MERCHANT_NAME') ?: '');
$config['faspay_url'] = isset($private_secrets['faspay_url']) ? $private_secrets['faspay_url'] : (getenv('FASPAY_URL') ?: '');
