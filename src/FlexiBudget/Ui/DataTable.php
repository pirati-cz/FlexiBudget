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
 * Listing table enhanced by DataTables.
 */
class DataTable extends \Ease\Html\TableTag
{
    /**
     * @param array<int, string>            $header column titles
     * @param array<int, array<int, mixed>> $rows   cells: HTML or objects
     */
    public function __construct(array $header, array $rows)
    {
        parent::__construct(null, ['class' => 'table table-striped', 'id' => 'listing']);
        $this->addRowHeaderColumns($header);

        foreach ($rows as $row) {
            $this->addRowColumns($row);
        }
    }

    public function finalize(): void
    {
        $page = \Ease\WebPage::singleton();
        $page->includeCss('https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css');
        $page->includeJavaScript('https://cdn.datatables.net/2.1.8/js/dataTables.min.js');
        $page->includeJavaScript('https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js');
        $page->addJavaScript("$('#listing').DataTable();", null, true);
        parent::finalize();
    }
}
