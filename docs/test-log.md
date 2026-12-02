# Test log

| ID | Section | Case | Expected | Result | Date |
|----|---------|------|----------|--------|------|
| DB-01 | 0 Database | Insert a transaction_type with a non-existent category_id (25) | Rejected by foreign key (#1452) | PASS | 2026-11-05 |
| DB-02 | 0 Database | Delete an account whose line is used | Blocked by foreign key (#1451) | PASS | 2026-11-05 |
| DB-03 | 0 Database | Delete a transaction_type, and then check its lines | Line is removed by ON DELETE CASCADE | PASS | 2026-11-05 |
| DB-04 | 0 Database | Insert a line with side = 'sideways' | Rejected (#1265 Data truncated) | PASS | 2026-11-05 |
| DB-05 | 0 Database | Insert an account with a name that already exists | Rejected by UNIQUE key (#1062) | PASS | 2026-11-05 |
| DB-06 | 1 Database access | db_connect() called twice returns the same connection | Same object reused (=== true), connects to localhost | PASS | 2026-11-07 |
| DB-07 | 1 Database access | Wrong password in config.php | Short message, HTTP 500, no host, user or password on screen, error message in the log. Checked in browser and in php_error.log | PASS | 2026-11-07 |
| DB-08 | 1 Database access | db_all("SELECT * FROM account_type") | Returns 5 rows | PASS | 2026-11-07 |
| DB-09 | 1 Database access | db_all with ? placeholder and value 'Revenue' | Returns exactly 1 row | PASS | 2026-11-07 |
| DB-10 | 1 Database access | db_all with a name that does not exist | Returns an empty list. No error | PASS | 2026-11-07 |
| DB-11 | 1 Database access | db_one("SELECT COUNT(*) AS n FROM account_type") | Column n equals 5 | PASS | 2026-11-07 |
| DB-12 | 1 Database access | db_one with ? placeholder and value 'Revenue' | Returns one row whose name is Revenue | PASS | 2026-11-07 |
| DB-13 | 1 Database access | db_one with a name that does not exist | Returns null for no match | PASS | 2026-11-07 |
| DB-14 | 1 Database access | db_one with the injection string `' OR '1'='1` as the name parameter | Returns null (the string is treated as plain text, not as SQL) | PASS | 2026-11-07 |
| DB-15 | 1 Database access | db_run("DELETE FROM account WHERE name = ?", ['ZZ Test Account']) | 0 affected rows for no match | PASS | 2026-11-07 |
| DB-16 | 1 Database access | db_run("INSERT INTO account (name, account_type_id, normal_balance, description) VALUES (?, ?, ?, ?)", ['ZZ Test Account', 1, 'debit', 'temporary test']) | 1 affected row for insert | PASS | 2026-11-07 |
| DB-17 | 1 Database access | db_run("UPDATE account SET description = ? WHERE name = ?", ['changed', 'ZZ Test Account']) | 1 affected row for update | PASS | 2026-11-07 |
| DB-18 | 1 Database access | db_run("UPDATE account SET description = ? WHERE name = ?", ['changed', 'No such account']) | 0 affected rows for no match | PASS | 2026-11-07 |
| DB-19 | 1 Database access | db_run("DELETE FROM account WHERE name = ?", ['ZZ Test Account']) | 1 affected row for delete | PASS | 2026-11-07 |
| DB-20 | 1 Database access | db_all("SELECT * FROM account") | Returns 24 rows | PASS | 2026-11-07 |
| TW-01 | 2 Twig | Open http://localhost/ | Page shows the base layout and the home message | PASS | 2026-11-08 |
| TW-02 | 2 Twig | Pass `<script>alert(1)</script>` as the message variable | Shown as visible text. No alert box (output is escaped) | PASS | 2026-11-08 |
| TW-03 | 2 Twig | Use an unknown variable `{{ mesage }}` in a template | Error is raised. strict_variables is on | PASS | 2026-11-08 |
| TW-04 | 2 Twig | Reload with the network switched off | Page looks the same. No CDN files | PASS | 2026-11-08 |
| TW-05 | 2 Twig | Throw an exception on purpose in index.php | Generic error page, status 500, and message are not shown. Error message was found in php_error.log | PASS | 2026-11-09 |
| TW-06 | 2 Twig | Open the home page and click the nav links | Four links are shown. Only home works. Other pages are not built yet | PASS | 2026-11-09 |
| TW-07 | 2 Twig | Load bootstrap.min.css and style.css, and then reload offline | Both return 200. Page looks the same offline | PASS | 2026-11-09 |
| RP-01 | 3 Read pages | Sample data: one reviewed entry with 3 lines and one draft entry | SELECT with joins shows 3 lines for the reviewed entry and 1 row for the draft | PASS | 2026-11-10 |
| RP-02 | 3 Read pages | get_reviewed_types(): count the rows | Exactly 6 rows (the draft entries are excluded) | PASS | 2026-11-29 |
| RP-03 | 3 Read pages | get_reviewed_types(): title of the first row | `Credit purchase with VAT (GST)` | PASS | 2026-11-29 |
| RP-04 | 3 Read pages | get_reviewed_types():  category name of the first row | `Purchases and payables` (from the joined category table) | PASS | 2026-11-29 |
| RP-05 | 3 Read pages | get_reviewed_types(): slug of the first row | `credit-purchase-with-vat` | PASS | 2026-11-29 |
| RP-06 | 3 Read pages | Open the list page | Table with 1 row (reviewed entry): title, category, VAT (GST), summary. Draft is not shown | PASS | 2026-11-12 |
| RP-07 | 3 Read pages | Check the title link address | Points to type.php?slug=credit-sale-with-vat | PASS | 2026-11-12 |
| RP-08 | 3 Read pages | Set the only reviewed entry to draft, and reload | Message "No transaction types yet.". No table is displayed | PASS | 2026-11-12 |
| RP-09 | 3 Read pages | Set the title to `<b>bold</b>`, a harmless test of HTML in stored data, and reload | Shown as visible text (output from the database is escaped) | PASS | 2026-11-12 |
| RP-10 | 3 Read pages | get_reviewed_type('credit-sale-with-vat'): title | `Credit sale with VAT (GST)` | PASS | 2026-11-12 |
| RP-11 | 3 Read pages | get_reviewed_type('credit-sale-with-vat'): category name | `Sales and receivables` (from the joined category table) | PASS | 2026-11-12 |
| RP-12 | 3 Read pages | get_reviewed_type('no-such-slug') | Returns null | PASS | 2026-11-12 |
| RP-13 | 3 Read pages | get_reviewed_type('draft-example'), an entry that exists but is a draft | Returns null (visitors cannot see drafts) | PASS | 2026-11-12 |
| RP-14 | 3 Read pages | get_reviewed_type with the injection string `' OR '1'='1` as the slug | Returns null (the string is treated as plain text, not as SQL) | PASS | 2026-11-12 |
| RP-15 | 3 Read pages | get_type_lines() for the credit sale entry | 3 lines in order: Trade Receivables (debit), Revenue (credit), VAT (GST) Output (credit) | PASS | 2026-11-12 |
| RP-16 | 3 Read pages | Open type.php with no slug | 404 page with the site layout. Status is 404 | PASS | 2026-11-12 |
| RP-17 | 3 Read pages | Open type.php?slug=ABC (capitals break the slug pattern) | 404 page. Status is 404 | PASS | 2026-11-12 |
| RP-18 | 3 Read pages | Open type.php?slug=no-such-slug | 404 page. Status is 404 | PASS | 2026-11-12 |
| RP-19 | 3 Read pages | Open type.php?slug=draft-example (a draft entry) | 404 page. Status is 404 (drafts are hidden from visitors) | PASS | 2026-11-12 |
| RP-20 | 3 Read pages | Open type.php?slug=credit-sale-with-vat | Shows title, category, VAT (GST) Yes, last reviewed date, the three texts, and 3 lines: Trade Receivables in Debit, Revenue and VAT (GST) Output in Credit | PASS | 2026-11-14 |
| RP-21 | 3 Read pages | Click the title on the list page, and then the back link on the detail page | Detail page opens, and then the list page opens again | PASS | 2026-11-14 |
| RP-22 | 3 Read pages | Set the summary to `<b>bold</b>`, reload the detail page, then restore it | Shown as visible text, and not as bold (output from the database is escaped) | PASS | 2026-11-14 |
| AU-01 | 5 Authentication | get_user_by_username('admin') | A row with username admin and a hash starting with $2y$ | PASS | 2026-11-14 |
| AU-02 | 5 Authentication | get_user_by_username('nobody') | Null | PASS | 2026-11-14 |
| AU-03 | 5 Authentication | Open http://localhost/login.php by clicking the Login link in the nav from the home page | Login page shows the base layout and the login form with the username and password boxes. Password box shows dots, not the characters | PASS | 2026-11-14 |
| AU-04 | 5 Authentication | Open login.php by clicking the Login link in the nav (a normal visit, with no form submitted) | Form is shown. No red error message | PASS | 2026-11-14 |
| AU-05 | 5 Authentication | Submit username `admin` with a wrong password | Form is shown again with "Invalid username or password." | PASS | 2026-11-14 |
| AU-06 | 5 Authentication | Submit username `nobody` with any password | Same message as AU-05 (the page does not reveal that the user does not exist). No PHP warning | PASS | 2026-11-14 |
| AU-07 | 5 Authentication | Submit with both boxes empty | Same message as AU-05 | PASS | 2026-11-14 |
| AU-08 | 5 Authentication | Submit the injection string `' OR '1'='1` as the username | Same message as AU-05. No SQL error (the string is treated as plain text) | PASS | 2026-11-14 |
| AU-09 | 5 Authentication | Submit username `admin` with the correct password | Page shows only "Login OK" (temporary until sessions are added). Update: replaced by AU-10 | SUPERSEDED | 2026-11-14 |
| AU-10 | 5 Authentication | Log in as `admin` with the correct password, and compare the PHPSESSID cookie value before and after (DevTools -> Application -> Cookies) | Lands on the home page. The PHPSESSID value is different after login (session id was regenerated) | PASS | 2026-11-14 |
| AU-11 | 5 Authentication | After login, look at the PHPSESSID cookie flags in DevTools | HttpOnly is ticked and SameSite is Lax | PASS | 2026-11-14 |
| AU-12 | 5 Authentication | Submit username `admin` with a wrong password | Stays on login.php with "Invalid username or password." and no redirect | PASS | 2026-11-14 |
| AU-13 | 5 Authentication | Open index.php while logged out and look at the nav | The nav shows Login and no Logout link | PASS | 2026-11-14 |
| AU-14 | 5 Authentication | Log in as `admin` and look at the nav on the home page | The nav shows Logout and no Login link | PASS | 2026-11-14 |
| AU-15 | 5 Authentication | Click Logout while logged in | Lands on the home page and the nav shows Login again | PASS | 2026-11-14 |
| AU-16 | 5 Authentication | Open http://localhost/logout.php directly while logged out | No error. Lands on the home page | PASS | 2026-11-14 |
| AU-17 | 5 Authentication | Log in, then open type.php with no slug (the 404 page) and look at the nav | The 404 page nav shows Logout (the logged_in value is available on every page) | PASS | 2026-11-14 |
| AU-18 | 5 Authentication | Log out, and open http://localhost/admin/index.php | Redirected to the login page. No admin content is shown | PASS | 2026-11-15 |
| AU-19 | 5 Authentication | Log in as `admin`, and open http://localhost/admin/index.php | Admin page is shown | PASS | 2026-11-15 |
| AU-20 | 5 Authentication | Log in, click Logout, and open the admin URL again | Redirected to the login page | PASS | 2026-11-15 |
| AU-21 | 5 Authentication | Open the admin URL in a private window with no session | Redirected to the login page | PASS | 2026-11-15 |
| AU-22 | 6 Captcha | Reload login.php several times | The maths question changes every time (for example "What is 3 + 7?") | PASS | 2026-11-15 |
| AU-23 | 6 Captcha | Submit the correct username and password with a wrong captcha answer | "Incorrect answer to the maths question." is shown. Stays on the login page. Not logged in | PASS | 2026-11-15 |
| AU-24 | 6 Captcha | Submit the correct captcha answer with a wrong password | "Invalid username or password." is shown | PASS | 2026-11-15 |
| AU-25 | 6 Captcha | Submit the correct username, password and captcha answer | Redirected to the home page. The nav shows Logout | PASS | 2026-11-15 |
| AU-26 | 6 Captcha | Submit a wrong password, and look at the question on the page that comes back | The question has changed (a new question is generated for every page load) | PASS | 2026-11-15 |
| AU-27 | 6 Captcha | Open login.php and look at the page and the Tab order | The trap box is not visible. Tab skips it (username, password, captcha, button) | PASS | 2026-11-15 |
| AU-28 | 6 Captcha | In DevTools, search the Elements tab for `website` | The trap input exists with type="text" | PASS | 2026-11-15 |
| AU-29 | 6 Captcha | Log in with the correct username, password and captcha answer, with the trap left empty | Redirected to the home page. The nav shows Logout | PASS | 2026-11-15 |
| AU-30 | 6 Captcha | Put `value="bot"` in the trap box with DevTools, and submit with everything else correct | "Invalid username or password." is shown. Not logged in | PASS | 2026-11-15 |
| SC-01 | 7 Security headers | Open index.php, DevTools, Network tab, first request, Response Headers | X-Content-Type-Options: nosniff, X-Frame-Options: SAMEORIGIN and Referrer-Policy: strict-origin-when-cross-origin are listed | PASS | 2026-11-15 |
| SC-02 | 7 Security headers | Look at the same Response Headers for X-Powered-By | No X-Powered-By header (the PHP version is hidden) | PASS | 2026-11-15 |
| SC-03 | 7 Security headers | Look at the same Response Headers for Content-Security-Policy | The header is listed with default-src 'self' and frame-ancestors 'self' | PASS | 2026-11-15 |
| SC-04 | 7 Security headers | Open the home, detail and login pages with the CSP on, and check the Console | Pages look the same (Bootstrap styling intact). No Content Security Policy errors in the Console | PASS | 2026-11-15 |
| AD-01 | 8 Create form | get_categories() | Returns 8 rows | PASS | 2026-11-15 |
| AD-02 | 8 Create form | get_categories(): keys of the first row | The row has the keys category_id and name | PASS | 2026-11-15 |
| AD-03 | 8 Create form | Log out, and then open http://localhost/admin/create.php | Redirected to the login page | PASS | 2026-11-15 |
| AD-04 | 8 Create form | Log in and open http://localhost/admin/create.php | The form shows in the site layout with all fields. No error | PASS | 2026-11-15 |
| AD-05 | 8 Create form | Look at the category dropdown | Lists the 8 categories alphabetically | PASS | 2026-11-15 |
| SC-05 | 7 Security headers | Open create.php with the CSP on and check the Console | First run: CSP blocked Bootstrap's embedded dropdown arrow image (img-src fell back to default-src 'self'). Fixed by adding img-src 'self' data:. After the fix, no errors, and arrows are shown | PASS | 2026-11-15 |
| AD-06 | 8 Create form | get_accounts() | Returns 24 rows | PASS | 2026-11-15 |
| AD-07 | 8 Create form | get_accounts(): keys of the first row | The row has the keys account_id and name | PASS | 2026-11-15 |
| AD-08 | 8 Create form | Open create.php and look at the title, slug, summary, applies when and does not apply when boxes | Each empty box shows grey example text. The text disappears when typing and returns when the box becomes empty | PASS | 2026-11-15 |
| AD-09 | 8 Create form | Open create.php and look at the Journal lines section | Four rows appear above the Submit button, each with Account, Side, Amount and Condition fields | PASS | 2026-11-15 |
| AD-10 | 8 Create form | Open an Account dropdown | "-- none --" as default and the 24 accounts alphabetically in dropdown | PASS | 2026-11-15 |
| AD-11 | 8 Create form | Inspect an account option in DevTools | The option value is the account id (for example, value="7"), not the account name | PASS | 2026-11-15 |
| AD-12 | 9 Input filtering | Submit the create form with the title as only spaces and a valid slug (`credit-sale`) | "Title is required." is shown in a red box. The browser accepts spaces. So, the server catches it | PASS | 2026-11-17 |
| AD-13 | 9 Input filtering | Submit with a title and the slug `ABC` | The slug message is shown (lowercase letters, numbers and hyphens only) | PASS | 2026-11-17 |
| AD-14 | 9 Input filtering | Submit with a title and the slug `credit-sale-test` | The page reloads with no red box. Nothing is saved yet | PASS | 2026-11-17 |
| AD-15 | 9 Input filtering | Open create.php normally, without submitting | No red box is shown | PASS | 2026-11-17 |
| AD-16 | 9 Input filtering | In DevTools, change a Category option's value to `999`, select it and submit with a valid title and slug | "Please choose a category from the list." is shown (checked in the Network tab: category_id 999 was sent) | PASS | 2026-11-17 |
| AD-17 | 9 Input filtering | In DevTools, change a Status option's value to `hacked`, select it and submit with a valid title and slug | "Please select a status." is shown | PASS | 2026-11-17 |
| AD-18 | 9 Input filtering | Submit a valid title, slug, category and status with the VAT box ticked | No red box | PASS | 2026-11-17 |
| AD-19 | 9 Input filtering | Submit the same with the VAT box unticked | No red box (an unticked box is a valid answer) | PASS | 2026-11-17 |
| AD-20 | 9 Input filtering | Open create.php normally | The form is empty, Status is Draft and the VAT box is unticked | PASS | 2026-11-17 |
| AD-21 | 9 Input filtering | Enter title `Test` and slug `ABC`, pick a different category, set Status to Reviewed, tick VAT, and submit | The slug message is shown, and the title, slug, category, status and VAT values are still in the form | PASS | 2026-11-17 |
| AD-22 | 9 Input filtering | Enter the title `"><b>x` and the slug `ABC`, and submit | The slug message is shown. The title box contains `"><b>x` as plain text. The layout does not break (the value is escaped) | PASS | 2026-11-17 |
| AD-23 | 9 Input filtering | Submit with an empty summary, `x` in Applies when, `y` in Does not apply when, and a valid title and slug | "Summary is required." is shown. The `x` and `y` are still in their boxes, with no leading blank lines | PASS | 2026-11-17 |
| AD-24 | 9 Input filtering | Submit with a summary longer than 1000 characters | The summary length message is shown | PASS | 2026-11-17 |
| AD-25 | 9 Input filtering | Open create.php normally | All three text boxes are empty and show their grey placeholders | PASS | 2026-11-17 |
| AD-26 | 9 Input filtering | Submit a valid title, slug and summary with all four line rows blank | "Please fill at least 2 lines." is shown | PASS | 2026-11-17 |
| AD-27 | 9 Input filtering | Submit with only one line row filled in (an account and an amount) | "Please fill at least 2 lines." is shown | PASS | 2026-11-17 |
| AD-28 | 9 Input filtering | Fill a row with only an amount (no account) and a second row fully | "Line N: please choose an account." is shown for the incomplete row | PASS | 2026-11-17 |
| AD-29 | 9 Input filtering | Fill a row with an account but no amount description | "Line N: The amount description is required." is shown | PASS | 2026-11-17 |
| AD-30 | 9 Input filtering | Fill two rows, both Debit, with accounts and amounts | "Please fill at least 1 debit and 1 credit." is shown | PASS | 2026-11-17 |
| AD-31 | 9 Input filtering | Fill two rows, both Credit, with accounts and amounts | The same debit and credit message is shown | PASS | 2026-11-17 |
| AD-32 | 9 Input filtering | Fill two rows, one Debit and one Credit, with accounts and amounts | No line message, and no debit and credit message | PASS | 2026-11-17 |
| AD-33 | 9 Input filtering | Fill three rows (two Debit and one Credit) with accounts and amounts | No error message | PASS | 2026-11-17 |
| AD-34 | 9 Input filtering | slug_exists('credit-sale-with-vat') | Returns true | PASS | 2026-11-17 |
| AD-35 | 9 Input filtering | slug_exists('no-such-slug-xyz') | Returns false | PASS | 2026-11-17 |
| AD-36 | 9 Input filtering | Submit with the slug `credit-sale-with-vat` (an existing reviewed entry) and valid data for other fields | "This slug is already used. Please choose another." is shown | PASS | 2026-11-17 |
| AD-37 | 9 Input filtering | Submit with the slug `draft-example` (an existing draft entry) and valid data for other fields | The same "already used" message is shown | PASS | 2026-11-17 |
| AD-38 | 9 Input filtering | Submit with the slug `credit-sale-test` and valid data for other fields | No slug message | PASS | 2026-11-17 |
| AD-39 | 9 Input filtering | Submit with the slug `ABC` | Only the format message is shown, not the "already used" one | PASS | 2026-11-17 |
| AD-40 | 9 Input filtering | Open create.php normally | Four blank line rows with Side on Debit, and a heading above each column | PASS | 2026-11-17 |
| AD-41 | 9 Input filtering | Fill rows 1 and 3 (row 1 Debit and row 3 Credit), leave rows 2 and 4 blank, and submit with the slug `ABC` | Rows 1 and 3 keep account, side, amount and condition. Rows 2 and 4 stay blank | PASS | 2026-11-17 |
| AD-42 | 9 Input filtering | Put `"><b>x` in a line amount and submit with an error (the slug `ABC`) | It shows as plain text in the amount box and the layout does not break | PASS | 2026-11-17 |
| AD-43 | 9 Save | create_transaction_type() with a valid reviewed entry and two lines | Returns a new id greater than 0 | PASS | 2026-11-17 |
| AD-44 | 9 Save | get_type_lines() for the new entry | Returns 2 lines | PASS | 2026-11-17 |
| AD-45 | 9 Save | create_transaction_type() with a second line whose account id is 999999 | An error is thrown and the whole entry is rolled back: slug_exists('zz-test-entry-2') is false | PASS | 2026-11-17 |
| AD-46 | 9 Save | Fill the form fully (a new slug, Status Reviewed, two lines: one debit, one credit) and submit | Redirected to the home page. The new entry appears in the list | PASS | 2026-11-18 |
| AD-47 | 9 Save | Open the new entry's detail page | Shows its text and its two lines in the right order | PASS | 2026-11-18 |
| AD-48 | 9 Save | Submit the same form again with the same slug | Stays on the form with "This slug is already used. Please choose another." No second entry is created | PASS | 2026-11-18 |
| AD-49 | 9 Save | Create an entry with Status Draft and a different slug | Redirected to the home page. The draft does not appear in the list | PASS | 2026-11-18 |
| AD-50 | 9 Save | In phpMyAdmin, run SELECT slug, status FROM transaction_type | Both new rows are there, one reviewed and one draft | PASS | 2026-11-18 |
| SR-01 | 10 Search form | Open Search from the nav in index.php | Form shows with Keyword, Category and VAT (GST) fields and a Search button | PASS | 2026-11-19 |
| SR-02 | 10 Search form | Open the Category dropdown and the VAT dropdown | Category: "Any category" first, then the 8 categories alphabetically. VAT: Any, Yes, No | PASS | 2026-11-19 |
| SR-03 | 10 Search form | Enter `credit`, pick a category, VAT Yes, press Search | URL contains `search.php?q=credit&category_id=8&vat=1` | PASS | 2026-11-19 |
| SR-04 | 11 Search function | search_transaction_types('', null, null) | Same number of rows as get_reviewed_types() | PASS | 2026-11-19 |
| SR-05 | 11 Search function | search_transaction_types('zzzz-no-match', null, null) | 0 rows | PASS | 2026-11-19 |
| SR-06 | 11 Search function | search_transaction_types with the injection string `' OR '1'='1` as the keyword | 0 rows (the string is treated as plain text, not as SQL) | PASS | 2026-11-19 |
| SR-07 | 12 Search page | Open Search from the nav with nothing typed | All reviewed entries are listed in a table. Drafts are not shown | PASS | 2026-11-19 |
| SR-08 | 12 Search page | Search for `credit` | The credit sale entry is shown | PASS | 2026-11-19 |
| SR-09 | 12 Search page | Search for `zzzz` | "No matching transaction types." is shown, with no table | PASS | 2026-11-19 |
| SR-10 | 12 Search page | Pick the category Sales and receivables with VAT Yes, and change VAT to No | VAT Yes shows the credit sale entry. VAT No shows the "No matching" message | PASS | 2026-11-19 |
| SR-11 | 12 Search page | Type `search.php?category_id=999&vat=hacked` in the address bar | No error. The full list is shown (the invalid values are ignored) | PASS | 2026-11-19 |
| SR-12 | 12 Search page | Type `search.php?q[]=x` in the address bar | No error. The full list is shown (an array instead of text is ignored) | PASS | 2026-11-19 |
| SR-13 | 13 Ajax search | Move the results table into `partials/search_results.html.twig`, and repeat the checks: all entries, search `credit`, search `zzzz` | The page looks and behaves the same as before (SR-07 to SR-09) | PASS | 2026-11-19 |
| SR-14 | 13 Ajax search | Open `search.php?q=credit&ajax=1` | Only the results table is shown (no nav, form or heading, and no styling because there is no layout). The credit sale entry is shown | PASS | 2026-11-19 |
| SR-15 | 13 Ajax search | Open `search.php?q=zzzz&ajax=1` | Only "No matching transaction types." is shown | PASS | 2026-11-19 |
| SR-16 | 13 Ajax search | Open `search.php?q=credit` (no `ajax`) | The normal full page shows, with layout, form and results | PASS | 2026-11-19 |
| SR-17 | 13 Ajax search | Open `search.php?ajax[]=1` | No error, and the normal full page shows (an array is not accepted as `ajax=1`) | PASS | 2026-11-19 |
| SR-18 | 13 Ajax search | Open Search and type `zzzz` slowly | The table changes to "No matching transaction types." without a page reload, and the address stays `search.php` | PASS | 2026-11-19 |
| SR-19 | 13 Ajax search | Network tab, Fetch/XHR filter, type a letter in Keyword | A new request named like `search.php?q=c&category_id=&vat=&ajax=1` appears for each key. Its Response is only the table HTML | PASS | 2026-11-19 |
| SR-20 | 13 Ajax search | Clear the Keyword box after typing `zzzz` | The full list returns | PASS | 2026-11-19 |
| SR-21 | 13 Ajax search | Change the Category or VAT dropdown | The table updates at once without clicking Search button | PASS | 2026-11-19 |
| SR-22 | 13 Ajax search | Check the Console while typing | No errors, and no Content Security Policy errors | PASS | 2026-11-19 |
| SR-23 | 13 Ajax search | Click the Search button | The normal full page shows (the form still works as it did before the JavaScript was added) | PASS | 2026-11-19 |
| AD-51 | 14 Admin list | get_all_types(): compares with get_reviewed_types() | Returns more rows because drafts are included | PASS | 2026-11-19 |
| AD-52 | 14 Admin list | get_all_types(): checks keys of the first row | The row has the keys transaction_type_id and status | PASS | 2026-11-19 |
| AD-53 | 14 Admin list | Log out, and open `http://localhost/admin/index.php` | Redirected to the login page | PASS | 2026-11-19 |
| AD-54 | 14 Admin list | Log in and click Manage entries in the nav | The list page opens. The nav shows Manage entries and Logout | PASS | 2026-11-19 |
| AD-55 | 14 Admin list | Look at the table on the list page | Shows `Credit sale with VAT (GST)` as reviewed and `Draft example entry` as draft. The draft is visible here but not on the home page | PASS | 2026-11-19 |
| AD-56 | 14 Admin list | Click "Add a new entry" | The create form opens | PASS | 2026-11-19 |
| AD-57 | 14 Admin list | Log out and look at the nav | The nav no longer shows Manage entries | PASS | 2026-11-19 |
| AD-58 | 15 Delete | delete_transaction_type() on a new test entry with two lines | Returns 1 deleted row | PASS | 2026-11-21 |
| AD-59 | 15 Delete | slug_exists() for the deleted entry | Returns false | PASS | 2026-11-21 |
| AD-60 | 15 Delete | get_type_lines() for the deleted entry | Returns 0 lines (removed by ON DELETE CASCADE) | PASS | 2026-11-21 |
| AD-61 | 15 Delete | delete_transaction_type() is run again for the same id | Returns 0 deleted rows | PASS | 2026-11-21 |
| AD-62 | 15 Delete | Create an entry `Delete me` (slug `delete-me`, Reviewed, one debit and one credit line) | It shows in the Manage entries list | PASS | 2026-11-21 |
| AD-63 | 15 Delete | Click Delete on the `Delete me` row only | Back on the list. The row is deleted and the other entries are still there | PASS | 2026-11-21 |
| AD-64 | 15 Delete | Search `delete` on the Search page | No result | PASS | 2026-11-21 |
| AD-65 | 15 Delete | While logged in, open `http://localhost/admin/delete.php` in the address bar | Back on the list, nothing is deleted (a GET request is ignored) | PASS | 2026-11-21 |
| AD-66 | 15 Delete | Log out and open `http://localhost/admin/delete.php` | Redirected to the login page | PASS | 2026-11-21 |
| AD-67 | 8 Create form | Open create.php and check the Title, Slug and Summary labels | Each displays "(required)" | PASS | 2026-11-21 |
| AD-68 | 15 Delete | Open Manage entries and check the Console | No red errors, and no Content Security Policy errors | PASS | 2026-11-21 |
| AD-69 | 15 Delete | Click Delete on a throwaway entry | A pop-up asks whether you are sure and names the entry | PASS | 2026-11-21 |
| AD-70 | 15 Delete | Click Cancel in the pop-up | Nothing is deleted, and the list stays as it was | PASS | 2026-11-21 |
| AD-71 | 15 Delete | Click Delete again, and then OK | Back on the list, and the entry is gone | PASS | 2026-11-21 |
| AD-72 | 16 Update | get_type_by_id() with the id of the credit sale entry | Returns the row, and its slug is credit-sale-with-vat | PASS | 2026-11-21 |
| AD-73 | 16 Update | get_type_by_id(999999) | Returns null | PASS | 2026-11-21 |
| AD-74 | 16 Update | update_transaction_type() on a throwaway entry with a new title and a third line | The title is updated | PASS | 2026-11-21 |
| AD-75 | 16 Update | Read the slug of the edited entry | The slug did not change | PASS | 2026-11-21 |
| AD-76 | 16 Update | Count the lines of the edited entry (it had 2, the edit gave 3) | 3 lines (the old lines were replaced, not added) | PASS | 2026-11-21 |
| AD-77 | 16 Update | update_transaction_type() with a line whose account id is 999999 | An error is thrown and the entry is rolled back. So, it still has 3 lines | PASS | 2026-11-21 |
| AD-78 | 16 Update | get_type_lines() for the credit sale entry: keys of the first line | The line has the key account_id to fill the edit form | PASS | 2026-11-21 |
| AD-79 | 16 Update | Open create.php after the template was made reusable for editing | Heading is still "Add a transaction type", tab title is the same, and button says Submit | PASS | 2026-11-21 |
| AD-80 | 16 Update | Submit with the slug `ABC` | The red slug message shows and the typed values are kept | PASS | 2026-11-21 |
| AD-81 | 16 Update | Inspect the form tag in DevTools | The action is `create.php` | PASS | 2026-11-21 |
| AD-82 | 16 Update | Open `edit.php?id=` plus the credit sale's id | Heading "Edit a transaction type". Every field is filled in (VAT ticked, and Status Reviewed). The 3 lines show their accounts. The button says "Save changes" | PASS | 2026-11-21 |
| AD-83 | 16 Update | Try to type in the Slug box on the edit page | The slug can't be changed (read-only) | PASS | 2026-11-21 |
| AD-84 | 16 Update | Open `edit.php?id=999999` | The 404 page shows | PASS | 2026-11-21 |
| AD-85 | 16 Update | Open `edit.php?id=abc`, and `edit.php` with no id | The 404 page shows both times | PASS | 2026-11-21 |
| AD-86 | 16 Update | Log out and open the edit address | Redirected to the login page | PASS | 2026-11-21 |
| AD-87 | 16 Update | Edit the throwaway entry `Edit me`: change the title to `Edit me changed` and press Save changes | Lands on Manage entries and the new title shows | PASS | 2026-11-21 |
| AD-88 | 16 Update | Edit it again and fill the empty third line row, and save | The public page `type.php?slug=edit-me` shows 3 lines | PASS | 2026-11-21 |
| AD-89 | 16 Update | Edit it, enter only spaces as the title and save | "Title is required." is shown, the typed values are kept, and the title in Manage entries is unchanged | PASS | 2026-11-21 |
| AD-90 | 16 Update | Edit it, remove `readonly` from the slug box in DevTools, type `hacked` and save | The slug in the entry is still `edit-me` (the server ignores the posted slug) | PASS | 2026-11-21 |
| AD-91 | 16 Update | Edit it and change Status to Draft | The home page no longer shows it, and Manage entries shows it as draft | PASS | 2026-11-21 |
| AD-92 | 16 Update | Delete the test entry with the Delete button | It is removed from Manage entries | PASS | 2026-11-21 |
| AD-93 | 16 Update | Open Manage entries and look at the Actions column | Each row has a blue Edit button next to the red Delete button | PASS | 2026-11-25 |
| AD-94 | 16 Update | Click Edit on `Credit sale with VAT (GST)` and go back without saving | The edit page opens with every field filled in, the heading says "Edit a transaction type" and the slug is read-only | PASS | 2026-11-25 |
| AD-95 | 16 Update | Create a throwaway entry, click Edit on its row, change the title and press Save changes | Lands on Manage entries and the new title shows | PASS | 2026-11-25 |
| AD-96 | 16 Update | Delete the throwaway entry with the Delete button | The pop-up asks first, and the entry is removed | PASS | 2026-11-25 |
| SC-06 | 7 Security headers | Check the Content-Security-Policy response header of the home page after adding two rules, form-action 'self' and base-uri 'self', in bootstrap.php | It ends with `form-action 'self'; base-uri 'self'`, and the Console shows no unrecognised directive | PASS | 2026-11-25 |
| SC-07 | 7 Security headers | With the new CSP rules, log in, use the live search, add an entry, edit it and delete it | Everything works and the Console shows no Content Security Policy errors | PASS | 2026-11-25 |
| TW-08 | 2 Twig | Open the home page while logged out, and log in, and check the nav | Logged out: Home, Search, Login. Logged in: Home, Search, Manage entries, Logout. No Accounts link (the page is not built) | PASS | 2026-11-25 |
| SC-08 | 7 Security headers | Open `http://localhost/robots.txt` (a page Apache serves itself) and look at the response headers | `X-Content-Type-Options: nosniff` and the full Content-Security-Policy (`default-src` to `base-uri`) are present, added by `public/.htaccess` | PASS | 2026-11-27 |
| SC-09 | 7 Security headers | Open the home page and look at the Content-Security-Policy response header | The same full CSP is shown (default-src 'self'; frame-ancestors 'self'; img-src 'self' data:; form-action 'self'; base-uri 'self') | PASS | 2026-11-27 |
| SC-10 | 7 Security headers | Use the Home, Login, Search (live search) and Manage entries pages | Everything works without any issues, and there are no Content Security Policy errors in the Console | PASS | 2026-11-27 |
| SC-11 | 7 Security headers | After adding `ServerTokens Prod` and `ServerSignature Off` to Apache's `httpd.conf` (MAMP) and restarting, open a page and look at the Server response header | The Server header is only `Apache`, with no Apache, OpenSSL or PHP version | PASS | 2026-11-27 |
| SC-12 | 7 Security headers | Open a page that does not exist and look at the bottom of Apache's "Not Found" page | No server version line is shown | PASS | 2026-11-27 |
| SC-13 | 17 CSRF token | Open the login page and view the page source | A hidden `csrf_token` input is in the form, with a 64-character value | PASS | 2026-11-27 |
| SC-14 | 17 CSRF token | Log in with the correct username, password and captcha | Login works | PASS | 2026-11-27 |
| SC-15 | 17 CSRF token | Change the hidden token value to `abc` in the browser DevTools, and submit correct login details | Login was not successful and "Your form expired. Please try again." showed up | PASS | 2026-11-27 |
| SC-16 | 17 CSRF token | Delete the hidden token input in the browser DevTools, and submit correct login details | Login was not successful and the same message showed up | PASS | 2026-11-27 |
| SC-17 | 17 CSRF token | Change the csrf_token's value to `"><b>HACK</b>` in the browser DevTools, submit, and view the page source | The page shows the session's 64-character token, and the `"><b>HACK</b>` doesn't appear anywhere | PASS | 2026-11-27 |
| AD-97 | 8 Create form | Create an entry with status reviewed and load it by id | last_reviewed is today's date | PASS | 2026-11-29 |
| AD-98 | 8 Create form | Create an entry with status draft and load it by id | last_reviewed is empty (null) | PASS | 2026-11-29 |
| AD-99 | 16 Update | Update the draft entry to status reviewed | last_reviewed is today's date | PASS | 2026-11-29 |
| AD-100 | 16 Update | Update that entry back to status draft | last_reviewed is empty (null) | PASS | 2026-11-29 |
| AD-101 | 16 Update | Open the detail page of an entry saved as reviewed | "Last reviewed" shows the date it was saved, not "Not reviewed yet" | PASS | 2026-11-29 |
| SC-18 | 18 User roles | Log in as admin and read the session role using a temporary test page (tmp_session.php, deleted afterwards) | Prints `admin` | PASS | 2026-12-02 |
| SC-19 | 18 User roles | Log in as editor and read the session role using a temporary test page (tmp_session.php, deleted afterwards) | Prints `editor` | PASS | 2026-12-02 |
| SC-20 | 18 User roles | Logged out, and open a page protected by `require_admin()` using a temporary test page (tmp_admin.php, deleted afterwards) | Redirected to the login page | PASS | 2026-12-02 |
| SC-21 | 18 User roles | Logged in as editor, and open a page protected by `require_admin()` using a temporary test page (tmp_admin.php, deleted afterwards) | Access denied message, no page content | PASS | 2026-12-02 |
| SC-22 | 18 User roles | Logged in as admin, and open a page protected by `require_admin()` using a temporary test page (tmp_admin.php, deleted afterwards) | Page works | PASS | 2026-12-02 |
| SC-23 | 18 User roles | Editor creates an entry with the status dropdown set to Reviewed | Saved as draft, `last_reviewed` is NULL | PASS | 2026-12-02 |
| SC-24 | 18 User roles | Visit the home page and search as a visitor after the editor created an entry | The editor's draft entry is not shown | PASS | 2026-12-02 |
| SC-25 | 18 User roles | Admin creates an entry with the status Reviewed | Saved as reviewed, `last_reviewed` is today | PASS | 2026-12-02 |
| SC-26 | 18 User roles | Editor clicks Delete on an entry and confirms | Access denied message, entry still in the list | PASS | 2026-12-02 |
| SC-27 | 18 User roles | Admin clicks Delete on an entry and confirms | Entry removed from the list | PASS | 2026-12-02 |
| SC-28 | 18 User roles | Editor edits their own draft, and sets the status dropdown to Reviewed and saves | Saved as draft. The `last_reviewed` is NULL | PASS | 2026-12-02 |
| SC-29 | 18 User roles | Editor opens the edit page of a reviewed entry | Access denied message, and no form is displayed | PASS | 2026-12-02 |
| SC-30 | 18 User roles | Admin edits a draft and sets Reviewed as approval | Saved as reviewed, and the `last_reviewed` is today | PASS | 2026-12-02 |
| SC-31 | 18 User roles | Admin edits a reviewed entry and saves a change | Change saved as before | PASS | 2026-12-02 |

Note:
- Prefixes: DB = database, TW = Twig layout, RP = read pages, AU = authentication, SC = security, AD = admin, SR = search.
- Tests run by `tests/database_test.php`: DB-06, DB-08 to DB-20, RP-02 to RP-05, RP-10 to RP-15, AU-01 to AU-02, AD-01 to AD-02, AD-06 to AD-07, AD-34 to AD-35, AD-43 to AD-45, SR-04 to SR-06, AD-51 to AD-52, AD-58 to AD-61, AD-72 to AD-78, AD-97 to AD-100.
- All other rows (DB-01 to DB-05, DB-07, TW-01 to TW-07, RP-01, RP-06 to RP-09, RP-16 to RP-22, AU-03 to AU-30 (AU-09 is superseded), SC-01 to SC-05, AD-03 to AD-05, AD-08 to AD-33, AD-36 to AD-42, AD-46 to AD-50, SR-01 to SR-03, SR-07 to SR-23, AD-53 to AD-57, AD-62 to AD-71, AD-79 to AD-96, SC-06 to SC-07, TW-08, SC-08 to SC-31) were run manually, in phpMyAdmin or in the browser.