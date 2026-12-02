# Shopcrm

Shopcrm is a neighborhood account book: the shop, the owner, and the usual order.

![List of CRM for Small Business records in Shopcrm](docs/screenshots/list.svg)

![New Shop CRM form in Shopcrm](docs/screenshots/form.svg)

![Pocket view of Shopcrm](docs/screenshots/pocket.svg)

Shopcrm is the CRM for Small Business for a person in Helsinki. The only working list in the admin is **Shop CRM**. Records live in `shop_accounts`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Shopcrm when they need shop written down before the day moves on. Shopcrm is a neighborhood account book: the shop, the owner, and the usual order. The city on the home page is Helsinki because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Shop CRM, and add a row. Each row is one crm for small business entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Shopcrm screens, not a shared mock. The list shows saved rows. The form shows a new shop crm entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Shop, Owner, Usual order, Last order.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Shop | `shop` | string | free value |
| Owner | `owner` | string | free value |
| Usual order | `usual_order` | string | free value |
| Last order | `last_on` | date | free value |

- **Shop** (`shop`) is the string a person fills when they are working in Shopcrm. On the Shop CRM screen it is not optional decoration. Example: Shop 1.
- **Owner** (`owner`) is the string a person fills when they are working in Shopcrm. On the Shop CRM screen it is not optional decoration. Example: Owner 1.
- **Usual order** (`usual_order`) is the string a person fills when they are working in Shopcrm. On the Shop CRM screen it is not optional decoration. Example: Usual order 1.
- **Last order** (`last_on`) is the date a person fills when they are working in Shopcrm. On the Shop CRM screen it is not optional decoration. Example: 2026-12-02.

## A worked week

| Shop | Owner | Usual order | Last order |
| --- | --- | --- | --- |
| Shop 1 | Owner 1 | Usual order 1 | 2026-12-02 |
| Shop 2 | Owner 2 | Usual order 2 | 2026-12-03 |
| Shop 3 | Owner 3 | Usual order 3 | 2026-12-04 |

Read the first row as a real entry a person in Helsinki would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many shop crm rows exist.
3. Open **Shop CRM**.
4. Create a row. Start with **Shop**.
5. Fill Owner, Usual order, Last order.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Shopcrm does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on crm for small business.

## Road ahead

- Export the `shop_accounts` table when a person asks for their own copy.
- Remind Helsinki users the day before a dated **Owner** falls due.
- Let two people share one Shopcrm login without overwriting each other's last edit.
- Add a quiet weekly email that lists open shop crm rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

