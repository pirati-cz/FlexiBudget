# FlexiBudget – migrace na současné knihovny (Redmine vitex#368)

Hotovo: Ease Core + EaseFluentPDO + EaseTWB5 + AbraFlexi, lokální přihlášení,
testy, phpstan (level 1), Debian balíček (ověřen instalací v bookworm, trixie,
forky, noble se SQLite; trixie i s MariaDB).

Otevřené:
- potvrdit klienta pro fakturaci
- formuláře nemají CSRF token, chrání jen SameSite=Lax cookie
- registrace je otevřená komukoli
- správce se jmenuje přes `flexibudget-admin <login>`
- obnova hesla nemá limit na IP adresu (jen 1 odkaz za 5 minut na účet)
- změna e-mailu chce heslo, nová adresa se ale neověřuje
- createinvoice.php je statická maketa
- Jenkinsfile.release publikuje přes publishDebToAptly(); ověřit cílový repozitář
