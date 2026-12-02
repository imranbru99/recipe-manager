# Recipebox

Recipebox stores a dish, the minutes, the servings, and the steps.

![List of Recipe Manager records in Recipebox](docs/screenshots/list.svg)

![New Recipes form in Recipebox](docs/screenshots/form.svg)

![Pocket view of Recipebox](docs/screenshots/pocket.svg)

Recipebox is the Recipe Manager for a person in Accra. The only working list in the admin is **Recipes**. Records live in `recipes`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Recipebox when they need dish written down before the day moves on. Recipebox stores a dish, the minutes, the servings, and the steps. The city on the home page is Accra because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Recipes, and add a row. Each row is one recipe manager entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Recipebox screens, not a shared mock. The list shows saved rows. The form shows a new recipes entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Dish, Minutes, Servings, Steps.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Dish | `dish` | string | free value |
| Minutes | `minutes` | int | free value |
| Servings | `servings` | int | free value |
| Steps | `steps` | text | free value |

- **Dish** (`dish`) is the string a person fills when they are working in Recipebox. On the Recipes screen it is not optional decoration. Example: Dish 1.
- **Minutes** (`minutes`) is the int a person fills when they are working in Recipebox. On the Recipes screen it is not optional decoration. Example: 3.
- **Servings** (`servings`) is the int a person fills when they are working in Recipebox. On the Recipes screen it is not optional decoration. Example: 3.
- **Steps** (`steps`) is the text a person fills when they are working in Recipebox. On the Recipes screen it is not optional decoration. Example: Notes for steps on record 1..

## A worked week

| Dish | Minutes | Servings | Steps |
| --- | --- | --- | --- |
| Dish 1 | 3 | 3 | Notes for steps on record 1. |
| Dish 2 | 7 | 7 | Notes for steps on record 2. |
| Dish 3 | 11 | 11 | Notes for steps on record 3. |

Read the first row as a real entry a person in Accra would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many recipes rows exist.
3. Open **Recipes**.
4. Create a row. Start with **Dish**.
5. Fill Minutes, Servings, Steps.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Recipebox does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on recipe manager.

## Road ahead

- Export the `recipes` table when a person asks for their own copy.
- Remind Accra users the day before a dated **Minutes** falls due.
- Let two people share one Recipebox login without overwriting each other's last edit.
- Add a quiet weekly email that lists open recipes rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

