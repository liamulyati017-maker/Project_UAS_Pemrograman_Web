DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;

CREATE TABLE orders (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT          NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    phone         VARCHAR(20)  NOT NULL,
    address       VARCHAR(255) NOT NULL,
    total         BIGINT UNSIGNED NOT NULL,
    status        VARCHAR(30)  NOT NULL,
    created_at    DATETIME     NOT NULL,
    pay_before    DATETIME     NOT NULL,
    paid_at       DATETIME     NULL
);

CREATE TABLE order_items (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    order_id     INT          NOT NULL,
    product_id   INT          NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    price        INT UNSIGNED NOT NULL,
    qty          INT UNSIGNED NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE
);
