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
 * Page head: title, navigation and status messages.
 */
class PageTop extends \Ease\Html\DivTag
{
    /**
     * Messages brought over from the request which redirected here.
     *
     * @var array<int, \Ease\Logger\Message>
     */
    public static array $flash = [];

    public function __construct(string $pageTitle)
    {
        parent::__construct();
        \Ease\WebPage::singleton()->setPageTitle($pageTitle);
    }

    public function finalize(): void
    {
        $this->addItem(new MainMenu());
        $messages = new \Ease\TWB5\Container(null, ['class' => 'mt-2', 'id' => 'StatusMessages']);
        $types = ['success' => 'success', 'warning' => 'warning', 'error' => 'danger', 'danger' => 'danger'];

        foreach (array_merge(self::$flash, \Ease\Shared::logger()->getMessages()) as $message) {
            if ($message->type !== 'debug') {
                $messages->addItem(new \Ease\Html\DivTag($message->body, ['class' => 'alert alert-'.($types[$message->type] ?? 'info'), 'role' => 'alert']));
            }
        }

        $this->addItem($messages);
        parent::finalize();
    }
}
