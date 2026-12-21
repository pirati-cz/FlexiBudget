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
 * Stored AbraFlexi server connection.
 */
class FlexiBees extends Engine
{
    public string $keyword = 'flexibee';
    public string $myTable = 'flexibees';
    public ?string $createColumn = 'DatCreate';
    public ?string $lastModifiedColumn = 'DatSave';

    public function __construct($identifier = null, $options = [])
    {
        $this->nameColumn = 'name';
        parent::__construct($identifier, $options);
        $this->columns = [
            'name' => ['type' => 'string', 'title' => _('Name')],
            'url' => ['type' => 'url', 'title' => _('RestAPI endpoint url')],
            'user' => ['type' => 'string', 'title' => _('REST API Username')],
            'password' => ['type' => 'password', 'title' => _('Rest API Password')],
            'company' => ['type' => 'string', 'title' => _('Company Code')],
            'rw' => ['type' => 'bool', 'title' => _('Read/Write access ?')],
        ];
    }

    /**
     * An empty password field keeps the stored password.
     */
    public function takeForm(array $form): void
    {
        if (($form['password'] ?? '') === '') {
            unset($form['password']);
        }

        parent::takeForm($form + ['rw' => '0']);
    }

    /**
     * Connection options for AbraFlexi client classes.
     *
     * @return array<string, string>
     */
    public function getConnectionOptions(): array
    {
        return [
            'url' => (string) $this->getDataValue('url'),
            'user' => (string) $this->getDataValue('user'),
            'password' => (string) $this->getDataValue('password'),
            'company' => (string) $this->getDataValue('company'),
        ];
    }

    public function getLink(): string
    {
        return $this->getDataValue('url').'/c/'.$this->getDataValue('company');
    }

    public function saveToSQL($data = null)
    {
        try {
            $settings = new \AbraFlexi\Nastaveni(1, $this->getConnectionOptions());
            $ic = (int) $settings->getDataValue('ic');

            if ($ic) {
                $this->setDataValue('ic', $ic);
            }
        } catch (\Exception $exc) {
            $this->addStatusMessage(htmlspecialchars($exc->getMessage()), 'warning');
        }

        return parent::saveToSQL($data);
    }
}
