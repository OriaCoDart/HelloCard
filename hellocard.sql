/**
 * @file hellocard.sql
 * @brief Database schema for HelloCard business card generator application
 * @author Oriane Barreau
 * @date 2025-11-09
 * 
 * @details
 * Complete database schema implementing a multi-tier architecture for business card management.
 * Includes user management, card templates, order processing, and invoice generation.
 * Implements referential integrity with foreign key constraints.
 * 
 * Database structure:
 * - User management (roles, accounts, addresses)
 * - Business card system (cards, templates)
 * - Order processing (orders, invoices)
 * - Email tracking and logging
 * - Security monitoring (login attempts)
 * 
 * @version 1.0
 * @since 2025-11-09
 */
-- ====================================================
-- Disable foreign key checks for clean installation
-- ====================================================
SET
    FOREIGN_KEY_CHECKS = 0;

SET
    SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

-- ====================================================
-- Drop existing tables in correct order
-- ====================================================
DROP TABLE IF EXISTS logs;

DROP TABLE IF EXISTS login_attempts;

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

-- Re-enable foreign key checks
SET
    FOREIGN_KEY_CHECKS = 1;

-- ====================================================
-- Table: mail_config
-- ====================================================
/**
 * @brief Email configuration table
 * @details Stores SMTP and email sender configuration for transactional emails
 */
CREATE TABLE
    mail_config (
        id_config INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique configuration identifier',
        no_reply_address VARCHAR(150) NOT NULL COMMENT 'No-reply email address',
        reply_to_address VARCHAR(150) NOT NULL COMMENT 'Reply-to email address',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Creation timestamp'
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Email configuration settings';

-- ====================================================
-- Table: user_role
-- ====================================================
/**
 * @brief User role definitions
 * @details Defines different access levels (Admin, User, Visitor)
 */
CREATE TABLE
    user_role (
        id_role INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique role identifier',
        role_name VARCHAR(50) NOT NULL UNIQUE COMMENT 'Role name (Admin, User, Visitor)',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Creation timestamp'
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'User role definitions';

-- ====================================================
-- Table: user_account
-- ====================================================
/**
 * @brief User account information
 * @details Main user table with authentication and GDPR compliance
 */
CREATE TABLE
    user_account (
        id_user INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique user identifier',
        first_name VARCHAR(100) NOT NULL COMMENT 'User first name',
        last_name VARCHAR(100) NOT NULL COMMENT 'User last name',
        email VARCHAR(150) NOT NULL UNIQUE COMMENT 'User email address (unique)',
        password VARCHAR(255) NOT NULL COMMENT 'Hashed password (bcrypt)',
        phone VARCHAR(20) DEFAULT NULL COMMENT 'Phone number (optional)',
        is_active TINYINT (1) DEFAULT 1 COMMENT 'Account active status',
        gdpr_consent TINYINT (1) DEFAULT 0 COMMENT 'GDPR consent flag',
        consent_date DATETIME DEFAULT NULL COMMENT 'Date of GDPR consent',
        email_verified TINYINT (1) DEFAULT 0 COMMENT 'Email verification status',
        last_login DATETIME DEFAULT NULL COMMENT 'Last login timestamp',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Account creation date',
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
        id_role INT NOT NULL COMMENT 'Foreign key to user_role',
        CONSTRAINT fk_user_role FOREIGN KEY (id_role) REFERENCES user_role (id_role) ON DELETE RESTRICT ON UPDATE CASCADE,
        INDEX idx_email (email),
        INDEX idx_role (id_role),
        INDEX idx_active (is_active)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'User account data';

-- ====================================================
-- Table: address
-- ====================================================
/**
 * @brief User address information
 * @details Stores shipping and billing addresses for order processing
 */
CREATE TABLE
    address (
        id_address INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique address identifier',
        user_id INT NOT NULL COMMENT 'Foreign key to user_account',
        street VARCHAR(150) COMMENT 'Street address',
        city VARCHAR(100) COMMENT 'City name',
        zip_code VARCHAR(20) COMMENT 'Postal code',
        country VARCHAR(100) COMMENT 'Country name',
        is_default TINYINT (1) DEFAULT 1 COMMENT 'Default address flag',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Creation timestamp',
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
        CONSTRAINT fk_address_user FOREIGN KEY (user_id) REFERENCES user_account (id_user) ON DELETE CASCADE ON UPDATE CASCADE,
        INDEX idx_user (user_id)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'User addresses';

-- ====================================================
-- Table: template
-- ====================================================
/**
 * @brief Business card design templates
 * @details Predefined templates with default styling options
 */
CREATE TABLE
    template (
        id_template INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique template identifier',
        template_name VARCHAR(100) NOT NULL COMMENT 'Template display name',
        default_format VARCHAR(50) DEFAULT '85x55' COMMENT 'Default card dimensions (mm)',
        default_image VARCHAR(255) COMMENT 'Default template image path',
        default_font VARCHAR(100) DEFAULT 'Arial' COMMENT 'Default font family',
        default_text_color VARCHAR(20) DEFAULT '#000000' COMMENT 'Default text color (hex)',
        default_background_color VARCHAR(20) DEFAULT '#FFFFFF' COMMENT 'Default background color (hex)',
        is_active TINYINT (1) DEFAULT 1 COMMENT 'Template active status',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Creation timestamp'
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Card design templates';

-- ====================================================
-- Table: business_card
-- ====================================================
/**
 * @brief Business card data
 * @details Stores user-created business cards with customization options
 */
CREATE TABLE
    business_card (
        id_card INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique card identifier',
        card_name VARCHAR(100) NOT NULL COMMENT 'Name displayed on card',
        card_title VARCHAR(200) DEFAULT NULL COMMENT 'Job title',
        card_email VARCHAR(150) DEFAULT NULL COMMENT 'Email address on card',
        card_phone VARCHAR(20) DEFAULT NULL COMMENT 'Phone number on card',
        card_website VARCHAR(255) DEFAULT NULL COMMENT 'Website URL',
        card_company VARCHAR(200) DEFAULT NULL COMMENT 'Company name',
        font VARCHAR(100) DEFAULT 'Arial' COMMENT 'Font family',
        text_color VARCHAR(20) DEFAULT '#000000' COMMENT 'Text color (hex)',
        background_color VARCHAR(20) DEFAULT '#FFFFFF' COMMENT 'Background color (hex)',
        image VARCHAR(255) DEFAULT NULL COMMENT 'Card background image path',
        logo_path TEXT DEFAULT NULL COMMENT 'Company logo path',
        social_icons TEXT COMMENT 'JSON array of social media links',
        layout VARCHAR(20) DEFAULT 'horizontal' COMMENT 'Card orientation (horizontal/vertical)',
        status ENUM ('draft', 'saved', 'ordered') DEFAULT 'draft' COMMENT 'Card status',
        price_ht DECIMAL(10, 2) DEFAULT 0.00 COMMENT 'Price excluding tax',
        view_count INT DEFAULT 0 COMMENT 'Number of times card viewed',
        download_count INT DEFAULT 0 COMMENT 'Number of downloads',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Creation timestamp',
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last update timestamp',
        id_user INT NOT NULL COMMENT 'Foreign key to user_account',
        id_template INT NOT NULL COMMENT 'Foreign key to template',
        CONSTRAINT fk_card_user FOREIGN KEY (id_user) REFERENCES user_account (id_user) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT fk_card_template FOREIGN KEY (id_template) REFERENCES template (id_template) ON DELETE RESTRICT ON UPDATE CASCADE,
        INDEX idx_user (id_user),
        INDEX idx_status (status),
        INDEX idx_created (created_at)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Business card records';

-- ====================================================
-- Table: orders
-- ====================================================
/**
 * @brief Order records
 * @details Tracks customer orders for business card printing
 */
CREATE TABLE
    orders (
        id_order INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique order identifier',
        user_id INT NOT NULL COMMENT 'Foreign key to user_account',
        card_id INT NOT NULL COMMENT 'Foreign key to business_card',
        quantity INT NOT NULL COMMENT 'Number of cards ordered',
        unit_price DECIMAL(10, 2) NOT NULL COMMENT 'Price per card',
        total_price DECIMAL(10, 2) NOT NULL COMMENT 'Total order price',
        price_ht DECIMAL(10, 2) NOT NULL COMMENT 'Price excluding tax',
        tax_amount DECIMAL(10, 2) DEFAULT 0.00 COMMENT 'Tax amount',
        status ENUM (
            'pending',
            'paid',
            'processing',
            'shipped',
            'delivered',
            'cancelled'
        ) DEFAULT 'pending' COMMENT 'Order status',
        payment_method VARCHAR(50) DEFAULT NULL COMMENT 'Payment method used',
        shipping_address TEXT DEFAULT NULL COMMENT 'Delivery address',
        order_date DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Order placement date',
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last status update',
        CONSTRAINT fk_order_user FOREIGN KEY (user_id) REFERENCES user_account (id_user) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT fk_order_card FOREIGN KEY (card_id) REFERENCES business_card (id_card) ON DELETE CASCADE ON UPDATE CASCADE,
        CONSTRAINT chk_quantity CHECK (quantity > 0),
        INDEX idx_user (user_id),
        INDEX idx_status (status),
        INDEX idx_date (order_date)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Order records';

-- ====================================================
-- Table: invoices
-- ====================================================
/**
 * @brief Invoice records
 * @details Generated invoices for completed orders (legal archiving)
 */
CREATE TABLE
    invoices (
        id_invoice INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique invoice identifier',
        invoice_number VARCHAR(50) NOT NULL UNIQUE COMMENT 'Unique invoice reference number',
        amount_ht DECIMAL(10, 2) NOT NULL COMMENT 'Amount excluding tax',
        tax_amount DECIMAL(10, 2) DEFAULT 0.00 COMMENT 'Tax amount',
        total_amount DECIMAL(10, 2) NOT NULL COMMENT 'Total amount including tax',
        pdf_path TEXT DEFAULT NULL COMMENT 'Path to generated PDF invoice',
        archived TINYINT (1) DEFAULT 0 COMMENT 'Archive status (legal requirement)',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Invoice generation date',
        user_id INT NOT NULL COMMENT 'Foreign key to user_account',
        address_id INT NOT NULL COMMENT 'Foreign key to address',
        order_id INT NOT NULL COMMENT 'Foreign key to orders',
        CONSTRAINT fk_invoice_user FOREIGN KEY (user_id) REFERENCES user_account (id_user),
        CONSTRAINT fk_invoice_address FOREIGN KEY (address_id) REFERENCES address (id_address),
        CONSTRAINT fk_invoice_order FOREIGN KEY (order_id) REFERENCES orders (id_order),
        INDEX idx_user (user_id),
        INDEX idx_invoice_number (invoice_number),
        INDEX idx_created (created_at)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Invoice records';

-- ====================================================
-- Table: sent_email
-- ====================================================
/**
 * @brief Email tracking
 * @details Logs all transactional emails sent to users
 */
CREATE TABLE
    sent_email (
        id_email INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique email record identifier',
        user_id INT NOT NULL COMMENT 'Foreign key to user_account',
        subject VARCHAR(255) COMMENT 'Email subject line',
        body TEXT COMMENT 'Email body content',
        email_type VARCHAR(50) DEFAULT 'notification' COMMENT 'Email category',
        sent_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Email sent timestamp',
        CONSTRAINT fk_email_user FOREIGN KEY (user_id) REFERENCES user_account (id_user) ON DELETE CASCADE,
        INDEX idx_user (user_id),
        INDEX idx_sent (sent_at)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Sent email tracking';

-- ====================================================
-- Table: discounts
-- ====================================================
/**
 * @brief Quantity-based discount rules
 * @details Defines bulk order discount percentages
 */
CREATE TABLE
    discounts (
        id_discount INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique discount rule identifier',
        min_quantity INT NOT NULL COMMENT 'Minimum order quantity',
        percentage DECIMAL(5, 2) NOT NULL COMMENT 'Discount percentage',
        is_active TINYINT (1) DEFAULT 1 COMMENT 'Active status',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Creation timestamp',
        CONSTRAINT chk_min_quantity CHECK (min_quantity > 0),
        CONSTRAINT chk_percentage CHECK (
            percentage > 0
            AND percentage <= 100
        )
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Discount rules';

-- ====================================================
-- Table: logs
-- ====================================================
/**
 * @brief Activity logging
 * @details Tracks user actions for security and audit purposes
 */
CREATE TABLE
    logs (
        id_log INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique log entry identifier',
        user_id INT DEFAULT NULL COMMENT 'Foreign key to user_account (nullable)',
        action VARCHAR(255) NOT NULL COMMENT 'Action performed',
        target VARCHAR(255) COMMENT 'Target entity of action',
        ip_address VARCHAR(45) DEFAULT NULL COMMENT 'User IP address',
        user_agent TEXT DEFAULT NULL COMMENT 'Browser user agent string',
        details TEXT DEFAULT NULL COMMENT 'Additional log details',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Log timestamp',
        CONSTRAINT fk_log_user FOREIGN KEY (user_id) REFERENCES user_account (id_user) ON DELETE CASCADE,
        INDEX idx_user (user_id),
        INDEX idx_action (action),
        INDEX idx_created (created_at)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Activity logs';

-- ====================================================
-- Table: login_attempts
-- ====================================================
/**
 * @brief Login attempt tracking
 * @details Monitors login attempts for brute-force protection
 */
CREATE TABLE
    login_attempts (
        id_attempt INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Unique attempt identifier',
        email VARCHAR(150) NOT NULL COMMENT 'Email address used in attempt',
        ip_address VARCHAR(45) NOT NULL COMMENT 'IP address of attempt',
        success TINYINT (1) DEFAULT 0 COMMENT 'Success flag (1=successful, 0=failed)',
        attempted_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Attempt timestamp',
        INDEX idx_email_ip (email, ip_address),
        INDEX idx_attempted (attempted_at)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci COMMENT = 'Login attempt monitoring';

-- ====================================================
-- Initial data insertion
-- ====================================================
/**
 * @brief Insert default user roles
 */
INSERT INTO
    user_role (role_name)
VALUES
    ('Admin'),
    ('User'),
    ('Visitor');

/**
 * @brief Insert admin account
 * @note Default password: admin123 (change immediately after deployment)
 * Inscrite il y a 2 mois (10 septembre 2025)
 */
INSERT INTO
    user_account (
        first_name,
        last_name,
        email,
        password,
        gdpr_consent,
        email_verified,
        is_active,
        id_role,
        created_at,
        updated_at
    )
VALUES
    (
        'Oriane',
        'Barreau',
        'contact@ecographiste.fr',
        '$2y$10$YPemHc6qhLZfYj3pLKx4iewXW5wJ5.N1bFzD.ufVLfJaYx3KGGvdG',
        1,
        1,
        1,
        1,
        '2025-09-10 10:30:00',
        '2025-09-10 10:30:00'
    );

/**
 * @brief Insert test user accounts with realistic staggered dates
 * Jean Dupont: inscrit il y a 1 mois (5 octobre 2025)
 * Alice Martin: inscrite il y a 3 semaines (20 octobre 2025)
 */
INSERT INTO
    user_account (
        first_name,
        last_name,
        email,
        password,
        gdpr_consent,
        email_verified,
        id_role,
        created_at,
        updated_at
    )
VALUES
    (
        'Jean',
        'Dupont',
        'jean@example.com',
        '$2y$10$YPemHc6qhLZfYj3pLKx4iewXW5wJ5.N1bFzD.ufVLfJaYx3KGGvdG',
        1,
        1,
        2,
        '2025-10-05 14:20:00',
        '2025-10-05 14:20:00'
    ),
    (
        'Alice',
        'Martin',
        'alice@example.com',
        '$2y$10$YPemHc6qhLZfYj3pLKx4iewXW5wJ5.N1bFzD.ufVLfJaYx3KGGvdG',
        1,
        1,
        2,
        '2025-10-20 09:15:00',
        '2025-10-20 09:15:00'
    );

(
    'Jean',
    'Dupont',
    'jean@example.com',
    '$2y$10$YPemHc6qhLZfYj3pLKx4iewXW5wJ5.N1bFzD.ufVLfJaYx3KGGvdG',
    1,
    1,
    2
),
(
    'Alice',
    'Martin',
    'alice@example.com',
    '$2y$10$YPemHc6qhLZfYj3pLKx4iewXW5wJ5.N1bFzD.ufVLfJaYx3KGGvdG',
    1,
    1,
    2
);

/**
 * @brief Insert test addresses
 */
INSERT INTO
    address (user_id, street, city, zip_code, country)
VALUES
    (
        2,
        '123 Rue de la Paix',
        'Paris',
        '75001',
        'France'
    ),
    (
        3,
        '456 Avenue des Champs',
        'Lyon',
        '69001',
        'France'
    );

/**
 * @brief Insert card templates
 */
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
    ),
    (
        'Professional',
        '85x55',
        'default3.png',
        'Helvetica',
        '#1976d2',
        '#FFFFFF'
    ),
    (
        'Elegant',
        '85x55',
        'default4.png',
        'Georgia',
        '#000000',
        '#f5f5f5'
    );

/**
 * @brief Insert test business cards
 */
INSERT INTO
    business_card (
        card_name,
        card_title,
        card_email,
        card_phone,
        card_company,
        font,
        text_color,
        background_color,
        layout,
        status,
        id_user,
        id_template
    )
VALUES
    (
        'Jean Dupont',
        'Développeur Full Stack',
        'jean.dupont@example.com',
        '+33 6 12 34 56 78',
        'TechCorp',
        'Arial',
        '#000000',
        '#FFFFFF',
        'horizontal',
        'saved',
        2,
        1
    ),
    (
        'Alice Martin',
        'Designer UX/UI',
        'alice.martin@example.com',
        '+33 7 11 22 33 44',
        'Creative Studio',
        'Roboto',
        '#1976d2',
        '#FFFFFF',
        'horizontal',
        'saved',
        3,
        3
    );

/**
 * @brief Insert email configuration
 */
INSERT INTO
    mail_config (no_reply_address, reply_to_address)
VALUES
    (
        'no-reply@hellocard.ecographiste.fr',
        'contact@ecographiste.fr'
    );

/**
 * @brief Insert discount rules
 */
INSERT INTO
    discounts (min_quantity, percentage)
VALUES
    (100, 5.00),
    (250, 10.00),
    (500, 15.00),
    (1000, 20.00);

/**
 * @brief Verification queries
 */
SELECT
    'Database installation completed successfully' AS status;

SELECT
    COUNT(*) AS user_count
FROM
    user_account;

SELECT
    COUNT(*) AS card_count
FROM
    business_card;

SELECT
    COUNT(*) AS template_count
FROM
    template;