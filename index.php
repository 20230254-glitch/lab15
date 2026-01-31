<?php
// Front Controller - index.php

// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('log_errors', '1');

// Start session for flash messages
session_start();

// Load configuration
require_once 'config/database.php';
require_once 'helpers/flash.php';
require_once 'models/Product.php';
require_once 'controllers/ProductController.php';

// Get database connection
$db = Database::getInstance();

// Check connection
if (!$db) {
    die("<h1>❌ Database Connection Failed!</h1>
        <p>Please make sure:</p>
        <ul>
            <li>MySQL server is running</li>
            <li>Database 'lab14_db' exists</li>
            <li>Table 'lab14_product' exists</li>
        </ul>
        <p>Run this SQL in phpMyAdmin:</p>
        <pre>
CREATE DATABASE lab14_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab14_db;
CREATE TABLE lab14_product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(12, 2) NOT NULL,
    image VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        </pre>");
}

// Create controller instance
$controller = new ProductController($db);

// Get action from URL
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

// Route to controller methods
try {
    switch ($action) {
        case 'list':
            $controller->index();
            break;
        case 'create':
            $controller->create();
            break;
        case 'store':
            $controller->store();
            break;
        case 'show':
            $controller->show();
            break;
        case 'edit':
            $controller->edit();
            break;
        case 'update':
            $controller->update();
            break;
        case 'delete':
            $controller->delete();
            break;
        default:
            $controller->index();
            break;
    }
} catch (Exception $e) {
    set_flash('error', 'Có lỗi xảy ra: ' . $e->getMessage(), 'error');
    header('Location: index.php?action=list');
    exit;
}
