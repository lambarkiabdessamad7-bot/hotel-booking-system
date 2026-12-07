-- ============================================================
-- Migration: add contact_messages table
-- ============================================================
--
-- Run this ONCE against your existing hotel_booking database.
-- It only adds one new table - it does not touch admins, users,
-- rooms, bookings, or password_resets, and is safe to run even
-- if your database already has data in it.
--
-- This table backs the new "Messages" admin feature: it stores
-- submissions from the public contact.php form (previously
-- mailto-only, no storage) and admin/messages.php's list/search/
-- pagination/read-unread/delete functionality.
--
-- If you already ran the full hotel_booking.sql export that
-- includes this table, you do NOT need to run this file - it's
-- provided separately for anyone applying it as an incremental
-- update to an existing database.
--

CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
