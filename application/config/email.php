<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['protocol'] = 'smtp';
$config['smtp_host'] = config_item('smtp_default_host');
$config['smtp_port'] = 465;
$config['smtp_user'] = config_item('smtp_default_user');
$config['smtp_pass'] = config_item('smtp_default_pass'); // Pastikan ini adalah 16-digit App Password, bukan password login biasa
$config['mailtype'] = 'html';
$config['charset']  = 'utf-8';
// WAJIB DITAMBAHKAN DUA BARIS INI:
$config['newline']  = "\r\n";
$config['crlf']     = "\r\n";