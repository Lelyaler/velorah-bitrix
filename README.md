# VELORAH Digital Atelier — 1C-Bitrix (D7) Multi-Site Showcase (RU / EN)

Multi-page bilingual corporate & creative agency flagship built on **1C-Bitrix: Site Management (Standard, D7)**, **PHP 8.2 (OOP, PSR-4)**, **Information Blocks (IBlocks)**, **Highload Blocks**, **TaggedCache**, and **D7 AJAX Controllers**.

## Architecture Highlights (`/local/` Only — Zero Core Modifications)

- **Clean `/local/` Architecture**: All templates, D7 modules, components, and event hooks live strictly inside `/local/` (`local/templates/velorah/`, `local/modules/velorah.core/`, `local/components/velorah/`, `local/php_interface/init.php`). Proprietary `/bitrix/` core is excluded via `.gitignore`.
- **Multi-Site RU / EN (`s1` + `s2`)**: Russian primary site (`/`) and English site (`/en/`) sharing clean DRY page views, automatic `hreflang` (`ru`, `en`, `x-default`), `canonical`, and localized metadata.
- **4 Information Blocks (`velorah_content`)**:
  - `velorah_cases` — 6 full case studies with metrics JSON, challenge/solution, stack, and client quotes
  - `velorah_services` — 4 agency disciplines with deliverables, timelines, and linked case categories
  - `velorah_journal` — 4 technical/design engineering editorial articles
  - `velorah_awards` — Awwwards / FWA / CSSDA / Red Dot recognition table
- **2 Highload Blocks (`Bitrix\Highloadblock`)**:
  - `VelorahTechnologies` — Tech stack directory rendered on `/studio/` via D7 ORM (`HighloadBlockTable::compileEntity()`)
  - `VelorahLeads` — Project briefs and calculator estimates saved via CSRF-protected D7 AJAX controller and inspectable directly in `/bitrix/admin/`
- **Tagged Caching (`Bitrix\Main\Data\TaggedCache`)**: `IblockRepository` registers `iblock_id_X` tags so cached lists invalidate automatically when editors modify elements in Bitrix Admin.
- **Native D7 AJAX Controllers (`Controllerable`)**:
  - `velorah:cases.list` → `filterAction` (AJAX filtering by discipline and year)
  - `velorah:brief.form` → `calculateAction` & `submitAction` (`ActionFilter\Csrf` + `bitrix_sessid` verification)
- **Custom D7 Event (`velorah.core:OnLeadCreated`)**: Triggers lead logging and optional **Bitrix24 CRM** webhook sync (`BITRIX24_WEBHOOK_URL` env var) inside `/local/php_interface/init.php`.
- **Technical SEO & Schema.org JSON-LD**: `SeoService` outputs valid `Organization`, `CreativeWork`, `Service`, `Article`, and `BreadcrumbList` JSON-LD on every page.

## Quick Start (Docker)

```bash
docker compose up -d --build
```

- **Site (RU):** `http://localhost:8095/`
- **Site (EN):** `http://localhost:8095/en/`
- **1C-Bitrix Admin:** `http://localhost:8095/bitrix/admin/` (`admin` / `AdminVelorah!2026`)
