# Copperhouse

Open Copperhouse when the plant in Rome needs Production Dashboard handled beside payroll, vendors, and the week's cash.

![Dashboard of Copperhouse](docs/screenshots/dashboard.svg)

Production Dashboard is the manufacturing desk Copperhouse runs in Rome, Italy. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 22%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Copperhouse
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `COPP-0157`
- Three roles: owner, lead, and floor
- Sample rows that name Copperhouse and are not the rows of another app
- Chat on the public site
- Italy profile: EUR, IVA 22%, timezone Europe/Rome, locale it_IT, address 257 Via del Corso
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Copperhouse uses Production Dashboard to keep the day's work in Rome: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `COPP-0157`

This copy is seeded for Italy (EUR, IVA 22%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Copperhouse only.

## Books

### Production Dashboard

Table `b0157_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Unit cost** (`unit_cost`, decimal)
- **Due** (`due_on`, date)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Production Dashboard record 1 · Elena Vogel Copperhouse · Copperhouse · 3023.00
- Production Dashboard record 2 · Jonas Novak Copperhouse · Copperhouse · 3047.00
- Production Dashboard record 3 · Ines Vogel Copperhouse · Copperhouse · 3071.00
- Production Dashboard record 4 · Hugo Novak Copperhouse · Copperhouse · 3095.00

### Accounts · Production Dashboard

Table `b0157_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Customer since** (`since_on`, date)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Production Dashboard party 1 · Greta Vogel Copperhouse · Copperhouse · 3034.00
- Production Dashboard party 2 · Luca Novak Copperhouse · Copperhouse · 3058.00
- Production Dashboard party 3 · Freya Vogel Copperhouse · Copperhouse · 3082.00
- Production Dashboard party 4 · Mateo Novak Copperhouse · Copperhouse · 3106.00

### Money · Copperhouse

Table `b0157_cash`.

- **Money record** (`money_title`, string)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Production Dashboard cash 1 · Clara Vogel Copperhouse · Copperhouse · 3045.00
- Production Dashboard cash 2 · Soren Novak Copperhouse · Copperhouse · 3069.00
- Production Dashboard cash 3 · Petra Vogel Copperhouse · Copperhouse · 3093.00
- Production Dashboard cash 4 · Nolan Novak Copperhouse · Copperhouse · 3117.00

### Crew · Rome

Table `b0157_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Production Dashboard crew 1 · Elena Vogel Copperhouse · Copperhouse · 3056.00
- Production Dashboard crew 2 · Jonas Novak Copperhouse · Copperhouse · 3080.00
- Production Dashboard crew 3 · Ines Vogel Copperhouse · Copperhouse · 3104.00
- Production Dashboard crew 4 · Hugo Novak Copperhouse · Copperhouse · 3128.00

### Suppliers · Production Dashboard

Table `b0157_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Production Dashboard supply 1 · Greta Vogel Copperhouse · Copperhouse · 3067.00
- Production Dashboard supply 2 · Luca Novak Copperhouse · Copperhouse · 3091.00
- Production Dashboard supply 3 · Freya Vogel Copperhouse · Copperhouse · 3115.00
- Production Dashboard supply 4 · Mateo Novak Copperhouse · Copperhouse · 3139.00

### Diary · Copperhouse

Table `b0157_diary`.

- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Production Dashboard diary 1 · Clara Vogel Copperhouse · Copperhouse · 3078.00
- Production Dashboard diary 2 · Soren Novak Copperhouse · Copperhouse · 3102.00
- Production Dashboard diary 3 · Petra Vogel Copperhouse · Copperhouse · 3126.00
- Production Dashboard diary 4 · Nolan Novak Copperhouse · Copperhouse · 3150.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Copperhouse Owner | admin@example.com | password | Every book, settings, and users |
| Elena Vogel Copperhouse | manager@production-dashboard.test | password | Money, crew, and suppliers |
| Jonas Novak Copperhouse | staff@production-dashboard.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Production Dashboard**. The first sample already there is “Production Dashboard record 1 · Elena Vogel Copperhouse · Copperhouse”.
3. The lead checks **Money · Copperhouse** and marks what was paid.
4. Crew changes go on **Crew · Rome**. Supplier changes go on **Suppliers · Production Dashboard**.
5. The day closes with a line on **Diary · Copperhouse**.
6. Settings is where the owner changes the logo, the Italy tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Copperhouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Copperhouse uses it for the desk assistant: draft a reply, summarize **Diary · Copperhouse**, or turn a manufacturing note into a customer message in the language of Italy.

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

Copperhouse uses it when a EUR document has to print in the script Rome actually uses. An invoice prefix `COPP-0157`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Production Dashboard stay readable in the local script. A post, a knowledge article, or a record title from **Production Dashboard** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Copperhouse in Rome
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Italy and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

