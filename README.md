# Groveandco

Open Groveandco when the clinic in Buenos Aires needs Clinic Event Planner handled beside payroll, vendors, and the week's cash.

![Dashboard of Groveandco](docs/screenshots/dashboard.svg)

Clinic Event Planner is the healthcare desk Groveandco runs in Buenos Aires, Argentina. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ARS. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Groveandco
- Admin at `/admin` with a dashboard that counts every book in ARS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GROV-0333`
- Three roles: owner, lead, and floor
- Sample rows that name Groveandco and are not the rows of another app
- Chat on the public site
- Argentina profile: ARS, IVA 21%, timezone America/Argentina/Buenos_Aires, locale es_AR, address 433 Avenida Corrientes
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Groveandco uses Clinic Event Planner to keep the day's work in Buenos Aires: the main record, the people who pay, the money in ARS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GROV-0333`

This copy is seeded for Argentina (ARS, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Groveandco only.

## Books

### Clinic Event Planner

Table `b0333_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Channel** (`channel_name`, string)
- **Location** (`location_name`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Clinic Event Planner record 1 · Mateo Ibarra Groveandco · Groveandco · 1567.00
- Clinic Event Planner record 2 · Sofia Fernandes Groveandco · Groveandco · 1591.00
- Clinic Event Planner record 3 · Camila Ibarra Groveandco · Groveandco · 1615.00
- Clinic Event Planner record 4 · Andre Fernandes Groveandco · Groveandco · 1639.00

### Accounts · Clinic Event Planner

Table `b0333_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Next visit** (`next_visit`, date)
- **Window end** (`window_end`, datetime)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Clinic Event Planner party 1 · Lucia Ibarra Groveandco · Groveandco · 1578.00
- Clinic Event Planner party 2 · Diego Fernandes Groveandco · Groveandco · 1602.00
- Clinic Event Planner party 3 · Valentina Ibarra Groveandco · Groveandco · 1626.00
- Clinic Event Planner party 4 · Noah Fernandes Groveandco · Groveandco · 1650.00

### Money · Groveandco

Table `b0333_cash`.

- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Clinic Event Planner cash 1 · Isabella Ibarra Groveandco · Groveandco · 1589.00
- Clinic Event Planner cash 2 · Leo Fernandes Groveandco · Groveandco · 1613.00
- Clinic Event Planner cash 3 · Maya Ibarra Groveandco · Groveandco · 1637.00
- Clinic Event Planner cash 4 · Owen Fernandes Groveandco · Groveandco · 1661.00

### Crew · Buenos Aires

Table `b0333_crew`.

- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Clinic Event Planner crew 1 · Mateo Ibarra Groveandco · Groveandco · 1600.00
- Clinic Event Planner crew 2 · Sofia Fernandes Groveandco · Groveandco · 1624.00
- Clinic Event Planner crew 3 · Camila Ibarra Groveandco · Groveandco · 1648.00
- Clinic Event Planner crew 4 · Andre Fernandes Groveandco · Groveandco · 1672.00

### Suppliers · Clinic Event Planner

Table `b0333_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Clinic Event Planner supply 1 · Lucia Ibarra Groveandco · Groveandco · 1611.00
- Clinic Event Planner supply 2 · Diego Fernandes Groveandco · Groveandco · 1635.00
- Clinic Event Planner supply 3 · Valentina Ibarra Groveandco · Groveandco · 1659.00
- Clinic Event Planner supply 4 · Noah Fernandes Groveandco · Groveandco · 1683.00

### Diary · Groveandco

Table `b0333_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Clinic Event Planner diary 1 · Isabella Ibarra Groveandco · Groveandco · 1622.00
- Clinic Event Planner diary 2 · Leo Fernandes Groveandco · Groveandco · 1646.00
- Clinic Event Planner diary 3 · Maya Ibarra Groveandco · Groveandco · 1670.00
- Clinic Event Planner diary 4 · Owen Fernandes Groveandco · Groveandco · 1694.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Groveandco Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Ibarra Groveandco | manager@clinic-event-planner.test | password | Money, crew, and suppliers |
| Sofia Fernandes Groveandco | staff@clinic-event-planner.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Clinic Event Planner**. The first sample already there is “Clinic Event Planner record 1 · Mateo Ibarra Groveandco · Groveandco”.
3. The lead checks **Money · Groveandco** and marks what was paid.
4. Crew changes go on **Crew · Buenos Aires**. Supplier changes go on **Suppliers · Clinic Event Planner**.
5. The day closes with a line on **Diary · Groveandco**.
6. Settings is where the owner changes the logo, the Argentina tax, or the ARS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Groveandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Groveandco uses it for the desk assistant: draft a reply, summarize **Diary · Groveandco**, or turn a healthcare note into a customer message in the language of Argentina.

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

Groveandco uses it when a ARS document has to print in the script Buenos Aires actually uses. An invoice prefix `GROV-0333`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Clinic Event Planner stay readable in the local script. A post, a knowledge article, or a record title from **Clinic Event Planner** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Groveandco in Buenos Aires
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in ARS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Argentina and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

