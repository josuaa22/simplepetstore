-- =============================================================
-- Simple Pet Store — Database Schema
-- =============================================================
-- Design proposal for review.
-- Target RDBMS : MySQL 8.0+ / MariaDB 10.5+
-- Character set: utf8mb4 / utf8mb4_unicode_ci
-- =============================================================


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
    id         INT UNSIGNED      NOT NULL AUTO_INCREMENT,
    order_id   INT UNSIGNED      NOT NULL,
    item_type  ENUM('pet', 'product') NOT NULL,
    pet_id     INT UNSIGNED,
    product_id INT UNSIGNED,
    quantity   SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2)     NOT NULL,
    created_at DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,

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

    -- Ensure exactly one of pet_id / product_id is set, matching item_type
    CONSTRAINT chk_order_items_single_ref
        CHECK (
            (item_type = 'pet'     AND pet_id     IS NOT NULL AND product_id IS NULL) OR
            (item_type = 'product' AND product_id IS NOT NULL AND pet_id     IS NULL)
        )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
