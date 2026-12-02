# Pagepack

Pagepack logs a personal PDF job: merge, split, or compress, and the file it made.

![List of PDF Tools Personal records in Pagepack](docs/screenshots/list.svg)

![New PDFs form in Pagepack](docs/screenshots/form.svg)

![Pocket view of Pagepack](docs/screenshots/pocket.svg)

Pagepack is the PDF Tools Personal for a person in Nairobi. The only working list in the admin is **PDFs**. Records live in `pdf_jobs`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Pagepack when they need job written down before the day moves on. Pagepack logs a personal PDF job: merge, split, or compress, and the file it made. The city on the home page is Nairobi because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open PDFs, and add a row. Each row is one pdf tools personal entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Pagepack screens, not a shared mock. The list shows saved rows. The form shows a new pdfs entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Job, Source, Output, Pages.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Job | `job` | select | merge, split, compress |
| Source | `source` | string | free value |
| Output | `output` | string | free value |
| Pages | `pages` | int | free value |

- **Job** (`job`) is the select a person fills when they are working in Pagepack. On the PDFs screen it is not optional decoration. Example: merge.
- **Source** (`source`) is the string a person fills when they are working in Pagepack. On the PDFs screen it is not optional decoration. Example: Source 1.
- **Output** (`output`) is the string a person fills when they are working in Pagepack. On the PDFs screen it is not optional decoration. Example: Output 1.
- **Pages** (`pages`) is the int a person fills when they are working in Pagepack. On the PDFs screen it is not optional decoration. Example: 3.

## Three saved records

| Job | Source | Output | Pages |
| --- | --- | --- | --- |
| merge | Source 1 | Output 1 | 3 |
| split | Source 2 | Output 2 | 7 |
| compress | Source 3 | Output 3 | 11 |

Read the first row as a real entry a person in Nairobi would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many pdfs rows exist.
3. Open **PDFs**.
4. Create a row. Start with **Job**.
5. Fill Source, Output, Pages.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Pagepack does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on pdf tools personal.

## What ships next

- Export the `pdf_jobs` table when a person asks for their own copy.
- Remind Nairobi users the day before a dated **Source** falls due.
- Let two people share one Pagepack login without overwriting each other's last edit.
- Add a quiet weekly email that lists open pdfs rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

