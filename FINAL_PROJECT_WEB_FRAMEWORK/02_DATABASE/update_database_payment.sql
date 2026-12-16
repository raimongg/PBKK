-- Jalankan query ini di phpMyAdmin hosting (tab SQL) pada database manganrek Anda.
-- Aman untuk database yang sudah terisi data (tidak menghapus data lama).

ALTER TABLE `orders`
  ADD COLUMN `midtrans_order_id` VARCHAR(60) NULL AFTER `status_pembayaran`,
  ADD COLUMN `snap_token` VARCHAR(255) NULL AFTER `midtrans_order_id`,
  ADD COLUMN `payment_url` VARCHAR(500) NULL AFTER `snap_token`,
  ADD COLUMN `payment_type` VARCHAR(50) NULL AFTER `payment_url`,
  ADD COLUMN `payment_status_detail` VARCHAR(30) NULL AFTER `payment_type`,
  ADD COLUMN `paid_at` DATETIME NULL AFTER `payment_status_detail`;

ALTER TABLE `reservations`
  ADD COLUMN `midtrans_order_id` VARCHAR(60) NULL AFTER `status_dp`,
  ADD COLUMN `snap_token` VARCHAR(255) NULL AFTER `midtrans_order_id`,
  ADD COLUMN `payment_url` VARCHAR(500) NULL AFTER `snap_token`,
  ADD COLUMN `payment_type` VARCHAR(50) NULL AFTER `payment_url`,
  ADD COLUMN `payment_status_detail` VARCHAR(30) NULL AFTER `payment_type`,
  ADD COLUMN `paid_at` DATETIME NULL AFTER `payment_status_detail`;
