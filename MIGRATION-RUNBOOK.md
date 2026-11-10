# Migration Runbook — pending 2026 migrations

Nothing in this document has been executed. Both migrations are still pending on the
real database; run them only after approval and after completing the backup/verify steps.

Pending migrations:

1. `2026_11_10_000001_fix_comments_morph_and_add_indexes`
2. `2026_11_10_000002_add_sent_at_to_public_notifications`

Read-only checks already performed (2026-11-10):

| Table | Rows |
| --- | --- |
| `comments` | 0 |
| `products` | 36 |
| `banners` | 0 |
| `orders` | 0 |
| `public_sms` | 0 |
| `public_mail` | 0 |

Current schema facts:

- `comments.commentable_type` is `bigint(20) unsigned NOT NULL`.
- None of the four indexes from migration 1 exist.
- `public_sms.sent_at` and `public_mail.sent_at` do not exist.
- `app/Console/Kernel.php` schedules `auto:sendEmail` and `auto:sendSms` every minute;
  both query `whereNull('sent_at')`, so they currently fail on the real database.

---

## 1. Fix comments morph and add indexes

**What it changes**

- MySQL only: `ALTER TABLE comments MODIFY commentable_type VARCHAR(255) NOT NULL`.
- Adds `comments_commentable_index` on `(commentable_type, commentable_id)`.
- Adds `products_status_published_index` on `(status, published_at)`.
- Adds `banners_position_status_index` on `(position, status)`.
- Adds `orders_order_status_index` on `order_status`.

**Why**

`Comment` uses `morphTo()`, which stores a class name (string) in `commentable_type`.
A `bigint` column cannot store it in MySQL strict mode, so comments cannot be created.

**Data impact**

- `comments` is empty, so the column conversion touches no rows.
- The other three tables only get indexes; no column or row changes.
- `ALTER TABLE ... MODIFY` rebuilds the `comments` table. With 0 rows this is instant.

**Data-loss risk**

Low today because `comments` is empty. If rows are added before the migration, MySQL has
to convert any numeric `commentable_type` values to strings; that keeps the digits but the
morph would still not resolve. Inspect first with:

```sql
SELECT commentable_type, COUNT(*) FROM comments GROUP BY commentable_type;
```

**Reversibility**

- `down()` drops the four indexes, so that part is reversible.
- `down()` deliberately does **not** convert `commentable_type` back to `bigint`, because
  existing morph values would no longer fit. Treat the column-type change as forward-only.

**Order**

Run first, before migration 2 (they are independent, but timestamp order is the intended order).

---

## 2. Add `sent_at` to public notifications

**What it changes**

- Adds nullable `sent_at` timestamp after `published_at` on `public_sms` and `public_mail`.

**Why**

`AutoEmail` / `AutoSMS` commands and the `SMS`/`Email` models already use `sent_at`.

**Data impact**

- Adds a nullable column; existing rows get `NULL`.
- Both tables are empty today; no data is rewritten.

**Data-loss risk**

None on `up()`. On `down()` the column is dropped, which would delete stored send times.

**Reversibility**

`down()` drops the column. Reversible structurally, but any values written to `sent_at`
after the migration are lost on rollback.

**Order**

Run after migration 1 (or independently; no dependency between the two).

---

## Backup procedure

Run from the project root **before** any migration. Do not paste real passwords into shell
history; use `-p` and enter it interactively, or a protected option file.

```bash
mkdir -p storage/backups
STAMP=$(date +%Y%m%d_%H%M%S)
mysqldump --single-transaction --quick --routines --triggers \
  --default-character-set=utf8mb4 \
  -u "$DB_USER" -p "$DB_NAME" \
  > "storage/backups/dokan360_${STAMP}.sql"
sha256sum "storage/backups/dokan360_${STAMP}.sql" \
  | tee "storage/backups/dokan360_${STAMP}.sql.sha256"
```

`--single-transaction` gives a consistent InnoDB snapshot without locking writes.

## Verify the backup on a scratch database

Never test a restore over the live database.

```bash
mysql -u "$DB_USER" -p -e \
  "CREATE DATABASE dokan360_verify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u "$DB_USER" -p dokan360_verify < "storage/backups/dokan360_${STAMP}.sql"
mysql -u "$DB_USER" -p -e \
  "SELECT COUNT(*) FROM dokan360_verify.comments; SELECT COUNT(*) FROM dokan360_verify.products;"
```

The counts must match the table above.

## Dry-run and apply on the scratch database first

Point the app at the scratch database through an environment override (do not edit `.env`):

```bash
DB_DATABASE=dokan360_verify php artisan migrate --pretend
DB_DATABASE=dokan360_verify php artisan migrate
DB_DATABASE=dokan360_verify php artisan migrate:status
```

Then verify the scratch schema:

```sql
SHOW CREATE TABLE dokan360_verify.comments;
SHOW CREATE TABLE dokan360_verify.products;
SHOW CREATE TABLE dokan360_verify.public_sms;
SHOW CREATE TABLE dokan360_verify.public_mail;
```

Expected:

- `comments.commentable_type` is `varchar(255) NOT NULL`.
- The four indexes exist.
- `sent_at` exists on both notification tables.

## Apply to the real database

After the scratch run is clean and the backup checksum is recorded:

```bash
php artisan down --retry=60
php artisan migrate --force
php artisan migrate:status
php artisan up
```

If anything fails, keep the site down, restore the backup, and investigate before retrying.

## Post-migration verification

```sql
SHOW CREATE TABLE comments;
SHOW CREATE TABLE products;
SHOW CREATE TABLE banners;
SHOW CREATE TABLE orders;
SHOW CREATE TABLE public_sms;
SHOW CREATE TABLE public_mail;
```

- Confirm row counts are unchanged.
- Run `php artisan schedule:run` once and confirm `auto:sendEmail` / `auto:sendSms`
  no longer raise an "unknown column sent_at" error.
- Load a product page and submit one test comment as a logged-in customer.

## Rollback

```bash
php artisan migrate:rollback --step=1 --force   # removes sent_at columns
php artisan migrate:rollback --step=1 --force   # removes the four indexes
```

After the second rollback, `comments.commentable_type` stays `varchar(255)` by design.
Do not convert it back to `bigint` while morph values exist.
