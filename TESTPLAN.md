# TechNest — Test Plan

Demo accounts (from `php artisan migrate:fresh --seed`, password `password` for both):
`admin@example.com` (admin) and `customer@example.com` (customer).

---

## 1. Automated tests

Run all of them with `php artisan test` (in-memory SQLite, your MySQL data is never touched).

| Test file                                          | What it covers                                                                                                                                                                 |
| -------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `tests/Feature/Auth/*` (6 files)                   | Breeze auth: register, login, logout, wrong password, password reset, password update and confirmation, email verification                                                    |
| `tests/Feature/ProfileTest.php`                    | Viewing and updating the profile, deleting the account (needs the correct password)                                                                                           |
| `tests/Feature/AdminAccessTest.php`                | Guests are sent to login, customers get 403, admins get in; registering with `role=admin` still creates a customer; dashboard counts                                         |
| `tests/Feature/Admin/CategoryManagementTest.php`   | Category CRUD, validation, unique names, slugs, a category with products can't be deleted, customers get 403                                                                  |
| `tests/Feature/Admin/ProductManagementTest.php`    | Product CRUD with images, unique slugs, validation, `.php` upload and images over 2 MB rejected, max 4 images, image files deleted with the product, admin search, pagination |
| `tests/Feature/Admin/PromoCodeManagementTest.php`  | Promo code CRUD, codes saved in uppercase, validation (percent 1–100, fixed > 0, unique, letters/numbers only), customers get 403                                             |
| `tests/Feature/Admin/SalesReportTest.php`          | Sales report JSON: 30 days of labels, empty days are 0, cancelled orders don't count, top products sorted by units, only admins can see it                                    |
| `tests/Feature/CatalogTest.php`                    | Catalog, stock badges, category filter, search, sort, pagination, no N+1 queries, product page, unknown slug 404, a `<script>` product name is escaped                         |
| `tests/Feature/CartTest.php`                       | Add / update / remove in the session cart, stock limits, quantity 1–99, navbar badge, cart repairs itself when stock drops or a product is deleted                            |
| `tests/Feature/AjaxCartTest.php`                   | AJAX add to cart: JSON with message, count and subtotal; 422 JSON errors for too many / out of stock; without JavaScript the form still redirects                           |
| `tests/Feature/PromoCodeTest.php`                  | Percent and fixed discounts (fixed never above the subtotal); expired, inactive, used-up, below-minimum and unknown codes rejected with the right message; removing a code    |
| `tests/Feature/CheckoutTest.php`                   | Guest sent to login and back with the cart; order + items with `unit_price`, stock decremented, cart cleared; posted `total`/`status`/`user_id` ignored; promo discount saved and `used_count` +1; a code used up meanwhile stops the order; overselling saves nothing; empty cart; shipping validation |
| `tests/Feature/OrderHistoryTest.php`               | "My orders" shows only your own orders (10 per page); order page shows items, prices paid, discount, total and shipping; another user's order is 403; `OrderPolicy` owner/admin/other matrix; "My account" shows the 3 latest orders |
| `tests/Feature/Admin/OrderManagementTest.php`      | Customers get 403; filter by status; search by order number, name or email; 15 per page; status change; unknown status rejected; cancelling returns stock exactly once; a cancelled order can't be reopened; dashboard order count and revenue |
| `tests/Feature/ShopDatabaseTest.php`               | Relationships, cascades and restrictions on delete, mass-assignment protection of `status`/`user_id`, seeders (including demo photos)                                          |
| `tests/Unit/CartServiceTest.php`                   | The cart service on its own: adding, stock limits, counts, subtotal, only ids and quantities stored in the session                                                           |

---

## 2. Manual test plan

Start with fresh data: `php artisan migrate:fresh --seed`, then `npm run build` and `php artisan serve`.

| #   | Scenario                          | Steps                                                                                                           | Expected                                                                                              | OK? |
| --- | --------------------------------- | --------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- | --- |
| 1   | Register                          | Open /register, fill in name, a new email and a password twice, submit                                          | Logged in as a customer, redirected, name shown in the navbar                                         |     |
| 2   | Duplicate email                   | Log out, register again with `customer@example.com`                                                             | Form comes back with "The email has already been taken."                                              |     |
| 3   | Login as admin and as customer    | Log in as `admin@example.com`, then log out and log in as `customer@example.com`                                | Admin sees the "Admin" link; customer does not                                                        |     |
| 4   | Customer opens the admin area     | As the customer, type `/admin` in the address bar                                                               | 403 Forbidden page                                                                                    |     |
| 5   | Admin creates a product with photo| As admin: Admin → Products → New product, fill all fields, choose a JPG, save                                   | Success message; product in the list with its photo; visible in the shop                              |     |
| 6   | Product validation errors         | New product: leave Name empty and enter price `-5`, save                                                        | Form comes back with errors under Name and Price; nothing is saved                                    |     |
| 7   | Edit and delete a product         | Edit a product's price and save; then delete a product that has never been ordered                              | New price shown in the list and shop; deleted product is gone from both                               |     |
| 8   | Catalog category filter           | In the shop, choose the "Audio" category                                                                        | Only the 2 audio products are shown                                                                   |     |
| 9   | Search                            | Type `power` in the search box                                                                                  | Only the 2 power banks; the search box keeps the word                                                 |     |
| 10  | Sort                              | Sort by "Price: low to high", then "high to low"                                                                | Products reorder by price each time                                                                   |     |
| 11  | Product page and unknown slug     | Click a product; then open `/products/does-not-exist`                                                           | Product page with photo, price, stock badge; the made-up URL shows 404                                |     |
| 12  | AJAX add to cart                  | On the shop page click "Add to cart" on a product card                                                          | No page reload; spinner on the button; green toast; cart badge number goes up                        |     |
| 13  | Too many items                    | On "Power Bank 10,000 mAh" (3 in stock) set quantity 5 and click "Add to cart"                                 | Red toast "Only 3 left in stock."; badge does not change                                              |     |
| 14  | Cart update and remove            | Open the cart, change a quantity and click Update; then remove a product                                       | Line total, subtotal and badge update; removed product disappears                                     |     |
| 15  | Checkout as a guest               | Log out, add something to the cart, click "Proceed to checkout"                                                 | Sent to the login page; after logging in, back on the checkout page with the cart intact             |     |
| 16  | Order placed, stock decreases     | Note a product's stock, buy 2, place the order                                                                  | Order confirmation; cart is empty; product stock is 2 lower (admin product list)                      |     |
| 17  | Overselling rejected              | Add the last units of a product to the cart; in a second browser buy them; then check out in the first browser | First checkout is refused with a stock message; stock never goes below 0                              |     |
| 18  | Order history                     | As the customer, open "My orders"                                                                               | Own orders listed with date, status and total; clicking one shows its items                           |     |
| 19  | Another user's order              | Note an order URL (e.g. `/orders/5`), log in as a different customer, open it                                   | 403 Forbidden                                                                                         |     |
| 20  | Promo code SAVE10                 | Cart with any product → enter `save10` → Apply                                                                  | Green row "SAVE10 (−10%) −$…", total is 10% lower                                                     |     |
| 21  | Promo code OLDCODE                | Remove the code, enter `OLDCODE` → Apply                                                                        | Error under the input: "This code has expired."                                                       |     |
| 22  | Promo code WELCOME5               | With a cart under $30 apply `WELCOME5`; then raise the cart above $30 and apply again                          | First: "Minimum order is $30.00."; second: −$5.00 applied                                             |     |
| 23  | Admin changes order status        | As admin, open an order, change status to Shipped; then cancel another order                                    | Status badge updates; the cancelled order's products get their stock back                            |     |
| 24  | Sales chart loads                 | As admin, open the dashboard                                                                                    | Spinner briefly, then the teal revenue line chart and the top 5 products bar chart                    |     |
| 25  | Mobile layout                     | Browser dev tools → phone size (e.g. iPhone), visit shop, product, cart and admin dashboard                     | Navbar collapses to a menu button; cards and charts stack; cart table scrolls sideways; nothing cut off |     |

---

## 3. Security self-check

| #   | Check                   | How to test                                                                                                                       | Expected                                                                                                     | OK? |
| --- | ----------------------- | --------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------ | --- |
| 1   | SQL injection           | Type `' OR 1=1 --` in the shop search box and submit                                                                              | "No products found" (searched as plain text); no SQL error, not all products shown                           |     |
| 2   | XSS                     | As admin, create a product named `<script>alert(1)</script>`, then open the shop and the product page                            | The name is shown as text; no alert pops up                                                                  |     |
| 3   | CSRF                    | Open any form (e.g. Add to cart), in dev tools delete the hidden `_token` input, submit                                           | 419 "Page Expired"                                                                                           |     |
| 4   | Hashed passwords        | In MySQL: `SELECT email, password FROM users;`                                                                                    | Every password starts with `$2y$` (bcrypt); no plain text passwords                                         |     |
| 5   | Authorization by URL id | As customer A, open the URL of customer B's order (change the id in `/orders/{id}`); also try `/admin/products` as a customer   | 403 Forbidden in both cases                                                                                  |     |
| 6   | File upload             | As admin, upload a file named `shell.php` as a product image; then upload a 5 MB JPG                                              | Both rejected with a validation error; nothing saved in `storage/app/public/products`                       |     |
