# Clearmill

Oslo is where Clearmill put Weekly Hotel Review. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Clearmill](docs/screenshots/dashboard.svg)

Weekly Hotel Review is the hospitality desk Clearmill runs in Oslo, Norway. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NOK. Tax is seeded as MVA at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Clearmill
- Admin at `/admin` with a dashboard that counts every book in NOK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CLEA-0574`
- Three roles: owner, lead, and floor
- Sample rows that name Clearmill and are not the rows of another app
- Chat on the public site
- Norway profile: NOK, MVA 25%, timezone Europe/Oslo, locale nb_NO, address 674 Karl Johans gate
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Clearmill uses Weekly Hotel Review to keep the day's work in Oslo: the main record, the people who pay, the money in NOK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CLEA-0574`

This copy is seeded for Norway (NOK, MVA 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Clearmill only.

## Books

### Weekly Hotel Review

Table `b0574_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Checked in** (`checked_in`, bool)
- **Priority** (`priority_band`, select)
- **Window start** (`window_start`, datetime)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Weekly Hotel Review record 1 · Elena Moreau Clearmill · Clearmill · 1346.00
- Weekly Hotel Review record 2 · Jonas Costa Clearmill · Clearmill · 1370.00
- Weekly Hotel Review record 3 · Ines Moreau Clearmill · Clearmill · 1394.00
- Weekly Hotel Review record 4 · Hugo Costa Clearmill · Clearmill · 1418.00

### Accounts · Weekly Hotel Review

Table `b0574_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Priority** (`priority_band`, select)
- **Location** (`location_name`, string)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Weekly Hotel Review party 1 · Greta Moreau Clearmill · Clearmill · 1357.00
- Weekly Hotel Review party 2 · Luca Costa Clearmill · Clearmill · 1381.00
- Weekly Hotel Review party 3 · Freya Moreau Clearmill · Clearmill · 1405.00
- Weekly Hotel Review party 4 · Mateo Costa Clearmill · Clearmill · 1429.00

### Money · Clearmill

Table `b0574_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Weekly Hotel Review cash 1 · Clara Moreau Clearmill · Clearmill · 1368.00
- Weekly Hotel Review cash 2 · Soren Costa Clearmill · Clearmill · 1392.00
- Weekly Hotel Review cash 3 · Petra Moreau Clearmill · Clearmill · 1416.00
- Weekly Hotel Review cash 4 · Nolan Costa Clearmill · Clearmill · 1440.00

### Crew · Oslo

Table `b0574_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Weekly Hotel Review crew 1 · Elena Moreau Clearmill · Clearmill · 1379.00
- Weekly Hotel Review crew 2 · Jonas Costa Clearmill · Clearmill · 1403.00
- Weekly Hotel Review crew 3 · Ines Moreau Clearmill · Clearmill · 1427.00
- Weekly Hotel Review crew 4 · Hugo Costa Clearmill · Clearmill · 1451.00

### Suppliers · Weekly Hotel Review

Table `b0574_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Weekly Hotel Review supply 1 · Greta Moreau Clearmill · Clearmill · 1390.00
- Weekly Hotel Review supply 2 · Luca Costa Clearmill · Clearmill · 1414.00
- Weekly Hotel Review supply 3 · Freya Moreau Clearmill · Clearmill · 1438.00
- Weekly Hotel Review supply 4 · Mateo Costa Clearmill · Clearmill · 1462.00

### Diary · Clearmill

Table `b0574_diary`.

- **Entry** (`entry_title`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Weekly Hotel Review diary 1 · Clara Moreau Clearmill · Clearmill · 1401.00
- Weekly Hotel Review diary 2 · Soren Costa Clearmill · Clearmill · 1425.00
- Weekly Hotel Review diary 3 · Petra Moreau Clearmill · Clearmill · 1449.00
- Weekly Hotel Review diary 4 · Nolan Costa Clearmill · Clearmill · 1473.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Clearmill Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Clearmill | manager@weekly-hotel-review.test | password | Money, crew, and suppliers |
| Jonas Costa Clearmill | staff@weekly-hotel-review.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Weekly Hotel Review**. The first sample already there is “Weekly Hotel Review record 1 · Elena Moreau Clearmill · Clearmill”.
3. The lead checks **Money · Clearmill** and marks what was paid.
4. Crew changes go on **Crew · Oslo**. Supplier changes go on **Suppliers · Weekly Hotel Review**.
5. The day closes with a line on **Diary · Clearmill**.
6. Settings is where the owner changes the logo, the Norway tax, or the NOK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Clearmill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Clearmill uses it for the desk assistant: draft a reply, summarize **Diary · Clearmill**, or turn a hospitality note into a customer message in the language of Norway.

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

Clearmill uses it when a NOK document has to print in the script Oslo actually uses. An invoice prefix `CLEA-0574`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Weekly Hotel Review stay readable in the local script. A post, a knowledge article, or a record title from **Weekly Hotel Review** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Clearmill in Oslo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in NOK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Norway and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

