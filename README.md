# Vantage

Vantage is a PHP and MySQL dashboard for managing customers, loans, savings, transactions, and notifications.

## Local setup

1. Create a MySQL database named `vantage_ledger`.
2. Import `db.sql` to create the schema and seed the demo records.
3. Set these environment variables if you are not using the local defaults:
   - `DB_HOST`
   - `DB_PORT`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
   - `APP_ENV`
   - `SEED_DEMO_DATA`

## Render deployment

Render does not provide a managed MySQL database, so connect the app to an external MySQL instance and set the database environment variables in the Render service settings.

### Render steps

1. Create a new Web Service from this repository.
2. Let Render use `render.yaml` and the included `Dockerfile`.
3. Set `APP_ENV=production`.
4. Set `SEED_DEMO_DATA=0`.
5. Set `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS` for your MySQL instance.
6. Import `db.sql` into that MySQL database before the first deploy.

## Login

The demo admin account seeded by `db.sql` uses:

- Email: `random@gmail.com`
- Password: `123456789`