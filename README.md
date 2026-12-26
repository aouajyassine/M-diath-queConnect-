<a name="sec-top"></a>

<div align="center">

<h1>MÉDIATHÈQUECONNECT</h1>

<p>
  <strong>Library management, digitized.</strong><br/>
  A web application that centralizes books, members, categories and loans for a media library — built with PHP&nbsp;8.2, MySQL&nbsp;8.0, PDO and Tailwind CSS, and shipped as a three-service Docker Compose stack.
</p>

<p>
  <img alt="PHP 8.2" src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&amp;logo=php&amp;logoColor=white&amp;labelColor=130D24" />
  <img alt="MySQL 8.0" src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&amp;logo=mysql&amp;logoColor=white&amp;labelColor=130D24" />
  <img alt="PDO data access" src="https://img.shields.io/badge/PDO-Data%20Access-A855F7?style=for-the-badge&amp;labelColor=130D24" />
  <img alt="Tailwind CSS" src="https://img.shields.io/badge/Tailwind%20CSS-Play%20CDN-06B6D4?style=for-the-badge&amp;logo=tailwindcss&amp;logoColor=white&amp;labelColor=130D24" />
  <img alt="Docker Compose" src="https://img.shields.io/badge/Docker%20Compose-3%20services-2496ED?style=for-the-badge&amp;logo=docker&amp;logoColor=white&amp;labelColor=130D24" />
</p>

<p>
  <img alt="Project status: in development" src="https://img.shields.io/badge/STATUS-IN%20DEVELOPMENT-FF2D95?style=for-the-badge&amp;labelColor=130D24" />
  <img alt="Interface language: French" src="https://img.shields.io/badge/INTERFACE-FRENCH-00F5FF?style=for-the-badge&amp;labelColor=130D24" />
  <img alt="Database: 6 tables" src="https://img.shields.io/badge/DATABASE-6%20TABLES-A855F7?style=for-the-badge&amp;labelColor=130D24" />
</p>

</div>

---

<a name="sec-overview"></a>

<h2 align="center">Overview</h2>

<p align="center"><sub>A paperless workspace for a media library of about 4 librarians and 1,200 registered members.</sub></p>

**MédiathèqueConnect** is a web application built to replace paper-based library management with one centralized digital system. It targets a media library of roughly **4 librarians** and **1,200 registered members**: authorized staff sign in with an email and password, then manage the catalogue, consult members and categories, and record loans from a single dark-purple interface.

Technically, it is a server-rendered **PHP 8.2 / MySQL 8.0** application: pages live in `pages/`, reusable queries in `functions/`, the shared PDO connection in `config/`, and the whole stack (Apache + PHP, MySQL, phpMyAdmin) starts with one Docker Compose command.

Today the project covers authentication, the dashboard, complete book management and the first step of the loan workflow (creating a loan). Members and categories are consultation-only, and return management is still on the [roadmap](#sec-roadmap).

| Fact | Detail |
|:--|:--|
| **Project** | MédiathèqueConnect |
| **Type** | Web application for media library management |
| **Target context** | ~4 librarians · ~1,200 registered members |
| **Objective** | Digitize daily library operations and centralize records |
| **Interface** | French · dark-purple theme · responsive Tailwind CSS |
| **Stack** | PHP 8.2 · Apache · MySQL 8.0 · PDO · Tailwind CSS · Docker Compose |
| **Repository** | [aouajyassine-ship-it/M-diath-queConnect-](https://github.com/aouajyassine-ship-it/M-diath-queConnect-) |

**Current implementation status**

Legend: ✅ implemented · 👁️ read-only (consultation) · 🟡 partial

| Module | Status | What exists in the code today |
|:--|:--:|:--|
| Authentication | ✅ Implemented | Email/password login, `password_verify()` against hashed passwords, session guards, logout |
| Dashboard | ✅ Implemented | Four live KPIs, sidebar navigation, session card, searchable book list |
| Book management (`ouvrages`) | ✅ Implemented | List, search, add with one or more categories, edit, delete |
| Members (`adhérents`) | 👁️ Read-only | Directory of registered members (ID, name, first name, email) |
| Categories | 👁️ Read-only | Category list; categories are assigned to books from the add-book form |
| Loans (`emprunts`) | 🟡 Partial | Creation form only — no loan list, no return recording, no availability check |
| Accounts and roles | 🟡 Partial | `utilisateurs.role` column exists but is not enforced; no account management UI |

---

<a name="sec-toc"></a>

<h2 align="center">Table of Contents</h2>

| # | Section | What it covers |
|:--:|:--|:--|
| 01 | [Overview](#sec-overview) | Context, objectives and live module status |
| 02 | [Features](#sec-features) | Authentication, dashboard, books, members, categories and loans |
| 03 | [Technology Stack](#sec-stack) | Verified languages, tools and services |
| 04 | [Architecture](#sec-architecture) | Project tree, file roles and request flow |
| 05 | [Database](#sec-database) | Tables, keys, constraints and ER diagram |
| 06 | [Getting Started](#sec-getting-started) | Docker setup, local URLs and first staff account |
| 07 | [Security](#sec-security) | Implemented controls and production hardening |
| 08 | [Screenshots](#sec-screenshots) | Planned interface captures |
| 09 | [Roadmap & Future Improvements](#sec-roadmap) | Planned features and technical improvements |
| 10 | [Author](#sec-author) | Project author |

---

<a name="sec-features"></a>

<h2 align="center">Features</h2>

<p align="center"><sub>What the application does today, module by module — and what is still missing.</sub></p>

### Authentication & Access Control

| Capability | Implementation |
|:--|:--|
| Login page | `pages/login.php` — email + password form in a dark-purple Tailwind card; `index.php` redirects visitors here |
| Credential verification | Email lookup in `utilisateurs` with a PDO prepared statement, then `password_verify()` against the stored hash |
| Session creation | On success, `$_SESSION['id']` (`id_utilisateur`) and `$_SESSION['nom']` are stored and the user is redirected to `dashboard.php` |
| Failed login | Uniform inline alert: "Email ou mot de passe incorrect." |
| Page protection | Every protected page calls `session_start()` and redirects to `login.php` (with `exit`) when `$_SESSION['id']` is missing |
| Already signed in | Opening `login.php` with an active session redirects straight to `dashboard.php` |
| Logout | `logout.php` runs `session_unset()` and `session_destroy()`, then redirects to `pages/login.php` |

**Not yet implemented:** role-based permissions (`utilisateurs.role` is never read), staff account management, password change or reset, CSRF tokens and login throttling.

### Dashboard

`pages/dashboard.php` is the landing page after login and the only page with the full application shell: sidebar, top bar, KPI cards and catalogue panel. The four counters are computed on every load with `COUNT(*)`:

| KPI card | Source table | Calculation |
|:--|:--|:--|
| **Total ouvrages** | `ouvrages` | `COUNT(*)` — every recorded book |
| **Adhérents** | `adherents` | `COUNT(*)` — every registered member |
| **Emprunts actifs** | `prets` | `COUNT(*) WHERE date_retour_effective IS NULL` |
| **Catégories** | `categories` | `COUNT(*)` — every category |

- **Sidebar** (visible from the `lg` breakpoint): Dashboard, Ouvrages, Adhérents, Emprunts (opens the loan form `ajouter_pret.php`), Catégories, and Déconnexion at the bottom.
- **Top bar and greeting:** the connected user's name and initial avatar, plus a welcome block ("Bonjour, {nom}").
- **Session card:** a "Compte utilisateur" panel showing the current user and a "Connecté" indicator.
- **Catalogue panel:** the book list with a GET search form on title or author, served by the same `getAllOuvrages()` helper as the Ouvrages page.
- **Layout:** responsive CSS grid (cards stack on smaller screens); the sidebar is desktop-only and there is no mobile menu yet.

**Not yet implemented:** charts, date-range filters and a mobile navigation drawer.

### Book Management — Ouvrages

| Action | Page / handler | Behaviour |
|:--|:--|:--|
| List and search | `pages/ouvrages.php` → `getAllOuvrages()` | Table of ID, title, author, publication date and actions; `LIKE %term%` match on `titre` OR `auteur` through a prepared statement |
| Add | `pages/ajouter_ouvrage.php` | Title, author, publication date and one or more categories (checkboxes); validated server-side; book and category links inserted in one transaction |
| Edit | `pages/modifier_ouvrage.php?id=…` | ID validated with `FILTER_VALIDATE_INT`; pre-filled form; updates title, author and publication date only; redirects with `?modified=1` |
| Delete | `pages/supprimer_ouvrage.php` (POST) | Confirmation dialog on the list; the transaction removes the `ouvrage_categories` rows, then the book; redirects with `?deleted=1` |

**Server-side validation when adding a book**

- **Title** — `filter_var()` whitelist regex: Unicode letters and marks, digits, spaces and common punctuation (`' ’ . , : ; ! ? ( ) -`).
- **Author** — whitelist regex: Unicode letters and marks, spaces, `' ’ . -`.
- **Publication date** — must match `YYYY-MM-DD` and be a real calendar date (checked with `DateTime::createFromFormat('!Y-m-d', …)`).
- **Categories** — at least one category must be selected; each chosen `id_categorie` is linked in `ouvrage_categories`.
- **On failure** — the form redisplays the escaped message "Veuillez saisir des informations valides."; database errors roll back the transaction and show "Erreur lors de l'ajout de l'ouvrage.".

**Good to know**

- Success banners after add, edit and delete are driven by query-string flags (`?success=1`, `?modified=1`, `?deleted=1`) and removed automatically after 3 seconds by a small inline script.
- Deleting a book that is referenced by a loan is refused by the `ON DELETE RESTRICT` foreign key; the transaction rolls back and redirects to `ouvrages.php?error=delete` — this parameter is not displayed as a banner yet.
- The edit form does not manage category assignments (existing links are left untouched) and only checks that the three fields are not empty.
- Empty states are handled: "Aucun ouvrage disponible." or "Aucun ouvrage ne correspond à votre recherche : {term}".

**Not yet implemented:** category editing from the edit form, sorting/pagination, bulk actions and a visible error banner for blocked deletions.

### Members — Adhérents

| Aspect | Details |
|:--|:--|
| Page | `pages/adherents.php`, protected by the session guard |
| Data source | `getAllAdherents()` in `functions/adherents.php` (`SELECT * FROM adherents`) |
| Columns shown | `ID` (`id_adherent`), `Nom`, `Prénom`, `Email` |
| Stored fields | Exactly those four columns: `id_adherent`, `nom`, `prenom`, `email` (unique) — no phone, address or registration date in the schema |
| Empty state | "Aucun adhérent trouvé." |
| Used by | The "Adhérent" dropdown of the loan creation form (`nom` + `prenom`) |

The page is **consultation-only**: there is no form to add, edit, delete or search members, and the heading "Gestion des adhérents" does not hide any write action. Full member CRUD is listed in the [roadmap](#sec-roadmap).

### Categories

| Aspect | Details |
|:--|:--|
| Page | `pages/categories.php`, protected by the session guard |
| Data source | `getAllCategories()` in `functions/categories.php` — `SELECT * FROM categories ORDER BY id_categorie DESC` |
| Columns shown | `ID` (`id_categorie`), `Nom de la catégorie` |
| Empty state | "Aucune catégorie trouvée." |
| Relationship to books | Many-to-many through `ouvrage_categories` (`id_ouvrage`, `id_categorie`) |
| Assignment | Checkboxes in `pages/ajouter_ouvrage.php`; a book can be attached to several categories at once |
| Deletion behaviour | No category CRUD in the UI; pivot rows are cleaned up by `ON DELETE CASCADE` when a book is deleted |

**Not yet implemented:** creating, renaming or deleting categories, showing how many books belong to each category, and filtering the catalogue by category.

### Loans — Emprunts

| Aspect | Current implementation |
|:--|:--|
| Entry point | `pages/ajouter_pret.php` — the "Emprunts" link in the dashboard sidebar |
| Member selector | Required dropdown populated from `adherents` ("Choisir un adhérent", label `nom` + `prenom`) |
| Book selector | Required dropdown populated from `ouvrages` ("Choisir un ouvrage", label `titre`) |
| Dates | `date_emprunt` (loan date) and `date_retour_prevue` (expected return date), both `<input type="date" required>` |
| Persistence | `INSERT INTO prets (id_pret, date_emprunt, date_retour_prevue, id_adherent, id_ouvrage)` with `id_pret = MAX(id_pret) + 1`; `date_retour_effective` is left `NULL` |
| Status | Not stored: a loan is active while `date_retour_effective IS NULL` — the rule behind the dashboard's "Emprunts actifs" counter |
| After submit | Redirect to `ajouter_pret.php?success=1`; the flag is not rendered as a message yet |

**Not implemented yet — planned for the loan module**

- **Loan list and history:** `pages/prets.php` is an empty placeholder, and `getAllPrets()` in `functions/prets.php` exists but is not called by any page.
- **Return management:** nothing writes `date_retour_effective`, so a loan can never be marked as returned from the interface.
- **Availability check:** a book that is already on loan can be selected again; there is no stock or availability concept in the schema.
- **Server-side validation:** the handler relies on HTML `required` — it does not validate dates, check that the expected return date is after the loan date, verify the member/book IDs, or catch database errors.
- **Editing, deletion, overdue detection and notifications:** no interface exists for these yet, and the success/error flags returned after submitting a loan are not displayed.

---

<a name="sec-stack"></a>

<h2 align="center">Technology Stack</h2>

<p align="center"><sub>Every technology listed here is actually used in the repository.</sub></p>

<p align="center">
  <img alt="PHP 8.2" src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&amp;logo=php&amp;logoColor=white&amp;labelColor=130D24" />
  <img alt="Apache" src="https://img.shields.io/badge/Apache-Web%20Server-D22128?style=for-the-badge&amp;logo=apache&amp;logoColor=white&amp;labelColor=130D24" />
  <img alt="MySQL 8.0" src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&amp;logo=mysql&amp;logoColor=white&amp;labelColor=130D24" />
  <img alt="PDO" src="https://img.shields.io/badge/PDO-Data%20Access-A855F7?style=for-the-badge&amp;labelColor=130D24" />
  <img alt="HTML5" src="https://img.shields.io/badge/HTML5-Structure-E34F26?style=for-the-badge&amp;logo=html5&amp;logoColor=white&amp;labelColor=130D24" />
  <img alt="Tailwind CSS" src="https://img.shields.io/badge/Tailwind%20CSS-Play%20CDN-06B6D4?style=for-the-badge&amp;logo=tailwindcss&amp;logoColor=white&amp;labelColor=130D24" />
  <img alt="Docker" src="https://img.shields.io/badge/Docker-Containers-2496ED?style=for-the-badge&amp;logo=docker&amp;logoColor=white&amp;labelColor=130D24" />
  <img alt="Docker Compose" src="https://img.shields.io/badge/Docker%20Compose-Multi--container-2496ED?style=for-the-badge&amp;logo=docker&amp;logoColor=white&amp;labelColor=130D24" />
  <img alt="phpMyAdmin" src="https://img.shields.io/badge/phpMyAdmin-Database%20UI-6C78AF?style=for-the-badge&amp;logo=phpmyadmin&amp;logoColor=white&amp;labelColor=130D24" />
</p>

| Layer | Technology | How it is used in MédiathèqueConnect |
|:--|:--|:--|
| Language | **PHP 8.2** | Page rendering, form handling, sessions and business logic — no framework, no Composer packages |
| Web server | **Apache** (`php:8.2-apache`) | Serves `/var/www/html` on container port 80; `mod_rewrite` is enabled in the image (no rewrite rules are used yet) |
| Database | **MySQL 8.0** | Stores the `mediatheque` schema (6 tables) in the `db` container behind a named volume |
| Data access | **PDO** (`pdo_mysql`) | Prepared statements, exception error mode and transactions in `config/connexion.php`, `pages/` and `functions/` |
| Markup | **HTML5** | Page templates (`<!DOCTYPE html>`, `<html lang="fr">`, forms, tables) |
| Styling | **Tailwind CSS** (Play CDN) | Utility classes plus per-page inline `tailwind.config`; dark-purple theme; Inter font on the dashboard via Google Fonts |
| Client-side | **Vanilla JavaScript** (inline) | Auto-hide success banners after 3 seconds and the delete confirmation dialog — no JS framework, no build step |
| Containers | **Docker** | The `Dockerfile` builds the PHP/Apache image and installs `pdo`, `pdo_mysql`, `mod_rewrite` |
| Orchestration | **Docker Compose** | Three services (`web`, `db`, `phpmyadmin`), healthcheck-gated startup, bind mount and named volume |
| Database admin | **phpMyAdmin** (`phpmyadmin:latest`) | Web interface for the MySQL container on port 8081 (`PMA_HOST=db`) |
| Version control | **Git** | Source code history hosted on GitHub |

**What is deliberately not part of the stack:** no PHP framework (Laravel, Symfony…), no Composer or npm dependencies, no JavaScript framework, and no compiled CSS pipeline — the application is plain PHP pages styled through the Tailwind Play CDN (`https://cdn.tailwindcss.com`). Because of that, the first `docker compose up` needs no package installation step.

---

<a name="sec-architecture"></a>

<h2 align="center">Architecture</h2>

<p align="center"><sub>How the files, pages and containers fit together.</sub></p>

```text
MédiathèqueConnect/
├── config/
│   ├── database.php            # Database constants: host, name, user, password, charset
│   └── connexion.php           # Shared PDO connection ($conn), exception mode, error handling
├── functions/
│   ├── adherents.php           # getAllAdherents()
│   ├── categories.php          # getAllCategories()
│   ├── ouvrages.php            # getAllOuvrages($conn, $recherche = "")
│   └── prets.php               # getAllPrets() — scaffolded, not used by any page yet
├── includes/
│   ├── footer.php              # Empty placeholder (shared footer not implemented yet)
│   └── header.php              # Empty placeholder (shared header not implemented yet)
├── pages/
│   ├── login.php               # Login form + authentication handler
│   ├── dashboard.php           # KPIs, sidebar, session card, catalogue search
│   ├── ouvrages.php            # Book list, search, edit/delete actions
│   ├── ajouter_ouvrage.php     # Add-book form + transaction
│   ├── modifier_ouvrage.php    # Edit-book form (pre-filled)
│   ├── supprimer_ouvrage.php   # Delete-book POST handler
│   ├── adherents.php           # Members directory (read-only)
│   ├── categories.php          # Categories list (read-only)
│   ├── ajouter_pret.php        # Loan creation form + insert
│   └── prets.php               # Empty placeholder (loan list not implemented yet)
├── database.sql                # Schema: 6 tables, keys and foreign keys
├── docker-compose.yml          # web + db + phpmyadmin services, volume db_data
├── Dockerfile                  # php:8.2-apache + pdo, pdo_mysql + mod_rewrite
├── index.php                   # Entry point → redirects to pages/login.php
├── logout.php                  # Destroys the session → redirects to login
└── README.md                   # Project documentation
```

| Path | Responsibility |
|:--|:--|
| `config/database.php` | Declares the database constants (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_CHARSET`) |
| `config/connexion.php` | Creates the shared PDO connection (`$conn`), enables exception mode and handles connection failures |
| `functions/` | Reusable query helpers returning arrays: `getAllOuvrages()` (with optional search), `getAllAdherents()`, `getAllCategories()` and `getAllPrets()` (not wired to a page yet) |
| `pages/` | One script per screen or action. Each starts with the session guard, loads config/helpers, then renders HTML — controller logic sits at the top of the file |
| `includes/` | Reserved for shared layout partials (`header.php`, `footer.php`); both files exist but are empty, so each page renders its own HTML shell |
| `index.php` | Application entry point: redirects to `pages/login.php` |
| `logout.php` | Clears and destroys the session, then redirects to the login page |
| `database.sql` | Schema definition (6 tables) used by MySQL as its initialization script |
| `Dockerfile` | Builds the PHP 8.2 + Apache image and installs `pdo`, `pdo_mysql`, `mod_rewrite` |
| `docker-compose.yml` | Declares `web`, `db` and `phpmyadmin`, port mappings, healthcheck, bind mount, init-script mount and the `db_data` volume |
| `README.md` | Project documentation (this file) |

**Request lifecycle**

1. **Entry** — Apache serves `index.php`, which redirects to `pages/login.php`.
2. **Authentication** — `login.php` starts the session, loads `config/connexion.php`, looks up the email with a prepared statement and checks the password with `password_verify()`. On success it stores `id` and `nom` in `$_SESSION` and redirects to `dashboard.php`.
3. **Guarded pages** — every protected page runs `session_start()` and redirects to `login.php` when `$_SESSION['id']` is missing, before producing any output. The page then loads `config/connexion.php` and, when needed, a helper from `functions/`.
4. **Writes** — form handlers live in the page they belong to (login, add book, edit book, create loan); deletion is handled by `supprimer_ouvrage.php`. After a successful write the handler redirects with a query-string flag (`?success=1`, `?modified=1`, `?deleted=1`) and the list page shows the matching banner. This is the classic Post/Redirect/Get pattern.
5. **Exit** — `logout.php` clears and destroys the session, then sends the visitor back to `pages/login.php`.

There is no router, autoloader or MVC framework: pages include each other's dependencies with `require_once __DIR__ . '/../…'` and navigate through relative links. The diagram below summarises how pages talk to the database and to each other:

```mermaid
flowchart TD
    U["Browser"] --> IDX["index.php"] --> LOGIN["pages/login.php"]
    LOGIN --> PDO["config/connexion.php · PDO"]
    PDO --> DB[("MySQL · mediatheque")]
    LOGIN -->|"password_verify() OK"| SES["PHP session · id + nom"]
    SES --> DASH["pages/dashboard.php"]
    DASH --> OUV["pages/ouvrages.php"]
    DASH --> PRE["pages/ajouter_pret.php"]
    DASH --> ADH["pages/adherents.php"]
    DASH --> CAT["pages/categories.php"]
    OUV --> ACT["ajouter · modifier · supprimer ouvrage"]
    OUV --> FN["functions/ouvrages.php"]
    ADH --> FNA["functions/adherents.php"]
    CAT --> FNC["functions/categories.php"]
    FN --> PDO
    FNA --> PDO
    FNC --> PDO
    ACT --> PDO
    PRE --> PDO
    DASH -->|"logout.php"| LOGIN

    classDef core fill:#130D24,stroke:#A855F7,stroke-width:1.5px,color:#E5E7EB;
    classDef accent fill:#1E1033,stroke:#FF2D95,stroke-width:1.5px,color:#E5E7EB;
    classDef store fill:#0D0A16,stroke:#00F5FF,stroke-width:1.5px,color:#E5E7EB;

    class IDX,LOGIN,DASH,OUV,PRE,ADH,CAT,ACT core;
    class SES,PDO accent;
    class DB store;
```

---

<a name="sec-database"></a>

<h2 align="center">Database</h2>

<p align="center"><sub>Six tables in the <code>mediatheque</code> schema — purposes, keys and relationships.</sub></p>

The schema is defined in [`database.sql`](database.sql): six tables in the `mediatheque` database, with four explicit foreign keys. MySQL 8.0's default storage engine enforces those constraints, and the PHP layer relies on them for referential integrity.

| Table | Purpose | Keys & constraints | Columns |
|:--|:--|:--|:--|
| `utilisateurs` | Staff accounts used to sign in to the application | **PK** `id_utilisateur` (`INT`, `AUTO_INCREMENT`) · no foreign key | `nom` `VARCHAR(100)` NOT NULL · `email` `VARCHAR(150)` UNIQUE NOT NULL · `password` `VARCHAR(255)` NOT NULL (hashed) · `role` `VARCHAR(50)` NOT NULL (not enforced yet) |
| `adherents` | Registered library members | **PK** `id_adherent` (`INT`) · referenced by `prets.id_adherent` | `nom`, `prenom` `VARCHAR(100)` NOT NULL · `email` `VARCHAR(150)` UNIQUE |
| `ouvrages` | Book catalogue | **PK** `id_ouvrage` (`INT`) · referenced by `prets.id_ouvrage` and `ouvrage_categories.id_ouvrage` | `titre`, `auteur` `VARCHAR(100)` NOT NULL · `date_publication` `DATE` NOT NULL |
| `categories` | Subject categories | **PK** `id_categorie` (`INT`) · referenced by `ouvrage_categories.id_categorie` | `nom` `VARCHAR(100)` NOT NULL |
| `prets` | Loans linking a member to a book | **PK** `id_pret` (`INT`) · **FK** `id_adherent` → `adherents(id_adherent)` `ON DELETE RESTRICT` · **FK** `id_ouvrage` → `ouvrages(id_ouvrage)` `ON DELETE RESTRICT` | `date_emprunt` `DATE` NOT NULL · `date_retour_prevue` `DATE` NOT NULL · `date_retour_effective` `DATE` NULL (`NULL` = active loan) |
| `ouvrage_categories` | Many-to-many pivot between books and categories | **PK** (`id_ouvrage`, `id_categorie`) · **FK** `id_ouvrage` → `ouvrages(id_ouvrage)` `ON DELETE CASCADE` · **FK** `id_categorie` → `categories(id_categorie)` `ON DELETE CASCADE` | No extra columns |

**Entity Relationship Diagram**

```mermaid
erDiagram
    UTILISATEURS {
        int id_utilisateur PK "AUTO_INCREMENT"
        varchar(100) nom
        varchar(150) email UK
        varchar(255) password "password_hash() output"
        varchar(50) role "stored, not enforced yet"
    }

    ADHERENTS {
        int id_adherent PK
        varchar(100) nom
        varchar(100) prenom
        varchar(150) email UK
    }

    OUVRAGES {
        int id_ouvrage PK
        varchar(100) titre
        varchar(100) auteur
        date date_publication
    }

    CATEGORIES {
        int id_categorie PK
        varchar(100) nom
    }

    PRETS {
        int id_pret PK
        date date_emprunt
        date date_retour_prevue
        date date_retour_effective "NULL while the loan is active"
        int id_adherent FK
        int id_ouvrage FK
    }

    OUVRAGE_CATEGORIES {
        int id_ouvrage PK, FK
        int id_categorie PK, FK
    }

    ADHERENTS ||--o{ PRETS : "takes"
    OUVRAGES ||--o{ PRETS : "is lent in"
    OUVRAGES ||--o{ OUVRAGE_CATEGORIES : "is classified in"
    CATEGORIES ||--o{ OUVRAGE_CATEGORIES : "groups"
```

`UTILISATEURS` is intentionally isolated: staff accounts authenticate the application, but no foreign key references them and they are not linked to loans in the current schema.

**Relationships and design notes**

- **Member → loans (one-to-many).** A member can have zero or many loans (`ADHERENTS ||--o{ PRETS`); each loan belongs to exactly one member. `ON DELETE RESTRICT` prevents deleting a member that still has loan records.
- **Book → loans (one-to-many over time).** A book can appear in zero or many loans (`OUVRAGES ||--o{ PRETS`); each loan targets exactly one book. `ON DELETE RESTRICT` protects the loan history.
- **Book ↔ category (many-to-many).** `ouvrage_categories` stores one row per pair. A book can belong to several categories and a category can contain several books (`OUVRAGES ||--o{ OUVRAGE_CATEGORIES` and `CATEGORIES ||--o{ OUVRAGE_CATEGORIES`). The composite primary key forbids duplicates, and both foreign keys cascade on delete so links are cleaned up automatically.
- **Loan status is derived, not stored.** There is no `statut` column: a loan is active while `date_retour_effective IS NULL`, which is exactly how the dashboard counts "Emprunts actifs".
- **Only one auto-increment key.** `utilisateurs.id_utilisateur` is the only `AUTO_INCREMENT` column. Every other table uses a plain `INT` primary key and the PHP code computes the next value itself with `MAX(id) + 1` (for books and loans) — workable in the current development setup, but not safe under concurrent writes by multiple librarians.
- **Users are used for authentication only.** The `utilisateurs.role` column is stored but never read, so every authenticated account has the same access.
- **Schema only — no seed data.** `database.sql` contains no `INSERT` statements: there is no demo data and no default account. See [Getting Started](#sec-getting-started) to create the first staff user.

<details>
<summary><strong>View the full <code>database.sql</code> schema</strong></summary>

<br/>

```sql
CREATE DATABASE IF NOT EXISTS mediatheque;
USE mediatheque;

CREATE TABLE adherents(
    id_adherent int primary key,
    nom varchar(100) not null,
    prenom varchar(100) not null,
    email varchar(150) unique
);
CREATE TABLE ouvrages(
    id_ouvrage int primary key,
    titre varchar(100) not null,
    auteur varchar(100) not null,
    date_publication date not null 
);
CREATE TABLE categories(
    id_categorie int primary key,
    nom varchar(100) not null
);
CREATE TABLE prets(
    id_pret int primary key,
    date_emprunt date not null,
    date_retour_prevue date not null,
    date_retour_effective DATE,
    id_adherent int not null,
    id_ouvrage int not null,
    Foreign key(id_adherent) references adherents(id_adherent) ON DELETE RESTRICT,
    Foreign key(id_ouvrage) references ouvrages(id_ouvrage)
    ON DELETE RESTRICT
);
CREATE TABLE ouvrage_categories(
    id_ouvrage int not null,
    id_categorie int not null,
    PRIMARY KEY (id_ouvrage, id_categorie),
    Foreign key(id_ouvrage) references ouvrages(id_ouvrage) ON DELETE CASCADE, 
    Foreign key(id_categorie) references categories(id_categorie) ON DELETE CASCADE
);
CREATE TABLE utilisateurs(
    id_utilisateur INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL
);
```

</details>

---

<a name="sec-getting-started"></a>

<h2 align="center">Getting Started</h2>

<p align="center"><sub>From <code>git clone</code> to a running stack with Docker Compose.</sub></p>

### Prerequisites

| Requirement | Why it is needed |
|:--|:--|
| **Docker Desktop** (with Docker Compose v2 — the `docker compose` command) | Builds and runs the three containers: `web`, `db` and `phpmyadmin` |
| **Git** | Clones the repository |
| Free host ports `8080`, `8081` and `3307` | Mapped to Apache, phpMyAdmin and MySQL respectively |

PHP, MySQL and Apache do **not** need to be installed on the host — they all run inside the containers.

### 1. Clone the repository

```bash
git clone https://github.com/aouajyassine-ship-it/M-diath-queConnect-.git mediathequeconnect
cd mediathequeconnect
```

### 2. Start the application

```bash
docker compose up -d --build
```

- `--build` builds the `web` image from the `Dockerfile` (`php:8.2-apache` with `pdo`, `pdo_mysql` and `mod_rewrite`).
- `-d` runs the containers in the background.
- `db` (MySQL 8.0) exposes a healthcheck (`mysqladmin ping` every 5 seconds, 10 retries); `web` and `phpmyadmin` start only once it is healthy (`depends_on: condition: service_healthy`).
- The project folder is bind-mounted into the web container (`./:/var/www/html`), so PHP edits are visible immediately; rebuild only when the `Dockerfile` changes.
- On first initialization, MySQL executes `database.sql` (see [Database configuration](#sec-db-config)).

### 3. Verify the containers

```bash
docker compose ps
```

| Container | Service | Host → container | Image | Expected state |
|:--|:--|:--|:--|:--|
| `mediatheque_web` | `web` | `8080` → `80` | Built from `Dockerfile` | Up |
| `mediatheque_db` | `db` | `3307` → `3306` | `mysql:8.0` | Up (healthy) |
| `mediatheque_phpmyadmin` | `phpmyadmin` | `8081` → `80` | `phpmyadmin:latest` | Up |

### 4. Open the application

Go to **http://localhost:8080**. `index.php` redirects to `pages/login.php`. No default account is shipped, so create the first staff account (next step) before signing in.

### 5. Create the first staff account

`database.sql` creates the schema only — it contains no `INSERT` statements and no default login. Since there is no registration page, insert the first user manually.

**a. Generate a password hash** with the PHP binary inside the running `web` container:

```bash
docker compose exec web php -r "echo password_hash('YourStrongPassword', PASSWORD_DEFAULT), PHP_EOL;"
```

**b. Insert the user** — open phpMyAdmin at **http://localhost:8081**, select the `mediatheque` database, open the **SQL** tab and run the statement below (replace the placeholders, including the pasted hash):

```sql
INSERT INTO utilisateurs (nom, email, password, role)
VALUES ('Library Admin', 'admin@example.com', '<paste_hash_here>', 'administrateur');
```

**c. Sign in** at **http://localhost:8080** with `admin@example.com` and the plain password you hashed (`YourStrongPassword`), not the hash itself.

`id_utilisateur` is `AUTO_INCREMENT` and is omitted from the insert. `pages/login.php` checks the password with `password_verify()`. The `role` value is stored for future use and is not enforced yet.

### Local access

| Service | Address | Notes |
|:--|:--|:--|
| **Application** | http://localhost:8080 | Apache serves the project root (bind mount); `index.php` redirects to the login page |
| **phpMyAdmin** | http://localhost:8081 | `PMA_HOST=db` and `PMA_PORT=3306` are preset; sign in with the MySQL username and password declared in the `db` service of `docker-compose.yml` |
| **MySQL from the host** | `localhost:3307` | Optional: connect any MySQL client to the container's port `3306` |

**Accessing the database through phpMyAdmin:** open http://localhost:8081 → the server host is already set to `db` → log in with the username and password of the `db` service in `docker-compose.yml` → pick the `mediatheque` database in the left sidebar. The development credentials live in `docker-compose.yml` and `config/database.php`; they are intentionally not repeated in this README.

### Useful commands

| Task | Command |
|:--|:--|
| Build and start in the background | `docker compose up -d --build` |
| Show container status | `docker compose ps` |
| Follow the web server logs | `docker compose logs -f web` |
| Stop the application (keeps data) | `docker compose down` |

`docker compose down` removes the containers and the Compose network but **keeps the named volume `db_data`**, so the database and its data survive. Database initialization scripts are not replayed on the next start. A full reset would require deleting the volume, which permanently erases all data — see the warning below.

<a name="sec-db-config"></a>

### Database configuration

| File | Role |
|:--|:--|
| `database.sql` | Creates the `mediatheque` database and its six tables (primary keys, foreign keys, constraints). Compose mounts it read-only at `/docker-entrypoint-initdb.d/01-database.sql`. |
| `config/database.php` | Declares the connection constants: `DB_HOST` (`db`, the Compose service name), `DB_NAME` (`mediatheque`), `DB_USER`, `DB_PASS` and `DB_CHARSET` (`utf8mb4`). |
| `config/connexion.php` | Requires `database.php`, builds the PDO DSN `mysql:host=…;dbname=…;charset=…`, sets `PDO::ATTR_ERRMODE` to `PDO::ERRMODE_EXCEPTION`, and catches `PDOException` (logged with `error_log()`, generic message shown to the visitor). Every page that needs the database requires this file. |

**How initialization works**

1. On the first `docker compose up`, Docker creates an empty `db_data` volume and starts MySQL.
2. The MySQL entrypoint executes every script found in `/docker-entrypoint-initdb.d/` against the fresh data directory — here, `database.sql` creates the schema (tables only, no data).
3. On later starts, MySQL reuses `db_data`; **initialization scripts are not executed again**, even if `database.sql` has changed. Apply schema changes manually through phpMyAdmin (or recreate the volume, which deletes all data).
4. In Compose, PHP reaches MySQL through the service name `db` (internal port `3306`), which is why `DB_HOST` is `db`. From the host machine, the same server is available on `localhost:3307`.
5. If you change the database name, user or password, update **both** `docker-compose.yml` (`db` service environment) and `config/database.php` so they stay in sync.

> [!IMPORTANT]
> **The database is initialized once.** MySQL runs `database.sql` only when the `db_data` volume is empty. If the volume already exists, edits to `database.sql` are silently ignored on restart. `docker compose down` preserves the volume; starting again will not re-run the script.

---

<a name="sec-security"></a>

<h2 align="center">Security</h2>

<p align="center"><sub>Implemented protections versus work required before production.</sub></p>

**Implemented in the codebase**

| Control | Where it lives | What it does |
|:--|:--|:--|
| Password hash verification | `pages/login.php` | Compares the submitted password with the stored hash via `password_verify()`; `utilisateurs.password` is `VARCHAR(255)` to hold `password_hash()` output |
| Prepared statements | `pages/` and `functions/` | Every query that touches user input uses PDO prepared statements with named placeholders (`:email`, `:recherche`, `:id`, …); values are bound, never concatenated into SQL |
| PDO exception mode | `config/connexion.php`, write handlers | `PDO::ATTR_ERRMODE = PDO::ERRMODE_EXCEPTION`; connection failures are written to the server log with `error_log()` while visitors only see a generic message |
| Session-based authentication | `pages/login.php`, every protected page | Only `id` and `nom` are stored in `$_SESSION`; each page calls `session_start()` and exits with a redirect to `login.php` when `$_SESSION['id']` is missing |
| Logout | `logout.php` | `session_unset()` then `session_destroy()`, followed by a redirect to the login page |
| Guest-only login page | `pages/login.php` | An already authenticated visitor is sent to `dashboard.php` instead of seeing the form again |
| Uniform login error | `pages/login.php` | One message ("Email ou mot de passe incorrect.") for both an unknown email and a wrong password, so the form does not reveal which emails exist |
| Server-side input validation | `pages/ajouter_ouvrage.php`, `modifier_ouvrage.php`, `supprimer_ouvrage.php` | Add form: `trim()`, `filter_var()` whitelist regexes for title and author, strict `YYYY-MM-DD` plus real-calendar-date check, at least one category. Edit/delete: `FILTER_VALIDATE_INT` on IDs; deletion accepts POST only |
| Output escaping | All page templates | Dynamic values (names, titles, search term, error messages) are printed through `htmlspecialchars()`, usually with `ENT_QUOTES` and `UTF-8` |
| Database transactions | `pages/ajouter_ouvrage.php`, `pages/supprimer_ouvrage.php` | Multi-table writes (book + category links, links + book) run inside `beginTransaction()` / `commit()` with `rollBack()` on `PDOException` |
| Referential integrity | `database.sql` | Foreign keys with `ON DELETE RESTRICT` on `prets` and `ON DELETE CASCADE` on `ouvrage_categories`; `UNIQUE` constraints on both email columns; `NOT NULL` on required fields |

**Not implemented yet — recommended before production**

| Area | Gap today | Recommended improvement |
|:--|:--|:--|
| CSRF protection | No anti-CSRF tokens on the login, add, edit, delete or loan forms | Generate a per-session token and validate it on every POST |
| Authorization | Any row in `utilisateurs` grants full access; `role` is never read | Enforce roles and permissions server-side, add staff account management |
| Session hardening | No `session_regenerate_id(true)` after login, no explicit `Secure` / `HttpOnly` / `SameSite` cookie settings, no idle timeout | Regenerate the session ID on login and configure strict cookie flags and lifetime |
| Brute force | No throttling or lockout on `pages/login.php` | Add rate limiting or temporary lockout after repeated failures |
| Validation coverage | `modifier_ouvrage.php` only checks for empty fields (and its error flag is not rendered); `ajouter_pret.php` trusts HTML `required`, does not validate dates or IDs and has no `try/catch` | Apply the same whitelist/date validation everywhere, require return date after loan date, verify member and book IDs, block double loans |
| Secrets management | Database credentials are hard-coded in `docker-compose.yml` and `config/database.php` | Move secrets to environment variables or Docker secrets, rotate the defaults, add a `.env` file and ignore it in Git |
| Document root exposure | The whole repository is the Apache document root (bind mount); plain files such as `docker-compose.yml` and `database.sql` are reachable over HTTP in this development setup | Serve only a public directory and keep configuration and SQL files outside the web root |
| ID generation | Next IDs are computed in PHP with `MAX(id) + 1` for books and loans | Use `AUTO_INCREMENT` keys or a concurrency-safe sequence |
| Front-end assets | Tailwind CSS is loaded from the Play CDN (`cdn.tailwindcss.com`), which is intended for development | Compile Tailwind at build time and serve local CSS |
| Transport and headers | No HTTPS/TLS and no security headers (CSP, `X-Frame-Options`, …) configured by the application | Terminate TLS at a reverse proxy and add security headers |
| Automated testing | No test suite | Add unit and integration tests for authentication, validation, CRUD and loans |

> [!WARNING]
> MédiathèqueConnect applies a solid set of fundamentals (hashed passwords, prepared statements, session guards, output escaping, transactions, foreign keys), but it has **not** been security-audited and is not production-hardened. Treat the items above as required work before exposing the application to real staff accounts or the public internet.

---

<a name="sec-screenshots"></a>

<h2 align="center">Screenshots</h2>

<p align="center"><sub>Planned captures — no screenshots are committed to the repository yet.</sub></p>

The repository currently contains **no image files**, so this README deliberately embeds none. The table below lists the captures to take once the interface is ready; when an image is added, place it in the suggested path and embed it with `![Alt text](relative/path.png)` (or a `<picture>` element) in a gallery under this section.

| # | Screen | Status | Suggested file | What the capture should show |
|:--:|:--|:--|:--|:--|
| 01 | Login page | 📷 Placeholder | `docs/screenshots/01-login.png` | Centered login card, error-free state, "Se connecter" button |
| 02 | Dashboard | 📷 Placeholder | `docs/screenshots/02-dashboard.png` | Four KPI cards, sidebar, user session card and the catalogue panel |
| 03 | Books page (`ouvrages.php`) | 📷 Placeholder | `docs/screenshots/03-ouvrages.png` | Book table with search field and Modifier / Supprimer actions |
| 04 | Add book form (`ajouter_ouvrage.php`) | 📷 Placeholder | `docs/screenshots/04-ajouter-ouvrage.png` | Filled title, author, date and multi-category checkboxes |
| 05 | Members page (`adherents.php`) | 📷 Placeholder | `docs/screenshots/05-adherents.png` | Read-only table of members (ID, Nom, Prénom, Email) |
| 06 | Categories page (`categories.php`) | 📷 Placeholder | `docs/screenshots/06-categories.png` | Read-only list of categories |
| 07 | Loans page (`ajouter_pret.php`) | 📷 Placeholder | `docs/screenshots/07-prets.png` | Loan creation form with member and book dropdowns and both date fields |

> [!NOTE]
> Nothing was generated or mocked for this section: the placeholders only describe what to capture and where to store it later.

---

<a name="sec-roadmap"></a>

<h2 align="center">Roadmap &amp; Future Improvements</h2>

<p align="center"><sub>Ideas and next steps — none of these items are implemented yet.</sub></p>

**Members**

- [ ] Complete member CRUD: create, edit, delete and search members with server-side validation
- [ ] Member detail page showing contact information, active loans and loan history
- [ ] Pagination for the member directory, sized for the ~1,200 registered members

**Loans and circulation**

- [ ] Loan list page — `pages/prets.php` is an empty placeholder and `getAllPrets()` already exists but is unused
- [ ] Book return management: write `date_retour_effective` from the interface
- [ ] Loan status badges (active, returned, overdue) derived from the dates
- [ ] Server-side loan validation: valid dates, expected return after the loan date, existing member and book IDs, error handling with `try/catch`
- [ ] Availability check preventing a book already on loan from being borrowed again
- [ ] Loan history per member and per book
- [ ] Overdue detection, dashboard alerts and overdue loan notifications
- [ ] Success and error feedback on the loan form
- [ ] Edit and delete actions for loans

**Catalogue and categories**

- [ ] Category management: create, rename and delete categories, with the number of books per category
- [ ] Edit a book's categories from `modifier_ouvrage.php` and reuse the full validation rules there
- [ ] Advanced search and filtering: filter by category, sorting, pagination
- [ ] Display an error banner when a deletion is blocked by existing loans (`?error=delete`)
- [ ] Show validation errors on the edit-book form

**Accounts and access**

- [ ] Role and permission management based on `utilisateurs.role` (for example librarian vs. administrator)
- [ ] Staff account management UI and password change/reset flow
- [ ] CSRF tokens, login rate limiting, `session_regenerate_id()` on login and hardened session cookies

**Reporting and statistics**

- [ ] Improved reporting and statistics: loans per month, per category, most borrowed books, overdue counts
- [ ] Dashboard charts and an activity timeline

**Quality and production readiness**

- [ ] Replace manual `MAX(id) + 1` ID generation with `AUTO_INCREMENT` primary keys
- [ ] Move database credentials to environment variables or Docker secrets and rotate the committed defaults
- [ ] Restrict the Apache document root so configuration and SQL files are not web-accessible
- [ ] Compile Tailwind CSS at build time instead of using the Play CDN
- [ ] Implement the shared layout partials in `includes/header.php` and `includes/footer.php`
- [ ] Add a mobile navigation drawer for screens below the `lg` breakpoint
- [ ] Provide seed data (`INSERT` statements) for demos and a documented way to create the first account
- [ ] Pin Docker image versions (`phpmyadmin:latest` currently floats) and add schema migrations
- [ ] Automated testing (unit and integration) and continuous integration

---

<a name="sec-author"></a>

<h2 align="center">Author</h2>

<p align="center">
  <strong>Yassine Aouaj</strong><br/>
  <sub>Developer of MédiathèqueConnect</sub><br/>
  <a href="https://github.com/aouajyassine-ship-it">github.com/aouajyassine-ship-it</a>
</p>

---

<div align="center">
  <sub>
    <strong>MédiathèqueConnect</strong> — library management, digitized.<br/>
    PHP 8.2 · MySQL 8.0 · PDO · Tailwind CSS · Docker Compose<br/>
    <a href="#sec-top">Back to top ↑</a>
  </sub>
</div>
