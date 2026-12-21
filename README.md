FlexiBudget
===========

_Softwarová podpora finančního odboru a transparence u Pirátů_

[![Source Code](https://img.shields.io/badge/source-pirati--cz/FlexiBudget-blue.svg?style=flat-square)](https://github.com/pirati-cz/FlexiBudget)

Uživatelé zadávají záměry (výdaje a příjmy), řadí je do stromu rozpočtů a hlasují o nich.
Účetní doklady se čtou ze serveru [AbraFlexi](https://www.abraflexi.eu/).

Proces schvalování faktur:

  *  Je zadána **žádost o proplacení** (záměr na fakturu, předběžná faktura), to může zadat poměrně široká skupina lidí (LDAP skupina 100+)
  *  **Hospodář kapitoly zkontroluje věcnou správnost** (správná rozpočtová položka, výdaj je předem domluvený, přiměřený, zboží bylo doručeno etc.)
  *  Hospodář nechá žádost **schválit příslušným orgánem** (hospodář, RP, RV, kraj dle částky)
  *  Po úspěšném schválení hospodář **předává žádost FO**
  *  **FO provede kontrolu**, problémy řeší s hospodářem.
  *  FO dává **příkaz k proplacení** a **zanáší fakturu do účetnictví** (popřípadě jí z předběžné mění na zaúčtovanou)

Instalace z balíčků pro Debian/Ubuntu
-------------------------------------

    sudo curl -fsSL https://repo.vitexsoftware.com/KEY.gpg -o /usr/share/keyrings/vitexsoftware-archive-keyring.gpg
    echo "deb [signed-by=/usr/share/keyrings/vitexsoftware-archive-keyring.gpg] https://repo.vitexsoftware.com $(lsb_release -sc) main" | sudo tee /etc/apt/sources.list.d/vitexsoftware.list
    sudo apt update
    sudo apt install flexibudget flexibudget-sqlite    # nebo flexibudget-mysql

Aplikace běží na `http://localhost/flexibudget/`.

**První zaregistrovaný účet se stane správcem**, zaregistrujte ho proto hned po instalaci.
Registrace je otevřená: účet si může vytvořit kdokoli, kdo se na aplikaci dostane.

Konfigurace
-----------

Soubor `/etc/flexibudget/.env`: databáze, připojení k AbraFlexi (`ABRAFLEXI_*`)
a odesílatel e-mailů (`EMAIL_FROM`). Databázi lze přenastavit pomocí
`sudo dpkg-reconfigure flexibudget-sqlite` (nebo `flexibudget-mysql`).

Aktualizace ze starší verze
---------------------------

Přihlášení přes OpenID bylo nahrazeno hesly. Stávající uživatelé si heslo nastaví
přes „Zapomenuté heslo“ (vyžaduje funkční odesílání pošty).

Vývoj
-----

Vyžaduje PHP 8.1 nebo novější a Composer.

    composer install
    cp .env.example .env     # ve výchozím stavu SQLite
    make migration
    make seed                # ukázková data, účty se známým heslem: nikdy ne v produkci
    make serve               # http://localhost:8000

Kontroly: `make tests`, `make static-code-analysis`, `make cs`.
