-- Run once:  mysql -u USER -p DBNAME < schema.sql
-- (create the database first: CREATE DATABASE ngo_donations CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;)
-- Existing database upgrade from paise values: first change the column type, then divide stored values by 100:
-- ALTER TABLE donations MODIFY amount_paise DECIMAL(10,2) UNSIGNED NOT NULL;
-- UPDATE donations SET amount_paise = amount_paise / 100;

CREATE TABLE IF NOT EXISTS donations (
  id                  INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  receipt_no          VARCHAR(32)  NULL UNIQUE,
  donor_name          VARCHAR(120) NOT NULL,
  email               VARCHAR(190) NOT NULL,
  phone               VARCHAR(20)  NULL,
  pan                 VARCHAR(10)  NULL,              -- optional, needed for 80G receipts
  amount_paise        DECIMAL(10,2) UNSIGNED NOT NULL COMMENT 'Donation amount in INR',
  currency            CHAR(3)      NOT NULL DEFAULT 'INR',
  purpose             VARCHAR(100) NULL,
  status              ENUM('created','paid','failed') NOT NULL DEFAULT 'created',
  razorpay_order_id   VARCHAR(64)  NOT NULL UNIQUE,
  razorpay_payment_id VARCHAR(64)  NULL,
  created_at          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  paid_at             DATETIME     NULL,
  INDEX idx_status (status),
  INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS rate_limit (
  ip  VARCHAR(45)  NOT NULL,
  ts  INT UNSIGNED NOT NULL,
  INDEX idx_rl (ip, ts)
) ENGINE=InnoDB;
