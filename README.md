# IS-6465-HW4: AirAsia Secure Access and Rewards Redemption

PHP + SQLite application for AirAsia Rewards gift cards with secure login, role-based access, customer creation, customer profile, and gift card redemption. Built for IS 6465 HW4 on top of HW3.

## Setup (GitHub Codespaces)

1. Open the repository in Codespaces.
2. From the project root, start the PHP built-in server:

```bash
php -S 0.0.0.0:8000
```

3. Open the forwarded port and go to `login.php`.

### Grading / test accounts

| Role | Username | Password |
|------|----------|----------|
| Admin | bsmith | mysecret |
| Customer | pjones | acrobat |

Passwords are stored only as `password_hash()` hashes in the database.

## Rebuild the database (optional)

```bash
rm -f database/rewards.db
sqlite3 database/rewards.db < database/schema.sql
sqlite3 database/rewards.db < database/seed.sql
```

## Project structure

```
IS-6465-HW4/
├── login.php
├── authenticate.php
├── logout.php
├── card-list.php
├── card-details.php
├── card-add.php
├── card-update.php
├── card-delete.php
├── cust-add.php
├── customer-profile.php
├── redeem.php
├── process-redemption.php
├── includes/
│   ├── header.php
│   ├── nav.php
│   ├── footer.php
│   ├── db.php
│   ├── auth.php
│   ├── authorization.php
│   └── validation.php
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   └── rewards.db
├── tests/
│   └── validation-tests.php
├── css/
│   └── styles.css
├── images/
├── README.md
├── test-report.md
└── ai-use.txt
```

## Roles and permissions

Permissions follow the AirAsia Requirements Document. Redeem is available to Customer and Admin because the requirements document lists both roles for that use case.

| Function | Admin | Customer |
|----------|-------|----------|
| View Gift Card List and Details | Yes | Yes |
| Add / Update / Delete Gift Cards | Yes | No |
| Add Customers | Yes | No |
| View own profile and account points | No | Yes |
| Redeem Gift Cards | Yes | Yes |

## Authentication and redemption workflow

```
login.php → authenticate.php → card-list.php
logout.php → login.php

Admin:
  card-list / card-details / card-add / card-update / card-delete
  cust-add
  redeem / process-redemption

Customer:
  card-list / card-details
  customer-profile
  redeem / process-redemption
```

Successful redemption uses a PDO transaction to insert into `REDEMPTION` and deduct points from `ACCOUNT`. If either step fails, the transaction rolls back.

## Use Case Traceability

| Requirements document use case | PHP page or pages | Database table or tables | Test evidence |
|--------------------------------|-------------------|--------------------------|---------------|
| View a list of gift cards | card-list.php | GIFTCARD | Logged-in Admin and Customer can open the list and see seeded cards with image, name, and points. |
| View details of one gift card | card-details.php | GIFTCARD | Opened card-details.php?card_id=1 and confirmed Card Name, Type, Value, and Points. |
| Add data for a new gift card | card-add.php | GIFTCARD | Admin submitted valid Gift Card data and confirmed the new record on card-list.php. Customer is denied. |
| Update data for one gift card | card-update.php, card-details.php | GIFTCARD | Admin updated an existing card and confirmed values on card-details.php. |
| Delete a card | card-delete.php | GIFTCARD | Admin confirmed deletion with POST and verified the card no longer appears on card-list.php. |
| Login | login.php, authenticate.php | USER | Successful login with bsmith/mysecret and pjones/acrobat. Failed login shows a general error only. |
| Log out of the system | logout.php | Session only | User returns to Login and cannot reopen a protected page without signing in again. |
| Add a customer | cust-add.php | USER, ACCOUNT | Admin created a customer. Stored password is a hash. Linked Miles account is created. |
| View customer profile and points | customer-profile.php | USER, ACCOUNT | Customer sees only their own account information from the session user id. |
| Redeem gift cards | redeem.php, process-redemption.php | ACCOUNT, GIFTCARD, REDEMPTION | Successful redemption inserts a REDEMPTION row and reduces points. Insufficient points leaves the database unchanged. |

## Validation tests

Open `tests/validation-tests.php` in the browser after logging in is not required for that harness, or run:

```bash
php tests/validation-tests.php
```

## Notes

- Schema and column names follow the AirAsia Requirements Document (`USER`, `ACCOUNT`, `GIFTCARD`, `REDEMPTION`).
- Gift card images use the shared `images/gift-card.png` asset.
- Protected pages redirect unauthenticated users to `login.php`.
- Role checks are enforced on the server, not only by hiding navigation links.
