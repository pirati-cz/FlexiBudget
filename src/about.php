<?php

declare(strict_types=1);

/**
 * This file is part of the FlexiBudget package
 *
 * https://github.com/pirati-cz/FlexiBudget
 *
 * (c) Vítězslav Dvořák <http://vitexsoftware.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace FlexiBudget;

require_once __DIR__.'/init.php';

$oPage->addToHeader(new Ui\PageTop(_('About')));
$readme = __DIR__.'/../README.md';

if (is_file($readme)) {
    $converter = new \League\CommonMark\CommonMarkConverter(['html_input' => 'strip', 'allow_unsafe_links' => false]);
    $oPage->container->addItem(new \Ease\Html\DivTag((string) $converter->convert((string) file_get_contents($readme))));
}

$versions = new \Ease\Html\UlTag();

foreach (['vitexsoftware/ease-core', 'vitexsoftware/ease-twbootstrap5', 'vitexsoftware/ease-fluentpdo', 'spojenet/flexibee'] as $package) {
    if (\Composer\InstalledVersions::isInstalled($package)) {
        $versions->addItemSmart($package.' '.\Composer\InstalledVersions::getPrettyVersion($package));
    }
}

$oPage->container->addItem($versions);

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
