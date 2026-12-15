-- Cure Grocery & Sales Inventory System
-- Cloudflare D1 (SQLite) Schema & Seed Data
-- Migrated from MySQL (db/inventory.sql)
-- Note: TEXT columns (except password) use COLLATE NOCASE to match MySQL case-insensitive collation.

CREATE TABLE IF NOT EXISTS `cashier` (
  `cashier_id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `cashier_name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `position` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `username` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `password` TEXT NOT NULL DEFAULT ''
);

INSERT OR IGNORE INTO `cashier` (`cashier_id`, `cashier_name`, `position`, `username`, `password`) VALUES
(1, 'Cashier', 'cashier', 'cashier', '12345');

CREATE TABLE IF NOT EXISTS `collection` (
  `transaction_id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `date` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `invoice` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `amount` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `remarks` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `balance` INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS `customer` (
  `customer_id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `customer_name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `address` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `contact` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `membership_number` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `first_name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `middle_name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `last_name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE
);

INSERT OR IGNORE INTO `customer` (`customer_id`, `customer_name`, `address`, `contact`, `membership_number`, `first_name`, `middle_name`, `last_name`) VALUES
(1, 'Customer', 'Silay City', '4536974', '1', 'customer', 'customer', 'customer');

CREATE TABLE IF NOT EXISTS `lose` (
  `p_id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `product_code` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `product_name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `description_name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `amount_lose` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `qty` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `cost` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `date` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `category` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `exdate` TEXT NOT NULL DEFAULT '' COLLATE NOCASE
);

INSERT OR IGNORE INTO `lose` (`p_id`, `product_code`, `product_name`, `description_name`, `amount_lose`, `qty`, `cost`, `date`, `category`, `exdate`) VALUES
(1, 'P-08', 'Century Tuna', 'ADOBO', '3000', '100', '30', '02-23-2017', 'Canned Goods', '2017-05-27');

CREATE TABLE IF NOT EXISTS `products` (
  `product_id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `product_code` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `product_name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `description_name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `unit` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `cost` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `price` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `supplier` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `qty_left` INTEGER NOT NULL DEFAULT 0,
  `category` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `date_delivered` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `expiration_date` TEXT NOT NULL DEFAULT '' COLLATE NOCASE
);

INSERT OR IGNORE INTO `products` (`product_id`, `product_code`, `product_name`, `description_name`, `unit`, `cost`, `price`, `supplier`, `qty_left`, `category`, `date_delivered`, `expiration_date`) VALUES
(1, 'P-08', 'Century Tuna', 'ADOBO', 'Per Pieces', '30', '33', 'Consuelo', 100, 'Canned Goods', '2017-02-20', ''),
(2, 'P-20032023', 'Lucky Me', 'Pancit Canton Extra Hot', 'Per Pieces', '10', '12', 'Consuelo', 100, 'Noodles', '2017-01-21', '2017-07-13'),
(3, 'P-20032043', 'Lucky Me', 'Pancit Canton Chilimansi', 'Per Pieces', '10', '12', 'Consuelo', 100, 'Noodles', '2017-02-21', '2017-06-30'),
(4, 'P-3932232', 'M.Y. San', 'Skyflakes Crackers', 'Per Pack', '45.50', '50', 'Consuelo', 100, 'Crackers', '2017-02-21', '2017-07-27');

CREATE TABLE IF NOT EXISTS `purchases` (
  `transaction_id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `invoice_number` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `date_order` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `suplier` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `date_deliver` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `p_name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `qty` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `cost` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `status` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `remark` TEXT NOT NULL DEFAULT '' COLLATE NOCASE
);

INSERT OR IGNORE INTO `purchases` (`transaction_id`, `invoice_number`, `date_order`, `suplier`, `date_deliver`, `p_name`, `qty`, `cost`, `status`, `remark`) VALUES
(1, 'PO-8330322', '2017-02-23', 'Consuelo', '', 'P-08', '100', '3300', 'Returned', 'Expired Products');

CREATE TABLE IF NOT EXISTS `purchases_item` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `qty` INTEGER NOT NULL DEFAULT 0,
  `cost` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `invoice` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `status` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `date` TEXT NOT NULL DEFAULT '' COLLATE NOCASE
);

INSERT OR IGNORE INTO `purchases_item` (`id`, `name`, `qty`, `cost`, `invoice`, `status`, `date`) VALUES
(1, 'P-08', 100, '3300', 'PO-8330322', 'Returned', '2017-02-23');

CREATE TABLE IF NOT EXISTS `sales` (
  `transaction_id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `invoice_number` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `cashier` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `date` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `type` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `amount` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `due_date` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `balance` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `total_amount` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `cash` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `month` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `year` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `p_amount` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `vat` TEXT NOT NULL DEFAULT '' COLLATE NOCASE
);

INSERT OR IGNORE INTO `sales` (`transaction_id`, `invoice_number`, `cashier`, `date`, `type`, `amount`, `due_date`, `name`, `balance`, `total_amount`, `cash`, `month`, `year`, `p_amount`, `vat`) VALUES
(1, 'RS-33200322', 'Rizaldy Loren', '02/21/2017', 'cash', '184.8', '', 'Renzy Jerota Loren', '', '', '185', 'February', '2017', '165', '19.8');

CREATE TABLE IF NOT EXISTS `sales_order` (
  `transaction_id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `invoice` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `product` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `qty` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `amount` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `price` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `discount` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `category` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `date` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `omonth` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `oyear` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `qtyleft` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `dname` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `vat` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `total_amount` TEXT NOT NULL DEFAULT '' COLLATE NOCASE
);

INSERT OR IGNORE INTO `sales_order` (`transaction_id`, `invoice`, `product`, `qty`, `amount`, `name`, `price`, `discount`, `category`, `date`, `omonth`, `oyear`, `qtyleft`, `dname`, `vat`, `total_amount`) VALUES
(1, 'RS-33200322', 'P-08', '5', '165', 'Century Tuna', '33', '0', 'Canned Goods', '02/21/2017', 'February', '2017', '95', 'ADOBO', '19.8', '184.8');

CREATE TABLE IF NOT EXISTS `supliers` (
  `suplier_id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `suplier_name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `suplier_address` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `suplier_contact` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `contact_person` TEXT NOT NULL DEFAULT '' COLLATE NOCASE
);

INSERT OR IGNORE INTO `supliers` (`suplier_id`, `suplier_name`, `suplier_address`, `suplier_contact`, `contact_person`) VALUES
(1, 'Unilever', 'Bacolod City', '441 3251', 'dina'),
(2, 'Consuelo', 'Talisay City', '441 3896', 'rey');

CREATE TABLE IF NOT EXISTS `user` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `username` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `password` TEXT NOT NULL DEFAULT '',
  `name` TEXT NOT NULL DEFAULT '' COLLATE NOCASE,
  `position` TEXT NOT NULL DEFAULT '' COLLATE NOCASE
);

INSERT OR IGNORE INTO `user` (`id`, `username`, `password`, `name`, `position`) VALUES
(1, 'admin', 'admin123', 'Admin', 'Admin');

CREATE INDEX IF NOT EXISTS `idx_products_code` ON `products` (`product_code`);
CREATE INDEX IF NOT EXISTS `idx_sales_invoice` ON `sales` (`invoice_number`);
CREATE INDEX IF NOT EXISTS `idx_sales_order_invoice` ON `sales_order` (`invoice`);
CREATE INDEX IF NOT EXISTS `idx_purchases_invoice` ON `purchases` (`invoice_number`);
CREATE INDEX IF NOT EXISTS `idx_purchases_item_invoice` ON `purchases_item` (`invoice`);
