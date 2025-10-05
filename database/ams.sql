-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Jul 10, 2017 at 12:29 PM
-- Server version: 10.1.13-MariaDB
-- PHP Version: 5.5.35

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ams`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `time_login` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `time_login`) VALUES
(1, 'admin', '15d59c024ffb88aa251d69ccae468c1a', '2017-06-01 11:05:03');

-- --------------------------------------------------------

--
-- Table structure for table `expenditure_categories`
--

CREATE TABLE `expenditure_categories` (
  `id` int(11) NOT NULL,
  `categories_item` varchar(255) NOT NULL,
  `added_by` varchar(255) NOT NULL,
  `date_time_added` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `expenditure_categories`
--

INSERT INTO `expenditure_categories` (`id`, `categories_item`, `added_by`, `date_time_added`) VALUES
(1, 'CAR MAINTENANCE', 'admin', '2017-07-04 17:30:44'),
(2, 'INSURANCE', 'admin', '2017-07-04 17:30:57'),
(3, 'CHURCH ACCOUNT', 'admin', '2017-07-04 17:31:10'),
(4, 'HOUSE ACCOUNT', 'admin', '2017-07-04 17:31:24'),
(5, 'PARISH PROJECT', 'admin', '2017-07-04 17:38:04'),
(6, 'UTILITIES', 'admin', '2017-07-10 11:03:40');

-- --------------------------------------------------------

--
-- Table structure for table `expenditure_category_amount_entry`
--

CREATE TABLE `expenditure_category_amount_entry` (
  `id` int(11) NOT NULL,
  `categories_item` varchar(255) NOT NULL,
  `sub_categories` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `date_added` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `expenditure_sub_categories`
--

CREATE TABLE `expenditure_sub_categories` (
  `id` int(11) NOT NULL,
  `categories_item` varchar(255) NOT NULL,
  `sub_categories` varchar(255) NOT NULL,
  `added_by` varchar(255) NOT NULL,
  `date_time_added` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `expenditure_sub_categories`
--

INSERT INTO `expenditure_sub_categories` (`id`, `categories_item`, `sub_categories`, `added_by`, `date_time_added`) VALUES
(1, 'CAR MAINTENANCEINSURANCECHURCH ACCOUNTHOUSE ACCOUNT', 'FUEL', 'admin', '2017-07-04 17:31:49'),
(3, 'CAR MAINTENANCEINSURANCECHURCH ACCOUNTHOUSE ACCOUNT', 'SERVICING/REPAIRS', 'admin', '2017-07-04 17:33:10'),
(4, 'CAR MAINTENANCEINSURANCECHURCH ACCOUNTHOUSE ACCOUNT', 'ALTER BREAD/MASS WINE', 'admin', '2017-07-04 17:33:43'),
(5, 'CAR MAINTENANCEINSURANCECHURCH ACCOUNTHOUSE ACCOUNT', 'CATECHIST''S SALARIES AND EXPENSES', 'admin', '2017-07-04 17:34:28'),
(6, 'CAR MAINTENANCEINSURANCECHURCH ACCOUNTHOUSE ACCOUNT', 'OTHER STAFF''S SALARY', 'admin', '2017-07-04 17:34:55'),
(7, 'CAR MAINTENANCEINSURANCECHURCH ACCOUNTHOUSE ACCOUNT', 'FEEDING', 'admin', '2017-07-04 17:35:14'),
(8, 'CAR MAINTENANCEINSURANCECHURCH ACCOUNTHOUSE ACCOUNT', 'SEMINAR/RETREAT/CONFERENCE', 'admin', '2017-07-04 17:35:57'),
(9, 'CAR MAINTENANCEINSURANCECHURCH ACCOUNTHOUSE ACCOUNTPARISH PROJECTUTILITIES', 'ELECTRICITY', 'admin', '2017-07-10 11:04:04');

-- --------------------------------------------------------

--
-- Table structure for table `income_categories`
--

CREATE TABLE `income_categories` (
  `id` int(11) NOT NULL,
  `categories_item` varchar(255) NOT NULL,
  `category_value` varchar(255) NOT NULL,
  `added_by` varchar(255) NOT NULL,
  `date_time_added` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `income_categories`
--

INSERT INTO `income_categories` (`id`, `categories_item`, `category_value`, `added_by`, `date_time_added`) VALUES
(24, 'FROM DIOCESAN SECRETARIAT', '', 'admin', '2017-06-14 02:26:41'),
(25, 'CONTRIBUTIONS FROM THE FAITHFUL', '', 'admin', '2017-06-14 02:27:03'),
(26, 'OFFERINGS', '', 'admin', '2017-06-14 02:27:14'),
(27, 'HARVEST', '', 'admin', '2017-06-14 02:27:24'),
(28, 'MASS STIPENDS', '', 'admin', '2017-06-14 02:27:39'),
(29, 'SALES', '', 'admin', '2017-06-14 02:29:27'),
(30, 'CONTRIBUTIONS AND GRANTS', '', 'admin', '2017-06-14 02:29:51'),
(31, 'PARISH PROJECTS', '', 'admin', '2017-06-14 02:30:08'),
(32, 'MAIN CHURCH PROJECT', 'HALL PROJECT', 'admin', '2017-06-20 09:52:30'),
(33, 'GIFT', 'VISITORS GIFT', 'admin', '2017-07-04 17:20:31'),
(34, 'CHARITY', 'DONATIONS', 'admin', '2017-07-04 17:21:19');

-- --------------------------------------------------------

--
-- Table structure for table `income_category_amount_entry`
--

CREATE TABLE `income_category_amount_entry` (
  `id` int(11) NOT NULL,
  `categories_item` varchar(255) NOT NULL,
  `sub_categories` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `date_added` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `income_category_amount_entry`
--

INSERT INTO `income_category_amount_entry` (`id`, `categories_item`, `sub_categories`, `amount`, `date_added`) VALUES
(228, 'CONTRIBUTIONS FROM THE FAITHFUL', 'C. C. CENTRAL', '12500', '2017-06-14'),
(229, 'CONTRIBUTIONS FROM THE FAITHFUL', 'C.C. STATIONS', '4300', '2017-06-14'),
(230, 'CONTRIBUTIONS FROM THE FAITHFUL', 'C.C. WEEKDAYS', '3000', '2017-06-14'),
(231, 'CONTRIBUTIONS FROM THE FAITHFUL', 'Y.C. CENTRAL', '30000', '2017-06-14'),
(232, 'CONTRIBUTIONS FROM THE FAITHFUL', 'Y. C. STATIONS', '2000', '2017-06-14'),
(233, 'OFFERINGS', 'THANKSGIVING', '1000', '2017-06-14'),
(234, 'OFFERINGS', 'TITHES', '20000', '2017-06-14'),
(235, 'OFFERINGS', 'NEW YEAR/EASTER/CHRISTMAS', '2000', '2017-06-14'),
(236, 'OFFERINGS', 'THANKSGIVING', '1000', '2017-06-28'),
(237, 'OFFERINGS', 'TITHES', '15000', '2017-06-28'),
(238, 'OFFERINGS', 'NEW YEAR/EASTER/CHRISTMAS', '7000', '2017-06-28'),
(239, 'FROM DIOCESAN SECRETARIAT', 'LOANS/SUBSIDY', '5000', '2017-06-14'),
(240, 'OFFERINGS', 'THANKSGIVING', '2300', '2017-06-07'),
(241, 'OFFERINGS', 'TITHES', '4500', '2017-06-07'),
(242, 'OFFERINGS', 'NEW YEAR/EASTER/CHRISTMAS', '6000', '2017-06-07'),
(243, 'HARVEST', 'MAIN HARVEST', '20000', '2017-06-20'),
(244, 'HARVEST', 'FAMILY HARVEST', '5000', '2017-06-20'),
(245, 'HARVEST', 'STATIONS', '8000', '2017-06-20'),
(246, 'HARVEST', 'SCHOOLS', '5000', '2017-06-20'),
(247, 'CONTRIBUTIONS FROM THE FAITHFUL', 'C. C. CENTRAL', '2500', '2017-06-20'),
(248, 'CONTRIBUTIONS FROM THE FAITHFUL', 'C.C. STATIONS', '6000', '2017-06-20'),
(249, 'CONTRIBUTIONS FROM THE FAITHFUL', 'C.C. WEEKDAYS', '', '2017-06-20'),
(250, 'CONTRIBUTIONS FROM THE FAITHFUL', 'Y.C. CENTRAL', '', '2017-06-20'),
(251, 'CONTRIBUTIONS FROM THE FAITHFUL', 'Y. C. STATIONS', '', '2017-06-20');

-- --------------------------------------------------------

--
-- Table structure for table `income_sub_categories`
--

CREATE TABLE `income_sub_categories` (
  `id` int(11) NOT NULL,
  `categories_item` varchar(255) NOT NULL,
  `sub_categories` varchar(255) NOT NULL,
  `added_by` varchar(255) NOT NULL,
  `date_time_added` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `income_sub_categories`
--

INSERT INTO `income_sub_categories` (`id`, `categories_item`, `sub_categories`, `added_by`, `date_time_added`) VALUES
(36, '24', 'LOANS/SUBSIDY', 'admin', '2017-06-14 02:30:46'),
(37, '25', 'C. C. CENTRAL', 'admin', '2017-06-14 02:31:18'),
(38, '25', 'C.C. STATIONS', 'admin', '2017-06-14 02:31:39'),
(40, '25', 'C.C. WEEKDAYS', 'admin', '2017-06-14 02:32:47'),
(41, '25', 'Y.C. CENTRAL', 'admin', '2017-06-14 02:33:02'),
(42, '25', 'Y. C. STATIONS', 'admin', '2017-06-14 02:33:27'),
(43, '26', 'THANKSGIVING', 'admin', '2017-06-14 02:33:56'),
(45, '26', 'TITHES', 'admin', '2017-06-14 02:34:47'),
(46, '26', 'NEW YEAR/EASTER/CHRISTMAS', 'admin', '2017-06-14 02:35:09'),
(47, '27', 'MAIN HARVEST', 'admin', '2017-06-14 02:35:54'),
(48, '27', 'FAMILY HARVEST', 'admin', '2017-06-14 02:36:08'),
(49, '27', 'STATIONS', 'admin', '2017-06-14 02:36:48'),
(50, '27', 'SCHOOLS', 'admin', '2017-06-14 02:37:15'),
(51, '31', 'MAIN CHURCH', 'admin', '2017-06-20 09:51:01'),
(52, '31', 'STATIONS', 'admin', '2017-06-20 09:51:16'),
(54, '32', 'HALL PROJECT', 'admin', '2017-06-20 09:53:12'),
(55, '32', 'CHAPEL', 'admin', '2017-06-20 09:53:34'),
(56, '33', 'VISITORS GIFT', 'admin', '2017-07-04 17:22:39'),
(57, '33', 'YOUTH', 'admin', '2017-07-04 17:22:57'),
(58, '34', 'DONATIONS', 'admin', '2017-07-04 17:23:10');

-- --------------------------------------------------------

--
-- Table structure for table `monthly_expenditure`
--

CREATE TABLE `monthly_expenditure` (
  `id` int(11) NOT NULL,
  `categories_item` varchar(255) NOT NULL,
  `sub_categories` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `date_added` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `monthly_income`
--

CREATE TABLE `monthly_income` (
  `id` int(11) NOT NULL,
  `categories_item` varchar(255) NOT NULL,
  `sub_categories` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `date_added` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `monthly_income`
--

INSERT INTO `monthly_income` (`id`, `categories_item`, `sub_categories`, `amount`, `date_added`) VALUES
(47, 'CONTRIBUTIONS FROM THE FAITHFUL', 'C. C. CENTRAL', '4000', '2017-06-14'),
(48, 'CONTRIBUTIONS FROM THE FAITHFUL', 'C.C. STATIONS', '6300', '2017-06-14'),
(49, 'CONTRIBUTIONS FROM THE FAITHFUL', 'C.C. WEEKDAYS', '3000', '2017-06-14'),
(50, 'CONTRIBUTIONS FROM THE FAITHFUL', 'Y.C. CENTRAL', '3000', '2017-06-14'),
(51, 'CONTRIBUTIONS FROM THE FAITHFUL', 'Y. C. STATIONS', '2000', '2017-06-14'),
(52, 'OFFERINGS', 'THANKSGIVING', '4300', '2017-06-14'),
(53, 'OFFERINGS', 'TITHES', '29500', '2017-06-14'),
(54, 'OFFERINGS', 'NEW YEAR/EASTER/CHRISTMAS', '15000', '2017-06-14'),
(55, 'FROM DIOCESAN SECRETARIAT', 'LOANS/SUBSIDY', '5000', '2017-06-14'),
(56, 'HARVEST', 'MAIN HARVEST', '2000', '2017-06-20'),
(57, 'HARVEST', 'FAMILY HARVEST', '5000', '2017-06-20'),
(58, 'HARVEST', 'STATIONS', '8000', '2017-06-20'),
(59, 'HARVEST', 'SCHOOLS', '', '2017-06-20');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`) VALUES
(1, 'ojue', '15d59c024ffb88aa251d69ccae468c1a');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenditure_categories`
--
ALTER TABLE `expenditure_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenditure_category_amount_entry`
--
ALTER TABLE `expenditure_category_amount_entry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenditure_sub_categories`
--
ALTER TABLE `expenditure_sub_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `income_categories`
--
ALTER TABLE `income_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `income_category_amount_entry`
--
ALTER TABLE `income_category_amount_entry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `income_sub_categories`
--
ALTER TABLE `income_sub_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `monthly_expenditure`
--
ALTER TABLE `monthly_expenditure`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `monthly_income`
--
ALTER TABLE `monthly_income`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `expenditure_categories`
--
ALTER TABLE `expenditure_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `expenditure_category_amount_entry`
--
ALTER TABLE `expenditure_category_amount_entry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `expenditure_sub_categories`
--
ALTER TABLE `expenditure_sub_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
--
-- AUTO_INCREMENT for table `income_categories`
--
ALTER TABLE `income_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;
--
-- AUTO_INCREMENT for table `income_category_amount_entry`
--
ALTER TABLE `income_category_amount_entry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=252;
--
-- AUTO_INCREMENT for table `income_sub_categories`
--
ALTER TABLE `income_sub_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;
--
-- AUTO_INCREMENT for table `monthly_expenditure`
--
ALTER TABLE `monthly_expenditure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `monthly_income`
--
ALTER TABLE `monthly_income`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;
--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
