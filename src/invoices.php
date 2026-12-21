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
$oPage->addToHeader(new Ui\PageTop(_('Invoices')));

if (\Ease\Shared::cfg('ABRAFLEXI_URL')) {
    try {
        $rows = [];

        foreach ((new Invoice())->getListing() as $invoice) {
            $rows[] = array_map(
                static fn ($column): string => htmlspecialchars((string) ($invoice[$column] ?? '')),
                ['kod', 'nazFirmy', 'datVyst', 'sumCelkem'],
            );
        }

        $oPage->container->addItem(new Ui\DataTable([_('Code'), _('Company'), _('Issue date'), _('Total')], $rows));
    } catch (\Exception $exc) {
        \Ease\Shared::user()->addStatusMessage(htmlspecialchars($exc->getMessage()), 'error');
    }
} else {
    \Ease\Shared::user()->addStatusMessage(_('AbraFlexi is not configured'), 'warning');
}

$oPage->addToFooter(new Ui\PageBottom());
$oPage->draw();
