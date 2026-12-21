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
 * Link to the configured AbraFlexi company.
 */
class FlexiBeeStatus extends \Ease\Html\DivTag
{
    public function __construct()
    {
        parent::__construct(null, ['class' => 'my-3']);

        if (!\Ease\Shared::cfg('ABRAFLEXI_URL')) {
            $this->addItem(new \Ease\TWB5\Badge(_('AbraFlexi is not configured'), 'warning'));

            return;
        }

        try {
            $settings = new \AbraFlexi\RO(1, ['evidence' => 'nastaveni']);
            $this->addItem(new \Ease\TWB5\LinkButton($settings->getApiURL(), [
                new \Ease\Html\ImgTag('images/flexibee-logo.png', 'AbraFlexi', ['height' => '20']),
                ' '.htmlspecialchars((string) $settings->getDataValue('nazFirmy')),
            ], 'light'));
        } catch (\Exception $exc) {
            $this->addItem(new \Ease\TWB5\Badge(htmlspecialchars($exc->getMessage()), 'danger'));
        }
    }
}
