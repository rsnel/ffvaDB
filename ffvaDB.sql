-- phpMyAdmin SQL Dump
-- version 5.2.2deb1+deb13u1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 26, 2026 at 12:39 PM
-- Server version: 11.8.6-MariaDB-0+deb13u1 from Debian
-- PHP Version: 8.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ffvaDB`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `address_id` int(11) NOT NULL,
  `street` varchar(64) NOT NULL,
  `number` varchar(32) NOT NULL,
  `zipcode` varchar(16) DEFAULT NULL,
  `country` enum('Nederland','België','USA','Noorwegen','Duitsland') NOT NULL DEFAULT 'Nederland',
  `extra_line` varchar(128) NOT NULL,
  `city` varchar(64) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `addresses2ppl`
--

CREATE TABLE `addresses2ppl` (
  `address_id` int(11) NOT NULL,
  `ppl_id` int(11) NOT NULL,
  `priority` int(11) NOT NULL DEFAULT 500,
  `established` int(11) NOT NULL DEFAULT 0,
  `disestablished` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `config`
--

CREATE TABLE `config` (
  `key` varchar(64) NOT NULL,
  `value` varchar(256) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `datenodes`
--

CREATE TABLE `datenodes` (
  `datenode_id` int(11) NOT NULL,
  `date` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email`
--

CREATE TABLE `email` (
  `email_id` int(11) NOT NULL,
  `email` varchar(128) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email2ppl`
--

CREATE TABLE `email2ppl` (
  `email_id` int(11) NOT NULL,
  `ppl_id` int(11) NOT NULL,
  `priority` int(11) NOT NULL DEFAULT 500,
  `established` int(11) NOT NULL DEFAULT 0,
  `disestablished` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `familytree`
--

CREATE TABLE `familytree` (
  `parent_ppl_id` int(11) NOT NULL,
  `child_ppl_id` int(11) NOT NULL,
  `priority` int(11) NOT NULL DEFAULT 500,
  `established` int(11) NOT NULL DEFAULT 0,
  `disestablished` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `firstnames`
--

CREATE TABLE `firstnames` (
  `firstname_id` int(11) NOT NULL,
  `firstname` varchar(256) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `firstnames2ppl`
--

CREATE TABLE `firstnames2ppl` (
  `firstname_id` int(11) NOT NULL,
  `ppl_id` int(11) NOT NULL,
  `priority` int(11) NOT NULL DEFAULT 500,
  `established` int(11) NOT NULL DEFAULT 0,
  `disestablished` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `phonenumbers`
--

CREATE TABLE `phonenumbers` (
  `phonenumber_id` int(11) NOT NULL,
  `phonenumber` varchar(32) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `phonenumbers2ppl`
--

CREATE TABLE `phonenumbers2ppl` (
  `phonenumber_id` int(11) NOT NULL,
  `ppl_id` int(11) NOT NULL,
  `priority` int(11) NOT NULL DEFAULT 500,
  `established` int(11) NOT NULL DEFAULT 0,
  `disestablished` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ppl`
--

CREATE TABLE `ppl` (
  `ppl_id` int(11) NOT NULL,
  `date_of_birth` int(11) NOT NULL DEFAULT 0,
  `date_of_death` int(11) NOT NULL DEFAULT 0,
  `irrelevant` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'don''t show by default',
  `username` varchar(64) DEFAULT NULL,
  `password` char(55) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL COMMENT 'crypt $5$ with 8 salt '
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `relations`
--

CREATE TABLE `relations` (
  `relation_id` int(11) NOT NULL,
  `established` int(11) NOT NULL DEFAULT 0,
  `type` enum('marriage','unmarried partnership','engaged') NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `relations2ppl`
--

CREATE TABLE `relations2ppl` (
  `relation_id` int(11) NOT NULL,
  `ppl_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sex2ppl`
--

CREATE TABLE `sex2ppl` (
  `sex` enum('male','female') NOT NULL,
  `ppl_id` int(11) NOT NULL,
  `established` int(11) NOT NULL DEFAULT 0,
  `disestablished` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `surnames`
--

CREATE TABLE `surnames` (
  `surname_id` int(11) NOT NULL,
  `prefix` varchar(32) NOT NULL,
  `surname` varchar(128) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `surnames2ppl`
--

CREATE TABLE `surnames2ppl` (
  `surname_id` int(11) NOT NULL,
  `ppl_id` int(11) NOT NULL,
  `priority` int(11) NOT NULL DEFAULT 500,
  `established` int(11) NOT NULL DEFAULT 0,
  `disestablished` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`address_id`),
  ADD UNIQUE KEY `street` (`street`,`number`,`zipcode`,`country`,`extra_line`,`city`);

--
-- Indexes for table `addresses2ppl`
--
ALTER TABLE `addresses2ppl`
  ADD PRIMARY KEY (`address_id`,`ppl_id`,`priority`,`established`,`disestablished`),
  ADD KEY `address_id` (`address_id`),
  ADD KEY `ppl_id` (`ppl_id`);

--
-- Indexes for table `config`
--
ALTER TABLE `config`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `datenodes`
--
ALTER TABLE `datenodes`
  ADD PRIMARY KEY (`datenode_id`);

--
-- Indexes for table `email`
--
ALTER TABLE `email`
  ADD PRIMARY KEY (`email_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `email2ppl`
--
ALTER TABLE `email2ppl`
  ADD UNIQUE KEY `email_id` (`email_id`,`ppl_id`,`priority`,`established`,`disestablished`);

--
-- Indexes for table `familytree`
--
ALTER TABLE `familytree`
  ADD UNIQUE KEY `parent_ppl_id` (`parent_ppl_id`,`child_ppl_id`,`established`,`disestablished`);

--
-- Indexes for table `firstnames`
--
ALTER TABLE `firstnames`
  ADD PRIMARY KEY (`firstname_id`),
  ADD UNIQUE KEY `firstname` (`firstname`);

--
-- Indexes for table `firstnames2ppl`
--
ALTER TABLE `firstnames2ppl`
  ADD PRIMARY KEY (`firstname_id`,`ppl_id`,`priority`,`established`,`disestablished`),
  ADD KEY `firstname_id` (`firstname_id`),
  ADD KEY `ppl_id` (`ppl_id`);

--
-- Indexes for table `phonenumbers`
--
ALTER TABLE `phonenumbers`
  ADD PRIMARY KEY (`phonenumber_id`),
  ADD UNIQUE KEY `phonenumber` (`phonenumber`);

--
-- Indexes for table `phonenumbers2ppl`
--
ALTER TABLE `phonenumbers2ppl`
  ADD UNIQUE KEY `phonenumber_id` (`phonenumber_id`,`ppl_id`,`priority`,`established`,`disestablished`);

--
-- Indexes for table `ppl`
--
ALTER TABLE `ppl`
  ADD PRIMARY KEY (`ppl_id`);

--
-- Indexes for table `relations`
--
ALTER TABLE `relations`
  ADD PRIMARY KEY (`relation_id`);

--
-- Indexes for table `relations2ppl`
--
ALTER TABLE `relations2ppl`
  ADD PRIMARY KEY (`relation_id`,`ppl_id`);

--
-- Indexes for table `sex2ppl`
--
ALTER TABLE `sex2ppl`
  ADD PRIMARY KEY (`sex`,`ppl_id`,`established`,`disestablished`),
  ADD KEY `ppl_id` (`ppl_id`);

--
-- Indexes for table `surnames`
--
ALTER TABLE `surnames`
  ADD PRIMARY KEY (`surname_id`),
  ADD UNIQUE KEY `prefix` (`prefix`,`surname`);

--
-- Indexes for table `surnames2ppl`
--
ALTER TABLE `surnames2ppl`
  ADD PRIMARY KEY (`surname_id`,`ppl_id`,`priority`,`established`,`disestablished`),
  ADD KEY `surname_id` (`surname_id`),
  ADD KEY `ppl_id` (`ppl_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `address_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `datenodes`
--
ALTER TABLE `datenodes`
  MODIFY `datenode_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email`
--
ALTER TABLE `email`
  MODIFY `email_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `firstnames`
--
ALTER TABLE `firstnames`
  MODIFY `firstname_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phonenumbers`
--
ALTER TABLE `phonenumbers`
  MODIFY `phonenumber_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ppl`
--
ALTER TABLE `ppl`
  MODIFY `ppl_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `relations`
--
ALTER TABLE `relations`
  MODIFY `relation_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `surnames`
--
ALTER TABLE `surnames`
  MODIFY `surname_id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
