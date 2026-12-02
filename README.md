# Sableworks

Sableworks's Restaurant Accounting is the restaurant record: a customer, a job, a price, and the person who did the work.

![Dashboard of Sableworks](docs/screenshots/dashboard.svg)

Restaurant Accounting is the restaurant desk Sableworks runs in Karachi, Pakistan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PKR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Sableworks
- Admin at `/admin` with a dashboard that counts every book in PKR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SABL-0095`
- Three roles: owner, lead, and floor
- Sample rows that name Sableworks and are not the rows of another app
- Chat on the public site
- Pakistan profile: PKR, GST 18%, timezone Asia/Karachi, locale en_PK, address 195 Shahrah-e-Faisal
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Sableworks uses Restaurant Accounting to keep the day's work in Karachi: the main record, the people who pay, the money in PKR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SABL-0095`

This copy is seeded for Pakistan (PKR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Sableworks only.

## Books

### Restaurant Accounting

Table `b0095_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Opened** (`opened_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Restaurant Accounting record 1 · Amina Akter Sableworks · Sableworks · 1845.00
- Restaurant Accounting record 2 · Yusuf Ali Sableworks · Sableworks · 1869.00
- Restaurant Accounting record 3 · Noor Akter Sableworks · Sableworks · 1893.00
- Restaurant Accounting record 4 · Farid Ali Sableworks · Sableworks · 1917.00

### Accounts · Restaurant Accounting

Table `b0095_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **House account** (`house_account`, bool)
- **Quantity** (`quantity_count`, int)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Restaurant Accounting party 1 · Hana Akter Sableworks · Sableworks · 1856.00
- Restaurant Accounting party 2 · Imran Ali Sableworks · Sableworks · 1880.00
- Restaurant Accounting party 3 · Sadia Akter Sableworks · Sableworks · 1904.00
- Restaurant Accounting party 4 · Rahim Ali Sableworks · Sableworks · 1928.00

### Money · Sableworks

Table `b0095_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Restaurant Accounting cash 1 · Lamia Akter Sableworks · Sableworks · 1867.00
- Restaurant Accounting cash 2 · Kabir Ali Sableworks · Sableworks · 1891.00
- Restaurant Accounting cash 3 · Nusrat Akter Sableworks · Sableworks · 1915.00
- Restaurant Accounting cash 4 · Tariq Ali Sableworks · Sableworks · 1939.00

### Crew · Karachi

Table `b0095_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Restaurant Accounting crew 1 · Amina Akter Sableworks · Sableworks · 1878.00
- Restaurant Accounting crew 2 · Yusuf Ali Sableworks · Sableworks · 1902.00
- Restaurant Accounting crew 3 · Noor Akter Sableworks · Sableworks · 1926.00
- Restaurant Accounting crew 4 · Farid Ali Sableworks · Sableworks · 1950.00

### Suppliers · Restaurant Accounting

Table `b0095_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Restaurant Accounting supply 1 · Hana Akter Sableworks · Sableworks · 1889.00
- Restaurant Accounting supply 2 · Imran Ali Sableworks · Sableworks · 1913.00
- Restaurant Accounting supply 3 · Sadia Akter Sableworks · Sableworks · 1937.00
- Restaurant Accounting supply 4 · Rahim Ali Sableworks · Sableworks · 1961.00

### Diary · Sableworks

Table `b0095_diary`.

- **Entry** (`entry_title`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Restaurant Accounting diary 1 · Lamia Akter Sableworks · Sableworks · 1900.00
- Restaurant Accounting diary 2 · Kabir Ali Sableworks · Sableworks · 1924.00
- Restaurant Accounting diary 3 · Nusrat Akter Sableworks · Sableworks · 1948.00
- Restaurant Accounting diary 4 · Tariq Ali Sableworks · Sableworks · 1972.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Sableworks Owner | admin@example.com | password | Every book, settings, and users |
| Amina Akter Sableworks | manager@restaurant-accounting.test | password | Money, crew, and suppliers |
| Yusuf Ali Sableworks | staff@restaurant-accounting.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Restaurant Accounting**. The first sample already there is “Restaurant Accounting record 1 · Amina Akter Sableworks · Sableworks”.
3. The lead checks **Money · Sableworks** and marks what was paid.
4. Crew changes go on **Crew · Karachi**. Supplier changes go on **Suppliers · Restaurant Accounting**.
5. The day closes with a line on **Diary · Sableworks**.
6. Settings is where the owner changes the logo, the Pakistan tax, or the PKR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Sableworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Sableworks uses it for the desk assistant: draft a reply, summarize **Diary · Sableworks**, or turn a restaurant note into a customer message in the language of Pakistan.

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

Sableworks uses it when a PKR document has to print in the script Karachi actually uses. An invoice prefix `SABL-0095`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Restaurant Accounting stay readable in the local script. A post, a knowledge article, or a record title from **Restaurant Accounting** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Sableworks in Karachi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in PKR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Pakistan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

