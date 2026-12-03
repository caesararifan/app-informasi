<?php
declare(strict_types=1);

$databaseFile = getenv('APP_DATABASE_CONFIG');
$target = getenv('DB_CNF_DEST');

if (!is_string($databaseFile) || $databaseFile === '' || !is_file($databaseFile) || !is_readable($databaseFile)
    || !is_string($target) || $target === '' || !is_file($target) || !is_writable($target)) {
    fwrite(STDERR, "Database configuration or reserved credentials file is unavailable.\n");
    exit(1);
}

$appPath = dirname(dirname($databaseFile)) . DIRECTORY_SEPARATOR;
$rootPath = dirname(rtrim($appPath, DIRECTORY_SEPARATOR));
if (!defined('BASEPATH')) define('BASEPATH', $rootPath . DIRECTORY_SEPARATOR . 'system' . DIRECTORY_SEPARATOR);
if (!defined('APPPATH')) define('APPPATH', $appPath);

$db = array();
$active_group = 'default';
require $databaseFile;
$group = isset($active_group) && is_string($active_group) ? $active_group : 'default';
$config = isset($db[$group]) && is_array($db[$group]) ? $db[$group] : array();

if (!isset($config['dbdriver']) || !in_array($config['dbdriver'], array('mysqli', 'mysql'), true)) {
    fwrite(STDERR, "Unsupported production database driver.\n"); exit(1);
}
foreach (array('hostname', 'username', 'password', 'database') as $key) {
    if (!isset($config[$key]) || !is_string($config[$key]) || $config[$key] === '') {
        fwrite(STDERR, "Production database configuration is incomplete.\n"); exit(1);
    }
}
$quote = static function (string $v): string {
    return '"' . str_replace(array('\\', '"', "\n", "\r"), array('\\\\', '\\"', '\\n', '\\r'), $v) . '"';
};
$out = "[client]" . PHP_EOL;
$out .= 'host=' . $quote($config['hostname']) . PHP_EOL;
$out .= 'user=' . $quote($config['username']) . PHP_EOL;
$out .= 'password=' . $quote($config['password']) . PHP_EOL;
if (isset($config['port']) && $config['port'] !== '') $out .= 'port=' . (int)$config['port'] . PHP_EOL;
if (isset($config['socket']) && $config['socket'] !== '') $out .= 'socket=' . $quote((string)$config['socket']) . PHP_EOL;

$written = file_put_contents($target, $out, LOCK_EX);
if ($written !== strlen($out) || !chmod($target, 0600)) {
    fwrite(STDERR, "Unable to write protected database credentials.\n"); exit(1);
}
clearstatcache(true, $target);
$mode = fileperms($target);
if (!is_file($target) || !is_readable($target) || filesize($target) !== strlen($out)
    || $mode === false || (PHP_OS_FAMILY !== 'Windows' && ($mode & 0777) !== 0600)) {
    fwrite(STDERR, "Temporary database credentials failed verification.\n"); exit(1);
}
echo $config['database'];
