-- Hotel Management System Database Schema
-- Database: hotel_managemet

CREATE DATABASE IF NOT EXISTS `hotel_managemet` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `hotel_managemet`;

-- =====================================================
-- ROLES & PERMISSIONS
-- =====================================================

CREATE TABLE `roles` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL UNIQUE,
    `slug` VARCHAR(50) NOT NULL UNIQUE,
    `description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `permissions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `module` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `role_permissions` (
    `role_id` INT UNSIGNED NOT NULL,
    `permission_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`role_id`, `permission_id`),
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`permission_id`) REFERENCES `permissions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- USERS
-- =====================================================

CREATE TABLE `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `role_id` INT UNSIGNED NOT NULL,
    `employee_id` INT UNSIGNED NULL,
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `phone` VARCHAR(20),
    `password` VARCHAR(255) NOT NULL,
    `avatar` VARCHAR(255),
    `remember_token` VARCHAR(100),
    `reset_token` VARCHAR(100),
    `reset_token_expires` DATETIME,
    `status` ENUM('active','inactive','suspended') DEFAULT 'active',
    `last_login` DATETIME,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`),
    INDEX `idx_users_email` (`email`),
    INDEX `idx_users_status` (`status`)
) ENGINE=InnoDB;

-- =====================================================
-- SETTINGS
-- =====================================================

CREATE TABLE `settings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(100) NOT NULL UNIQUE,
    `setting_value` TEXT,
    `setting_group` VARCHAR(50) DEFAULT 'general',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- ROOM MANAGEMENT
-- =====================================================

CREATE TABLE `room_categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `room_types` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `base_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `capacity` INT UNSIGNED NOT NULL DEFAULT 1,
    `bed_type` VARCHAR(50),
    `size_sqm` DECIMAL(8,2),
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `room_categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `amenities` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `icon` VARCHAR(50),
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `rooms` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `room_type_id` INT UNSIGNED NOT NULL,
    `room_number` VARCHAR(20) NOT NULL UNIQUE,
    `floor` INT DEFAULT 1,
    `price` DECIMAL(10,2) NOT NULL,
    `capacity` INT UNSIGNED NOT NULL DEFAULT 1,
    `description` TEXT,
    `status` ENUM('available','booked','occupied','maintenance','cleaning') DEFAULT 'available',
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`room_type_id`) REFERENCES `room_types`(`id`),
    INDEX `idx_rooms_status` (`status`),
    INDEX `idx_rooms_number` (`room_number`)
) ENGINE=InnoDB;

CREATE TABLE `room_amenities` (
    `room_id` INT UNSIGNED NOT NULL,
    `amenity_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`room_id`, `amenity_id`),
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`amenity_id`) REFERENCES `amenities`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `room_images` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `room_id` INT UNSIGNED NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `is_primary` TINYINT(1) DEFAULT 0,
    `sort_order` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- CUSTOMERS
-- =====================================================

CREATE TABLE `customers` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `gender` ENUM('male','female','other') DEFAULT 'male',
    `email` VARCHAR(150),
    `phone` VARCHAR(20) NOT NULL,
    `national_id` VARCHAR(50),
    `passport_number` VARCHAR(50),
    `address` TEXT,
    `city` VARCHAR(100),
    `country` VARCHAR(100),
    `emergency_contact_name` VARCHAR(150),
    `emergency_contact_phone` VARCHAR(20),
    `notes` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_customers_email` (`email`),
    INDEX `idx_customers_phone` (`phone`)
) ENGINE=InnoDB;

-- =====================================================
-- BOOKINGS
-- =====================================================

CREATE TABLE `bookings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `booking_code` VARCHAR(30) NOT NULL UNIQUE,
    `customer_id` INT UNSIGNED NOT NULL,
    `room_id` INT UNSIGNED,
    `booking_type` ENUM('online','walk_in','phone','agent') DEFAULT 'walk_in',
    `check_in_date` DATE NOT NULL,
    `check_out_date` DATE NOT NULL,
    `adults` INT UNSIGNED DEFAULT 1,
    `children` INT UNSIGNED DEFAULT 0,
    `total_nights` INT UNSIGNED NOT NULL DEFAULT 1,
    `room_rate` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `subtotal` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `tax_amount` DECIMAL(10,2) DEFAULT 0.00,
    `discount_amount` DECIMAL(10,2) DEFAULT 0.00,
    `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `paid_amount` DECIMAL(10,2) DEFAULT 0.00,
    `payment_status` ENUM('unpaid','partial','paid','refunded') DEFAULT 'unpaid',
    `status` ENUM('pending','confirmed','checked_in','checked_out','cancelled') DEFAULT 'pending',
    `special_requests` TEXT,
    `cancelled_reason` TEXT,
    `cancelled_at` DATETIME,
    `checked_in_at` DATETIME,
    `checked_out_at` DATETIME,
    `created_by` INT UNSIGNED,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`),
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_bookings_code` (`booking_code`),
    INDEX `idx_bookings_status` (`status`),
    INDEX `idx_bookings_dates` (`check_in_date`, `check_out_date`)
) ENGINE=InnoDB;

CREATE TABLE `booking_details` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `booking_id` INT UNSIGNED NOT NULL,
    `room_id` INT UNSIGNED NOT NULL,
    `check_in_date` DATE NOT NULL,
    `check_out_date` DATE NOT NULL,
    `nights` INT UNSIGNED NOT NULL,
    `rate` DECIMAL(10,2) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`)
) ENGINE=InnoDB;

-- =====================================================
-- BILLING & PAYMENTS
-- =====================================================

CREATE TABLE `invoices` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `invoice_number` VARCHAR(30) NOT NULL UNIQUE,
    `booking_id` INT UNSIGNED,
    `customer_id` INT UNSIGNED NOT NULL,
    `invoice_type` ENUM('booking','restaurant','laundry','other') DEFAULT 'booking',
    `subtotal` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `tax_amount` DECIMAL(10,2) DEFAULT 0.00,
    `discount_amount` DECIMAL(10,2) DEFAULT 0.00,
    `damage_charges` DECIMAL(10,2) DEFAULT 0.00,
    `additional_charges` DECIMAL(10,2) DEFAULT 0.00,
    `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `paid_amount` DECIMAL(10,2) DEFAULT 0.00,
    `balance` DECIMAL(10,2) DEFAULT 0.00,
    `status` ENUM('draft','sent','paid','partial','overdue','cancelled') DEFAULT 'draft',
    `notes` TEXT,
    `due_date` DATE,
    `issued_at` DATETIME,
    `created_by` INT UNSIGNED,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`),
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_invoices_number` (`invoice_number`),
    INDEX `idx_invoices_status` (`status`)
) ENGINE=InnoDB;

CREATE TABLE `invoice_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `invoice_id` INT UNSIGNED NOT NULL,
    `description` VARCHAR(255) NOT NULL,
    `quantity` INT UNSIGNED DEFAULT 1,
    `unit_price` DECIMAL(10,2) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`invoice_id`) REFERENCES `invoices`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `payments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `payment_code` VARCHAR(30) NOT NULL UNIQUE,
    `invoice_id` INT UNSIGNED,
    `booking_id` INT UNSIGNED,
    `customer_id` INT UNSIGNED NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `payment_method` ENUM('cash','credit_card','debit_card','mobile_money','bank_transfer') NOT NULL,
    `transaction_ref` VARCHAR(100),
    `notes` TEXT,
    `received_by` INT UNSIGNED,
    `paid_at` DATETIME NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`invoice_id`) REFERENCES `invoices`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`),
    FOREIGN KEY (`received_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_payments_method` (`payment_method`)
) ENGINE=InnoDB;

CREATE TABLE `expenses` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category` VARCHAR(100) NOT NULL,
    `description` TEXT NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `expense_date` DATE NOT NULL,
    `payment_method` VARCHAR(50),
    `receipt_path` VARCHAR(255),
    `approved_by` INT UNSIGNED,
    `created_by` INT UNSIGNED,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- EMPLOYEES
-- =====================================================

CREATE TABLE `departments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `employees` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `department_id` INT UNSIGNED,
    `employee_code` VARCHAR(20) NOT NULL UNIQUE,
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150),
    `phone` VARCHAR(20) NOT NULL,
    `gender` ENUM('male','female','other') DEFAULT 'male',
    `date_of_birth` DATE,
    `address` TEXT,
    `position` VARCHAR(100),
    `salary` DECIMAL(10,2) DEFAULT 0.00,
    `hire_date` DATE NOT NULL,
    `termination_date` DATE,
    `emergency_contact` VARCHAR(150),
    `status` ENUM('active','inactive','terminated') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL,
    INDEX `idx_employees_code` (`employee_code`)
) ENGINE=InnoDB;

CREATE TABLE `attendance` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `employee_id` INT UNSIGNED NOT NULL,
    `date` DATE NOT NULL,
    `check_in` TIME,
    `check_out` TIME,
    `status` ENUM('present','absent','late','half_day','leave') DEFAULT 'present',
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`employee_id`) REFERENCES `employees`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `uk_attendance` (`employee_id`, `date`)
) ENGINE=InnoDB;

-- =====================================================
-- HOUSEKEEPING & MAINTENANCE
-- =====================================================

CREATE TABLE `housekeeping` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `room_id` INT UNSIGNED NOT NULL,
    `assigned_to` INT UNSIGNED,
    `task_type` ENUM('cleaning','inspection','turndown','deep_clean') DEFAULT 'cleaning',
    `priority` ENUM('low','medium','high','urgent') DEFAULT 'medium',
    `status` ENUM('pending','in_progress','completed','cancelled') DEFAULT 'pending',
    `scheduled_date` DATE NOT NULL,
    `completed_at` DATETIME,
    `notes` TEXT,
    `created_by` INT UNSIGNED,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`assigned_to`) REFERENCES `employees`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `maintenance` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `room_id` INT UNSIGNED,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT,
    `priority` ENUM('low','medium','high','urgent') DEFAULT 'medium',
    `status` ENUM('pending','in_progress','completed','cancelled') DEFAULT 'pending',
    `assigned_to` INT UNSIGNED,
    `reported_by` INT UNSIGNED,
    `cost` DECIMAL(10,2) DEFAULT 0.00,
    `completed_at` DATETIME,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`assigned_to`) REFERENCES `employees`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`reported_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- RESTAURANT
-- =====================================================

CREATE TABLE `menu_categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `sort_order` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `menu_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `description` TEXT,
    `price` DECIMAL(10,2) NOT NULL,
    `image` VARCHAR(255),
    `is_available` TINYINT(1) DEFAULT 1,
    `preparation_time` INT DEFAULT 15,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `menu_categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE `restaurant_orders` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_code` VARCHAR(30) NOT NULL UNIQUE,
    `booking_id` INT UNSIGNED,
    `customer_id` INT UNSIGNED,
    `room_id` INT UNSIGNED,
    `table_number` VARCHAR(10),
    `subtotal` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `tax_amount` DECIMAL(10,2) DEFAULT 0.00,
    `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `status` ENUM('pending','preparing','ready','served','cancelled') DEFAULT 'pending',
    `kitchen_status` ENUM('queued','cooking','ready','served') DEFAULT 'queued',
    `notes` TEXT,
    `served_by` INT UNSIGNED,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`served_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `restaurant_order_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT UNSIGNED NOT NULL,
    `menu_item_id` INT UNSIGNED NOT NULL,
    `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
    `unit_price` DECIMAL(10,2) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `special_instructions` TEXT,
    `status` ENUM('pending','preparing','ready','served') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`order_id`) REFERENCES `restaurant_orders`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items`(`id`)
) ENGINE=InnoDB;

-- =====================================================
-- LAUNDRY
-- =====================================================

CREATE TABLE `laundry_services` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `price` DECIMAL(10,2) NOT NULL,
    `unit` VARCHAR(20) DEFAULT 'piece',
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `laundry` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `order_code` VARCHAR(30) NOT NULL UNIQUE,
    `booking_id` INT UNSIGNED,
    `customer_id` INT UNSIGNED NOT NULL,
    `room_id` INT UNSIGNED,
    `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `status` ENUM('pending','in_progress','ready','delivered','cancelled') DEFAULT 'pending',
    `pickup_date` DATETIME,
    `delivery_date` DATETIME,
    `notes` TEXT,
    `created_by` INT UNSIGNED,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`),
    FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `laundry_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `laundry_id` INT UNSIGNED NOT NULL,
    `service_id` INT UNSIGNED NOT NULL,
    `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
    `unit_price` DECIMAL(10,2) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`laundry_id`) REFERENCES `laundry`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`service_id`) REFERENCES `laundry_services`(`id`)
) ENGINE=InnoDB;

-- =====================================================
-- INVENTORY
-- =====================================================

CREATE TABLE `suppliers` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `contact_person` VARCHAR(100),
    `email` VARCHAR(150),
    `phone` VARCHAR(20),
    `address` TEXT,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `inventory_categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `type` ENUM('food','cleaning','room_supplies','assets','other') DEFAULT 'other',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `inventory` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `sku` VARCHAR(50) UNIQUE,
    `description` TEXT,
    `quantity` INT NOT NULL DEFAULT 0,
    `unit` VARCHAR(20) DEFAULT 'piece',
    `reorder_level` INT DEFAULT 10,
    `unit_cost` DECIMAL(10,2) DEFAULT 0.00,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `inventory_categories`(`id`),
    INDEX `idx_inventory_sku` (`sku`)
) ENGINE=InnoDB;

CREATE TABLE `purchases` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `purchase_code` VARCHAR(30) NOT NULL UNIQUE,
    `supplier_id` INT UNSIGNED NOT NULL,
    `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `status` ENUM('pending','ordered','received','cancelled') DEFAULT 'pending',
    `order_date` DATE NOT NULL,
    `received_date` DATE,
    `notes` TEXT,
    `created_by` INT UNSIGNED,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`),
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE `purchase_items` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `purchase_id` INT UNSIGNED NOT NULL,
    `inventory_id` INT UNSIGNED NOT NULL,
    `quantity` INT NOT NULL,
    `unit_cost` DECIMAL(10,2) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (`purchase_id`) REFERENCES `purchases`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`inventory_id`) REFERENCES `inventory`(`id`)
) ENGINE=InnoDB;

-- =====================================================
-- NOTIFICATIONS & AUDIT
-- =====================================================

CREATE TABLE `notifications` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED,
    `customer_id` INT UNSIGNED,
    `type` VARCHAR(50) NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `message` TEXT NOT NULL,
    `channel` ENUM('system','email','sms') DEFAULT 'system',
    `is_read` TINYINT(1) DEFAULT 0,
    `sent_at` DATETIME,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE,
    INDEX `idx_notifications_read` (`is_read`)
) ENGINE=InnoDB;

CREATE TABLE `audit_logs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED,
    `action` VARCHAR(50) NOT NULL,
    `module` VARCHAR(50) NOT NULL,
    `description` TEXT,
    `record_id` INT UNSIGNED,
    `ip_address` VARCHAR(45),
    `user_agent` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_audit_module` (`module`),
    INDEX `idx_audit_created` (`created_at`)
) ENGINE=InnoDB;

-- =====================================================
-- SEED DATA
-- =====================================================

-- Roles
INSERT INTO `roles` (`name`, `slug`, `description`) VALUES
('Super Admin', 'super_admin', 'Full system access'),
('Admin', 'admin', 'Hotel administrator'),
('Receptionist', 'receptionist', 'Front desk operations'),
('Accountant', 'accountant', 'Financial operations'),
('Housekeeping', 'housekeeping', 'Cleaning and maintenance'),
('Customer', 'customer', 'Hotel guest');

-- Permissions
INSERT INTO `permissions` (`name`, `slug`, `module`) VALUES
('View Dashboard', 'view_dashboard', 'dashboard'),
('Manage Users', 'manage_users', 'users'),
('Manage Rooms', 'manage_rooms', 'rooms'),
('Manage Bookings', 'manage_bookings', 'bookings'),
('Manage Customers', 'manage_customers', 'customers'),
('Check In', 'check_in', 'checkin'),
('Check Out', 'check_out', 'checkout'),
('Manage Billing', 'manage_billing', 'billing'),
('Manage Restaurant', 'manage_restaurant', 'restaurant'),
('Manage Laundry', 'manage_laundry', 'laundry'),
('Manage Housekeeping', 'manage_housekeeping', 'housekeeping'),
('Manage Employees', 'manage_employees', 'employees'),
('Manage Inventory', 'manage_inventory', 'inventory'),
('View Reports', 'view_reports', 'reports'),
('Manage Settings', 'manage_settings', 'settings');

-- Super Admin gets all permissions
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 1, id FROM `permissions`;

-- Admin permissions
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 2, id FROM `permissions` WHERE slug != 'manage_settings';

-- Receptionist permissions
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 3, id FROM `permissions` WHERE slug IN (
    'view_dashboard', 'manage_bookings', 'manage_customers', 'check_in', 'check_out', 'manage_billing'
);

-- Default Super Admin user (password: admin123)
INSERT INTO `users` (`role_id`, `first_name`, `last_name`, `email`, `phone`, `password`, `status`) VALUES
(1, 'Super', 'Admin', 'admin@hotel.com', '1234567890', '$2y$10$KvBlrkzcuRT32OgH4kTu4ebPe6MuS5Zf1EgjvcIX6N7YIoWxmwbvq', 'active');

-- Departments
INSERT INTO `departments` (`name`, `description`) VALUES
('Front Office', 'Reception and guest services'),
('Housekeeping', 'Room cleaning and maintenance'),
('Food & Beverage', 'Restaurant and kitchen'),
('Finance', 'Accounting and billing'),
('Human Resources', 'Employee management'),
('Maintenance', 'Building and equipment maintenance');

-- Room Categories
INSERT INTO `room_categories` (`name`, `description`) VALUES
('Standard', 'Comfortable standard rooms'),
('Deluxe', 'Spacious deluxe rooms with premium amenities'),
('Suite', 'Luxury suites with separate living areas'),
('Presidential', 'Top-tier presidential suites');

-- Room Types
INSERT INTO `room_types` (`category_id`, `name`, `description`, `base_price`, `capacity`, `bed_type`, `size_sqm`) VALUES
(1, 'Standard Single', 'Cozy single room', 80.00, 1, 'Single', 20.00),
(1, 'Standard Double', 'Comfortable double room', 120.00, 2, 'Double', 25.00),
(2, 'Deluxe King', 'Spacious king room', 180.00, 2, 'King', 35.00),
(2, 'Deluxe Twin', 'Twin bed deluxe room', 160.00, 2, 'Twin', 32.00),
(3, 'Junior Suite', 'Suite with living area', 280.00, 3, 'King', 50.00),
(4, 'Presidential Suite', 'Ultimate luxury experience', 500.00, 4, 'King', 80.00);

-- Amenities
INSERT INTO `amenities` (`name`, `icon`) VALUES
('WiFi', 'wifi'),
('Air Conditioning', 'snow'),
('TV', 'tv'),
('Mini Bar', 'cup-straw'),
('Safe', 'lock'),
('Balcony', 'door-open'),
('Bathtub', 'droplet'),
('Room Service', 'bell'),
('Coffee Maker', 'cup-hot'),
('Iron', 'scissors');

-- Sample Rooms
INSERT INTO `rooms` (`room_type_id`, `room_number`, `floor`, `price`, `capacity`, `status`) VALUES
(1, '101', 1, 80.00, 1, 'available'),
(1, '102', 1, 80.00, 1, 'available'),
(2, '103', 1, 120.00, 2, 'available'),
(2, '104', 1, 120.00, 2, 'available'),
(3, '201', 2, 180.00, 2, 'available'),
(3, '202', 2, 180.00, 2, 'available'),
(4, '203', 2, 160.00, 2, 'available'),
(5, '301', 3, 280.00, 3, 'available'),
(6, '401', 4, 500.00, 4, 'available');

-- Room Images (Unsplash)
INSERT INTO `room_images` (`room_id`, `image_path`, `is_primary`, `sort_order`) VALUES
(1, 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80', 1, 0),
(1, 'https://images.unsplash.com/photo-1598928506311-c55ded91a2c2?w=800&q=80', 0, 1),
(2, 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80', 1, 0),
(2, 'https://images.unsplash.com/photo-1598928506311-c55ded91a2c2?w=800&q=80', 0, 1),
(3, 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80', 1, 0),
(3, 'https://images.unsplash.com/photo-1595576579197-0e5ec6c5c0e5?w=800&q=80', 0, 1),
(4, 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80', 1, 0),
(4, 'https://images.unsplash.com/photo-1595576579197-0e5ec6c5c0e5?w=800&q=80', 0, 1),
(5, 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80', 1, 0),
(5, 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=800&q=80', 0, 1),
(6, 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80', 1, 0),
(6, 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?w=800&q=80', 0, 1),
(7, 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80', 1, 0),
(7, 'https://images.unsplash.com/photo-1618773928121-c66342e2d8f8?w=800&q=80', 0, 1),
(8, 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&q=80', 1, 0),
(8, 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80', 0, 1),
(9, 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80', 1, 0),
(9, 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&q=80', 0, 1);

-- Settings
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('hotel_name', 'Grand Hotel', 'general'),
('hotel_address', '123 Main Street, City', 'general'),
('hotel_phone', '+1 234 567 8900', 'general'),
('hotel_email', 'info@grandhotel.com', 'general'),
('tax_rate', '15', 'billing'),
('currency', 'USD', 'billing'),
('currency_symbol', '$', 'billing'),
('timezone', 'Asia/Riyadh', 'general'),
('check_in_time', '14:00', 'general'),
('check_out_time', '11:00', 'general');

-- Menu Categories
INSERT INTO `menu_categories` (`name`, `description`, `sort_order`) VALUES
('Breakfast', 'Morning meals', 1),
('Appetizers', 'Starters and snacks', 2),
('Main Course', 'Main dishes', 3),
('Desserts', 'Sweet treats', 4),
('Beverages', 'Drinks and refreshments', 5);

-- Menu Items
INSERT INTO `menu_items` (`category_id`, `name`, `description`, `price`) VALUES
(1, 'Continental Breakfast', 'Toast, eggs, juice, coffee', 15.00),
(1, 'Full English Breakfast', 'Eggs, bacon, sausage, beans, toast', 22.00),
(2, 'Caesar Salad', 'Fresh romaine with caesar dressing', 12.00),
(2, 'Soup of the Day', 'Chef special soup', 8.00),
(3, 'Grilled Chicken', 'Herb marinated grilled chicken', 25.00),
(3, 'Beef Steak', 'Premium cut beef steak', 35.00),
(3, 'Grilled Salmon', 'Fresh Atlantic salmon', 30.00),
(4, 'Chocolate Cake', 'Rich chocolate layer cake', 10.00),
(4, 'Ice Cream', 'Vanilla, chocolate, or strawberry', 8.00),
(5, 'Fresh Juice', 'Orange, apple, or mango', 5.00),
(5, 'Coffee', 'Espresso, latte, or cappuccino', 4.00);

-- Laundry Services
INSERT INTO `laundry_services` (`name`, `description`, `price`, `unit`) VALUES
('Shirt', 'Wash and iron shirt', 5.00, 'piece'),
('Pants', 'Wash and iron pants', 6.00, 'piece'),
('Dress', 'Wash and iron dress', 8.00, 'piece'),
('Suit', 'Dry clean suit', 15.00, 'piece'),
('Bedsheet', 'Wash bedsheet', 10.00, 'piece'),
('Towel', 'Wash towel', 3.00, 'piece');

-- Inventory Categories
INSERT INTO `inventory_categories` (`name`, `type`) VALUES
('Food Items', 'food'),
('Cleaning Supplies', 'cleaning'),
('Room Amenities', 'room_supplies'),
('Office Equipment', 'assets');

-- Sample Inventory
INSERT INTO `inventory` (`category_id`, `name`, `sku`, `quantity`, `unit`, `reorder_level`, `unit_cost`) VALUES
(1, 'Coffee Beans', 'FD-001', 50, 'kg', 10, 15.00),
(1, 'Cooking Oil', 'FD-002', 30, 'liters', 5, 8.00),
(2, 'Floor Cleaner', 'CL-001', 25, 'liters', 5, 12.00),
(2, 'Laundry Detergent', 'CL-002', 40, 'kg', 10, 10.00),
(3, 'Shampoo', 'RS-001', 100, 'bottles', 20, 3.00),
(3, 'Soap', 'RS-002', 150, 'pieces', 30, 1.50),
(3, 'Towels', 'RS-003', 80, 'pieces', 15, 8.00);
