# Crownwest

Crownwest keeps Business Secure on one screen so a local business team in London can see jobs, stock, and cash together.

![Dashboard of Crownwest](docs/screenshots/dashboard.svg)

Business Secure is the local business desk Crownwest runs in London, United Kingdom. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GBP. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Crownwest
- Admin at `/admin` with a dashboard that counts every book in GBP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CROW-0979`
- Three roles: owner, lead, and floor
- Sample rows that name Crownwest and are not the rows of another app
- Chat on the public site
- United Kingdom profile: GBP, VAT 20%, timezone Europe/London, locale en_GB, address 1079 High Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Crownwest uses Business Secure to keep the day's work in London: the main record, the people who pay, the money in GBP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CROW-0979`

This copy is seeded for United Kingdom (GBP, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Crownwest only.

## Books

### Business Secure

Table `b0979_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Opened** (`opened_on`, date)
- **Channel** (`channel_name`, string)
- **Location** (`location_name`, string)

Sample rows already loaded:

- Business Secure record 1 · Elena Costa Crownwest · Crownwest · 4241.00
- Business Secure record 2 · Jonas Moreau Crownwest · Crownwest · 4265.00
- Business Secure record 3 · Ines Costa Crownwest · Crownwest · 4289.00
- Business Secure record 4 · Hugo Moreau Crownwest · Crownwest · 4313.00

### Accounts · Business Secure

Table `b0979_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Amount** (`money_amount`, decimal)
- **Handler** (`handler_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Business Secure party 1 · Greta Costa Crownwest · Crownwest · 4252.00
- Business Secure party 2 · Luca Moreau Crownwest · Crownwest · 4276.00
- Business Secure party 3 · Freya Costa Crownwest · Crownwest · 4300.00
- Business Secure party 4 · Mateo Moreau Crownwest · Crownwest · 4324.00

### Money · Crownwest

Table `b0979_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Business Secure cash 1 · Clara Costa Crownwest · Crownwest · 4263.00
- Business Secure cash 2 · Soren Moreau Crownwest · Crownwest · 4287.00
- Business Secure cash 3 · Petra Costa Crownwest · Crownwest · 4311.00
- Business Secure cash 4 · Nolan Moreau Crownwest · Crownwest · 4335.00

### Crew · London

Table `b0979_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)

Sample rows already loaded:

- Business Secure crew 1 · Elena Costa Crownwest · Crownwest · 4274.00
- Business Secure crew 2 · Jonas Moreau Crownwest · Crownwest · 4298.00
- Business Secure crew 3 · Ines Costa Crownwest · Crownwest · 4322.00
- Business Secure crew 4 · Hugo Moreau Crownwest · Crownwest · 4346.00

### Suppliers · Business Secure

Table `b0979_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Business Secure supply 1 · Greta Costa Crownwest · Crownwest · 4285.00
- Business Secure supply 2 · Luca Moreau Crownwest · Crownwest · 4309.00
- Business Secure supply 3 · Freya Costa Crownwest · Crownwest · 4333.00
- Business Secure supply 4 · Mateo Moreau Crownwest · Crownwest · 4357.00

### Diary · Crownwest

Table `b0979_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Business Secure diary 1 · Clara Costa Crownwest · Crownwest · 4296.00
- Business Secure diary 2 · Soren Moreau Crownwest · Crownwest · 4320.00
- Business Secure diary 3 · Petra Costa Crownwest · Crownwest · 4344.00
- Business Secure diary 4 · Nolan Moreau Crownwest · Crownwest · 4368.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Crownwest Owner | admin@example.com | password | Every book, settings, and users |
| Elena Costa Crownwest | manager@business-secure.test | password | Money, crew, and suppliers |
| Jonas Moreau Crownwest | staff@business-secure.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Secure**. The first sample already there is “Business Secure record 1 · Elena Costa Crownwest · Crownwest”.
3. The lead checks **Money · Crownwest** and marks what was paid.
4. Crew changes go on **Crew · London**. Supplier changes go on **Suppliers · Business Secure**.
5. The day closes with a line on **Diary · Crownwest**.
6. Settings is where the owner changes the logo, the United Kingdom tax, or the GBP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Crownwest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Crownwest uses it for the desk assistant: draft a reply, summarize **Diary · Crownwest**, or turn a local business note into a customer message in the language of United Kingdom.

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

Crownwest uses it when a GBP document has to print in the script London actually uses. An invoice prefix `CROW-0979`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Secure stay readable in the local script. A post, a knowledge article, or a record title from **Business Secure** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Crownwest in London
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in GBP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United Kingdom and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

