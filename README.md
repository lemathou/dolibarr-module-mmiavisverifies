# MMIAvisVerifies — Avis Vérifiés : collecte et export des avis clients.

> ⚠️ **Module non fini — version 0.1-dev, en cours de développement.**
> Ne pas l'utiliser en production : ses fonctionnalités sont incomplètes et peuvent changer sans préavis.
> **Unfinished module — version 0.1-dev, under development. Not for production use.**

## Fonctionnalités

### Fonctionnalités principales

- Collecte/export des avis clients Avis Vérifiés via FTP (prod/test), cron `cron_send.php`.
- Configuration FTP (hôte, utilisateur, mot de passe) et suivi des envois.

### Écrans et menus

- **Connecteur Avis Vérifiés** — `/mmiavisverifies/mmiavisverifiesindex.php` (menu mmiavisverifies, droit `1`)

### Pages

- `admin/about.php`
- `admin/setup.php`
- `cron_send.php`
- `mmiavisverifiesindex.php`

### Configuration

| Constante | Type | Rôle |
|---|---|---|
| `MMIAVISVERIFIES_FILTER_O_PRESTA` | yesno | Filtrage : masquer les commandes issues de Prestashop |
| `MMIAVISVERIFIES_FILTER_P_PRESTA_ACTIF` | yesno | Filtrage : masquer les produit inactifs sur Prestashop |
| `MMIAVISVERIFIES_FILTER_C_ARTISAN` | yesno | Filtrage : masquer les commandes des artisans |
| `MMIAVISVERIFIES_DELAI` | date | Délai d'envoi des demandes d'avis après livraison de la commande |
| `MMIAVISVERIFIES_FTP_PROD_TEST` | yesno | FTP activé / en Prod (sinon Test) |
| `MMIAVISVERIFIES_FTP_PROD_HOSTNAME` | string | FTP Prod hostname |
| `MMIAVISVERIFIES_FTP_PROD_USERNAME` | string | FTP Prod username |
| `MMIAVISVERIFIES_FTP_PROD_PASSWORD` | securekey | FTP Prod password |
| `MMIAVISVERIFIES_FTP_TEST_HOSTNAME` | string | FTP Test hostname |
| `MMIAVISVERIFIES_FTP_TEST_USERNAME` | string | FTP Test username |
| `MMIAVISVERIFIES_FTP_TEST_PASSWORD` | securekey | FTP Test password |
| `MMIAVISVERIFIES_MYPARAM1` | string | My param 1 |
| `MMIAVISVERIFIES_MYPARAM2` | textarea | My param 2 |
| `MMIAVISVERIFIES_MYPARAM3` | category: |  |
| `MMIAVISVERIFIES_MYPARAM4` | emailtemplate:thirdparty |  |
| `MMIAVISVERIFIES_MYPARAM5` | yesno |  |
| `MMIAVISVERIFIES_MYPARAM6` | securekey |  |
| `MMIAVISVERIFIES_MYPARAM7` | product |  |

### Classes et composants

- `class/mmiavisverifies.class.php`
- `lib/mmiavisverifies.lib.php`

## Prérequis

- Dolibarr >= 14.0 (branche `20.0` : Dolibarr 20.0).
- Modules MMI : `mmicommon`. **`mmicommon` doit être activé en premier.**

## Installation

1. Copier le module dans `htdocs/custom/mmiavisverifies` :

   ```sh
   cd htdocs/custom
   git clone <dépôt> mmiavisverifies
   ```

2. Dans Dolibarr : **Configuration → Modules**, activer d'abord `mmicommon`, puis ce module.
3. Vérifier les permissions dans la fiche des utilisateurs concernés.

## Licence

GPLv3 ou ultérieure — voir `COPYING`. Documentation sous GFDL.

## Changelog

Voir [CHANGELOG.md](CHANGELOG.md) (évolutions datées).
