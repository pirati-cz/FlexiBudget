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
 * Application user with local password login.
 */
class User extends \Ease\User
{
    use \Ease\SQL\Orm {
        loadFromSQL as private ormLoadFromSQL;
    }
    public const DEFAULT_ICON = 'images/users_150.png';

    /**
     * Seconds a password reset link stays valid.
     */
    public const RESET_LIFETIME = 3600;

    /**
     * Seconds before another reset link may be requested for one account.
     */
    public const RESET_INTERVAL = 300;

    /**
     * Digest of the password hash the session was signed in with.
     */
    public string $fingerprint = '';
    public string $myTable = 'user';
    public ?string $createColumn = 'DatCreate';
    public ?string $lastModifiedColumn = 'DatSave';
    public string $keyword = 'user';

    /**
     * @var array<string, array{type: string, title: string}>
     */
    public array $columns = [];

    public function __construct($userID = null)
    {
        $this->nameColumn = 'login';
        $this->settingsColumn = 'settings';
        parent::__construct();
        $this->setUp();
        $this->columns = [
            'firstname' => ['type' => 'string', 'title' => _('First name')],
            'lastname' => ['type' => 'string', 'title' => _('Last name')],
            'email' => ['type' => 'email', 'title' => _('e-mail')],
            'login' => ['type' => 'string', 'title' => _('Login')],
        ];

        if (!empty($userID)) {
            $this->loadFromSQL((int) $userID);
            $this->userID = null;
        }
    }

    /**
     * Keep the database connection out of the session.
     *
     * @return array<int, string>
     */
    public function __sleep(): array
    {
        return ['userID', 'userLogin', 'logged', 'settings', 'data', 'columns', 'fingerprint'];
    }

    public function __wakeup(): void
    {
        $this->nameColumn = 'login';
        $this->setUp();
    }

    public function loginSuccess()
    {
        $this->fingerprint = $this->passwordFingerprint();

        return parent::loginSuccess();
    }

    /**
     * Read the signed in account again, so changes apply to open sessions.
     *
     * @return bool false when the session must not be trusted any more
     */
    public function refresh(): bool
    {
        $rows = $this->getColumnsFromSQL(['*'], ['id' => $this->getUserID()]);
        $row = $rows ? reset($rows) : null;

        if (!$row || !$row['enabled']) {
            return false;
        }

        $this->dataReset();
        $this->takeData($row);

        if (!hash_equals($this->passwordFingerprint(), $this->fingerprint)) {
            return false;
        }

        $this->setUserLogin((string) $row['login']);
        $this->loadSettings();

        return true;
    }

    /**
     * Start a password reset for the loaded account.
     *
     * @return null|string token to be mailed, null when one was issued recently
     */
    public function issueResetToken(): ?string
    {
        $expires = (int) $this->getDataValue('reset_expires');

        if (!$this->getId() || $expires > time() + self::RESET_LIFETIME - self::RESET_INTERVAL) {
            return null;
        }

        $token = bin2hex(random_bytes(32));
        $this->updateToSQL(['id' => $this->getId(), 'reset_token' => hash('sha256', $token), 'reset_expires' => time() + self::RESET_LIFETIME]);

        return $token;
    }

    /**
     * Account a still valid reset token belongs to.
     */
    public static function findByResetToken(string $token): ?self
    {
        if ($token === '') {
            return null;
        }

        $user = new self();
        $user->loadFromSQL(['reset_token' => hash('sha256', $token)]);

        return $user->getId() && $user->getDataValue('enabled') && (int) $user->getDataValue('reset_expires') > time() ? $user : null;
    }

    /**
     * Forget a reset link, for example when the address it went to changes.
     */
    public function revokeResetToken(): void
    {
        $this->updateToSQL(['id' => $this->getId(), 'reset_token' => null, 'reset_expires' => null]);
    }

    /**
     * Check login and e-mail of the loaded data.
     *
     * @return null|string problem description
     */
    public function validateProfile(): ?string
    {
        $login = (string) $this->getDataValue('login');
        $email = (string) $this->getDataValue('email');

        if (!self::isValidLogin($login) || !filter_var($email, \FILTER_VALIDATE_EMAIL)) {
            return _('A valid login and e-mail are required');
        }

        foreach (['login' => $login, 'email' => $email] as $column => $value) {
            foreach ($this->getColumnsFromSQL(['id'], [$column => $value]) as $row) {
                if ((int) $row['id'] !== (int) $this->getMyKey()) {
                    return _('This login or e-mail is already taken');
                }
            }
        }

        return null;
    }

    public function setAdmin(bool $admin): bool
    {
        $this->loadSettings();
        $this->settings['admin'] = $admin;

        return (bool) $this->updateToSQL(['id' => $this->getId(), 'settings' => json_encode($this->settings)]);
    }

    /**
     * @param array<string, mixed>|int $itemID
     */
    public function loadFromSQL($itemID)
    {
        $result = $this->ormLoadFromSQL($itemID);
        $this->loadSettings();

        return $result;
    }

    /**
     * Settings are stored as JSON (older records used PHP serialization).
     */
    public function loadSettings(): void
    {
        $raw = (string) $this->getDataValue('settings');
        $settings = json_decode($raw, true);

        if (!\is_array($settings) && $raw !== '') {
            $settings = @unserialize($raw, ['allowed_classes' => false]);
        }

        $this->settings = \is_array($settings) ? $settings : [];
    }

    public function tryToLogin(array $formData): bool
    {
        $login = (string) ($formData['login'] ?? '');
        $password = (string) ($formData['password'] ?? '');

        if ($login === '' || $password === '') {
            $this->addStatusMessage(_('Missing login or password'), 'error');

            return false;
        }

        $this->dataReset();
        $this->loadFromSQL(['login' => $login]);

        if (!$this->getMyKey() || !$this->validatePassword($password) || !$this->getDataValue('enabled')) {
            $this->addStatusMessage(_('Invalid login or password'), 'error');
            $this->dataReset();
            $this->userID = null;

            return false;
        }

        return $this->loginSuccess();
    }

    /**
     * Passwords are stored by password_hash(); old md5:salt ones are accepted too.
     *
     * @param string $password plaintext
     */
    public function validatePassword($password)
    {
        $hash = (string) $this->getDataValue($this->passwordColumn);

        if (password_get_info($hash)['algo']) {
            return password_verify((string) $password, $hash);
        }

        return self::passwordValidation($password, $hash);
    }

    public static function encryptPassword($plainTextPassword)
    {
        return password_hash((string) $plainTextPassword, \PASSWORD_DEFAULT);
    }

    public function passwordChange($newPassword)
    {
        $hash = self::encryptPassword($newPassword);

        // A new password also voids any reset link still waiting in a mailbox.
        if (!$this->updateToSQL(['id' => (int) $this->getMyKey(), 'password' => $hash, 'reset_token' => null, 'reset_expires' => null])) {
            return false;
        }

        $this->setDataValue('password', $hash);
        // The session which changed the password stays signed in.
        $this->fingerprint = $this->passwordFingerprint();

        return true;
    }

    /**
     * @param array<string, mixed> $form
     */
    public function takeForm(array $form): void
    {
        foreach (array_keys($this->columns) as $name) {
            if (isset($form[$name]) && !\is_array($form[$name])) {
                $this->setDataValue($name, trim((string) $form[$name]));
            }
        }
    }

    /**
     * Login names are echoed by library status messages, so keep them plain.
     */
    public static function isValidLogin(string $login): bool
    {
        return (bool) preg_match('/^[\p{L}\p{N}._@-]{2,32}$/u', $login);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getListing(): array
    {
        return $this->listingQuery()->orderBy('login')->fetchAll();
    }

    public function isAdmin(): bool
    {
        return (bool) $this->getSettingValue('admin');
    }

    /**
     * May the logged in user change the given account?
     */
    public function canEdit(self $other): bool
    {
        return $this->isAdmin() || ($this->getMyKey() && (int) $this->getMyKey() === (int) $other->getMyKey());
    }

    public function getId(): int
    {
        return (int) $this->getMyKey();
    }

    public function getIcon(): string
    {
        return trim((string) $this->getDataValue('icon')) ?: self::DEFAULT_ICON;
    }

    public function getUserName(): string
    {
        $longName = trim($this->getDataValue('firstname').' '.$this->getDataValue('lastname'));

        return $longName === '' ? (string) $this->getDataValue('login') : $longName;
    }

    public function getRecordName(): string
    {
        return $this->getUserName();
    }

    public static function icoLink(int|self $user, array $properties = []): \Ease\Html\ATag
    {
        if (\is_int($user)) {
            $user = new self($user);
        }

        $name = htmlspecialchars($user->getUserName());

        return new \Ease\Html\ATag(
            'user.php?id='.$user->getId(),
            new \Ease\Html\ImgTag(htmlspecialchars($user->getIcon()), $name, array_merge(['class' => 'list-icon', 'title' => $name], $properties)),
        );
    }

    private function passwordFingerprint(): string
    {
        return hash('sha256', (string) $this->getDataValue($this->passwordColumn));
    }
}
