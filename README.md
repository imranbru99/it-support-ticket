# Harborhall

IT Support Ticket at Harborhall is how a Istanbul desk opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Harborhall](docs/screenshots/dashboard.svg)

IT Support Ticket is the local business desk Harborhall runs in Istanbul, Turkey. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TRY. Tax is seeded as KDV at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Harborhall
- Admin at `/admin` with a dashboard that counts every book in TRY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HARB-0852`
- Three roles: owner, lead, and floor
- Sample rows that name Harborhall and are not the rows of another app
- Chat on the public site
- Turkey profile: TRY, KDV 20%, timezone Europe/Istanbul, locale tr_TR, address 952 Istiklal Caddesi
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Harborhall uses IT Support Ticket to keep the day's work in Istanbul: the main record, the people who pay, the money in TRY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, KDV, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HARB-0852`

This copy is seeded for Turkey (TRY, KDV 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Harborhall only.

## Books

### IT Support Ticket

Table `b0852_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Due** (`due_on`, date)
- **Reference** (`reference_code`, string)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- IT Support Ticket record 1 · Omar Farouk Harborhall · Harborhall · 1828.00
- IT Support Ticket record 2 · Layla Rahal Harborhall · Harborhall · 1852.00
- IT Support Ticket record 3 · Hassan Farouk Harborhall · Harborhall · 1876.00
- IT Support Ticket record 4 · Yara Rahal Harborhall · Harborhall · 1900.00

### Accounts · IT Support Ticket

Table `b0852_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Amount** (`money_amount`, decimal)
- **Balance** (`balance_due`, decimal)
- **Renewal** (`renewal_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- IT Support Ticket party 1 · Karim Farouk Harborhall · Harborhall · 1839.00
- IT Support Ticket party 2 · Hiba Rahal Harborhall · Harborhall · 1863.00
- IT Support Ticket party 3 · Samir Farouk Harborhall · Harborhall · 1887.00
- IT Support Ticket party 4 · Dina Rahal Harborhall · Harborhall · 1911.00

### Money · Harborhall

Table `b0852_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- IT Support Ticket cash 1 · Rashid Farouk Harborhall · Harborhall · 1850.00
- IT Support Ticket cash 2 · Salma Rahal Harborhall · Harborhall · 1874.00
- IT Support Ticket cash 3 · Farid Farouk Harborhall · Harborhall · 1898.00
- IT Support Ticket cash 4 · Amira Rahal Harborhall · Harborhall · 1922.00

### Crew · Istanbul

Table `b0852_crew`.

- **Station** (`station_name`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- IT Support Ticket crew 1 · Omar Farouk Harborhall · Harborhall · 1861.00
- IT Support Ticket crew 2 · Layla Rahal Harborhall · Harborhall · 1885.00
- IT Support Ticket crew 3 · Hassan Farouk Harborhall · Harborhall · 1909.00
- IT Support Ticket crew 4 · Yara Rahal Harborhall · Harborhall · 1933.00

### Suppliers · IT Support Ticket

Table `b0852_supply`.

- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Pack quantity** (`pack_qty`, int)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- IT Support Ticket supply 1 · Karim Farouk Harborhall · Harborhall · 1872.00
- IT Support Ticket supply 2 · Hiba Rahal Harborhall · Harborhall · 1896.00
- IT Support Ticket supply 3 · Samir Farouk Harborhall · Harborhall · 1920.00
- IT Support Ticket supply 4 · Dina Rahal Harborhall · Harborhall · 1944.00

### Diary · Harborhall

Table `b0852_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- IT Support Ticket diary 1 · Rashid Farouk Harborhall · Harborhall · 1883.00
- IT Support Ticket diary 2 · Salma Rahal Harborhall · Harborhall · 1907.00
- IT Support Ticket diary 3 · Farid Farouk Harborhall · Harborhall · 1931.00
- IT Support Ticket diary 4 · Amira Rahal Harborhall · Harborhall · 1955.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Harborhall Owner | admin@example.com | password | Every book, settings, and users |
| Omar Farouk Harborhall | manager@it-support-ticket.test | password | Money, crew, and suppliers |
| Layla Rahal Harborhall | staff@it-support-ticket.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **IT Support Ticket**. The first sample already there is “IT Support Ticket record 1 · Omar Farouk Harborhall · Harborhall”.
3. The lead checks **Money · Harborhall** and marks what was paid.
4. Crew changes go on **Crew · Istanbul**. Supplier changes go on **Suppliers · IT Support Ticket**.
5. The day closes with a line on **Diary · Harborhall**.
6. Settings is where the owner changes the logo, the Turkey tax, or the TRY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Harborhall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Harborhall uses it for the desk assistant: draft a reply, summarize **Diary · Harborhall**, or turn a local business note into a customer message in the language of Turkey.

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

Harborhall uses it when a TRY document has to print in the script Istanbul actually uses. An invoice prefix `HARB-0852`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for IT Support Ticket stay readable in the local script. A post, a knowledge article, or a record title from **IT Support Ticket** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Harborhall in Istanbul
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in TRY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Turkey and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

