# Backupdesk

Backupdesk logs a backup job, the target, the result, and the date.

![List of Backup Manager records in Backupdesk](docs/screenshots/list.svg)

![New Backups form in Backupdesk](docs/screenshots/form.svg)

![Pocket view of Backupdesk](docs/screenshots/pocket.svg)

Backupdesk is the Backup Manager for a person in Austin. The only working list in the admin is **Backups**. Records live in `backup_jobs`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Backupdesk when they need job written down before the day moves on. Backupdesk logs a backup job, the target, the result, and the date. The city on the home page is Austin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Backups, and add a row. Each row is one backup manager entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Backupdesk screens, not a shared mock. The list shows saved rows. The form shows a new backups entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Job, Target, Succeeded, Ran.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Job | `job` | string | free value |
| Target | `target` | string | free value |
| Succeeded | `ok` | bool | free value |
| Ran | `ran_on` | date | free value |

- **Job** (`job`) is the string a person fills when they are working in Backupdesk. On the Backups screen it is not optional decoration. Example: Job 1.
- **Target** (`target`) is the string a person fills when they are working in Backupdesk. On the Backups screen it is not optional decoration. Example: Target 1.
- **Succeeded** (`ok`) is the bool a person fills when they are working in Backupdesk. On the Backups screen it is not optional decoration. Example: yes.
- **Ran** (`ran_on`) is the date a person fills when they are working in Backupdesk. On the Backups screen it is not optional decoration. Example: 2026-12-02.

## Sample entries

| Job | Target | Succeeded | Ran |
| --- | --- | --- | --- |
| Job 1 | Target 1 | yes | 2026-12-02 |
| Job 2 | Target 2 | no | 2026-12-03 |
| Job 3 | Target 3 | yes | 2026-12-04 |

Read the first row as a real entry a person in Austin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many backups rows exist.
3. Open **Backups**.
4. Create a row. Start with **Job**.
5. Fill Target, Succeeded, Ran.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Backupdesk does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on backup manager.

## Later

- Export the `backup_jobs` table when a person asks for their own copy.
- Remind Austin users the day before a dated **Target** falls due.
- Let two people share one Backupdesk login without overwriting each other's last edit.
- Add a quiet weekly email that lists open backups rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

