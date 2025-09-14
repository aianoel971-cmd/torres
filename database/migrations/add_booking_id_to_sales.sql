-- Add booking_id column to sales table for linking POS transactions to hotel bookings

ALTER TABLE sales 
ADD COLUMN booking_id INT NULL AFTER cashier_id,
ADD FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL;

-- Add index for better performance when querying by booking_id
CREATE INDEX idx_sales_booking_id ON sales(booking_id);

-- Update existing sales records to have NULL booking_id (they are already NULL by default)
-- This is just for documentation purposes
-- UPDATE sales SET booking_id = NULL WHERE booking_id IS NULL;

SELECT 'Booking ID column added to sales table successfully' as status;