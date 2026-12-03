<?php
declare(strict_types=1);

/**
 * Generate a private MySQL option file from the production CodeIgniter config.
 *
 * The paths are supplied through environment variables to avoid cPanel EA PHP
 * CLI wrappers mishandling positional script arguments.
 */

$databaseFile = getenv('APP_DATABASE_CONFIG');
$target = getenv('DB_CNF_DEST');

if (
    !is_string($databaseFile)
    || $databaseFile === ''
    || !is_file($databaseFile)
    || !is_readable($databaseFile)
    || !is_string($target)
    || $target === ''
    || !is_file($target)
    || !is_writable($target)
) {
    fwrite(STDERR, "Database configuration or reserved credentials file is unavailable.\n");
    exit(1);
}

$appPath = dirname(dirname($databaseFile)) . DIRECTORY_SEPARATOR;
$documentRoot = dirname(rtrim($appPath, DIRECTORY_SEPARATOR));
$systemPath = $documentRoot . DIRECTORY_SEPARATOR . 'system' . DIRECTORY_SEPARATOR;

// Match the constants normally initialized by CodeIgniter's public index.php.
// The database configuration is loaded in production mode, not as a bare PHP file.
if (!defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'production');
}
if (!defined('SELF')) {
    define('SELF', 'index.php');
}
if (!defined('BASEPATH')) {
    define('BASEPATH', $systemPath);
}
if (!defined('FCPATH')) {
    define('FCPATH', $documentRoot . DIRECTORY_SEPARATOR);
}
if (!defined('SYSDIR')) {
    define('SYSDIR', basename(rtrim(BASEPATH, DIRECTORY_SEPARATOR)));
}
if (!defined('APPPATH')) {
    define('APPPATH', $appPath);
}

$_SERVER['CI_ENV'] = 'production';

$db = array();
$active_group = 'default';
require $databaseFile;

$group = isset($active_group) && is_string($active_group) ? $active_group : 'default';
$config = isset($db[$group]) && is_array($db[$group]) ? $db[$group] : array();

if (!isset($config['dbdriver']) || !in_array($config['dbdriver'], array('mysqli', 'mysql'), true)) {
    fwrite(STDERR, "Unsupported production database driver.\n");
    exit(1);
}

foreach (array('hostname', 'username', 'password', 'database') as $key) {
    if (!isset($config[$key]) || !is_string($config[$key]) || $config[$key] === '') {
        fwrite(STDERR, "Production database configuration is incomplete.\n");
        exit(1);
    }
}

$quote = static function (string $value): string {
    return '"' . str_replace(
        array('\\', '"', "\n", "\r"),
        array('\\\\', '\\"', '\\n', '\\r'),
        $value
    ) . '"';
};

$contents = "[client]" . PHP_EOL;
$contents .= 'host=' . $quote($config['hostname']) . PHP_EOL;
$contents .= 'user=' . $quote($config['username']) . PHP_EOL;
$contents .= 'password=' . $quote($config['password']) . PHP_EOL;

if (isset($config['port']) && $config['port'] !== '') {
    $contents .= 'port=' . (int) $config['port'] . PHP_EOL;
}
if (isset($config['socket']) && $config['socket'] !== '') {
    $contents .= 'socket=' . $quote((string) $config['socket']) . PHP_EOL;
}

$written = file_put_contents($target, $contents, LOCK_EX);
if ($written !== strlen($contents) || !chmod($target, 0600)) {
    fwrite(STDERR, "Unable to write protected database credentials.\n");
    exit(1);
}

clearstatcache(true, $target);
$permissions = fileperms($target);

if (
    !is_file($target)
    || !is_readable($target)
    || filesize($target) !== strlen($contents)
    || $permissions === false
    || (PHP_OS_FAMILY !== 'Windows' && ($permissions & 0777) !== 0600)
) {
    fwrite(STDERR, "Temporary database credentials failed verification.\n");
    exit(1);
}

// Only the database name is written to stdout. Credentials are never logged.
echo $config['database'];
