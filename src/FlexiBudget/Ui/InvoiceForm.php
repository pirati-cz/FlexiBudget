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

namespace FlexiBudget\Ui;

/**
 * Sample invoice preview (static demo data, as in the original application).
 */
class InvoiceForm extends \Ease\TWB5\Container
{
    public function __construct()
    {
        parent::__construct();
        $head = new \Ease\TWB5\Row();
        $head->addColumn(6, new \Ease\Html\H1Tag('Vitex'));
        $head->addColumn(6, [new \Ease\Html\H1Tag(_('Invoice')), new \Ease\Html\H3Tag(sprintf(_('Invoice #%s'), '00001'))], 'md', ['class' => 'text-end']);
        $this->addItem($head);

        $sides = new \Ease\TWB5\Row();
        $sides->addColumn(5, new \Ease\TWB5\Panel(_('From').': Vitex Software', 'light', 'Melodická 11<br>Stodůlky'));
        $sides->addColumn(5, new \Ease\TWB5\Panel(_('To').': Pirati', 'light', 'Mesto<br>ulice'), 'md', ['class' => 'offset-md-2 text-end']);
        $this->addItem($sides);

        $items = new \Ease\Html\TableTag(null, ['class' => 'table table-bordered mt-3']);
        $items->addRowHeaderColumns([_('Service'), _('Description'), _('Hrs/Qty'), _('Rate/Price'), _('Sub Total')]);
        $items->addRowColumns(['A', 'B', 'C', 'D', 'E']);
        $this->addItem($items);
    }
}
