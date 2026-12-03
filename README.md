# Hearthandco

Santiago is where Hearthandco put Equipment Maintenance Clinic. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Hearthandco](docs/screenshots/dashboard.svg)

Equipment Maintenance Clinic is the healthcare desk Hearthandco runs in Santiago, Chile. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CLP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Hearthandco
- Admin at `/admin` with a dashboard that counts every book in CLP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HEAR-0334`
- Three roles: owner, lead, and floor
- Sample rows that name Hearthandco and are not the rows of another app
- Chat on the public site
- Chile profile: CLP, IVA 19%, timezone America/Santiago, locale es_CL, address 434 Avenida Providencia
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Hearthandco uses Equipment Maintenance Clinic to keep the day's work in Santiago: the main record, the people who pay, the money in CLP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HEAR-0334`

This copy is seeded for Chile (CLP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Hearthandco only.

## Books

### Equipment Maintenance Clinic

Table `b0334_record`.

- **Asset** (`asset_code`, string)
- **Fault** (`fault_title`, string)
- **Downtime hours** (`downtime_hr`, int)
- **Repair cost** (`repair_cost`, decimal)
- **Fee** (`fee_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Equipment Maintenance Clinic record 1 · Mateo Santos Hearthandco · Hearthandco · 1586.00
- Equipment Maintenance Clinic record 2 · Sofia Oliveira Hearthandco · Hearthandco · 1610.00
- Equipment Maintenance Clinic record 3 · Camila Santos Hearthandco · Hearthandco · 1634.00
- Equipment Maintenance Clinic record 4 · Andre Oliveira Hearthandco · Hearthandco · 1658.00

### Accounts · Equipment Maintenance Clinic

Table `b0334_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Next visit** (`next_visit`, date)
- **External reference** (`external_ref`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Equipment Maintenance Clinic party 1 · Lucia Santos Hearthandco · Hearthandco · 1597.00
- Equipment Maintenance Clinic party 2 · Diego Oliveira Hearthandco · Hearthandco · 1621.00
- Equipment Maintenance Clinic party 3 · Valentina Santos Hearthandco · Hearthandco · 1645.00
- Equipment Maintenance Clinic party 4 · Noah Oliveira Hearthandco · Hearthandco · 1669.00

### Money · Hearthandco

Table `b0334_cash`.

- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Equipment Maintenance Clinic cash 1 · Isabella Santos Hearthandco · Hearthandco · 1608.00
- Equipment Maintenance Clinic cash 2 · Leo Oliveira Hearthandco · Hearthandco · 1632.00
- Equipment Maintenance Clinic cash 3 · Maya Santos Hearthandco · Hearthandco · 1656.00
- Equipment Maintenance Clinic cash 4 · Owen Oliveira Hearthandco · Hearthandco · 1680.00

### Crew · Santiago

Table `b0334_crew`.

- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Equipment Maintenance Clinic crew 1 · Mateo Santos Hearthandco · Hearthandco · 1619.00
- Equipment Maintenance Clinic crew 2 · Sofia Oliveira Hearthandco · Hearthandco · 1643.00
- Equipment Maintenance Clinic crew 3 · Camila Santos Hearthandco · Hearthandco · 1667.00
- Equipment Maintenance Clinic crew 4 · Andre Oliveira Hearthandco · Hearthandco · 1691.00

### Suppliers · Equipment Maintenance Clinic

Table `b0334_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Equipment Maintenance Clinic supply 1 · Lucia Santos Hearthandco · Hearthandco · 1630.00
- Equipment Maintenance Clinic supply 2 · Diego Oliveira Hearthandco · Hearthandco · 1654.00
- Equipment Maintenance Clinic supply 3 · Valentina Santos Hearthandco · Hearthandco · 1678.00
- Equipment Maintenance Clinic supply 4 · Noah Oliveira Hearthandco · Hearthandco · 1702.00

### Diary · Hearthandco

Table `b0334_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Equipment Maintenance Clinic diary 1 · Isabella Santos Hearthandco · Hearthandco · 1641.00
- Equipment Maintenance Clinic diary 2 · Leo Oliveira Hearthandco · Hearthandco · 1665.00
- Equipment Maintenance Clinic diary 3 · Maya Santos Hearthandco · Hearthandco · 1689.00
- Equipment Maintenance Clinic diary 4 · Owen Oliveira Hearthandco · Hearthandco · 1713.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Hearthandco Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Santos Hearthandco | manager@equipment-maintenance-clinic.test | password | Money, crew, and suppliers |
| Sofia Oliveira Hearthandco | staff@equipment-maintenance-clinic.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Equipment Maintenance Clinic**. The first sample already there is “Equipment Maintenance Clinic record 1 · Mateo Santos Hearthandco · Hearthandco”.
3. The lead checks **Money · Hearthandco** and marks what was paid.
4. Crew changes go on **Crew · Santiago**. Supplier changes go on **Suppliers · Equipment Maintenance Clinic**.
5. The day closes with a line on **Diary · Hearthandco**.
6. Settings is where the owner changes the logo, the Chile tax, or the CLP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Hearthandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Hearthandco uses it for the desk assistant: draft a reply, summarize **Diary · Hearthandco**, or turn a healthcare note into a customer message in the language of Chile.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Hearthandco uses it when a CLP document has to print in the script Santiago actually uses. An invoice prefix `HEAR-0334`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Equipment Maintenance Clinic stay readable in the local script. A post, a knowledge article, or a record title from **Equipment Maintenance Clinic** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Hearthandco in Santiago
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in CLP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Chile and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

