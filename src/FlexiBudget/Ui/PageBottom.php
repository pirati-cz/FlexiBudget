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
 * Page footer.
 */
class PageBottom extends \Ease\TWB5\Container
{
    public function __construct()
    {
        parent::__construct(null, ['class' => 'mt-5 mb-3 text-muted', 'id' => 'footer']);
        $this->addItem(new \Ease\Html\HrTag());
        $this->addItem(new \Ease\Html\ATag('https://github.com/pirati-cz/FlexiBudget/issues', _('Support')));
        $this->addItem(' &middot; &copy; 2016-'.date('Y').' Vitex Software');
    }
}
