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

/**
 * Received invoices stored in AbraFlexi.
 */
class Invoice extends \AbraFlexi\RO
{
    public function __construct($init = null, $options = [])
    {
        $this->evidence = 'faktura-prijata';
        parent::__construct($init, $options);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getListing(int $limit = 100): array
    {
        $records = $this->getColumnsFromAbraFlexi(
            ['id', 'kod', 'nazFirmy', 'datVyst', 'sumCelkem'],
            ['limit' => $limit, 'order' => 'datVyst@D'],
        );

        return \is_array($records) ? $records : [];
    }
}
