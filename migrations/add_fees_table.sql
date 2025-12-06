-- Add fees management table
CREATE TABLE IF NOT EXISTS fees (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  class_id INT UNSIGNED NOT NULL,
  fee_type ENUM('tuition', 'admission', 'library', 'lab', 'sports', 'transport', 'hostel', 'other') NOT NULL DEFAULT 'tuition',
  amount DECIMAL(10,2) NOT NULL,
  description VARCHAR(255) DEFAULT NULL,
  academic_year VARCHAR(20) DEFAULT NULL,
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_fees_class (class_id),
  KEY idx_fees_type (fee_type),
  KEY idx_fees_year (academic_year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create fee payments tracking table
CREATE TABLE IF NOT EXISTS fee_payments (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id INT UNSIGNED NOT NULL,
  fee_id INT UNSIGNED NOT NULL,
  amount_paid DECIMAL(10,2) NOT NULL,
  payment_date DATE NOT NULL,
  payment_method ENUM('cash', 'cheque', 'online', 'bank_transfer', 'other') DEFAULT 'cash',
  transaction_id VARCHAR(100) DEFAULT NULL,
  receipt_number VARCHAR(50) DEFAULT NULL,
  status ENUM('pending', 'completed', 'cancelled') DEFAULT 'completed',
  notes TEXT DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_payment_student (student_id),
  KEY idx_payment_fee (fee_id),
  KEY idx_payment_date (payment_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

