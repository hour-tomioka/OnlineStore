# TechNest — Online Store

![Tests](https://github.com/hour-tomioka/OnlineStore/actions/workflows/tests.yml/badge.svg)

**Chhun Menghour** · PHP & AJAX Final Exam (STEP IT Academy) · **Topic A: Online Store (e-commerce)**

A Laravel online shop: visitors browse a product catalog, filter and search, add items to a
cart without page reloads, and place orders. Customers see their order history; an
administrator manages categories, products (with photos), orders and promo codes, and sees a
sales chart on the dashboard.

---

## Features

### Common requirements

| Requirement             | How it is done                                                                                                                                      |
| ----------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| Authentication          | Laravel Breeze (register, login, logout, password reset), passwords hashed with bcrypt                                                              |
| Authorization (2 roles) | `admin` / `customer` (`App\Enums\UserRole`), `admin` middleware on every admin route, `OrderPolicy` so customers only see their own orders          |
| CRUD + validation       | Categories, products, promo codes, orders (status); every input validated in Form Requests                                                          |
| One-to-many             | Category → products, product → images, user → orders, order → order items                                                                           |
| Many-to-many            | Orders ↔ products through `order_items` (with `quantity` and `unit_price`)                                                                          |
| File upload             | Product photos: `image`, jpg/png/webp, max 2 MB, random file names, stored on the public disk                                                       |
| AJAX                    | Add to cart with `fetch()` → JSON → live cart badge + toast, no reload; sales chart loaded from a JSON endpoint                                     |
| Search / filter         | Catalog search by name, category filter, sort by price/newest; admin product search; admin orders filtered by status and searched by number/customer |
| Security                | Eloquent only (no SQL injection), Blade `{{ }}` escaping (no XSS), `@csrf` on every form, hashed passwords, server-side authorization, safe uploads |
| Responsive UI           | Bootstrap 5 + Bootstrap Icons, works on phone and desktop                                                                                           |
| Seed data               | `php artisan migrate --seed` creates users, 4 categories, 8 products with photos, ~25 orders and promo codes                                        |

### Online Store must-haves

- Product catalog with categories, prices, stock and images
- Category filter and product search
- Session cart: add, update quantity, remove
- Checkout creates an order + order items and decrements stock, inside a database
  transaction with row locking (no overselling)
- Customer accounts with order history
- Admin area: manage products and categories, view and update orders
- AJAX add-to-cart with live cart count

### Stretch goals

- **Promo codes** — percent or fixed discounts, minimum order, expiry date, usage limit
- **Sales report chart** — revenue for the last 30 days and top 5 products (JSON endpoint + Chart.js)

---

## Tech stack

- **PHP 8.4.1 or newer** (required by the locked Laravel 13 dependencies, e.g. Symfony 8 and Pest 5)
- Laravel 13, Laravel Breeze (Blade)
- MySQL 8
- Composer 2, Node.js 20+ and npm
- Bootstrap 5, Bootstrap Icons, Chart.js (built with Vite)
- Pest for automated tests

---

## Setup

```bash
# 1. Get the code
git clone https://github.com/hour-tomioka/OnlineStore.git
cd OnlineStore

# 2. Install dependencies
composer install
npm install

# 3. Environment
cp .env.example .env
php artisan key:generate
```

Create an empty MySQL database:

```sql
CREATE DATABASE online_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Then set your MySQL user and password in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=online_store
DB_USERNAME=root
DB_PASSWORD=your_password
```

```bash
# 4. Tables + sample data
php artisan migrate --seed
php artisan storage:link

# 5. Build CSS/JS and start
npm run build
php artisan serve
```

Open **http://localhost:8000**.

To reset all data at any time: `php artisan migrate:fresh --seed`

---

## Demo accounts

| Role     | Email                  | Password   |
| -------- | ---------------------- | ---------- |
| Admin    | `admin@example.com`    | `password` |
| Customer | `customer@example.com` | `password` |

The admin area is at **/admin** (customers get 403 there).

### Promo codes to try

| Code       | Effect                       |
| ---------- | ---------------------------- |
| `SAVE10`   | 10% off                      |
| `WELCOME5` | $5 off orders of $30 or more |
| `OLDCODE`  | Expired — shows an error     |

---

## Running the tests

```bash
php artisan test
```

The tests use an in-memory SQLite database, so they never touch your MySQL data. They cover
the happy paths, validation failures, authorization (customers blocked from admin pages and
from other users' orders), overselling, promo code rules, the AJAX JSON responses and XSS escaping.

The manual test plan and the security self-check are in [TESTPLAN.md](TESTPLAN.md).

---

## Where the main code is

| What                               | Where                                       |
| ---------------------------------- | ------------------------------------------- |
| Cart logic (session)               | `app/Services/CartService.php`              |
| Checkout (transaction, stock lock) | `app/Services/CheckoutService.php`          |
| Image upload                       | `app/Services/ImageUploadService.php`       |
| Sales report data                  | `app/Services/SalesReportService.php`       |
| Validation                         | `app/Http/Requests/`                        |
| Admin guard                        | `app/Http/Middleware/EnsureUserIsAdmin.php` |
| Order access rules                 | `app/Policies/OrderPolicy.php`              |
| AJAX add to cart                   | `resources/js/cart.js`                      |
| Sales chart                        | `resources/js/admin-dashboard.js`           |
| Routes                             | `routes/web.php`                            |

---

## Database

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    CATEGORIES ||--o{ PRODUCTS : contains
    PRODUCTS ||--o{ PRODUCT_IMAGES : has
    ORDERS ||--|{ ORDER_ITEMS : contains
    PRODUCTS ||--o{ ORDER_ITEMS : "sold in"
    PROMO_CODES |o--o{ ORDERS : "applied to"

    USERS { bigint id string name string email string password string role }
    CATEGORIES { bigint id string name string slug }
    PRODUCTS { bigint id bigint category_id string name string slug decimal price int stock }
    PRODUCT_IMAGES { bigint id bigint product_id string path bool is_primary }
    ORDERS { bigint id bigint user_id bigint promo_code_id string status decimal subtotal decimal discount decimal total }
    ORDER_ITEMS { bigint id bigint order_id bigint product_id int quantity decimal unit_price }
    PROMO_CODES { bigint id string code string type decimal value int max_uses int used_count datetime expires_at }
```

`order_items` is the pivot between orders and products. `unit_price` keeps the price the
customer actually paid, even if the product price changes later.

---

## Development

Built feature by feature on Git branches (`feature/auth`, `feature/database`,
`feature/admin-catalog`, `feature/catalog`, `feature/cart`, `feature/ajax-cart`,
`feature/promo-codes`, `feature/sales-report`, `feature/ui-styling`, `feature/checkout`)
and merged into `main`.

I used AI assistants (Claude and Claude Code) for guidance and code generation. I reviewed,
tested and can explain every part of the code.
