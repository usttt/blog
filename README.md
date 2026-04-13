# PHP Blog (No Framework)

Simple blog system built with **pure PHP (no frameworks)** using MVC-like architecture.

---

## 🧰 Tech Stack

- PHP 8.1+
- MySQL
- Smarty template engine
- Vanilla PHP (no frameworks)
- Composer

---

## 📌 Features

- Categories & Posts (Many-to-Many)
- Pagination
- Sorting (by date / views)
- Post views counter
- Related posts
- Seeder for demo data
- Simple MVC structure

---


---

## 🗄 Database Schema

```sql
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    description TEXT
);

CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    description TEXT,
    content TEXT,
    image VARCHAR(255),
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE post_category (
    post_id INT,
    category_id INT,
    PRIMARY KEY(post_id, category_id),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);
