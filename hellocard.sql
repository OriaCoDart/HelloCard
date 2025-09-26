-- ====================================================
-- Database : HelloCard
-- Certification DWWM Project
-- ====================================================
-- This SQL script creates the database schema for the HelloCard application.
-- It includes tables for user management, business cards, orders, invoices,
-- email tracking, discounts, and logs.
-- Initial data is also inserted for roles, an admin user, templates, and mail config.
-- ========================
-- Drop existing tables (in correct order to respect foreign keys)
-- ========================
DROP TABLE IF EXISTS logs;

DROP TABLE IF EXISTS sent_email;

DROP TABLE IF EXISTS invoices;

DROP TABLE IF EXISTS orders;

DROP TABLE IF EXISTS business_card;

DROP TABLE IF EXISTS template;

DROP TABLE IF EXISTS address;

DROP TABLE IF EXISTS user_account;

DROP TABLE IF EXISTS user_role;

DROP TABLE IF EXISTS discounts;

DROP TABLE IF EXISTS mail_config;

-- ========================
-- Table: mail_config
-- ========================
CREATE TABLE
    mail_config (
        id_config INT AUTO_INCREMENT PRIMARY KEY,
        no_reply_address VARCHAR(150) NOT NULL,
        reply_to_address VARCHAR(150) NOT NULL
    );

-- ========================
-- Table: user_role
-- ========================
CREATE TABLE
    user_role (
        id_role INT AUTO_INCREMENT PRIMARY KEY,
        role_name VARCHAR(50) NOT NULL UNIQUE
    );

-- ========================
-- Table: user_account
-- ========================
CREATE TABLE
    user_account (
        id_user INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        gdpr_consent TINYINT (1) DEFAULT 0,
        consent_date DATETIME DEFAULT CURRENT_TIMESTAMP,
        id_role INT NOT NULL,
        CONSTRAINT fk_user_role FOREIGN KEY (id_role) REFERENCES user_role (id_role) ON DELETE RESTRICT ON UPDATE CASCADE
    );

-- ========================
-- Table: address
-- ========================
CREATE TABLE
    address (
        id_address INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        street VARCHAR(150),
        city VARCHAR(100),
        zip_code VARCHAR(20),
        country VARCHAR(100),
        CONSTRAINT fk_address_user FOREIGN KEY (user_id) REFERENCES user_account (id_user) ON DELETE CASCADE ON UPDATE CASCADE
    );

-- ========================
-- Table: template
-- ========================
CREATE TABLE
    template (
        id_template INT AUTO_INCREMENT PRIMARY KEY,
        template_name VARCHAR(100) NOT NULL,
        default_format VARCHAR(50) DEFAULT '85x55',
        default_image VARCHAR(255),
        default_font VARCHAR(100) DEFAULT 'Arial',
        default_text_color VARCHAR(20) DEFAULT '#000000',
        default_background_color VARCHAR(20) DEFAULT '#FFFFFF'
    );

-- ========================
-- Table: business_card
-- ========================
CREATE TABLE
    business_card (
        id_card INT AUTO_INCREMENT PRIMARY KEY,
        card_name VARCHAR(100) NOT NULL,
        font VARCHAR(100),
        text_color VARCHAR(20),
        background_color VARCHAR(20),
        image VARCHAR(255),
        social_icons TEXT,
        status ENUM ('draft', 'saved', 'ordered') DEFAULT 'draft',
        price_ht DECIMAL(10, 2) DEFAULT 0.00,
        id_user INT NOT NULL,
        id_template INT NOT NULL,
        CONSTRAINT fk_card_user FOREIGN KEY (id_user) REFERENCES user_account (id_user) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT fk_card_template FOREIGN KEY (id_template) REFERENCES template (id_template) ON DELETE RESTRICT ON UPDATE CASCADE
    );

-- ========================
-- Table: orders
-- ========================
CREATE TABLE
    orders (
        id_order INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        card_id INT NOT NULL,
        quantity INT NOT NULL CHECK (quantity > 0),
        price_ht DECIMAL(10, 2) NOT NULL,
        status ENUM ('pending', 'paid', 'cancelled') DEFAULT 'pending',
        order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_order_user FOREIGN KEY (user_id) REFERENCES user_account (id_user) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT fk_order_card FOREIGN KEY (card_id) REFERENCES business_card (id_card) ON DELETE CASCADE ON UPDATE CASCADE
    );

-- ========================
-- Table: invoices
-- ========================
CREATE TABLE
    invoices (
        id_invoice INT AUTO_INCREMENT PRIMARY KEY,
        invoice_number VARCHAR(50) NOT NULL UNIQUE,
        amount_ht DECIMAL(10, 2) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        archived TINYINT (1) DEFAULT 0,
        user_id INT NOT NULL,
        address_id INT NOT NULL,
        order_id INT NOT NULL,
        CONSTRAINT fk_invoice_user FOREIGN KEY (user_id) REFERENCES user_account (id_user),
        CONSTRAINT fk_invoice_address FOREIGN KEY (address_id) REFERENCES address (id_address),
        CONSTRAINT fk_invoice_order FOREIGN KEY (order_id) REFERENCES orders (id_order)
    );

-- ========================
-- Table: sent_email
-- ========================
CREATE TABLE
    sent_email (
        id_email INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        subject VARCHAR(255),
        body TEXT,
        sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_email_user FOREIGN KEY (user_id) REFERENCES user_account (id_user) ON DELETE CASCADE
    );

-- ========================
-- Table: discounts
-- ========================
CREATE TABLE
    discounts (
        id_discount INT AUTO_INCREMENT PRIMARY KEY,
        min_quantity INT NOT NULL CHECK (min_quantity > 0),
        percentage DECIMAL(5, 2) NOT NULL CHECK (
            percentage > 0
            AND percentage <= 100
        )
    );

-- ========================
-- Table: logs
-- ========================
CREATE TABLE
    logs (
        id_log INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        action VARCHAR(255) NOT NULL,
        target VARCHAR(255),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_log_user FOREIGN KEY (user_id) REFERENCES user_account (id_user) ON DELETE CASCADE
    );

-- ========================
-- Initial data
-- ========================
-- Roles
INSERT INTO
    user_role (role_name)
VALUES
    ('Admin'),
    ('User'),
    ('Visitor');

-- Users
INSERT INTO
    user_account (
        first_name,
        last_name,
        email,
        password,
        gdpr_consent,
        id_role
    )
VALUES
    (
        'Oriane',
        'Barreau',
        'contact@ecographiste.fr',
        'password_hash',
        1,
        1
    ),
    (
        'Jean',
        'Dupont',
        'jean@example.com',
        'password_hash',
        1,
        2
    );

-- Templates
INSERT INTO
    template (
        template_name,
        default_format,
        default_image,
        default_font,
        default_text_color,
        default_background_color
    )
VALUES
    (
        'Minimal',
        '85x55',
        'default1.png',
        'Arial',
        '#000000',
        '#FFFFFF'
    ),
    (
        'Colorful',
        '55x85',
        'default2.png',
        'Roboto',
        '#FFFFFF',
        '#0000FF'
    );

-- Mail config
INSERT INTO
    mail_config (no_reply_address, reply_to_address)
VALUES
    (
        'no-reply@hellocard.ecographiste.fr',
        'contact@ecographiste.fr'
    );