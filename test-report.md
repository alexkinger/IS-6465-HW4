# HW4 Test Report: AirAsia Secure Access and Rewards Redemption

HW3 Gift Card CRUD tests T01–T08 remain applicable after login. This report keeps those results and adds HW4 authentication, authorization, and redemption tests.

## T01 — Validation test harness

**Test steps and input**
1. Open `tests/validation-tests.php`.
2. Confirm the page runs the five required validation cases.

**Expected result**
All five tests display PASS.

**Actual result**
All five tests displayed PASS. Summary showed 5 / 5 tests passed.

**Status:** Pass

---

## T02 — View Gift Card List

**Test steps and input**
1. Log in as Admin or Customer.
2. Open `card-list.php`.

**Expected result**
The page lists gift cards from SQLite with image, Card Name, and Points Required. Card Name and image link to details.

**Actual result**
Seeded gift cards displayed as expected after login.

**Status:** Pass

---

## T03 — View Gift Card Details

**Test steps and input**
1. From the list, open `card-details.php?card_id=1`.

**Expected result**
Read-only details show Card Name, Card Type, Card Value, and Points Required.

**Actual result**
Details page showed the selected card attributes.

**Status:** Pass

---

## T04 — Add Gift Card

**Test steps and input**
1. Log in as Admin.
2. Open `card-add.php` and submit valid values.

**Expected result**
Valid submit inserts a row and redirects to `card-list.php`.

**Actual result**
Admin could add a gift card. Customer received Access Denied for the same URL.

**Status:** Pass

---

## T05 — Update Gift Card

**Test steps and input**
1. Log in as Admin.
2. Update an existing card through `card-update.php`.

**Expected result**
Successful update saves with a prepared statement and shows new values on details.

**Actual result**
Update succeeded for Admin. Customer cannot open the update page.

**Status:** Pass

---

## T06 — Delete Gift Card

**Test steps and input**
1. Log in as Admin.
2. Confirm delete with POST on `card-delete.php`.

**Expected result**
Deletion occurs only after POST confirmation.

**Actual result**
Confirmed deletion removed the card. GET alone did not delete.

**Status:** Pass

---

## T07 — Invalid or altered input handling

**Test steps and input**
1. On add/update forms, submit invalid Card Type, zero Card Value, and decimal Points Required.

**Expected result**
Server-side validation rejects each case. No database write occurs for invalid data.

**Actual result**
Field errors returned from `validate_gift_card()` and the database was unchanged.

**Status:** Pass

---

## T08 — Invalid Gift Card identifier handling

**Test steps and input**
1. Open details/update/delete pages with invalid or nonexistent card ids.

**Expected result**
Invalid identifiers are handled safely with a clear message.

**Actual result**
Pages showed warning messages and a return link.

**Status:** Pass

---

## T09 — Admin login

**Test steps and input**
1. Open `login.php`.
2. Submit username `bsmith` and password `mysecret`.

**Expected result**
Admin can log in and is redirected to `card-list.php`. Session stores user id, username, and role.

**Actual result**
Login succeeded. Admin nav showed Add Gift Card and Add Customer links.

**Status:** Pass

---

## T10 — Customer login

**Test steps and input**
1. Open `login.php`.
2. Submit username `pjones` and password `acrobat`.

**Expected result**
Customer can log in and is redirected to `card-list.php`.

**Actual result**
Login succeeded. Customer nav showed My Profile and Redeem, not Admin links.

**Status:** Pass

---

## T11 — Invalid login

**Test steps and input**
1. Submit an incorrect password for `pjones`.
2. Submit an unknown username.

**Expected result**
Login fails safely with a general invalid username or password message. No hint reveals which field was wrong.

**Actual result**
Both cases redirected to `login.php?error=1` and showed `Invalid username or password.`

**Status:** Pass

---

## T12 — Unauthenticated page access

**Test steps and input**
1. With no session cookie, open `card-list.php`, `card-add.php`, `customer-profile.php`, and `redeem.php`.

**Expected result**
Each protected page redirects to `login.php`.

**Actual result**
Unauthenticated requests received HTTP 302 to `login.php`.

**Status:** Pass

---

## T13 — Customer attempts Admin page access

**Test steps and input**
1. Log in as `pjones`.
2. Manually open `card-add.php`, `card-update.php?card_id=1`, `card-delete.php?card_id=1`, and `cust-add.php`.

**Expected result**
Customer is denied access to Admin-only pages on the server.

**Actual result**
Each Admin-only page returned HTTP 403 Access Denied. Hiding links alone was not relied on.

**Status:** Pass

---

## T14 — Add Customer

**Test steps and input**
1. Log in as Admin `bsmith`.
2. Open `cust-add.php`.
3. Create username `tuser` with password `secret12`, first name Test, last name User.

**Expected result**
New USER and ACCOUNT rows are created. Stored password is a hash, not plain text. Confirmation does not redisplay the password.

**Actual result**
Customer created successfully. Database password began with `$2y$` and was 60 characters. Confirmation listed username and name only.

**Status:** Pass

---

## T15 — Successful redemption

**Test steps and input**
1. Rebuild the database so Customer `pjones` starts with 8500 points.
2. Log in as `pjones`.
3. Redeem Starbucks $15 Gift Card (`card_id=3`, 3000 points) through `redeem.php` and `process-redemption.php`.

**Expected result**
A REDEMPTION record is created and the Customer’s points decrease by 3000 to 5500.

**Actual result**
Confirmation page showed Points Redeemed 3,000 and Updated Point Balance 5,500. Database contained one REDEMPTION row for card 3 and ACCOUNT points = 5500.

**Status:** Pass

---

## T16 — Insufficient point redemption

**Test steps and input**
1. While still logged in as `pjones` with 5500 points, attempt to redeem Target $100 Gift Card (`card_id=8`, 18000 points).

**Expected result**
No REDEMPTION record is created and the Customer’s points do not change.

**Actual result**
Application redirected to `redeem.php?card_id=8&error=points` with a helpful message. ACCOUNT points remained 5500. REDEMPTION count remained 1.

**Status:** Pass

---

## Defects found and fixed

| Problem | Fix | Retest |
|---------|-----|--------|
| Local HW3 working copy had broken include paths (`../includes`). | Started HW4 from the submitted GitHub HW3 tree instead of the broken local edits. | CRUD pages load after login. |
| None remaining after final verification | N/A | T01–T16 passed |
