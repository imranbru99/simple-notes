# Plainnote

Plainnote is a title and a body, saved without folders, tags, or sharing.

![List of Simple Notes records in Plainnote](docs/screenshots/list.svg)

![New Notes form in Plainnote](docs/screenshots/form.svg)

![Pocket view of Plainnote](docs/screenshots/pocket.svg)

Plainnote is the Simple Notes for a person in Busan. The only working list in the admin is **Notes**. Records live in `plain_notes`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Plainnote when they need title written down before the day moves on. Plainnote is a title and a body, saved without folders, tags, or sharing. The city on the home page is Busan because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Notes, and add a row. Each row is one simple notes entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Plainnote screens, not a shared mock. The list shows saved rows. The form shows a new notes entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Title, Body, Pinned, Written.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Title | `title` | string | free value |
| Body | `body` | text | free value |
| Pinned | `pinned` | bool | free value |
| Written | `written_on` | date | free value |

- **Title** (`title`) is the string a person fills when they are working in Plainnote. On the Notes screen it is not optional decoration. Example: Title 1.
- **Body** (`body`) is the text a person fills when they are working in Plainnote. On the Notes screen it is not optional decoration. Example: Notes for body on record 1..
- **Pinned** (`pinned`) is the bool a person fills when they are working in Plainnote. On the Notes screen it is not optional decoration. Example: yes.
- **Written** (`written_on`) is the date a person fills when they are working in Plainnote. On the Notes screen it is not optional decoration. Example: 2026-12-02.

## Three saved records

| Title | Body | Pinned | Written |
| --- | --- | --- | --- |
| Title 1 | Notes for body on record 1. | yes | 2026-12-02 |
| Title 2 | Notes for body on record 2. | no | 2026-12-03 |
| Title 3 | Notes for body on record 3. | yes | 2026-12-04 |

Read the first row as a real entry a person in Busan would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many notes rows exist.
3. Open **Notes**.
4. Create a row. Start with **Title**.
5. Fill Body, Pinned, Written.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Plainnote does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on simple notes.

## What ships next

- Export the `plain_notes` table when a person asks for their own copy.
- Remind Busan users the day before a dated **Body** falls due.
- Let two people share one Plainnote login without overwriting each other's last edit.
- Add a quiet weekly email that lists open notes rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

