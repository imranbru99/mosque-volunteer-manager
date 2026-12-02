# Khidmahrota

Khidmahrota assigns a volunteer to iftar, cleaning, or security, with the shift and the masjid that needs them.

![List in Khidmahrota](docs/screenshots/list.svg)

![Form in Khidmahrota](docs/screenshots/form.svg)

![Pocket view of Khidmahrota](docs/screenshots/pocket.svg)

Khidmahrota is a Islam desk for **Mosque Volunteer Manager**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Khidmah** and **Households**.

## The practice

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Khidmahrota, that week is not a banner. You open **Khidmah** and write **Volunteer** while the date is still true. Khidmahrota assigns a volunteer to iftar, cleaning, or security, with the shift and the masjid that needs them.

## Visuals

The three pictures are this product. The list shows saved khidmah rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Volunteer | `volunteer` | string | written by the steward |
| Shift | `shift_on` | date | written by the steward |
| Duty | `duty` | select | iftar, cleaning, security, teaching, parking |
| Masjid | `masjid_name` | string | written by the steward |
| Confirmed | `confirmed` | bool | written by the steward |
| Hours | `hours` | int | written by the steward |
| Note | `note` | text | written by the steward |

**Volunteer.** On the Khidmah form this is the string a steward fills for Khidmahrota. A saved example from the seeder looks like: Volunteer 1.

**Shift.** On the Khidmah form this is the date a steward fills for Khidmahrota. A saved example from the seeder looks like: 2026-12-02.

**Duty.** On the Khidmah form this is the select a steward fills for Khidmahrota. A saved example from the seeder looks like: iftar.

**Masjid.** On the Khidmah form this is the string a steward fills for Khidmahrota. A saved example from the seeder looks like: Masjid 1.

**Confirmed.** On the Khidmah form this is the bool a steward fills for Khidmahrota. A saved example from the seeder looks like: yes.

**Hours.** On the Khidmah form this is the int a steward fills for Khidmahrota. A saved example from the seeder looks like: 3.

**Note.** On the Khidmah form this is the text a steward fills for Khidmahrota. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Volunteer | Shift | Duty | Masjid | Confirmed | Hours | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Volunteer 1 | 2026-12-02 | iftar | Masjid 1 | yes | 3 | Notes for note on record 1. |
| Volunteer 2 | 2026-12-03 | cleaning | Masjid 2 | no | 7 | Notes for note on record 2. |
| Volunteer 3 | 2026-12-04 | security | Masjid 3 | yes | 11 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Khidmah can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts khidmah rows and households.
3. Open **Khidmah**. Edit a seeded row or create one.
4. Fill Volunteer, Shift, Duty, Masjid, Confirmed, Hours, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Khidmahrota does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `khidmah_shifts` when a household asks for its own copy.
- Remind stewards the day before a dated **Shift** falls due.
- Let two people edit the same Khidmahrota row without overwriting each other’s last note.
- Keep a weekly digest that lists open khidmah rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

