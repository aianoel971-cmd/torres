-- RFID Tables Fix for POS System
-- This script creates the missing RFID tables and fixes the sales table structure

-- Create RFID cards table for POS payment system
CREATE TABLE IF NOT EXISTS rfid_cards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    card_number VARCHAR(50) NOT NULL UNIQUE,
    card_name VARCHAR(100) NOT NULL,
    balance DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('active', 'inactive', 'blocked') DEFAULT 'active',
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Add missing columns to sales table if they don't exist
ALTER TABLE sales ADD COLUMN IF NOT EXISTS rfid_card_id INT NULL;
ALTER TABLE sales ADD COLUMN IF NOT EXISTS booking_id INT NULL;

-- Create RFID transaction log table
CREATE TABLE IF NOT EXISTS rfid_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rfid_card_id INT NOT NULL,
    transaction_type ENUM('load', 'payment', 'refund') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    balance_before DECIMAL(10,2) NOT NULL,
    balance_after DECIMAL(10,2) NOT NULL,
    sale_id INT NULL,
    processed_by INT NOT NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    FOREIGN KEY (rfid_card_id) REFERENCES rfid_cards(id),
    FOREIGN KEY (sale_id) REFERENCES sales(id),
    FOREIGN KEY (processed_by) REFERENCES users(id)
);

-- Add foreign key constraints to sales table
ALTER TABLE sales ADD CONSTRAINT fk_sales_rfid_card FOREIGN KEY (rfid_card_id) REFERENCES rfid_cards(id);
ALTER TABLE sales ADD CONSTRAINT fk_sales_booking FOREIGN KEY (booking_id) REFERENCES bookings(id);

-- Add indexes for better performance
CREATE INDEX IF NOT EXISTS idx_rfid_card_number ON rfid_cards(card_number);
CREATE INDEX IF NOT EXISTS idx_rfid_transactions_card ON rfid_transactions(rfid_card_id);
CREATE INDEX IF NOT EXISTS idx_rfid_transactions_date ON rfid_transactions(transaction_date);

-- Insert sample RFID card for testing
INSERT IGNORE INTO rfid_cards (card_number, card_name, balance, status, created_by) VALUES
('RFID001', 'Test Card 1', 1000.00, 'active', 1),
('RFID002', 'Test Card 2', 500.00, 'active', 1);
