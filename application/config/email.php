<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['protocol'] = 'smtp';
$config['smtp_host'] = 'ssl://smtp.gmail.com';
$config['smtp_port'] = 465;
$config['smtp_user'] = 'nusaquindonesia@gmail.com';
$config['smtp_pass'] = 'cepr nfdv acmb xsjl'; // Pastikan ini adalah 16-digit App Password, bukan password login biasa
$config['mailtype'] = 'html';
$config['charset']  = 'utf-8';
// WAJIB DITAMBAHKAN DUA BARIS INI:
$config['newline']  = "\r\n";
$config['crlf']     = "\r\n";