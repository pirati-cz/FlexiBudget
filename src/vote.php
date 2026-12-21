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

$oPage->onlyForLogged();
$subjects = ['intend' => Intend::class];
$class = $subjects[(string) Ui\WebPage::getRequestValue('subject')] ?? null;

if (Ui\WebPage::isPosted() && $class !== null) {
    $subject = new $class(Ui\WebPage::getRequestValue('id', 'int') ?: null);

    if ($subject->saveVote((string) ($_POST['vote'] ?? ''))) {
        $subject->addStatusMessage(_('Your vote was saved'), 'success');
    }

    $oPage->redirect($subject->keyword.'.php?id='.$subject->getId());

    exit;
}

$oPage->redirect('index.php');

exit;

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
