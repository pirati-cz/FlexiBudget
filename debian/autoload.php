<?php

/**
 * FlexiBudget - Debian autoloader.
 */

require_once '/usr/share/php/Ease/autoload.php';
require_once '/usr/share/php/EaseFluentPDO/autoload.php';
require_once '/usr/share/php/EaseHtml/autoload.php';
require_once '/usr/share/php/EaseTWB5/autoload.php';
require_once '/usr/share/php/AbraFlexi/autoload.php';
require_once '/usr/share/php/League/CommonMark/autoload.php';

spl_autoload_register(function (string $class): void {
    if (strncmp('FlexiBudget\\', $class, 12) !== 0) {
        return;
    }

    $file = '/usr/lib/flexibudget/'.str_replace('\\', '/', $class).'.php';

    if (file_exists($file)) {
        require $file;
    }
});

require_once '/usr/share/php/Composer/InstalledVersions.php';

(function (): void {
    $versions = [];

    foreach (\Composer\InstalledVersions::getAllRawData() as $data) {
        $versions = array_merge($versions, $data['versions'] ?? []);
    }

    $name = 'unknown';
    $version = '0.0.0';
    $versions[$name] = ['pretty_version' => $version, 'version' => $version,
        'reference' => null, 'type' => 'project', 'install_path' => __DIR__,
        'aliases' => [], 'dev_requirement' => false];
    \Composer\InstalledVersions::reload([
        'root' => ['name' => $name, 'pretty_version' => $version, 'version' => $version,
            'reference' => null, 'type' => 'project', 'install_path' => __DIR__,
            'aliases' => [], 'dev' => false],
        'versions' => $versions,
    ]);
})();
