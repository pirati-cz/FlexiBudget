# FlexiBudget – migrace na současné knihovny (Redmine vitex#368)

Hotovo: Ease Core + EaseFluentPDO + EaseTWB5 + AbraFlexi, lokální přihlášení,
testy, phpstan (level 1), Debian balíček (ověřen instalací v bookworm, trixie,
forky, noble se SQLite; trixie i s MariaDB).

Otevřené:
- potvrdit klienta pro fakturaci
- formuláře nemají CSRF token, chrání jen SameSite=Lax cookie
- registrace je otevřená komukoli
- createinvoice.php je statická maketa
- Jenkinsfile.release publikuje přes publishDebToAptly(); ověřit cílový repozitář
