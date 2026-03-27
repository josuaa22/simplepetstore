# Pet Store — Database Schema Design

> **Status: Design for Review — No migrations have been implemented yet.**

---

## Entity Relationship Diagram

```
+------------------+          +------------------+
|   categories     |          |     products      |
+------------------+          +------------------+
| PK id            |          | PK id            |
|    name          |          |    name          |
|    description   |          |    description   |
|    created_at    |          |    price         |
|    updated_at    |          |    stock_quantity |
+------------------+          |    image_url     |
        |                     |    created_at    |
        | 1                   |    updated_at    |
        |                     +------------------+
        | M                            |
+------------------+                  | M (via order_items)
|      pets        |                  |
+------------------+          +------------------+
| PK id            |          |   order_items    |
| FK category_id   |----------| PK id            |
|    name          |  1     M | FK order_id      |
|    breed         |          | FK pet_id (null) |
|    age_years     |          | FK product_id(null)|
|    age_months    |          |    item_type     |
|    gender        |          |    quantity      |
|    price         |          |    unit_price    |
|    description   |          |    created_at    |
|    status        |          +------------------+
|    image_url     |                  |
|    created_at    |                  | M
|    updated_at    |                  |
+------------------+          +------------------+
                              |      orders      |
+------------------+          +------------------+
|      users       |----------| PK id            |
+------------------+  1     M | FK user_id       |
| PK id            |          |    order_date    |
|    username      |          |    status        |
|    email         |          |    total_amount  |
|    password_hash |          |    shipping_addr |
|    role          |          |    notes         |
|    first_name    |          |    created_at    |
|    last_name     |          |    updated_at    |
|    phone         |          +------------------+
|    address       |
|    created_at    |
|    updated_at    |
+------------------+
```

**Relationships:**

| From | Relationship | To |
|---|---|---|
| `pets` → `categories` | Many-to-One | Each pet belongs to one category |
| `orders` → `users` | Many-to-One | Each order is placed by one user |
| `order_items` → `orders` | Many-to-One | Each order has one or more items |
| `order_items` → `pets` | Many-to-One (nullable) | An item can reference a pet |
| `order_items` → `products` | Many-to-One (nullable) | An item can reference a product |

---

## SQL CREATE TABLE Statements

```sql
-- =============================================================
-- Table: categories
-- Purpose: Groups pets by type (Dog, Cat, Bird, Fish, etc.)
-- =============================================================
CREATE TABLE categories (
    id          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    name        VARCHAR(50)      NOT NULL,
    description TEXT,
    created_at  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =============================================================
-- Table: pets
-- Purpose: Stores individual pets available in the store
-- =============================================================
CREATE TABLE pets (
    id          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    category_id INT UNSIGNED     NOT NULL,
    name        VARCHAR(100)     NOT NULL,
    breed       VARCHAR(100),
    age_years   TINYINT UNSIGNED,
    age_months  TINYINT UNSIGNED,
    gender      ENUM('male', 'female', 'unknown') NOT NULL DEFAULT 'unknown',
    price       DECIMAL(10,2),
    description TEXT,
    status      ENUM('available', 'pending', 'sold', 'adopted') NOT NULL DEFAULT 'available',
    image_url   VARCHAR(255),
    created_at  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    KEY idx_pets_category_id (category_id),
    KEY idx_pets_status      (status),

    CONSTRAINT fk_pets_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =============================================================
-- Table: products
-- Purpose: Accessories and supplies sold alongside pets
-- =============================================================
CREATE TABLE products (
    id             INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    name           VARCHAR(150)     NOT NULL,
    description    TEXT,
    price          DECIMAL(10,2)    NOT NULL,
    stock_quantity INT UNSIGNED     NOT NULL DEFAULT 0,
    image_url      VARCHAR(255),
    created_at     DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    KEY idx_products_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =============================================================
-- Table: users
-- Purpose: Registered customers and admin accounts
-- =============================================================
CREATE TABLE users (
    id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    username      VARCHAR(50)   NOT NULL,
    email         VARCHAR(150)  NOT NULL,
    password_hash VARCHAR(255)  NOT NULL,
    role          ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    first_name    VARCHAR(80),
    last_name     VARCHAR(80),
    phone         VARCHAR(20),
    address       TEXT,
    created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email    (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =============================================================
-- Table: orders
-- Purpose: Purchase orders placed by customers
-- =============================================================
CREATE TABLE orders (
    id               INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    user_id          INT UNSIGNED  NOT NULL,
    order_date       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status           ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled')
                                   NOT NULL DEFAULT 'pending',
    total_amount     DECIMAL(10,2) NOT NULL,
    shipping_address TEXT,
    notes            TEXT,
    created_at       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    KEY idx_orders_user_id (user_id),
    KEY idx_orders_status  (status),

    CONSTRAINT fk_orders_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =============================================================
-- Table: order_items
-- Purpose: Individual line items within an order.
--          Each row references either a pet OR a product
--          (item_type distinguishes which FK is populated).
-- =============================================================
CREATE TABLE order_items (
    id         INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    order_id   INT UNSIGNED     NOT NULL,
    item_type  ENUM('pet', 'product') NOT NULL,
    pet_id     INT UNSIGNED,
    product_id INT UNSIGNED,
    quantity   SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2)    NOT NULL,
    created_at DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    KEY idx_order_items_order_id   (order_id),
    KEY idx_order_items_pet_id     (pet_id),
    KEY idx_order_items_product_id (product_id),

    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id)   REFERENCES orders(id)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT fk_order_items_pet
        FOREIGN KEY (pet_id)     REFERENCES pets(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT fk_order_items_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    -- Ensure exactly one of pet_id / product_id is set
    CONSTRAINT chk_order_items_single_ref
        CHECK (
            (item_type = 'pet'     AND pet_id     IS NOT NULL AND product_id IS NULL) OR
            (item_type = 'product' AND product_id IS NOT NULL AND pet_id     IS NULL)
        )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## Design Notes

### `categories`
- Simple lookup table; pets reference it via `category_id`.
- Example rows: `(1, 'Dog')`, `(2, 'Cat')`, `(3, 'Bird')`, `(4, 'Fish')`.

### `pets`
- `age_years` + `age_months` split gives fine-grained age without floating-point issues.
- `status` drives storefront availability logic:
  - `available` → shown for purchase/adoption.
  - `pending` → reserved but not yet paid.
  - `sold` / `adopted` → removed from the active listing.
- `price` is nullable to allow "contact us" / donation-only pets.

### `products`
- Separate from pets; represents accessories (food, toys, cages, leashes, etc.).
- `stock_quantity` should be decremented transactionally when an order is confirmed.

### `users`
- `password_hash` stores a bcrypt/Argon2 hash — **never a plaintext password**.
- `role` enum keeps auth simple; expand to a `roles` table if RBAC is needed later.
- `username` and `email` are both uniquely indexed for login flexibility.

### `orders`
- `total_amount` stores the computed total at purchase time (snapshot pricing).
- `shipping_address` is denormalised here intentionally so order history is not affected when a user updates their profile address.

### `order_items`
- A single order can mix pets and products.
- The `CHECK` constraint enforces that exactly one of `pet_id` / `product_id` is populated, matching `item_type`.
- `unit_price` is a snapshot of the price at the time of purchase (price may change later).
- `quantity` for pets would normally be `1`, but the column allows for products sold in bulk.

---

*This document is a design proposal. Implementation via CodeIgniter 4 migrations will follow after approval.*
