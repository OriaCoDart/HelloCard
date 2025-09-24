-- ====================================================
-- Database : HelloCard
-- Certification DWWM Project
-- ====================================================
CREATE DATABASE IF NOT EXISTS hellocard DEFAULT CHARACTER
SET
    utf8mb4 DEFAULT COLLATE utf8mb4_general_ci;

USE hellocard;

-- ========================
-- Table: user_role
-- ========================
CREATE TABLE
    user_role (
        id_role INT AUTO_INCREMENT PRIMARY KEY,
        role_name VARCHAR(50) NOT NULL
    );

-- ========================
-- Table: user_account
-- ========================
CREATE TABLE
    user_account (
        id_user INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100) NOT NULL,
        email VARCHAR(150) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        gdpr_consent BOOLEAN DEFAULT FALSE,
        consent_date DATETIME,
        id_role INT,
        FOREIGN KEY (id_role) REFERENCES user_role (id_role)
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
        FOREIGN KEY (user_id) REFERENCES user_account (id_user)
    );

-- ========================
-- Table: template
-- ========================
CREATE TABLE
    template (
        id_template INT AUTO_INCREMENT PRIMARY KEY,
        template_name VARCHAR(100) NOT NULL,
        default_format VARCHAR(50),
        default_image VARCHAR(255),
        default_font VARCHAR(100),
        default_text_color VARCHAR(20),
        default_background_color VARCHAR(20)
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
        price_ht DECIMAL(10, 2),
        id_user INT,
        id_template INT,
        FOREIGN KEY (id_user) REFERENCES user_account (id_user),
        FOREIGN KEY (id_template) REFERENCES template (id_template)
    );

-- ========================
-- Table: orders
-- ========================
CREATE TABLE
    orders (
        id_order INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        card_id INT NOT NULL,
        quantity INT NOT NULL,
        price_ht DECIMAL(10, 2),
        status ENUM ('pending', 'paid', 'cancelled') DEFAULT 'pending',
        order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES user_account (id_user),
        FOREIGN KEY (card_id) REFERENCES business_card (id_card)
    );

-- ========================
-- Table: invoices
-- ========================
CREATE TABLE
    invoices (
        id_invoice INT AUTO_INCREMENT PRIMARY KEY,
        invoice_number VARCHAR(50) UNIQUE NOT NULL,
        amount_ht DECIMAL(10, 2),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        archived BOOLEAN DEFAULT FALSE,
        user_id INT,
        address_id INT,
        order_id INT,
        FOREIGN KEY (user_id) REFERENCES user_account (id_user),
        FOREIGN KEY (address_id) REFERENCES address (id_address),
        FOREIGN KEY (order_id) REFERENCES orders (id_order)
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
        FOREIGN KEY (user_id) REFERENCES user_account (id_user)
    );

-- ========================
-- Table: discounts
-- ========================
CREATE TABLE
    discounts (
        id_discount INT AUTO_INCREMENT PRIMARY KEY,
        min_quantity INT NOT NULL,
        percentage DECIMAL(5, 2) NOT NULL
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
        FOREIGN KEY (user_id) REFERENCES user_account (id_user)
    );