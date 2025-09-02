-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 03, 2025 at 08:02 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jobcapper_jcphpbb`
--

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_acl_groups`
--

CREATE TABLE `phpblun_acl_groups` (
  `group_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `forum_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `auth_option_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `auth_role_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `auth_setting` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_acl_groups`
--

INSERT INTO `phpblun_acl_groups` (`group_id`, `forum_id`, `auth_option_id`, `auth_role_id`, `auth_setting`) VALUES
(1, 0, 90, 0, 1),
(1, 0, 99, 0, 1),
(1, 0, 117, 0, 1),
(5, 0, 0, 5, 0),
(5, 0, 0, 1, 0),
(2, 0, 0, 6, 0),
(3, 0, 0, 6, 0),
(4, 0, 0, 5, 0),
(4, 0, 0, 10, 0),
(1, 2, 0, 17, 0),
(2, 2, 0, 15, 0),
(3, 2, 0, 15, 0),
(4, 2, 0, 21, 0),
(5, 2, 0, 14, 0),
(5, 2, 0, 10, 0),
(6, 2, 0, 19, 0),
(7, 0, 0, 23, 0),
(7, 2, 0, 24, 0),
(5, 3, 0, 14, 0),
(4, 3, 0, 14, 0),
(7, 3, 0, 24, 0),
(2, 3, 0, 15, 0),
(3, 3, 0, 15, 0),
(5, 4, 0, 14, 0),
(6, 3, 0, 17, 0),
(1, 3, 0, 17, 0);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_acl_options`
--

CREATE TABLE `phpblun_acl_options` (
  `auth_option_id` mediumint(8) UNSIGNED NOT NULL,
  `auth_option` varchar(50) NOT NULL DEFAULT '',
  `is_global` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `is_local` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `founder_only` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_acl_options`
--

INSERT INTO `phpblun_acl_options` (`auth_option_id`, `auth_option`, `is_global`, `is_local`, `founder_only`) VALUES
(1, 'f_', 0, 1, 0),
(2, 'f_announce', 0, 1, 0),
(3, 'f_announce_global', 0, 1, 0),
(4, 'f_attach', 0, 1, 0),
(5, 'f_bbcode', 0, 1, 0),
(6, 'f_bump', 0, 1, 0),
(7, 'f_delete', 0, 1, 0),
(8, 'f_download', 0, 1, 0),
(9, 'f_edit', 0, 1, 0),
(10, 'f_email', 0, 1, 0),
(11, 'f_flash', 0, 1, 0),
(12, 'f_icons', 0, 1, 0),
(13, 'f_ignoreflood', 0, 1, 0),
(14, 'f_img', 0, 1, 0),
(15, 'f_list', 0, 1, 0),
(16, 'f_noapprove', 0, 1, 0),
(17, 'f_poll', 0, 1, 0),
(18, 'f_post', 0, 1, 0),
(19, 'f_postcount', 0, 1, 0),
(20, 'f_print', 0, 1, 0),
(21, 'f_read', 0, 1, 0),
(22, 'f_reply', 0, 1, 0),
(23, 'f_report', 0, 1, 0),
(24, 'f_search', 0, 1, 0),
(25, 'f_sigs', 0, 1, 0),
(26, 'f_smilies', 0, 1, 0),
(27, 'f_sticky', 0, 1, 0),
(28, 'f_subscribe', 0, 1, 0),
(29, 'f_user_lock', 0, 1, 0),
(30, 'f_vote', 0, 1, 0),
(31, 'f_votechg', 0, 1, 0),
(32, 'f_softdelete', 0, 1, 0),
(33, 'm_', 1, 1, 0),
(34, 'm_approve', 1, 1, 0),
(35, 'm_chgposter', 1, 1, 0),
(36, 'm_delete', 1, 1, 0),
(37, 'm_edit', 1, 1, 0),
(38, 'm_info', 1, 1, 0),
(39, 'm_lock', 1, 1, 0),
(40, 'm_merge', 1, 1, 0),
(41, 'm_move', 1, 1, 0),
(42, 'm_report', 1, 1, 0),
(43, 'm_split', 1, 1, 0),
(44, 'm_softdelete', 1, 1, 0),
(45, 'm_ban', 1, 0, 0),
(46, 'm_pm_report', 1, 0, 0),
(47, 'm_warn', 1, 0, 0),
(48, 'a_', 1, 0, 0),
(49, 'a_aauth', 1, 0, 0),
(50, 'a_attach', 1, 0, 0),
(51, 'a_authgroups', 1, 0, 0),
(52, 'a_authusers', 1, 0, 0),
(53, 'a_backup', 1, 0, 0),
(54, 'a_ban', 1, 0, 0),
(55, 'a_bbcode', 1, 0, 0),
(56, 'a_board', 1, 0, 0),
(57, 'a_bots', 1, 0, 0),
(58, 'a_clearlogs', 1, 0, 0),
(59, 'a_email', 1, 0, 0),
(60, 'a_extensions', 1, 0, 0),
(61, 'a_fauth', 1, 0, 0),
(62, 'a_forum', 1, 0, 0),
(63, 'a_forumadd', 1, 0, 0),
(64, 'a_forumdel', 1, 0, 0),
(65, 'a_group', 1, 0, 0),
(66, 'a_groupadd', 1, 0, 0),
(67, 'a_groupdel', 1, 0, 0),
(68, 'a_icons', 1, 0, 0),
(69, 'a_jabber', 1, 0, 0),
(70, 'a_language', 1, 0, 0),
(71, 'a_mauth', 1, 0, 0),
(72, 'a_modules', 1, 0, 0),
(73, 'a_names', 1, 0, 0),
(74, 'a_phpinfo', 1, 0, 0),
(75, 'a_profile', 1, 0, 0),
(76, 'a_prune', 1, 0, 0),
(77, 'a_ranks', 1, 0, 0),
(78, 'a_reasons', 1, 0, 0),
(79, 'a_roles', 1, 0, 0),
(80, 'a_search', 1, 0, 0),
(81, 'a_server', 1, 0, 0),
(82, 'a_styles', 1, 0, 0),
(83, 'a_switchperm', 1, 0, 0),
(84, 'a_uauth', 1, 0, 0),
(85, 'a_user', 1, 0, 0),
(86, 'a_userdel', 1, 0, 0),
(87, 'a_viewauth', 1, 0, 0),
(88, 'a_viewlogs', 1, 0, 0),
(89, 'a_words', 1, 0, 0),
(90, 'u_', 1, 0, 0),
(91, 'u_attach', 1, 0, 0),
(92, 'u_chgavatar', 1, 0, 0),
(93, 'u_chgcensors', 1, 0, 0),
(94, 'u_chgemail', 1, 0, 0),
(95, 'u_chggrp', 1, 0, 0),
(96, 'u_chgname', 1, 0, 0),
(97, 'u_chgpasswd', 1, 0, 0),
(98, 'u_chgprofileinfo', 1, 0, 0),
(99, 'u_download', 1, 0, 0),
(100, 'u_hideonline', 1, 0, 0),
(101, 'u_ignoreflood', 1, 0, 0),
(102, 'u_masspm', 1, 0, 0),
(103, 'u_masspm_group', 1, 0, 0),
(104, 'u_pm_attach', 1, 0, 0),
(105, 'u_pm_bbcode', 1, 0, 0),
(106, 'u_pm_delete', 1, 0, 0),
(107, 'u_pm_download', 1, 0, 0),
(108, 'u_pm_edit', 1, 0, 0),
(109, 'u_pm_emailpm', 1, 0, 0),
(110, 'u_pm_flash', 1, 0, 0),
(111, 'u_pm_forward', 1, 0, 0),
(112, 'u_pm_img', 1, 0, 0),
(113, 'u_pm_printpm', 1, 0, 0),
(114, 'u_pm_smilies', 1, 0, 0),
(115, 'u_readpm', 1, 0, 0),
(116, 'u_savedrafts', 1, 0, 0),
(117, 'u_search', 1, 0, 0),
(118, 'u_sendemail', 1, 0, 0),
(119, 'u_sendim', 1, 0, 0),
(120, 'u_sendpm', 1, 0, 0),
(121, 'u_sig', 1, 0, 0),
(122, 'u_viewonline', 1, 0, 0),
(123, 'u_viewprofile', 1, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_acl_roles`
--

CREATE TABLE `phpblun_acl_roles` (
  `role_id` mediumint(8) UNSIGNED NOT NULL,
  `role_name` varchar(255) NOT NULL DEFAULT '',
  `role_description` text NOT NULL,
  `role_type` varchar(10) NOT NULL DEFAULT '',
  `role_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_acl_roles`
--

INSERT INTO `phpblun_acl_roles` (`role_id`, `role_name`, `role_description`, `role_type`, `role_order`) VALUES
(1, 'ROLE_ADMIN_STANDARD', 'ROLE_DESCRIPTION_ADMIN_STANDARD', 'a_', 1),
(2, 'ROLE_ADMIN_FORUM', 'ROLE_DESCRIPTION_ADMIN_FORUM', 'a_', 3),
(3, 'ROLE_ADMIN_USERGROUP', 'ROLE_DESCRIPTION_ADMIN_USERGROUP', 'a_', 4),
(4, 'ROLE_ADMIN_FULL', 'ROLE_DESCRIPTION_ADMIN_FULL', 'a_', 2),
(5, 'ROLE_USER_FULL', 'ROLE_DESCRIPTION_USER_FULL', 'u_', 3),
(6, 'ROLE_USER_STANDARD', 'ROLE_DESCRIPTION_USER_STANDARD', 'u_', 1),
(7, 'ROLE_USER_LIMITED', 'ROLE_DESCRIPTION_USER_LIMITED', 'u_', 2),
(8, 'ROLE_USER_NOPM', 'ROLE_DESCRIPTION_USER_NOPM', 'u_', 4),
(9, 'ROLE_USER_NOAVATAR', 'ROLE_DESCRIPTION_USER_NOAVATAR', 'u_', 5),
(10, 'ROLE_MOD_FULL', 'ROLE_DESCRIPTION_MOD_FULL', 'm_', 3),
(11, 'ROLE_MOD_STANDARD', 'ROLE_DESCRIPTION_MOD_STANDARD', 'm_', 1),
(12, 'ROLE_MOD_SIMPLE', 'ROLE_DESCRIPTION_MOD_SIMPLE', 'm_', 2),
(13, 'ROLE_MOD_QUEUE', 'ROLE_DESCRIPTION_MOD_QUEUE', 'm_', 4),
(14, 'ROLE_FORUM_FULL', 'ROLE_DESCRIPTION_FORUM_FULL', 'f_', 7),
(15, 'ROLE_FORUM_STANDARD', 'ROLE_DESCRIPTION_FORUM_STANDARD', 'f_', 5),
(16, 'ROLE_FORUM_NOACCESS', 'ROLE_DESCRIPTION_FORUM_NOACCESS', 'f_', 1),
(17, 'ROLE_FORUM_READONLY', 'ROLE_DESCRIPTION_FORUM_READONLY', 'f_', 2),
(18, 'ROLE_FORUM_LIMITED', 'ROLE_DESCRIPTION_FORUM_LIMITED', 'f_', 3),
(19, 'ROLE_FORUM_BOT', 'ROLE_DESCRIPTION_FORUM_BOT', 'f_', 9),
(20, 'ROLE_FORUM_ONQUEUE', 'ROLE_DESCRIPTION_FORUM_ONQUEUE', 'f_', 8),
(21, 'ROLE_FORUM_POLLS', 'ROLE_DESCRIPTION_FORUM_POLLS', 'f_', 6),
(22, 'ROLE_FORUM_LIMITED_POLLS', 'ROLE_DESCRIPTION_FORUM_LIMITED_POLLS', 'f_', 4),
(23, 'ROLE_USER_NEW_MEMBER', 'ROLE_DESCRIPTION_USER_NEW_MEMBER', 'u_', 6),
(24, 'ROLE_FORUM_NEW_MEMBER', 'ROLE_DESCRIPTION_FORUM_NEW_MEMBER', 'f_', 10);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_acl_roles_data`
--

CREATE TABLE `phpblun_acl_roles_data` (
  `role_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `auth_option_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `auth_setting` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_acl_roles_data`
--

INSERT INTO `phpblun_acl_roles_data` (`role_id`, `auth_option_id`, `auth_setting`) VALUES
(1, 48, 1),
(1, 50, 1),
(1, 51, 1),
(1, 52, 1),
(1, 54, 1),
(1, 55, 1),
(1, 56, 1),
(1, 60, 1),
(1, 61, 1),
(1, 62, 1),
(1, 63, 1),
(1, 64, 1),
(1, 65, 1),
(1, 66, 1),
(1, 67, 1),
(1, 68, 1),
(1, 71, 1),
(1, 73, 1),
(1, 75, 1),
(1, 76, 1),
(1, 77, 1),
(1, 78, 1),
(1, 84, 1),
(1, 85, 1),
(1, 86, 1),
(1, 87, 1),
(1, 88, 1),
(1, 89, 1),
(2, 48, 1),
(2, 51, 1),
(2, 52, 1),
(2, 61, 1),
(2, 62, 1),
(2, 63, 1),
(2, 64, 1),
(2, 71, 1),
(2, 76, 1),
(2, 84, 1),
(2, 87, 1),
(2, 88, 1),
(3, 48, 1),
(3, 51, 1),
(3, 52, 1),
(3, 54, 1),
(3, 65, 1),
(3, 66, 1),
(3, 67, 1),
(3, 77, 1),
(3, 84, 1),
(3, 85, 1),
(3, 87, 1),
(3, 88, 1),
(4, 48, 1),
(4, 49, 1),
(4, 50, 1),
(4, 51, 1),
(4, 52, 1),
(4, 53, 1),
(4, 54, 1),
(4, 55, 1),
(4, 56, 1),
(4, 57, 1),
(4, 58, 1),
(4, 59, 1),
(4, 60, 1),
(4, 61, 1),
(4, 62, 1),
(4, 63, 1),
(4, 64, 1),
(4, 65, 1),
(4, 66, 1),
(4, 67, 1),
(4, 68, 1),
(4, 69, 1),
(4, 70, 1),
(4, 71, 1),
(4, 72, 1),
(4, 73, 1),
(4, 74, 1),
(4, 75, 1),
(4, 76, 1),
(4, 77, 1),
(4, 78, 1),
(4, 79, 1),
(4, 80, 1),
(4, 81, 1),
(4, 82, 1),
(4, 83, 1),
(4, 84, 1),
(4, 85, 1),
(4, 86, 1),
(4, 87, 1),
(4, 88, 1),
(4, 89, 1),
(5, 90, 1),
(5, 91, 1),
(5, 92, 1),
(5, 93, 1),
(5, 94, 1),
(5, 95, 1),
(5, 96, 1),
(5, 97, 1),
(5, 98, 1),
(5, 99, 1),
(5, 100, 1),
(5, 101, 1),
(5, 102, 1),
(5, 103, 1),
(5, 104, 1),
(5, 105, 1),
(5, 106, 1),
(5, 107, 1),
(5, 108, 1),
(5, 109, 1),
(5, 110, 1),
(5, 111, 1),
(5, 112, 1),
(5, 113, 1),
(5, 114, 1),
(5, 115, 1),
(5, 116, 1),
(5, 117, 1),
(5, 118, 1),
(5, 119, 1),
(5, 120, 1),
(5, 121, 1),
(5, 122, 1),
(5, 123, 1),
(6, 90, 1),
(6, 91, 1),
(6, 92, 1),
(6, 93, 1),
(6, 94, 1),
(6, 97, 1),
(6, 98, 1),
(6, 99, 1),
(6, 100, 1),
(6, 102, 1),
(6, 103, 1),
(6, 104, 1),
(6, 105, 1),
(6, 106, 1),
(6, 107, 1),
(6, 108, 1),
(6, 109, 1),
(6, 112, 1),
(6, 113, 1),
(6, 114, 1),
(6, 115, 1),
(6, 116, 1),
(6, 117, 1),
(6, 118, 1),
(6, 119, 1),
(6, 120, 1),
(6, 121, 1),
(6, 123, 1),
(7, 90, 1),
(7, 92, 1),
(7, 93, 1),
(7, 94, 1),
(7, 97, 1),
(7, 98, 1),
(7, 99, 1),
(7, 100, 1),
(7, 105, 1),
(7, 106, 1),
(7, 107, 1),
(7, 108, 1),
(7, 111, 1),
(7, 112, 1),
(7, 113, 1),
(7, 114, 1),
(7, 115, 1),
(7, 120, 1),
(7, 121, 1),
(7, 123, 1),
(8, 90, 1),
(8, 92, 1),
(8, 93, 1),
(8, 94, 1),
(8, 97, 1),
(8, 99, 1),
(8, 100, 1),
(8, 102, 0),
(8, 103, 0),
(8, 115, 0),
(8, 120, 0),
(8, 121, 1),
(8, 123, 1),
(9, 90, 1),
(9, 92, 0),
(9, 93, 1),
(9, 94, 1),
(9, 97, 1),
(9, 98, 1),
(9, 99, 1),
(9, 100, 1),
(9, 105, 1),
(9, 106, 1),
(9, 107, 1),
(9, 108, 1),
(9, 111, 1),
(9, 112, 1),
(9, 113, 1),
(9, 114, 1),
(9, 115, 1),
(9, 120, 1),
(9, 121, 1),
(9, 123, 1),
(10, 33, 1),
(10, 34, 1),
(10, 35, 1),
(10, 36, 1),
(10, 37, 1),
(10, 38, 1),
(10, 39, 1),
(10, 40, 1),
(10, 41, 1),
(10, 42, 1),
(10, 43, 1),
(10, 44, 1),
(10, 45, 1),
(10, 46, 1),
(10, 47, 1),
(11, 33, 1),
(11, 34, 1),
(11, 36, 1),
(11, 37, 1),
(11, 38, 1),
(11, 39, 1),
(11, 40, 1),
(11, 41, 1),
(11, 42, 1),
(11, 43, 1),
(11, 44, 1),
(11, 46, 1),
(11, 47, 1),
(12, 33, 1),
(12, 36, 1),
(12, 37, 1),
(12, 38, 1),
(12, 42, 1),
(12, 44, 1),
(12, 46, 1),
(13, 33, 1),
(13, 34, 1),
(13, 37, 1),
(14, 1, 1),
(14, 2, 1),
(14, 3, 1),
(14, 4, 1),
(14, 5, 1),
(14, 6, 1),
(14, 7, 1),
(14, 8, 1),
(14, 9, 1),
(14, 10, 1),
(14, 11, 1),
(14, 12, 1),
(14, 13, 1),
(14, 14, 1),
(14, 15, 1),
(14, 16, 1),
(14, 17, 1),
(14, 18, 1),
(14, 19, 1),
(14, 20, 1),
(14, 21, 1),
(14, 22, 1),
(14, 23, 1),
(14, 24, 1),
(14, 25, 1),
(14, 26, 1),
(14, 27, 1),
(14, 28, 1),
(14, 29, 1),
(14, 30, 1),
(14, 31, 1),
(14, 32, 1),
(15, 1, 1),
(15, 4, 1),
(15, 5, 1),
(15, 6, 1),
(15, 7, 1),
(15, 8, 1),
(15, 9, 1),
(15, 10, 1),
(15, 12, 1),
(15, 14, 1),
(15, 15, 1),
(15, 16, 1),
(15, 18, 1),
(15, 19, 1),
(15, 20, 1),
(15, 21, 1),
(15, 22, 1),
(15, 23, 1),
(15, 24, 1),
(15, 25, 1),
(15, 26, 1),
(15, 28, 1),
(15, 30, 1),
(15, 31, 1),
(15, 32, 1),
(16, 1, 0),
(17, 1, 1),
(17, 8, 1),
(17, 15, 1),
(17, 20, 1),
(17, 21, 1),
(17, 24, 1),
(17, 28, 1),
(18, 1, 1),
(18, 5, 1),
(18, 8, 1),
(18, 9, 1),
(18, 10, 1),
(18, 14, 1),
(18, 15, 1),
(18, 16, 1),
(18, 18, 1),
(18, 19, 1),
(18, 20, 1),
(18, 21, 1),
(18, 22, 1),
(18, 23, 1),
(18, 24, 1),
(18, 25, 1),
(18, 26, 1),
(18, 28, 1),
(18, 30, 1),
(18, 32, 1),
(19, 1, 1),
(19, 8, 1),
(19, 15, 1),
(19, 20, 1),
(19, 21, 1),
(20, 1, 1),
(20, 4, 1),
(20, 5, 1),
(20, 8, 1),
(20, 9, 1),
(20, 10, 1),
(20, 14, 1),
(20, 15, 1),
(20, 16, 0),
(20, 18, 1),
(20, 19, 1),
(20, 20, 1),
(20, 21, 1),
(20, 22, 1),
(20, 23, 1),
(20, 24, 1),
(20, 25, 1),
(20, 26, 1),
(20, 28, 1),
(20, 30, 1),
(20, 32, 1),
(21, 1, 1),
(21, 4, 1),
(21, 5, 1),
(21, 6, 1),
(21, 7, 1),
(21, 8, 1),
(21, 9, 1),
(21, 10, 1),
(21, 12, 1),
(21, 14, 1),
(21, 15, 1),
(21, 16, 1),
(21, 17, 1),
(21, 18, 1),
(21, 19, 1),
(21, 20, 1),
(21, 21, 1),
(21, 22, 1),
(21, 23, 1),
(21, 24, 1),
(21, 25, 1),
(21, 26, 1),
(21, 28, 1),
(21, 30, 1),
(21, 31, 1),
(21, 32, 1),
(22, 1, 1),
(22, 5, 1),
(22, 8, 1),
(22, 9, 1),
(22, 10, 1),
(22, 14, 1),
(22, 15, 1),
(22, 16, 1),
(22, 17, 1),
(22, 18, 1),
(22, 19, 1),
(22, 20, 1),
(22, 21, 1),
(22, 22, 1),
(22, 23, 1),
(22, 24, 1),
(22, 25, 1),
(22, 26, 1),
(22, 28, 1),
(22, 30, 1),
(22, 32, 1),
(23, 98, 0),
(23, 102, 0),
(23, 103, 0),
(23, 120, 0),
(24, 16, 0);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_acl_users`
--

CREATE TABLE `phpblun_acl_users` (
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `forum_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `auth_option_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `auth_role_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `auth_setting` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_attachments`
--

CREATE TABLE `phpblun_attachments` (
  `attach_id` int(10) UNSIGNED NOT NULL,
  `post_msg_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `in_message` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `poster_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_orphan` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `physical_filename` varchar(255) NOT NULL DEFAULT '',
  `real_filename` varchar(255) NOT NULL DEFAULT '',
  `download_count` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `attach_comment` text NOT NULL,
  `extension` varchar(100) NOT NULL DEFAULT '',
  `mimetype` varchar(100) NOT NULL DEFAULT '',
  `filesize` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `filetime` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `thumbnail` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_attachments`
--

INSERT INTO `phpblun_attachments` (`attach_id`, `post_msg_id`, `topic_id`, `in_message`, `poster_id`, `is_orphan`, `physical_filename`, `real_filename`, `download_count`, `attach_comment`, `extension`, `mimetype`, `filesize`, `filetime`, `thumbnail`) VALUES
(1, 4, 4, 0, 49, 0, '49_ceafa996d1551aca985fccb88913f74a', '1488237279-job-231.pdf', 14358, '', 'pdf', 'application/pdf', 121878, 1488241368, 0),
(2, 0, 0, 0, 67, 1, '67_9a38859e1dae9a3318981d9f80a9f564', 'Screen Shot 2017-03-23 at 7.52.36 PM.png', 0, '', 'png', 'image/png', 54023, 1490322387, 0),
(3, 29, 15, 0, 67, 0, '67_a5e0917d948465166d44718e58f8eb18', 'Screen Shot 2017-03-23 at 7.56.03 PM.png', 11, '', 'png', 'image/png', 43893, 1490322452, 0),
(4, 29, 15, 0, 67, 0, '67_2a8caf3751a582c66adbfe79c24ba1a8', 'Screen Shot 2017-03-23 at 7.52.36 PM.png', 11, '', 'png', 'image/png', 54023, 1490322458, 0),
(5, 30, 16, 0, 67, 0, '67_b38939e0e8951749776ca25eeaaf526a', 'Screen Shot 2017-03-24 at 3.17.13 PM.png', 5, '', 'png', 'image/png', 12601, 1490406573, 0),
(6, 30, 16, 0, 67, 0, '67_d980abf9e9f6b59760906cd399ada118', 'Screen Shot 2017-03-24 at 3.16.11 PM.png', 5, '', 'png', 'image/png', 125727, 1490406579, 0),
(7, 30, 16, 0, 67, 0, '67_2a64c2ba75afc0df020213432e6ef79f', 'Screen Shot 2017-03-24 at 3.16.58 PM.png', 5, '', 'png', 'image/png', 63539, 1490406582, 0),
(9, 33, 17, 0, 67, 0, '67_9b36868558de59f7f444a27d922c5602', 'JobCapper Mobile Issues Feature Page.png', 5, '', 'png', 'image/png', 71137, 1490897264, 0),
(10, 36, 18, 0, 60, 0, '60_baa65142ce80be8063e1fd509f2773d8', 'Job List Header.png', 2, '', 'png', 'image/png', 21410, 1491243056, 0),
(11, 47, 25, 0, 60, 0, '60_8b3a935f3e186724e6d54aee8fefaf89', 'Signup email error.png', 1, '', 'png', 'image/png', 122395, 1491243937, 0),
(12, 48, 26, 0, 60, 0, '60_9867635fa0641a591126157b9fd8cbf2', 'Verify email image.png', 1, '', 'png', 'image/png', 172653, 1491244088, 0),
(13, 50, 28, 0, 60, 0, '60_9edf8cddff3e6a077ef103f8c77e46db', 'account is active error.png', 6, '', 'png', 'image/png', 17920, 1491244267, 0),
(14, 51, 29, 0, 60, 0, '60_3cc4bfaf5da2a75b6e70d410a7e591cf', 'signup step 4 text.png', 3, '', 'png', 'image/png', 186792, 1491244436, 0),
(15, 52, 30, 0, 60, 0, '60_9de886eccd4739f2ea293188e8dbbae4', 'Account levels.png', 2, '', 'png', 'image/png', 26979, 1491244535, 0),
(16, 59, 36, 0, 60, 0, '60_370faa24494036b014b4a9a4c7b66ac7', 'profile edits.png', 2, '', 'png', 'image/png', 90301, 1491245011, 0);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_banlist`
--

CREATE TABLE `phpblun_banlist` (
  `ban_id` int(10) UNSIGNED NOT NULL,
  `ban_userid` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `ban_ip` varchar(40) NOT NULL DEFAULT '',
  `ban_email` varchar(100) NOT NULL DEFAULT '',
  `ban_start` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `ban_end` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `ban_exclude` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `ban_reason` varchar(255) NOT NULL DEFAULT '',
  `ban_give_reason` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_bbcodes`
--

CREATE TABLE `phpblun_bbcodes` (
  `bbcode_id` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `bbcode_tag` varchar(16) NOT NULL DEFAULT '',
  `bbcode_helpline` varchar(255) NOT NULL DEFAULT '',
  `display_on_posting` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `bbcode_match` text NOT NULL,
  `bbcode_tpl` mediumtext NOT NULL,
  `first_pass_match` mediumtext NOT NULL,
  `first_pass_replace` mediumtext NOT NULL,
  `second_pass_match` mediumtext NOT NULL,
  `second_pass_replace` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_bookmarks`
--

CREATE TABLE `phpblun_bookmarks` (
  `topic_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_bots`
--

CREATE TABLE `phpblun_bots` (
  `bot_id` int(10) UNSIGNED NOT NULL,
  `bot_active` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `bot_name` varchar(255) NOT NULL DEFAULT '',
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `bot_agent` varchar(255) NOT NULL DEFAULT '',
  `bot_ip` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_config`
--

CREATE TABLE `phpblun_config` (
  `config_name` varchar(255) NOT NULL DEFAULT '',
  `config_value` varchar(255) NOT NULL DEFAULT '',
  `is_dynamic` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_config`
--

INSERT INTO `phpblun_config` (`config_name`, `config_value`, `is_dynamic`) VALUES
('active_sessions', '0', 0),
('allow_attachments', '1', 0),
('allow_autologin', '1', 0),
('allow_avatar', '1', 0),
('allow_avatar_gravatar', '0', 0),
('allow_avatar_local', '0', 0),
('allow_avatar_remote', '0', 0),
('allow_avatar_remote_upload', '0', 0),
('allow_avatar_upload', '1', 0),
('allow_bbcode', '1', 0),
('allow_birthdays', '1', 0),
('allow_board_notifications', '1', 0),
('allow_bookmarks', '1', 0),
('allow_cdn', '0', 0),
('allow_emailreuse', '0', 0),
('allow_forum_notify', '1', 0),
('allow_live_searches', '1', 0),
('allow_mass_pm', '1', 0),
('allow_name_chars', 'USERNAME_CHARS_ANY', 0),
('allow_namechange', '0', 0),
('allow_nocensors', '0', 0),
('allow_password_reset', '1', 0),
('allow_pm_attach', '0', 0),
('allow_pm_report', '1', 0),
('allow_post_flash', '1', 0),
('allow_post_links', '1', 0),
('allow_privmsg', '1', 0),
('allow_quick_reply', '1', 0),
('allow_sig', '1', 0),
('allow_sig_bbcode', '1', 0),
('allow_sig_flash', '0', 0),
('allow_sig_img', '1', 0),
('allow_sig_links', '1', 0),
('allow_sig_pm', '1', 0),
('allow_sig_smilies', '1', 0),
('allow_smilies', '1', 0),
('allow_topic_notify', '1', 0),
('allow_viglink_phpbb', '1', 0),
('allowed_schemes_links', 'http,https,ftp', 0),
('assets_version', '2', 0),
('attachment_quota', '209715200', 0),
('auth_bbcode_pm', '1', 0),
('auth_flash_pm', '0', 0),
('auth_img_pm', '1', 0),
('auth_method', 'db', 0),
('auth_oauth_bitly_key', '', 0),
('auth_oauth_bitly_secret', '', 0),
('auth_oauth_facebook_key', '', 0),
('auth_oauth_facebook_secret', '', 0),
('auth_oauth_google_key', '', 0),
('auth_oauth_google_secret', '', 0),
('auth_oauth_twitter_key', '', 0),
('auth_oauth_twitter_secret', '', 0),
('auth_smilies_pm', '1', 0),
('avatar_filesize', '6144', 0),
('avatar_gallery_path', 'images/avatars/gallery', 0),
('avatar_max_height', '90', 0),
('avatar_max_width', '90', 0),
('avatar_min_height', '20', 0),
('avatar_min_width', '20', 0),
('avatar_path', 'images/avatars/upload', 0),
('avatar_salt', 'ecarecrbrqtmkudjmgmk6icfnfmo3yho', 0),
('board_contact', 'admin@jobcapper.com', 0),
('board_contact_name', 'JobCapper Administration', 0),
('board_disable', '0', 0),
('board_disable_msg', '', 0),
('board_email', 'admin@jobcapper.com', 0),
('board_email_form', '1', 0),
('board_email_sig', 'Thank You\nJobCapper Administration', 0),
('board_hide_emails', '1', 0),
('board_index_text', 'JobCapper Forum', 0),
('board_startdate', '1488207901', 0),
('board_timezone', 'America/Chicago', 0),
('browser_check', '1', 0),
('bump_interval', '5', 0),
('bump_type', 'd', 0),
('cache_gc', '7200', 0),
('cache_last_gc', '1743233470', 1),
('captcha_gd', '1', 0),
('captcha_gd_3d_noise', '1', 0),
('captcha_gd_fonts', '1', 0),
('captcha_gd_foreground_noise', '0', 0),
('captcha_gd_wave', '0', 0),
('captcha_gd_x_grid', '25', 0),
('captcha_gd_y_grid', '25', 0),
('captcha_plugin', 'core.captcha.plugins.nogd', 0),
('check_attachment_content', '1', 0),
('check_dnsbl', '0', 0),
('chg_passforce', '0', 0),
('confirm_refresh', '1', 0),
('contact_admin_form_enable', '1', 0),
('cookie_domain', 'jobcapper.com', 0),
('cookie_name', 'phpbb3_ndwfl', 0),
('cookie_path', '/', 0),
('cookie_secure', '', 0),
('coppa_enable', '1', 0),
('coppa_fax', '', 0),
('coppa_mail', '', 0),
('cron_lock', '0', 1),
('database_gc', '604800', 0),
('database_last_gc', '1744308637', 1),
('dbms_version', '5.6.35', 0),
('default_dateformat', 'D M d, Y g:i a', 0),
('default_lang', 'en', 0),
('default_style', '7', 0),
('delete_time', '5', 0),
('display_last_edited', '1', 0),
('display_last_subject', '1', 0),
('display_order', '0', 0),
('edit_time', '5', 0),
('email_check_mx', '1', 0),
('email_enable', '1', 0),
('email_function_name', 'mail', 0),
('email_max_chunk_size', '50', 0),
('email_package_size', '20', 0),
('enable_confirm', '1', 0),
('enable_mod_rewrite', '0', 0),
('enable_pm_icons', '1', 0),
('enable_post_confirm', '1', 0),
('extension_force_unstable', '0', 0),
('feed_enable', '1', 0),
('feed_forum', '1', 0),
('feed_http_auth', '0', 0),
('feed_item_statistics', '1', 0),
('feed_limit_post', '15', 0),
('feed_limit_topic', '10', 0),
('feed_overall', '1', 0),
('feed_overall_forums', '0', 0),
('feed_topic', '1', 0),
('feed_topics_active', '0', 0),
('feed_topics_new', '1', 0),
('flood_interval', '15', 0),
('force_server_vars', '1', 0),
('form_token_lifetime', '7200', 0),
('form_token_mintime', '0', 0),
('form_token_sid_guests', '1', 0),
('forward_pm', '1', 0),
('forwarded_for_check', '0', 0),
('full_folder_action', '2', 0),
('fulltext_mysql_max_word_len', '254', 0),
('fulltext_mysql_min_word_len', '4', 0),
('fulltext_native_common_thres', '5', 0),
('fulltext_native_load_upd', '1', 0),
('fulltext_native_max_chars', '14', 0),
('fulltext_native_min_chars', '3', 0),
('fulltext_postgres_max_word_len', '254', 0),
('fulltext_postgres_min_word_len', '4', 0),
('fulltext_postgres_ts_name', 'simple', 0),
('fulltext_sphinx_id', 'b00655c3805a65d3', 0),
('fulltext_sphinx_indexer_mem_limit', '512', 0),
('fulltext_sphinx_stopwords', '0', 0),
('gzip_compress', '0', 0),
('help_send_statistics', '1', 0),
('help_send_statistics_time', '0', 0),
('hot_threshold', '15', 0),
('icons_path', 'images/icons', 0),
('img_create_thumbnail', '0', 0),
('img_display_inlined', '1', 0),
('img_imagick', '', 0),
('img_link_height', '0', 0),
('img_link_width', '0', 0),
('img_max_height', '0', 0),
('img_max_thumb_width', '400', 0),
('img_max_width', '0', 0),
('img_min_thumb_filesize', '12000', 0),
('ip_check', '3', 0),
('ip_login_limit_max', '50', 0),
('ip_login_limit_time', '21600', 0),
('ip_login_limit_use_forwarded', '0', 0),
('jab_enable', '0', 0),
('jab_host', '', 0),
('jab_package_size', '20', 0),
('jab_password', '', 0),
('jab_port', '5222', 0),
('jab_use_ssl', '0', 0),
('jab_username', '', 0),
('last_queue_run', '1491804553', 1),
('ldap_base_dn', '', 0),
('ldap_email', '', 0),
('ldap_password', '', 0),
('ldap_port', '', 0),
('ldap_server', '', 0),
('ldap_uid', '', 0),
('ldap_user', '', 0),
('ldap_user_filter', '', 0),
('legend_sort_groupname', '0', 0),
('limit_load', '0', 0),
('limit_search_load', '0', 0),
('load_anon_lastread', '0', 0),
('load_birthdays', '1', 0),
('load_cpf_memberlist', '1', 0),
('load_cpf_pm', '1', 0),
('load_cpf_viewprofile', '1', 0),
('load_cpf_viewtopic', '1', 0),
('load_db_lastread', '1', 0),
('load_db_track', '1', 0),
('load_jquery_url', '//ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js', 0),
('load_jumpbox', '1', 0),
('load_moderators', '1', 0),
('load_notifications', '1', 0),
('load_online', '1', 0),
('load_online_guests', '1', 0),
('load_online_time', '5', 0),
('load_onlinetrack', '1', 0),
('load_search', '1', 0),
('load_tplcompile', '1', 0),
('load_unreads_search', '1', 0),
('load_user_activity', '1', 0),
('max_attachments', '3', 0),
('max_attachments_pm', '1', 0),
('max_autologin_time', '0', 0),
('max_filesize', '5242880', 0),
('max_filesize_pm', '512000', 0),
('max_login_attempts', '5', 0),
('max_name_chars', '50', 0),
('max_num_search_keywords', '10', 0),
('max_pass_chars', '100', 0),
('max_poll_options', '10', 0),
('max_post_chars', '2000', 0),
('max_post_font_size', '200', 0),
('max_post_img_height', '0', 0),
('max_post_img_width', '500', 0),
('max_post_smilies', '10', 0),
('max_post_urls', '10', 0),
('max_quote_depth', '3', 0),
('max_reg_attempts', '5', 0),
('max_sig_chars', '255', 0),
('max_sig_font_size', '200', 0),
('max_sig_img_height', '0', 0),
('max_sig_img_width', '200', 0),
('max_sig_smilies', '5', 0),
('max_sig_urls', '5', 0),
('mime_triggers', 'body|head|html|img|plaintext|a href|pre|script|table|title', 0),
('min_name_chars', '3', 0),
('min_pass_chars', '6', 0),
('min_post_chars', '1', 0),
('min_search_author_chars', '3', 0),
('new_member_group_default', '0', 0),
('new_member_post_limit', '3', 0),
('newest_user_colour', '', 1),
('newest_user_id', '12', 1),
('newest_username', 'serge@commodity-watch.com', 1),
('num_files', '14', 1),
('num_posts', '67', 1),
('num_topics', '38', 1),
('num_users', '197', 1),
('override_user_style', '1', 0),
('pass_complex', 'PASS_TYPE_ALPHA', 0),
('phpbb_viglink_api_key', 'e4fd14f5d7f2bb6d80b8f8da1354718c', 0),
('plupload_last_gc', '0', 1),
('plupload_salt', 'masbzowdcjo0zdqhx1g1gbjplhqpu7iv', 0),
('pm_edit_time', '0', 0),
('pm_max_boxes', '4', 0),
('pm_max_msgs', '50', 0),
('pm_max_recipients', '0', 0),
('posts_per_page', '25', 0),
('print_pm', '1', 0),
('questionnaire_unique_id', '3099ab8781745f18', 0),
('queue_interval', '60', 0),
('rand_seed', 'ecdecc739592ab13776ea9530a3785d7', 1),
('rand_seed_last_update', '1748182755', 1),
('ranks_path', 'images/ranks', 0),
('read_notification_expire_days', '30', 0),
('read_notification_gc', '86400', 0),
('read_notification_last_gc', '1744546230', 1),
('record_online_date', '1715659313', 1),
('record_online_users', '84', 1),
('referer_validation', '0', 0),
('remote_upload_verify', '0', 0),
('require_activation', '1', 0),
('script_path', '/forum', 0),
('search_anonymous_interval', '0', 0),
('search_block_size', '250', 0),
('search_gc', '7200', 0),
('search_indexing_state', '', 1),
('search_interval', '0', 0),
('search_last_gc', '1743233400', 1),
('search_store_results', '1800', 0),
('search_type', '\\phpbb\\search\\fulltext_native', 0),
('secure_allow_deny', '1', 0),
('secure_allow_empty_referer', '1', 0),
('secure_downloads', '0', 0),
('server_name', 'jobcapper.com', 0),
('server_port', '80', 0),
('server_protocol', 'https://', 0),
('session_gc', '3600', 0),
('session_last_gc', '1744546249', 1),
('session_length', '3600', 0),
('site_desc', 'JobCapper has the best support out of all contractor software companies, whether it is helping contractors do taxes or connect with other contractors.', 0),
('site_home_text', 'JobCapper', 0),
('site_home_url', 'https://www.jobcapper.com', 0),
('sitename', 'JobCapper Project Management and Accounting Software Support', 0),
('smilies_path', 'images/smilies', 0),
('smilies_per_page', '50', 0),
('smtp_auth_method', 'PLAIN', 0),
('smtp_delivery', '0', 0),
('smtp_host', '', 0),
('smtp_password', 'Eastland2017', 0),
('smtp_port', '0', 0),
('smtp_username', 'perdman', 0),
('teampage_forums', '1', 0),
('teampage_memberships', '1', 0),
('topics_per_page', '25', 0),
('tpl_allow_php', '0', 0),
('upload_dir_size', '1130289', 1),
('upload_icons_path', 'images/upload_icons', 0),
('upload_path', 'files', 0),
('use_system_cron', '0', 0),
('version', '3.2.0', 0),
('viglink_api_siteid', '3f2d1dd48e3a0619700ff66b9ee14a1a', 0),
('viglink_ask_admin', '', 0),
('viglink_convert_account_url', 'https://www.viglink.com/users/convertAccount?key=e4fd14f5d7f2bb6d80b8f8da1354718c&amp;subId=15c409ef52648ca7e9c8974704e8e32b&amp;expiration=1519775325&amp;signature=3fb8a33f8e45f080541b8a5be7b27633', 0),
('viglink_enabled', '0', 0),
('viglink_last_gc', '1491016287', 1),
('warnings_expire_days', '90', 0),
('warnings_gc', '14400', 0),
('warnings_last_gc', '1743233459', 1);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_config_text`
--

CREATE TABLE `phpblun_config_text` (
  `config_name` varchar(255) NOT NULL DEFAULT '',
  `config_value` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_config_text`
--

INSERT INTO `phpblun_config_text` (`config_name`, `config_value`) VALUES
('contact_admin_info', ''),
('contact_admin_info_bitfield', ''),
('contact_admin_info_flags', '7'),
('contact_admin_info_uid', '');

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_confirm`
--

CREATE TABLE `phpblun_confirm` (
  `confirm_id` char(32) NOT NULL DEFAULT '',
  `session_id` char(32) NOT NULL DEFAULT '',
  `confirm_type` tinyint(4) NOT NULL DEFAULT 0,
  `code` varchar(8) NOT NULL DEFAULT '',
  `seed` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `attempts` mediumint(8) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_disallow`
--

CREATE TABLE `phpblun_disallow` (
  `disallow_id` mediumint(8) UNSIGNED NOT NULL,
  `disallow_username` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_drafts`
--

CREATE TABLE `phpblun_drafts` (
  `draft_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `forum_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `save_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `draft_subject` varchar(255) NOT NULL DEFAULT '',
  `draft_message` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_ext`
--

CREATE TABLE `phpblun_ext` (
  `ext_name` varchar(255) NOT NULL DEFAULT '',
  `ext_active` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `ext_state` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_ext`
--

INSERT INTO `phpblun_ext` (`ext_name`, `ext_active`, `ext_state`) VALUES
('phpbb/viglink', 1, 'b:0;');

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_extensions`
--

CREATE TABLE `phpblun_extensions` (
  `extension_id` mediumint(8) UNSIGNED NOT NULL,
  `group_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `extension` varchar(100) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_extensions`
--

INSERT INTO `phpblun_extensions` (`extension_id`, `group_id`, `extension`) VALUES
(1, 1, 'gif'),
(2, 1, 'png'),
(3, 1, 'jpeg'),
(4, 1, 'jpg'),
(5, 1, 'tif'),
(6, 1, 'tiff'),
(7, 1, 'tga'),
(8, 2, 'gtar'),
(9, 2, 'gz'),
(10, 2, 'tar'),
(11, 2, 'zip'),
(12, 2, 'rar'),
(13, 2, 'ace'),
(14, 2, 'torrent'),
(15, 2, 'tgz'),
(16, 2, 'bz2'),
(17, 2, '7z'),
(18, 3, 'txt'),
(19, 3, 'c'),
(20, 3, 'h'),
(21, 3, 'cpp'),
(22, 3, 'hpp'),
(23, 3, 'diz'),
(24, 3, 'csv'),
(25, 3, 'ini'),
(26, 3, 'log'),
(27, 3, 'js'),
(28, 3, 'xml'),
(29, 4, 'xls'),
(30, 4, 'xlsx'),
(31, 4, 'xlsm'),
(32, 4, 'xlsb'),
(33, 4, 'doc'),
(34, 4, 'docx'),
(35, 4, 'docm'),
(36, 4, 'dot'),
(37, 4, 'dotx'),
(38, 4, 'dotm'),
(39, 4, 'pdf'),
(40, 4, 'ai'),
(41, 4, 'ps'),
(42, 4, 'ppt'),
(43, 4, 'pptx'),
(44, 4, 'pptm'),
(45, 4, 'odg'),
(46, 4, 'odp'),
(47, 4, 'ods'),
(48, 4, 'odt'),
(49, 4, 'rtf'),
(50, 5, 'swf'),
(51, 6, 'mp3'),
(52, 6, 'mpeg'),
(53, 6, 'mpg'),
(54, 6, 'ogg'),
(55, 6, 'ogm');

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_extension_groups`
--

CREATE TABLE `phpblun_extension_groups` (
  `group_id` mediumint(8) UNSIGNED NOT NULL,
  `group_name` varchar(255) NOT NULL DEFAULT '',
  `cat_id` tinyint(4) NOT NULL DEFAULT 0,
  `allow_group` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `download_mode` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `upload_icon` varchar(255) NOT NULL DEFAULT '',
  `max_filesize` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `allowed_forums` text NOT NULL,
  `allow_in_pm` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_extension_groups`
--

INSERT INTO `phpblun_extension_groups` (`group_id`, `group_name`, `cat_id`, `allow_group`, `download_mode`, `upload_icon`, `max_filesize`, `allowed_forums`, `allow_in_pm`) VALUES
(1, 'IMAGES', 1, 1, 1, '', 0, '', 0),
(2, 'ARCHIVES', 0, 1, 1, '', 0, '', 0),
(3, 'PLAIN_TEXT', 0, 1, 1, 'txt.gif', 0, '', 0),
(4, 'DOCUMENTS', 0, 1, 1, 'pdf.gif', 0, '', 0),
(5, 'FLASH_FILES', 5, 0, 1, '', 0, '', 0),
(6, 'DOWNLOADABLE_FILES', 0, 0, 1, '', 0, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_forums`
--

CREATE TABLE `phpblun_forums` (
  `forum_id` mediumint(8) UNSIGNED NOT NULL,
  `parent_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `left_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `right_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `forum_parents` mediumtext NOT NULL,
  `forum_name` varchar(255) NOT NULL DEFAULT '',
  `forum_desc` text NOT NULL,
  `forum_desc_bitfield` varchar(255) NOT NULL DEFAULT '',
  `forum_desc_options` int(10) UNSIGNED NOT NULL DEFAULT 7,
  `forum_desc_uid` varchar(8) NOT NULL DEFAULT '',
  `forum_link` varchar(255) NOT NULL DEFAULT '',
  `forum_password` varchar(255) NOT NULL DEFAULT '',
  `forum_style` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `forum_image` varchar(255) NOT NULL DEFAULT '',
  `forum_rules` text NOT NULL,
  `forum_rules_link` varchar(255) NOT NULL DEFAULT '',
  `forum_rules_bitfield` varchar(255) NOT NULL DEFAULT '',
  `forum_rules_options` int(10) UNSIGNED NOT NULL DEFAULT 7,
  `forum_rules_uid` varchar(8) NOT NULL DEFAULT '',
  `forum_topics_per_page` tinyint(4) NOT NULL DEFAULT 0,
  `forum_type` tinyint(4) NOT NULL DEFAULT 0,
  `forum_status` tinyint(4) NOT NULL DEFAULT 0,
  `forum_last_post_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `forum_last_poster_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `forum_last_post_subject` varchar(255) NOT NULL DEFAULT '',
  `forum_last_post_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `forum_last_poster_name` varchar(255) NOT NULL DEFAULT '',
  `forum_last_poster_colour` varchar(6) NOT NULL DEFAULT '',
  `forum_flags` tinyint(4) NOT NULL DEFAULT 32,
  `display_on_index` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `enable_indexing` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `enable_icons` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `enable_prune` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `prune_next` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `prune_days` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `prune_viewed` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `prune_freq` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `display_subforum_list` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `forum_options` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `forum_posts_approved` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `forum_posts_unapproved` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `forum_posts_softdeleted` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `forum_topics_approved` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `forum_topics_unapproved` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `forum_topics_softdeleted` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `enable_shadow_prune` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `prune_shadow_days` mediumint(8) UNSIGNED NOT NULL DEFAULT 7,
  `prune_shadow_freq` mediumint(8) UNSIGNED NOT NULL DEFAULT 1,
  `prune_shadow_next` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_forums`
--

INSERT INTO `phpblun_forums` (`forum_id`, `parent_id`, `left_id`, `right_id`, `forum_parents`, `forum_name`, `forum_desc`, `forum_desc_bitfield`, `forum_desc_options`, `forum_desc_uid`, `forum_link`, `forum_password`, `forum_style`, `forum_image`, `forum_rules`, `forum_rules_link`, `forum_rules_bitfield`, `forum_rules_options`, `forum_rules_uid`, `forum_topics_per_page`, `forum_type`, `forum_status`, `forum_last_post_id`, `forum_last_poster_id`, `forum_last_post_subject`, `forum_last_post_time`, `forum_last_poster_name`, `forum_last_poster_colour`, `forum_flags`, `display_on_index`, `enable_indexing`, `enable_icons`, `enable_prune`, `prune_next`, `prune_days`, `prune_viewed`, `prune_freq`, `display_subforum_list`, `forum_options`, `forum_posts_approved`, `forum_posts_unapproved`, `forum_posts_softdeleted`, `forum_topics_approved`, `forum_topics_unapproved`, `forum_topics_softdeleted`, `enable_shadow_prune`, `prune_shadow_days`, `prune_shadow_freq`, `prune_shadow_next`) VALUES
(2, 0, 1, 2, '', 'Frequently Asked Questions', '<t>Find answers to the most frequently asked questions about JobCapper\'s custom job management and contractor accounting software.</t>', '', 7, '', '', '', 0, '', '', '', '', 7, '', 0, 1, 0, 72, 82, 'test', 1513143589, 'testseller51+2@gmail.com', '', 48, 1, 1, 1, 0, 0, 0, 0, 0, 1, 0, 6, 0, 0, 3, 0, 0, 0, 7, 1, 0),
(3, 0, 3, 4, '', 'Support Forum', '<t>For JobCapper User\'s that need support.</t>', '', 7, '', '', '', 0, '', '', '', '', 7, '', 0, 1, 0, 0, 0, '', 0, '', '', 48, 0, 1, 0, 0, 0, 7, 7, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 7, 1, 0),
(4, 0, 5, 6, '', 'Admin Only Support Forum', '', '', 7, '', '', '', 0, '', '', '', '', 7, '', 0, 1, 0, 71, 67, 'Re: Brad Recommendation - Hide Feature points by default, change show/hide text', 1491962901, 'brad@jobcapper.com', '', 48, 0, 1, 0, 0, 0, 7, 7, 1, 1, 0, 64, 0, 0, 36, 0, 0, 0, 7, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_forums_access`
--

CREATE TABLE `phpblun_forums_access` (
  `forum_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `session_id` char(32) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_forums_track`
--

CREATE TABLE `phpblun_forums_track` (
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `forum_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `mark_time` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_forums_watch`
--

CREATE TABLE `phpblun_forums_watch` (
  `forum_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `notify_status` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_forums_watch`
--

INSERT INTO `phpblun_forums_watch` (`forum_id`, `user_id`, `notify_status`) VALUES
(4, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_groups`
--

CREATE TABLE `phpblun_groups` (
  `group_id` mediumint(8) UNSIGNED NOT NULL,
  `group_type` tinyint(4) NOT NULL DEFAULT 1,
  `group_founder_manage` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `group_skip_auth` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `group_name` varchar(255) NOT NULL DEFAULT '',
  `group_desc` text NOT NULL,
  `group_desc_bitfield` varchar(255) NOT NULL DEFAULT '',
  `group_desc_options` int(10) UNSIGNED NOT NULL DEFAULT 7,
  `group_desc_uid` varchar(8) NOT NULL DEFAULT '',
  `group_display` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `group_avatar` varchar(255) NOT NULL DEFAULT '',
  `group_avatar_type` varchar(255) NOT NULL DEFAULT '',
  `group_avatar_width` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `group_avatar_height` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `group_rank` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `group_colour` varchar(6) NOT NULL DEFAULT '',
  `group_sig_chars` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `group_receive_pm` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `group_message_limit` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `group_legend` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `group_max_recipients` mediumint(8) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_groups`
--

INSERT INTO `phpblun_groups` (`group_id`, `group_type`, `group_founder_manage`, `group_skip_auth`, `group_name`, `group_desc`, `group_desc_bitfield`, `group_desc_options`, `group_desc_uid`, `group_display`, `group_avatar`, `group_avatar_type`, `group_avatar_width`, `group_avatar_height`, `group_rank`, `group_colour`, `group_sig_chars`, `group_receive_pm`, `group_message_limit`, `group_legend`, `group_max_recipients`) VALUES
(1, 3, 0, 0, 'GUESTS', '', '', 7, '', 0, '', '', 0, 0, 0, '', 0, 0, 0, 0, 5),
(2, 3, 0, 0, 'REGISTERED', '', '', 7, '', 0, '', '', 0, 0, 0, '', 0, 0, 0, 0, 5),
(3, 3, 0, 0, 'REGISTERED_COPPA', '', '', 7, '', 0, '', '', 0, 0, 0, '', 0, 0, 0, 0, 5),
(4, 3, 0, 0, 'GLOBAL_MODERATORS', '', '', 7, '', 0, '', '', 0, 0, 0, '00AA00', 0, 0, 0, 2, 0),
(5, 3, 1, 0, 'ADMINISTRATORS', '', '', 7, '', 0, '', '', 0, 0, 0, 'AA0000', 0, 0, 0, 1, 0),
(6, 3, 0, 0, 'BOTS', '', '', 7, '', 0, '', '', 0, 0, 0, '9E8DA7', 0, 0, 0, 0, 5),
(7, 3, 0, 0, 'NEWLY_REGISTERED', '', '', 7, '', 0, '', '', 0, 0, 0, '', 0, 0, 0, 0, 5);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_icons`
--

CREATE TABLE `phpblun_icons` (
  `icons_id` mediumint(8) UNSIGNED NOT NULL,
  `icons_url` varchar(255) NOT NULL DEFAULT '',
  `icons_width` tinyint(4) NOT NULL DEFAULT 0,
  `icons_height` tinyint(4) NOT NULL DEFAULT 0,
  `icons_alt` varchar(255) NOT NULL DEFAULT '',
  `icons_order` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `display_on_posting` tinyint(3) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_icons`
--

INSERT INTO `phpblun_icons` (`icons_id`, `icons_url`, `icons_width`, `icons_height`, `icons_alt`, `icons_order`, `display_on_posting`) VALUES
(1, 'misc/fire.gif', 16, 16, '', 1, 1),
(2, 'smile/redface.gif', 16, 16, '', 9, 1),
(3, 'smile/mrgreen.gif', 16, 16, '', 10, 1),
(4, 'misc/heart.gif', 16, 16, '', 4, 1),
(5, 'misc/star.gif', 16, 16, '', 2, 1),
(6, 'misc/radioactive.gif', 16, 16, '', 3, 1),
(7, 'misc/thinking.gif', 16, 16, '', 5, 1),
(8, 'smile/info.gif', 16, 16, '', 8, 1),
(9, 'smile/question.gif', 16, 16, '', 6, 1),
(10, 'smile/alert.gif', 16, 16, '', 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_lang`
--

CREATE TABLE `phpblun_lang` (
  `lang_id` tinyint(4) NOT NULL,
  `lang_iso` varchar(30) NOT NULL DEFAULT '',
  `lang_dir` varchar(30) NOT NULL DEFAULT '',
  `lang_english_name` varchar(100) NOT NULL DEFAULT '',
  `lang_local_name` varchar(255) NOT NULL DEFAULT '',
  `lang_author` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_lang`
--

INSERT INTO `phpblun_lang` (`lang_id`, `lang_iso`, `lang_dir`, `lang_english_name`, `lang_local_name`, `lang_author`) VALUES
(1, 'en', 'en', 'British English', 'British English', 'phpBB Limited');

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_log`
--

CREATE TABLE `phpblun_log` (
  `log_id` int(10) UNSIGNED NOT NULL,
  `log_type` tinyint(4) NOT NULL DEFAULT 0,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `forum_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `topic_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `post_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `reportee_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `log_ip` varchar(40) NOT NULL DEFAULT '',
  `log_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `log_operation` text NOT NULL,
  `log_data` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_login_attempts`
--

CREATE TABLE `phpblun_login_attempts` (
  `attempt_ip` varchar(40) NOT NULL DEFAULT '',
  `attempt_browser` varchar(150) NOT NULL DEFAULT '',
  `attempt_forwarded_for` varchar(255) NOT NULL DEFAULT '',
  `attempt_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `username` varchar(255) NOT NULL DEFAULT '0',
  `username_clean` varchar(255) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_login_attempts`
--

INSERT INTO `phpblun_login_attempts` (`attempt_ip`, `attempt_browser`, `attempt_forwarded_for`, `attempt_time`, `user_id`, `username`, `username_clean`) VALUES
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744653842, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744653860, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744653917, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744654245, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744654322, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744654424, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744654444, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744654526, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744654905, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744654927, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744655116, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744655200, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744655237, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744655723, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744655863, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744656173, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744656224, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744656284, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744656329, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744656720, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744733367, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744733645, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744733822, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744733950, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744734455, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744734494, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744734586, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744735004, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744735231, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744735623, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744735677, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744736444, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744736737, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744736808, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744737311, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744819865, 0, 'peo@gmail.com', 'peo@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744822314, 0, 'p12@gmail.com', 'p12@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744822529, 0, 'p12@gmail.com', 'p12@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744822595, 0, 'p12@gmail.com', 'p12@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744822707, 0, 'p12@gmail.com', 'p12@gmail.com'),
('::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 1744823051, 0, 'p12@gmail.com', 'p12@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_migrations`
--

CREATE TABLE `phpblun_migrations` (
  `migration_name` varchar(255) NOT NULL DEFAULT '',
  `migration_depends_on` text NOT NULL,
  `migration_schema_done` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `migration_data_done` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `migration_data_state` text NOT NULL,
  `migration_start_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `migration_end_time` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_migrations`
--

INSERT INTO `phpblun_migrations` (`migration_name`, `migration_depends_on`, `migration_schema_done`, `migration_data_done`, `migration_data_state`, `migration_start_time`, `migration_end_time`) VALUES
('\\phpbb\\db\\migration\\data\\v30x\\local_url_bbcode', 'a:1:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_12_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_0', 'a:0:{}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_1', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_1_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_10', 'a:1:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_10_rc3\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_10_rc1', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_9\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_10_rc2', 'a:1:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_10_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_10_rc3', 'a:1:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_10_rc2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_11', 'a:1:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_11_rc2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_11_rc1', 'a:1:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_10\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_11_rc2', 'a:1:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_11_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_12', 'a:1:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_12_rc3\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_12_rc1', 'a:1:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_11\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_12_rc2', 'a:1:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_12_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_12_rc3', 'a:1:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_12_rc2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_13', 'a:1:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_13_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_13_pl1', 'a:1:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_13\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_13_rc1', 'a:1:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_12\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_14', 'a:1:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_14_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_14_rc1', 'a:1:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_13\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_1_rc1', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_0\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_2', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_2_rc2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_2_rc1', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_2_rc2', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_2_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_3', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_3_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_3_rc1', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_4', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_4_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_4_rc1', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_3\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_5', 'a:1:{i:0;s:52:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_5_rc1part2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_5_rc1', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_4\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_5_rc1part2', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_5_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_6', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_6_rc4\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_6_rc1', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_5\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_6_rc2', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_6_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_6_rc3', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_6_rc2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_6_rc4', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_6_rc3\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_7', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_7_rc2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_7_pl1', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_7\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_7_rc1', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_6\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_7_rc2', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_7_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_8', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_8_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_8_rc1', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_7_pl1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_9', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_9_rc4\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_9_rc1', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_8\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_9_rc2', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_9_rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_9_rc3', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_9_rc2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v30x\\release_3_0_9_rc4', 'a:1:{i:0;s:47:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_9_rc3\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\acp_prune_users_module', 'a:1:{i:0;s:35:\"\\phpbb\\db\\migration\\data\\v310\\beta1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\acp_style_components_module', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\allow_cdn', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v310\\jquery_update\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\alpha1', 'a:18:{i:0;s:46:\"\\phpbb\\db\\migration\\data\\v30x\\local_url_bbcode\";i:1;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_12\";i:2;s:57:\"\\phpbb\\db\\migration\\data\\v310\\acp_style_components_module\";i:3;s:39:\"\\phpbb\\db\\migration\\data\\v310\\allow_cdn\";i:4;s:49:\"\\phpbb\\db\\migration\\data\\v310\\auth_provider_oauth\";i:5;s:37:\"\\phpbb\\db\\migration\\data\\v310\\avatars\";i:6;s:40:\"\\phpbb\\db\\migration\\data\\v310\\boardindex\";i:7;s:44:\"\\phpbb\\db\\migration\\data\\v310\\config_db_text\";i:8;s:45:\"\\phpbb\\db\\migration\\data\\v310\\forgot_password\";i:9;s:41:\"\\phpbb\\db\\migration\\data\\v310\\mod_rewrite\";i:10;s:49:\"\\phpbb\\db\\migration\\data\\v310\\mysql_fulltext_drop\";i:11;s:40:\"\\phpbb\\db\\migration\\data\\v310\\namespaces\";i:12;s:48:\"\\phpbb\\db\\migration\\data\\v310\\notifications_cron\";i:13;s:60:\"\\phpbb\\db\\migration\\data\\v310\\notification_options_reconvert\";i:14;s:38:\"\\phpbb\\db\\migration\\data\\v310\\plupload\";i:15;s:51:\"\\phpbb\\db\\migration\\data\\v310\\signature_module_auth\";i:16;s:52:\"\\phpbb\\db\\migration\\data\\v310\\softdelete_mcp_modules\";i:17;s:38:\"\\phpbb\\db\\migration\\data\\v310\\teampage\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\alpha2', 'a:2:{i:0;s:36:\"\\phpbb\\db\\migration\\data\\v310\\alpha1\";i:1;s:51:\"\\phpbb\\db\\migration\\data\\v310\\notifications_cron_p2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\alpha3', 'a:4:{i:0;s:36:\"\\phpbb\\db\\migration\\data\\v310\\alpha2\";i:1;s:42:\"\\phpbb\\db\\migration\\data\\v310\\avatar_types\";i:2;s:39:\"\\phpbb\\db\\migration\\data\\v310\\passwords\";i:3;s:48:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_types\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\auth_provider_oauth', 'a:0:{}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\auth_provider_oauth2', 'a:1:{i:0;s:49:\"\\phpbb\\db\\migration\\data\\v310\\auth_provider_oauth\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\avatar_types', 'a:2:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";i:1;s:37:\"\\phpbb\\db\\migration\\data\\v310\\avatars\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\avatars', 'a:1:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_11\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\beta1', 'a:7:{i:0;s:36:\"\\phpbb\\db\\migration\\data\\v310\\alpha3\";i:1;s:42:\"\\phpbb\\db\\migration\\data\\v310\\passwords_p2\";i:2;s:52:\"\\phpbb\\db\\migration\\data\\v310\\postgres_fulltext_drop\";i:3;s:63:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_change_load_settings\";i:4;s:51:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_location\";i:5;s:54:\"\\phpbb\\db\\migration\\data\\v310\\soft_delete_mod_convert2\";i:6;s:48:\"\\phpbb\\db\\migration\\data\\v310\\ucp_popuppm_module\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\beta2', 'a:3:{i:0;s:35:\"\\phpbb\\db\\migration\\data\\v310\\beta1\";i:1;s:52:\"\\phpbb\\db\\migration\\data\\v310\\acp_prune_users_module\";i:2;s:59:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_location_cleanup\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\beta3', 'a:6:{i:0;s:35:\"\\phpbb\\db\\migration\\data\\v310\\beta2\";i:1;s:50:\"\\phpbb\\db\\migration\\data\\v310\\auth_provider_oauth2\";i:2;s:48:\"\\phpbb\\db\\migration\\data\\v310\\board_contact_name\";i:3;s:44:\"\\phpbb\\db\\migration\\data\\v310\\jquery_update2\";i:4;s:50:\"\\phpbb\\db\\migration\\data\\v310\\live_searches_config\";i:5;s:49:\"\\phpbb\\db\\migration\\data\\v310\\prune_shadow_topics\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\beta4', 'a:3:{i:0;s:35:\"\\phpbb\\db\\migration\\data\\v310\\beta3\";i:1;s:69:\"\\phpbb\\db\\migration\\data\\v310\\extensions_version_check_force_unstable\";i:2;s:58:\"\\phpbb\\db\\migration\\data\\v310\\reset_missing_captcha_plugin\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\board_contact_name', 'a:1:{i:0;s:35:\"\\phpbb\\db\\migration\\data\\v310\\beta2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\boardindex', 'a:0:{}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\bot_update', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\rc6\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\captcha_plugins', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\rc2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\config_db_text', 'a:1:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_11\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\contact_admin_acp_module', 'a:0:{}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\contact_admin_form', 'a:1:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v310\\config_db_text\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\dev', 'a:5:{i:0;s:40:\"\\phpbb\\db\\migration\\data\\v310\\extensions\";i:1;s:45:\"\\phpbb\\db\\migration\\data\\v310\\style_update_p2\";i:2;s:41:\"\\phpbb\\db\\migration\\data\\v310\\timezone_p2\";i:3;s:52:\"\\phpbb\\db\\migration\\data\\v310\\reported_posts_display\";i:4;s:46:\"\\phpbb\\db\\migration\\data\\v310\\migrations_table\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\extensions', 'a:1:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_11\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\extensions_version_check_force_unstable', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\forgot_password', 'a:1:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_11\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\gold', 'a:2:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\rc6\";i:1;s:40:\"\\phpbb\\db\\migration\\data\\v310\\bot_update\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\jquery_update', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\jquery_update2', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v310\\jquery_update\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\live_searches_config', 'a:0:{}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\migrations_table', 'a:0:{}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\mod_rewrite', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\mysql_fulltext_drop', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\namespaces', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\notification_options_reconvert', 'a:1:{i:0;s:54:\"\\phpbb\\db\\migration\\data\\v310\\notifications_schema_fix\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\notifications', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\notifications_cron', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v310\\notifications\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\notifications_cron_p2', 'a:1:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v310\\notifications_cron\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\notifications_schema_fix', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v310\\notifications\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\notifications_use_full_name', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\rc3\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\passwords', 'a:1:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_11\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\passwords_convert_p1', 'a:1:{i:0;s:42:\"\\phpbb\\db\\migration\\data\\v310\\passwords_p2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\passwords_convert_p2', 'a:1:{i:0;s:50:\"\\phpbb\\db\\migration\\data\\v310\\passwords_convert_p1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\passwords_p2', 'a:1:{i:0;s:39:\"\\phpbb\\db\\migration\\data\\v310\\passwords\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\plupload', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\postgres_fulltext_drop', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_aol', 'a:1:{i:0;s:56:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_yahoo_cleanup\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_aol_cleanup', 'a:1:{i:0;s:46:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_aol\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_change_load_settings', 'a:1:{i:0;s:54:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_aol_cleanup\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_cleanup', 'a:2:{i:0;s:52:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_interests\";i:1;s:53:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_occupation\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_contact_field', 'a:1:{i:0;s:56:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_on_memberlist\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_facebook', 'a:3:{i:0;s:56:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_contact_field\";i:1;s:55:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_show_novalue\";i:2;s:48:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_types\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_field_validation_length', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\rc3\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_googleplus', 'a:3:{i:0;s:56:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_contact_field\";i:1;s:55:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_show_novalue\";i:2;s:48:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_types\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_icq', 'a:1:{i:0;s:56:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_contact_field\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_icq_cleanup', 'a:1:{i:0;s:46:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_icq\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_interests', 'a:2:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_types\";i:1;s:55:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_show_novalue\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_location', 'a:2:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_types\";i:1;s:56:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_on_memberlist\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_location_cleanup', 'a:1:{i:0;s:51:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_location\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_occupation', 'a:1:{i:0;s:52:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_interests\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_on_memberlist', 'a:1:{i:0;s:50:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_cleanup\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_show_novalue', 'a:1:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_types\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_skype', 'a:3:{i:0;s:56:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_contact_field\";i:1;s:55:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_show_novalue\";i:2;s:48:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_types\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_twitter', 'a:3:{i:0;s:56:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_contact_field\";i:1;s:55:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_show_novalue\";i:2;s:48:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_types\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_types', 'a:1:{i:0;s:36:\"\\phpbb\\db\\migration\\data\\v310\\alpha2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_website', 'a:2:{i:0;s:56:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_on_memberlist\";i:1;s:54:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_icq_cleanup\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_website_cleanup', 'a:1:{i:0;s:50:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_website\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_wlm', 'a:1:{i:0;s:58:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_website_cleanup\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_wlm_cleanup', 'a:1:{i:0;s:46:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_wlm\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_yahoo', 'a:1:{i:0;s:54:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_wlm_cleanup\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_yahoo_cleanup', 'a:1:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_yahoo\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\profilefield_youtube', 'a:3:{i:0;s:56:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_contact_field\";i:1;s:55:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_show_novalue\";i:2;s:48:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_types\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\prune_shadow_topics', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\rc1', 'a:9:{i:0;s:35:\"\\phpbb\\db\\migration\\data\\v310\\beta4\";i:1;s:54:\"\\phpbb\\db\\migration\\data\\v310\\contact_admin_acp_module\";i:2;s:48:\"\\phpbb\\db\\migration\\data\\v310\\contact_admin_form\";i:3;s:50:\"\\phpbb\\db\\migration\\data\\v310\\passwords_convert_p2\";i:4;s:51:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_facebook\";i:5;s:53:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_googleplus\";i:6;s:48:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_skype\";i:7;s:50:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_twitter\";i:8;s:50:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_youtube\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\rc2', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\rc3', 'a:5:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\rc2\";i:1;s:45:\"\\phpbb\\db\\migration\\data\\v310\\captcha_plugins\";i:2;s:53:\"\\phpbb\\db\\migration\\data\\v310\\rename_too_long_indexes\";i:3;s:41:\"\\phpbb\\db\\migration\\data\\v310\\search_type\";i:4;s:49:\"\\phpbb\\db\\migration\\data\\v310\\topic_sort_username\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\rc4', 'a:2:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\rc3\";i:1;s:57:\"\\phpbb\\db\\migration\\data\\v310\\notifications_use_full_name\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\rc5', 'a:3:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\rc4\";i:1;s:66:\"\\phpbb\\db\\migration\\data\\v310\\profilefield_field_validation_length\";i:2;s:53:\"\\phpbb\\db\\migration\\data\\v310\\remove_acp_styles_cache\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\rc6', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\rc5\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\remove_acp_styles_cache', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\rc4\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\rename_too_long_indexes', 'a:1:{i:0;s:43:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_0\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\reported_posts_display', 'a:1:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_11\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\reset_missing_captcha_plugin', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\search_type', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\signature_module_auth', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\soft_delete_mod_convert', 'a:1:{i:0;s:36:\"\\phpbb\\db\\migration\\data\\v310\\alpha3\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\soft_delete_mod_convert2', 'a:1:{i:0;s:53:\"\\phpbb\\db\\migration\\data\\v310\\soft_delete_mod_convert\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\softdelete_mcp_modules', 'a:2:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";i:1;s:43:\"\\phpbb\\db\\migration\\data\\v310\\softdelete_p2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\softdelete_p1', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\softdelete_p2', 'a:2:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";i:1;s:43:\"\\phpbb\\db\\migration\\data\\v310\\softdelete_p1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\style_update_p1', 'a:1:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_11\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\style_update_p2', 'a:1:{i:0;s:45:\"\\phpbb\\db\\migration\\data\\v310\\style_update_p1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\teampage', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\timezone', 'a:1:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_11\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\timezone_p2', 'a:1:{i:0;s:38:\"\\phpbb\\db\\migration\\data\\v310\\timezone\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\topic_sort_username', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v310\\ucp_popuppm_module', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v310\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\add_log_time_index', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v319\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\increase_size_of_dateformat', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v317\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\increase_size_of_emotion', 'a:1:{i:0;s:35:\"\\phpbb\\db\\migration\\data\\v31x\\v3110\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\m_pm_report', 'a:1:{i:0;s:37:\"\\phpbb\\db\\migration\\data\\v31x\\v316rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\m_softdelete_global', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v311\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\plupload_last_gc_dynamic', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v312\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\profilefield_remove_underscore_from_alpha', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v311\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\profilefield_yahoo_update_url', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v312\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\remove_duplicate_migrations', 'a:1:{i:0;s:35:\"\\phpbb\\db\\migration\\data\\v31x\\v3110\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\style_update', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v310\\gold\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\update_custom_bbcodes_with_idn', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v312\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v311', 'a:2:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v310\\gold\";i:1;s:42:\"\\phpbb\\db\\migration\\data\\v31x\\style_update\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v3110', 'a:1:{i:0;s:38:\"\\phpbb\\db\\migration\\data\\v31x\\v3110rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v3110rc1', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v319\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v312', 'a:1:{i:0;s:37:\"\\phpbb\\db\\migration\\data\\v31x\\v312rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v312rc1', 'a:2:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v311\";i:1;s:49:\"\\phpbb\\db\\migration\\data\\v31x\\m_softdelete_global\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v313', 'a:1:{i:0;s:37:\"\\phpbb\\db\\migration\\data\\v31x\\v313rc2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v313rc1', 'a:5:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_13_rc1\";i:1;s:54:\"\\phpbb\\db\\migration\\data\\v31x\\plupload_last_gc_dynamic\";i:2;s:71:\"\\phpbb\\db\\migration\\data\\v31x\\profilefield_remove_underscore_from_alpha\";i:3;s:59:\"\\phpbb\\db\\migration\\data\\v31x\\profilefield_yahoo_update_url\";i:4;s:60:\"\\phpbb\\db\\migration\\data\\v31x\\update_custom_bbcodes_with_idn\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v313rc2', 'a:2:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_13_pl1\";i:1;s:37:\"\\phpbb\\db\\migration\\data\\v31x\\v313rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v314', 'a:2:{i:0;s:44:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_14\";i:1;s:37:\"\\phpbb\\db\\migration\\data\\v31x\\v314rc2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v314rc1', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v313\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v314rc2', 'a:2:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v30x\\release_3_0_14_rc1\";i:1;s:37:\"\\phpbb\\db\\migration\\data\\v31x\\v314rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v315', 'a:1:{i:0;s:37:\"\\phpbb\\db\\migration\\data\\v31x\\v315rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v315rc1', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v314\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v316', 'a:1:{i:0;s:37:\"\\phpbb\\db\\migration\\data\\v31x\\v316rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v316rc1', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v315\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v317', 'a:1:{i:0;s:37:\"\\phpbb\\db\\migration\\data\\v31x\\v317rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v317pl1', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v317\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v317rc1', 'a:2:{i:0;s:41:\"\\phpbb\\db\\migration\\data\\v31x\\m_pm_report\";i:1;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v316\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v318', 'a:1:{i:0;s:37:\"\\phpbb\\db\\migration\\data\\v31x\\v318rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v318rc1', 'a:2:{i:0;s:57:\"\\phpbb\\db\\migration\\data\\v31x\\increase_size_of_dateformat\";i:1;s:37:\"\\phpbb\\db\\migration\\data\\v31x\\v317pl1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v319', 'a:1:{i:0;s:37:\"\\phpbb\\db\\migration\\data\\v31x\\v319rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v31x\\v319rc1', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v318\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\add_help_phpbb', 'a:1:{i:0;s:37:\"\\phpbb\\db\\migration\\data\\v320\\v320rc1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\allowed_schemes_links', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v320\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\announce_global_permission', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v320\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\cookie_notice', 'a:1:{i:0;s:37:\"\\phpbb\\db\\migration\\data\\v320\\v320rc2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\default_data_type_ids', 'a:2:{i:0;s:36:\"\\phpbb\\db\\migration\\data\\v320\\v320a2\";i:1;s:42:\"\\phpbb\\db\\migration\\data\\v320\\oauth_states\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\dev', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v316\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\font_awesome_update', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v320\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\icons_alt', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v320\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\log_post_id', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v320\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\notifications_board', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v320\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\oauth_states', 'a:1:{i:0;s:49:\"\\phpbb\\db\\migration\\data\\v310\\auth_provider_oauth\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\remote_upload_validation', 'a:1:{i:0;s:36:\"\\phpbb\\db\\migration\\data\\v320\\v320a2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\remove_outdated_media', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v320\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\remove_profilefield_wlm', 'a:1:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v320\\dev\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\report_id_auto_increment', 'a:1:{i:0;s:51:\"\\phpbb\\db\\migration\\data\\v320\\default_data_type_ids\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\text_reparser', 'a:2:{i:0;s:48:\"\\phpbb\\db\\migration\\data\\v310\\contact_admin_form\";i:1;s:51:\"\\phpbb\\db\\migration\\data\\v320\\allowed_schemes_links\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\v320', 'a:2:{i:0;s:54:\"\\phpbb\\db\\migration\\data\\v31x\\increase_size_of_emotion\";i:1;s:43:\"\\phpbb\\db\\migration\\data\\v320\\cookie_notice\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\v320a1', 'a:9:{i:0;s:33:\"\\phpbb\\db\\migration\\data\\v320\\dev\";i:1;s:51:\"\\phpbb\\db\\migration\\data\\v320\\allowed_schemes_links\";i:2;s:56:\"\\phpbb\\db\\migration\\data\\v320\\announce_global_permission\";i:3;s:53:\"\\phpbb\\db\\migration\\data\\v320\\remove_profilefield_wlm\";i:4;s:49:\"\\phpbb\\db\\migration\\data\\v320\\font_awesome_update\";i:5;s:39:\"\\phpbb\\db\\migration\\data\\v320\\icons_alt\";i:6;s:41:\"\\phpbb\\db\\migration\\data\\v320\\log_post_id\";i:7;s:51:\"\\phpbb\\db\\migration\\data\\v320\\remove_outdated_media\";i:8;s:49:\"\\phpbb\\db\\migration\\data\\v320\\notifications_board\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\v320a2', 'a:3:{i:0;s:37:\"\\phpbb\\db\\migration\\data\\v31x\\v317rc1\";i:1;s:43:\"\\phpbb\\db\\migration\\data\\v320\\text_reparser\";i:2;s:36:\"\\phpbb\\db\\migration\\data\\v320\\v320a1\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\v320b1', 'a:4:{i:0;s:37:\"\\phpbb\\db\\migration\\data\\v31x\\v317pl1\";i:1;s:36:\"\\phpbb\\db\\migration\\data\\v320\\v320a2\";i:2;s:57:\"\\phpbb\\db\\migration\\data\\v31x\\increase_size_of_dateformat\";i:3;s:51:\"\\phpbb\\db\\migration\\data\\v320\\default_data_type_ids\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\v320b2', 'a:3:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v318\";i:1;s:36:\"\\phpbb\\db\\migration\\data\\v320\\v320b1\";i:2;s:54:\"\\phpbb\\db\\migration\\data\\v320\\remote_upload_validation\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\v320rc1', 'a:3:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v319\";i:1;s:54:\"\\phpbb\\db\\migration\\data\\v320\\report_id_auto_increment\";i:2;s:36:\"\\phpbb\\db\\migration\\data\\v320\\v320b2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\db\\migration\\data\\v320\\v320rc2', 'a:3:{i:0;s:57:\"\\phpbb\\db\\migration\\data\\v31x\\remove_duplicate_migrations\";i:1;s:48:\"\\phpbb\\db\\migration\\data\\v31x\\add_log_time_index\";i:2;s:44:\"\\phpbb\\db\\migration\\data\\v320\\add_help_phpbb\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\viglink\\migrations\\viglink_ask_admin', 'a:1:{i:0;s:41:\"\\phpbb\\viglink\\migrations\\viglink_data_v2\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\viglink\\migrations\\viglink_cron', 'a:1:{i:0;s:38:\"\\phpbb\\viglink\\migrations\\viglink_data\";}', 1, 1, '', 0, 0),
('\\phpbb\\viglink\\migrations\\viglink_data', 'a:1:{i:0;s:34:\"\\phpbb\\db\\migration\\data\\v31x\\v312\";}', 1, 1, '', 1488207901, 1488207901),
('\\phpbb\\viglink\\migrations\\viglink_data_v2', 'a:1:{i:0;s:38:\"\\phpbb\\viglink\\migrations\\viglink_data\";}', 1, 1, '', 1488207901, 1488207901);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_moderator_cache`
--

CREATE TABLE `phpblun_moderator_cache` (
  `forum_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `username` varchar(255) NOT NULL DEFAULT '',
  `group_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `group_name` varchar(255) NOT NULL DEFAULT '',
  `display_on_index` tinyint(3) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_modules`
--

CREATE TABLE `phpblun_modules` (
  `module_id` mediumint(8) UNSIGNED NOT NULL,
  `module_enabled` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `module_display` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `module_basename` varchar(255) NOT NULL DEFAULT '',
  `module_class` varchar(10) NOT NULL DEFAULT '',
  `parent_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `left_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `right_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `module_langname` varchar(255) NOT NULL DEFAULT '',
  `module_mode` varchar(255) NOT NULL DEFAULT '',
  `module_auth` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_modules`
--

INSERT INTO `phpblun_modules` (`module_id`, `module_enabled`, `module_display`, `module_basename`, `module_class`, `parent_id`, `left_id`, `right_id`, `module_langname`, `module_mode`, `module_auth`) VALUES
(1, 1, 1, '', 'acp', 0, 1, 68, 'ACP_CAT_GENERAL', '', ''),
(2, 1, 1, '', 'acp', 1, 4, 17, 'ACP_QUICK_ACCESS', '', ''),
(3, 1, 1, '', 'acp', 1, 18, 45, 'ACP_BOARD_CONFIGURATION', '', ''),
(4, 1, 1, '', 'acp', 1, 46, 53, 'ACP_CLIENT_COMMUNICATION', '', ''),
(5, 1, 1, '', 'acp', 1, 54, 67, 'ACP_SERVER_CONFIGURATION', '', ''),
(6, 1, 1, '', 'acp', 0, 69, 88, 'ACP_CAT_FORUMS', '', ''),
(7, 1, 1, '', 'acp', 6, 70, 75, 'ACP_MANAGE_FORUMS', '', ''),
(8, 1, 1, '', 'acp', 6, 76, 87, 'ACP_FORUM_BASED_PERMISSIONS', '', ''),
(9, 1, 1, '', 'acp', 0, 89, 116, 'ACP_CAT_POSTING', '', ''),
(10, 1, 1, '', 'acp', 9, 90, 103, 'ACP_MESSAGES', '', ''),
(11, 1, 1, '', 'acp', 9, 104, 115, 'ACP_ATTACHMENTS', '', ''),
(12, 1, 1, '', 'acp', 0, 117, 174, 'ACP_CAT_USERGROUP', '', ''),
(13, 1, 1, '', 'acp', 12, 118, 153, 'ACP_CAT_USERS', '', ''),
(14, 1, 1, '', 'acp', 12, 154, 163, 'ACP_GROUPS', '', ''),
(15, 1, 1, '', 'acp', 12, 164, 173, 'ACP_USER_SECURITY', '', ''),
(16, 1, 1, '', 'acp', 0, 175, 224, 'ACP_CAT_PERMISSIONS', '', ''),
(17, 1, 1, '', 'acp', 16, 178, 187, 'ACP_GLOBAL_PERMISSIONS', '', ''),
(18, 1, 1, '', 'acp', 16, 188, 199, 'ACP_FORUM_BASED_PERMISSIONS', '', ''),
(19, 1, 1, '', 'acp', 16, 200, 209, 'ACP_PERMISSION_ROLES', '', ''),
(20, 1, 1, '', 'acp', 16, 210, 223, 'ACP_PERMISSION_MASKS', '', ''),
(21, 1, 1, '', 'acp', 0, 225, 240, 'ACP_CAT_CUSTOMISE', '', ''),
(22, 1, 1, '', 'acp', 21, 230, 235, 'ACP_STYLE_MANAGEMENT', '', ''),
(23, 1, 1, '', 'acp', 21, 226, 229, 'ACP_EXTENSION_MANAGEMENT', '', ''),
(24, 1, 1, '', 'acp', 21, 236, 239, 'ACP_LANGUAGE', '', ''),
(25, 1, 1, '', 'acp', 0, 241, 260, 'ACP_CAT_MAINTENANCE', '', ''),
(26, 1, 1, '', 'acp', 25, 242, 251, 'ACP_FORUM_LOGS', '', ''),
(27, 1, 1, '', 'acp', 25, 252, 259, 'ACP_CAT_DATABASE', '', ''),
(28, 1, 1, '', 'acp', 0, 261, 284, 'ACP_CAT_SYSTEM', '', ''),
(29, 1, 1, '', 'acp', 28, 262, 265, 'ACP_AUTOMATION', '', ''),
(30, 1, 1, '', 'acp', 28, 266, 275, 'ACP_GENERAL_TASKS', '', ''),
(31, 1, 1, '', 'acp', 28, 276, 283, 'ACP_MODULE_MANAGEMENT', '', ''),
(32, 1, 1, '', 'acp', 0, 285, 286, 'ACP_CAT_DOT_MODS', '', ''),
(33, 1, 1, 'acp_attachments', 'acp', 3, 19, 20, 'ACP_ATTACHMENT_SETTINGS', 'attach', 'acl_a_attach'),
(34, 1, 1, 'acp_attachments', 'acp', 11, 105, 106, 'ACP_ATTACHMENT_SETTINGS', 'attach', 'acl_a_attach'),
(35, 1, 1, 'acp_attachments', 'acp', 11, 107, 108, 'ACP_MANAGE_EXTENSIONS', 'extensions', 'acl_a_attach'),
(36, 1, 1, 'acp_attachments', 'acp', 11, 109, 110, 'ACP_EXTENSION_GROUPS', 'ext_groups', 'acl_a_attach'),
(37, 1, 1, 'acp_attachments', 'acp', 11, 111, 112, 'ACP_ORPHAN_ATTACHMENTS', 'orphan', 'acl_a_attach'),
(38, 1, 1, 'acp_attachments', 'acp', 11, 113, 114, 'ACP_MANAGE_ATTACHMENTS', 'manage', 'acl_a_attach'),
(39, 1, 1, 'acp_ban', 'acp', 15, 165, 166, 'ACP_BAN_EMAILS', 'email', 'acl_a_ban'),
(40, 1, 1, 'acp_ban', 'acp', 15, 167, 168, 'ACP_BAN_IPS', 'ip', 'acl_a_ban'),
(41, 1, 1, 'acp_ban', 'acp', 15, 169, 170, 'ACP_BAN_USERNAMES', 'user', 'acl_a_ban'),
(42, 1, 1, 'acp_bbcodes', 'acp', 10, 91, 92, 'ACP_BBCODES', 'bbcodes', 'acl_a_bbcode'),
(43, 1, 1, 'acp_board', 'acp', 3, 21, 22, 'ACP_BOARD_SETTINGS', 'settings', 'acl_a_board'),
(44, 1, 1, 'acp_board', 'acp', 3, 23, 24, 'ACP_BOARD_FEATURES', 'features', 'acl_a_board'),
(45, 1, 1, 'acp_board', 'acp', 3, 25, 26, 'ACP_AVATAR_SETTINGS', 'avatar', 'acl_a_board'),
(46, 1, 1, 'acp_board', 'acp', 3, 27, 28, 'ACP_MESSAGE_SETTINGS', 'message', 'acl_a_board'),
(47, 1, 1, 'acp_board', 'acp', 10, 93, 94, 'ACP_MESSAGE_SETTINGS', 'message', 'acl_a_board'),
(48, 1, 1, 'acp_board', 'acp', 3, 29, 30, 'ACP_POST_SETTINGS', 'post', 'acl_a_board'),
(49, 1, 1, 'acp_board', 'acp', 10, 95, 96, 'ACP_POST_SETTINGS', 'post', 'acl_a_board'),
(50, 1, 1, 'acp_board', 'acp', 3, 31, 32, 'ACP_SIGNATURE_SETTINGS', 'signature', 'acl_a_board'),
(51, 1, 1, 'acp_board', 'acp', 3, 33, 34, 'ACP_FEED_SETTINGS', 'feed', 'acl_a_board'),
(52, 1, 1, 'acp_board', 'acp', 3, 35, 36, 'ACP_REGISTER_SETTINGS', 'registration', 'acl_a_board'),
(53, 1, 1, 'acp_board', 'acp', 4, 47, 48, 'ACP_AUTH_SETTINGS', 'auth', 'acl_a_server'),
(54, 1, 1, 'acp_board', 'acp', 4, 49, 50, 'ACP_EMAIL_SETTINGS', 'email', 'acl_a_server'),
(55, 1, 1, 'acp_board', 'acp', 5, 55, 56, 'ACP_COOKIE_SETTINGS', 'cookie', 'acl_a_server'),
(56, 1, 1, 'acp_board', 'acp', 5, 57, 58, 'ACP_SERVER_SETTINGS', 'server', 'acl_a_server'),
(57, 1, 1, 'acp_board', 'acp', 5, 59, 60, 'ACP_SECURITY_SETTINGS', 'security', 'acl_a_server'),
(58, 1, 1, 'acp_board', 'acp', 5, 61, 62, 'ACP_LOAD_SETTINGS', 'load', 'acl_a_server'),
(59, 1, 1, 'acp_bots', 'acp', 30, 267, 268, 'ACP_BOTS', 'bots', 'acl_a_bots'),
(60, 1, 1, 'acp_captcha', 'acp', 3, 37, 38, 'ACP_VC_SETTINGS', 'visual', 'acl_a_board'),
(61, 1, 0, 'acp_captcha', 'acp', 3, 39, 40, 'ACP_VC_CAPTCHA_DISPLAY', 'img', 'acl_a_board'),
(62, 1, 1, 'acp_contact', 'acp', 3, 41, 42, 'ACP_CONTACT_SETTINGS', 'contact', 'acl_a_board'),
(63, 1, 1, 'acp_database', 'acp', 27, 253, 254, 'ACP_BACKUP', 'backup', 'acl_a_backup'),
(64, 1, 1, 'acp_database', 'acp', 27, 255, 256, 'ACP_RESTORE', 'restore', 'acl_a_backup'),
(65, 1, 1, 'acp_disallow', 'acp', 15, 171, 172, 'ACP_DISALLOW_USERNAMES', 'usernames', 'acl_a_names'),
(66, 1, 1, 'acp_email', 'acp', 30, 269, 270, 'ACP_MASS_EMAIL', 'email', 'acl_a_email && cfg_email_enable'),
(67, 1, 1, 'acp_extensions', 'acp', 23, 227, 228, 'ACP_EXTENSIONS', 'main', 'acl_a_extensions'),
(68, 1, 1, 'acp_forums', 'acp', 7, 71, 72, 'ACP_MANAGE_FORUMS', 'manage', 'acl_a_forum'),
(69, 1, 1, 'acp_groups', 'acp', 14, 155, 156, 'ACP_GROUPS_MANAGE', 'manage', 'acl_a_group'),
(70, 1, 1, 'acp_groups', 'acp', 14, 157, 158, 'ACP_GROUPS_POSITION', 'position', 'acl_a_group'),
(71, 1, 1, 'acp_help_phpbb', 'acp', 5, 63, 64, 'ACP_HELP_PHPBB', 'help_phpbb', 'acl_a_server'),
(72, 1, 1, 'acp_icons', 'acp', 10, 97, 98, 'ACP_ICONS', 'icons', 'acl_a_icons'),
(73, 1, 1, 'acp_icons', 'acp', 10, 99, 100, 'ACP_SMILIES', 'smilies', 'acl_a_icons'),
(74, 1, 1, 'acp_inactive', 'acp', 13, 119, 120, 'ACP_INACTIVE_USERS', 'list', 'acl_a_user'),
(75, 1, 1, 'acp_jabber', 'acp', 4, 51, 52, 'ACP_JABBER_SETTINGS', 'settings', 'acl_a_jabber'),
(76, 1, 1, 'acp_language', 'acp', 24, 237, 238, 'ACP_LANGUAGE_PACKS', 'lang_packs', 'acl_a_language'),
(77, 1, 1, 'acp_logs', 'acp', 26, 243, 244, 'ACP_ADMIN_LOGS', 'admin', 'acl_a_viewlogs'),
(78, 1, 1, 'acp_logs', 'acp', 26, 245, 246, 'ACP_MOD_LOGS', 'mod', 'acl_a_viewlogs'),
(79, 1, 1, 'acp_logs', 'acp', 26, 247, 248, 'ACP_USERS_LOGS', 'users', 'acl_a_viewlogs'),
(80, 1, 1, 'acp_logs', 'acp', 26, 249, 250, 'ACP_CRITICAL_LOGS', 'critical', 'acl_a_viewlogs'),
(81, 1, 1, 'acp_main', 'acp', 1, 2, 3, 'ACP_INDEX', 'main', ''),
(82, 1, 1, 'acp_modules', 'acp', 31, 277, 278, 'ACP', 'acp', 'acl_a_modules'),
(83, 1, 1, 'acp_modules', 'acp', 31, 279, 280, 'UCP', 'ucp', 'acl_a_modules'),
(84, 1, 1, 'acp_modules', 'acp', 31, 281, 282, 'MCP', 'mcp', 'acl_a_modules'),
(85, 1, 1, 'acp_permission_roles', 'acp', 19, 201, 202, 'ACP_ADMIN_ROLES', 'admin_roles', 'acl_a_roles && acl_a_aauth'),
(86, 1, 1, 'acp_permission_roles', 'acp', 19, 203, 204, 'ACP_USER_ROLES', 'user_roles', 'acl_a_roles && acl_a_uauth'),
(87, 1, 1, 'acp_permission_roles', 'acp', 19, 205, 206, 'ACP_MOD_ROLES', 'mod_roles', 'acl_a_roles && acl_a_mauth'),
(88, 1, 1, 'acp_permission_roles', 'acp', 19, 207, 208, 'ACP_FORUM_ROLES', 'forum_roles', 'acl_a_roles && acl_a_fauth'),
(89, 1, 1, 'acp_permissions', 'acp', 16, 176, 177, 'ACP_PERMISSIONS', 'intro', 'acl_a_authusers || acl_a_authgroups || acl_a_viewauth'),
(90, 1, 0, 'acp_permissions', 'acp', 20, 211, 212, 'ACP_PERMISSION_TRACE', 'trace', 'acl_a_viewauth'),
(91, 1, 1, 'acp_permissions', 'acp', 18, 189, 190, 'ACP_FORUM_PERMISSIONS', 'setting_forum_local', 'acl_a_fauth && (acl_a_authusers || acl_a_authgroups)'),
(92, 1, 1, 'acp_permissions', 'acp', 18, 191, 192, 'ACP_FORUM_PERMISSIONS_COPY', 'setting_forum_copy', 'acl_a_fauth && acl_a_authusers && acl_a_authgroups && acl_a_mauth'),
(93, 1, 1, 'acp_permissions', 'acp', 18, 193, 194, 'ACP_FORUM_MODERATORS', 'setting_mod_local', 'acl_a_mauth && (acl_a_authusers || acl_a_authgroups)'),
(94, 1, 1, 'acp_permissions', 'acp', 17, 179, 180, 'ACP_USERS_PERMISSIONS', 'setting_user_global', 'acl_a_authusers && (acl_a_aauth || acl_a_mauth || acl_a_uauth)'),
(95, 1, 1, 'acp_permissions', 'acp', 13, 123, 124, 'ACP_USERS_PERMISSIONS', 'setting_user_global', 'acl_a_authusers && (acl_a_aauth || acl_a_mauth || acl_a_uauth)'),
(96, 1, 1, 'acp_permissions', 'acp', 18, 195, 196, 'ACP_USERS_FORUM_PERMISSIONS', 'setting_user_local', 'acl_a_authusers && (acl_a_mauth || acl_a_fauth)'),
(97, 1, 1, 'acp_permissions', 'acp', 13, 125, 126, 'ACP_USERS_FORUM_PERMISSIONS', 'setting_user_local', 'acl_a_authusers && (acl_a_mauth || acl_a_fauth)'),
(98, 1, 1, 'acp_permissions', 'acp', 17, 181, 182, 'ACP_GROUPS_PERMISSIONS', 'setting_group_global', 'acl_a_authgroups && (acl_a_aauth || acl_a_mauth || acl_a_uauth)'),
(99, 1, 1, 'acp_permissions', 'acp', 14, 159, 160, 'ACP_GROUPS_PERMISSIONS', 'setting_group_global', 'acl_a_authgroups && (acl_a_aauth || acl_a_mauth || acl_a_uauth)'),
(100, 1, 1, 'acp_permissions', 'acp', 18, 197, 198, 'ACP_GROUPS_FORUM_PERMISSIONS', 'setting_group_local', 'acl_a_authgroups && (acl_a_mauth || acl_a_fauth)'),
(101, 1, 1, 'acp_permissions', 'acp', 14, 161, 162, 'ACP_GROUPS_FORUM_PERMISSIONS', 'setting_group_local', 'acl_a_authgroups && (acl_a_mauth || acl_a_fauth)'),
(102, 1, 1, 'acp_permissions', 'acp', 17, 183, 184, 'ACP_ADMINISTRATORS', 'setting_admin_global', 'acl_a_aauth && (acl_a_authusers || acl_a_authgroups)'),
(103, 1, 1, 'acp_permissions', 'acp', 17, 185, 186, 'ACP_GLOBAL_MODERATORS', 'setting_mod_global', 'acl_a_mauth && (acl_a_authusers || acl_a_authgroups)'),
(104, 1, 1, 'acp_permissions', 'acp', 20, 213, 214, 'ACP_VIEW_ADMIN_PERMISSIONS', 'view_admin_global', 'acl_a_viewauth'),
(105, 1, 1, 'acp_permissions', 'acp', 20, 215, 216, 'ACP_VIEW_USER_PERMISSIONS', 'view_user_global', 'acl_a_viewauth'),
(106, 1, 1, 'acp_permissions', 'acp', 20, 217, 218, 'ACP_VIEW_GLOBAL_MOD_PERMISSIONS', 'view_mod_global', 'acl_a_viewauth'),
(107, 1, 1, 'acp_permissions', 'acp', 20, 219, 220, 'ACP_VIEW_FORUM_MOD_PERMISSIONS', 'view_mod_local', 'acl_a_viewauth'),
(108, 1, 1, 'acp_permissions', 'acp', 20, 221, 222, 'ACP_VIEW_FORUM_PERMISSIONS', 'view_forum_local', 'acl_a_viewauth'),
(109, 1, 1, 'acp_php_info', 'acp', 30, 271, 272, 'ACP_PHP_INFO', 'info', 'acl_a_phpinfo'),
(110, 1, 1, 'acp_profile', 'acp', 13, 127, 128, 'ACP_CUSTOM_PROFILE_FIELDS', 'profile', 'acl_a_profile'),
(111, 1, 1, 'acp_prune', 'acp', 7, 73, 74, 'ACP_PRUNE_FORUMS', 'forums', 'acl_a_prune'),
(112, 1, 1, 'acp_prune', 'acp', 13, 129, 130, 'ACP_PRUNE_USERS', 'users', 'acl_a_userdel'),
(113, 1, 1, 'acp_ranks', 'acp', 13, 131, 132, 'ACP_MANAGE_RANKS', 'ranks', 'acl_a_ranks'),
(114, 1, 1, 'acp_reasons', 'acp', 30, 273, 274, 'ACP_MANAGE_REASONS', 'main', 'acl_a_reasons'),
(115, 1, 1, 'acp_search', 'acp', 5, 65, 66, 'ACP_SEARCH_SETTINGS', 'settings', 'acl_a_search'),
(116, 1, 1, 'acp_search', 'acp', 27, 257, 258, 'ACP_SEARCH_INDEX', 'index', 'acl_a_search'),
(117, 1, 1, 'acp_styles', 'acp', 22, 231, 232, 'ACP_STYLES', 'style', 'acl_a_styles'),
(118, 1, 1, 'acp_styles', 'acp', 22, 233, 234, 'ACP_STYLES_INSTALL', 'install', 'acl_a_styles'),
(119, 1, 1, 'acp_update', 'acp', 29, 263, 264, 'ACP_VERSION_CHECK', 'version_check', 'acl_a_board'),
(120, 1, 1, 'acp_users', 'acp', 13, 121, 122, 'ACP_MANAGE_USERS', 'overview', 'acl_a_user'),
(121, 1, 0, 'acp_users', 'acp', 13, 133, 134, 'ACP_USER_FEEDBACK', 'feedback', 'acl_a_user'),
(122, 1, 0, 'acp_users', 'acp', 13, 135, 136, 'ACP_USER_WARNINGS', 'warnings', 'acl_a_user'),
(123, 1, 0, 'acp_users', 'acp', 13, 137, 138, 'ACP_USER_PROFILE', 'profile', 'acl_a_user'),
(124, 1, 0, 'acp_users', 'acp', 13, 139, 140, 'ACP_USER_PREFS', 'prefs', 'acl_a_user'),
(125, 1, 0, 'acp_users', 'acp', 13, 141, 142, 'ACP_USER_AVATAR', 'avatar', 'acl_a_user'),
(126, 1, 0, 'acp_users', 'acp', 13, 143, 144, 'ACP_USER_RANK', 'rank', 'acl_a_user'),
(127, 1, 0, 'acp_users', 'acp', 13, 145, 146, 'ACP_USER_SIG', 'sig', 'acl_a_user'),
(128, 1, 0, 'acp_users', 'acp', 13, 147, 148, 'ACP_USER_GROUPS', 'groups', 'acl_a_user && acl_a_group'),
(129, 1, 0, 'acp_users', 'acp', 13, 149, 150, 'ACP_USER_PERM', 'perm', 'acl_a_user && acl_a_viewauth'),
(130, 1, 0, 'acp_users', 'acp', 13, 151, 152, 'ACP_USER_ATTACH', 'attach', 'acl_a_user'),
(131, 1, 1, 'acp_words', 'acp', 10, 101, 102, 'ACP_WORDS', 'words', 'acl_a_words'),
(132, 1, 1, 'acp_users', 'acp', 2, 5, 6, 'ACP_MANAGE_USERS', 'overview', 'acl_a_user'),
(133, 1, 1, 'acp_groups', 'acp', 2, 7, 8, 'ACP_GROUPS_MANAGE', 'manage', 'acl_a_group'),
(134, 1, 1, 'acp_forums', 'acp', 2, 9, 10, 'ACP_MANAGE_FORUMS', 'manage', 'acl_a_forum'),
(135, 1, 1, 'acp_logs', 'acp', 2, 11, 12, 'ACP_MOD_LOGS', 'mod', 'acl_a_viewlogs'),
(136, 1, 1, 'acp_bots', 'acp', 2, 13, 14, 'ACP_BOTS', 'bots', 'acl_a_bots'),
(137, 1, 1, 'acp_php_info', 'acp', 2, 15, 16, 'ACP_PHP_INFO', 'info', 'acl_a_phpinfo'),
(138, 1, 1, 'acp_permissions', 'acp', 8, 77, 78, 'ACP_FORUM_PERMISSIONS', 'setting_forum_local', 'acl_a_fauth && (acl_a_authusers || acl_a_authgroups)'),
(139, 1, 1, 'acp_permissions', 'acp', 8, 79, 80, 'ACP_FORUM_PERMISSIONS_COPY', 'setting_forum_copy', 'acl_a_fauth && acl_a_authusers && acl_a_authgroups && acl_a_mauth'),
(140, 1, 1, 'acp_permissions', 'acp', 8, 81, 82, 'ACP_FORUM_MODERATORS', 'setting_mod_local', 'acl_a_mauth && (acl_a_authusers || acl_a_authgroups)'),
(141, 1, 1, 'acp_permissions', 'acp', 8, 83, 84, 'ACP_USERS_FORUM_PERMISSIONS', 'setting_user_local', 'acl_a_authusers && (acl_a_mauth || acl_a_fauth)'),
(142, 1, 1, 'acp_permissions', 'acp', 8, 85, 86, 'ACP_GROUPS_FORUM_PERMISSIONS', 'setting_group_local', 'acl_a_authgroups && (acl_a_mauth || acl_a_fauth)'),
(143, 1, 1, '', 'mcp', 0, 1, 10, 'MCP_MAIN', '', ''),
(144, 1, 1, '', 'mcp', 0, 11, 22, 'MCP_QUEUE', '', ''),
(145, 1, 1, '', 'mcp', 0, 23, 36, 'MCP_REPORTS', '', ''),
(146, 1, 1, '', 'mcp', 0, 37, 42, 'MCP_NOTES', '', ''),
(147, 1, 1, '', 'mcp', 0, 43, 52, 'MCP_WARN', '', ''),
(148, 1, 1, '', 'mcp', 0, 53, 60, 'MCP_LOGS', '', ''),
(149, 1, 1, '', 'mcp', 0, 61, 68, 'MCP_BAN', '', ''),
(150, 1, 1, 'mcp_ban', 'mcp', 149, 62, 63, 'MCP_BAN_USERNAMES', 'user', 'acl_m_ban'),
(151, 1, 1, 'mcp_ban', 'mcp', 149, 64, 65, 'MCP_BAN_IPS', 'ip', 'acl_m_ban'),
(152, 1, 1, 'mcp_ban', 'mcp', 149, 66, 67, 'MCP_BAN_EMAILS', 'email', 'acl_m_ban'),
(153, 1, 1, 'mcp_logs', 'mcp', 148, 54, 55, 'MCP_LOGS_FRONT', 'front', 'acl_m_ || aclf_m_'),
(154, 1, 1, 'mcp_logs', 'mcp', 148, 56, 57, 'MCP_LOGS_FORUM_VIEW', 'forum_logs', 'acl_m_,$id'),
(155, 1, 1, 'mcp_logs', 'mcp', 148, 58, 59, 'MCP_LOGS_TOPIC_VIEW', 'topic_logs', 'acl_m_,$id'),
(156, 1, 1, 'mcp_main', 'mcp', 143, 2, 3, 'MCP_MAIN_FRONT', 'front', ''),
(157, 1, 1, 'mcp_main', 'mcp', 143, 4, 5, 'MCP_MAIN_FORUM_VIEW', 'forum_view', 'acl_m_,$id'),
(158, 1, 1, 'mcp_main', 'mcp', 143, 6, 7, 'MCP_MAIN_TOPIC_VIEW', 'topic_view', 'acl_m_,$id'),
(159, 1, 1, 'mcp_main', 'mcp', 143, 8, 9, 'MCP_MAIN_POST_DETAILS', 'post_details', 'acl_m_,$id || (!$id && aclf_m_)'),
(160, 1, 1, 'mcp_notes', 'mcp', 146, 38, 39, 'MCP_NOTES_FRONT', 'front', ''),
(161, 1, 1, 'mcp_notes', 'mcp', 146, 40, 41, 'MCP_NOTES_USER', 'user_notes', ''),
(162, 1, 1, 'mcp_pm_reports', 'mcp', 145, 30, 31, 'MCP_PM_REPORTS_OPEN', 'pm_reports', 'acl_m_pm_report'),
(163, 1, 1, 'mcp_pm_reports', 'mcp', 145, 32, 33, 'MCP_PM_REPORTS_CLOSED', 'pm_reports_closed', 'acl_m_pm_report'),
(164, 1, 1, 'mcp_pm_reports', 'mcp', 145, 34, 35, 'MCP_PM_REPORT_DETAILS', 'pm_report_details', 'acl_m_pm_report'),
(165, 1, 1, 'mcp_queue', 'mcp', 144, 12, 13, 'MCP_QUEUE_UNAPPROVED_TOPICS', 'unapproved_topics', 'aclf_m_approve'),
(166, 1, 1, 'mcp_queue', 'mcp', 144, 14, 15, 'MCP_QUEUE_UNAPPROVED_POSTS', 'unapproved_posts', 'aclf_m_approve'),
(167, 1, 1, 'mcp_queue', 'mcp', 144, 16, 17, 'MCP_QUEUE_DELETED_TOPICS', 'deleted_topics', 'aclf_m_approve'),
(168, 1, 1, 'mcp_queue', 'mcp', 144, 18, 19, 'MCP_QUEUE_DELETED_POSTS', 'deleted_posts', 'aclf_m_approve'),
(169, 1, 1, 'mcp_queue', 'mcp', 144, 20, 21, 'MCP_QUEUE_APPROVE_DETAILS', 'approve_details', 'acl_m_approve,$id || (!$id && aclf_m_approve)'),
(170, 1, 1, 'mcp_reports', 'mcp', 145, 24, 25, 'MCP_REPORTS_OPEN', 'reports', 'aclf_m_report'),
(171, 1, 1, 'mcp_reports', 'mcp', 145, 26, 27, 'MCP_REPORTS_CLOSED', 'reports_closed', 'aclf_m_report'),
(172, 1, 1, 'mcp_reports', 'mcp', 145, 28, 29, 'MCP_REPORT_DETAILS', 'report_details', 'acl_m_report,$id || (!$id && aclf_m_report)'),
(173, 1, 1, 'mcp_warn', 'mcp', 147, 44, 45, 'MCP_WARN_FRONT', 'front', 'aclf_m_warn'),
(174, 1, 1, 'mcp_warn', 'mcp', 147, 46, 47, 'MCP_WARN_LIST', 'list', 'aclf_m_warn'),
(175, 1, 1, 'mcp_warn', 'mcp', 147, 48, 49, 'MCP_WARN_USER', 'warn_user', 'aclf_m_warn'),
(176, 1, 1, 'mcp_warn', 'mcp', 147, 50, 51, 'MCP_WARN_POST', 'warn_post', 'acl_m_warn && acl_f_read,$id'),
(177, 1, 1, '', 'ucp', 0, 1, 14, 'UCP_MAIN', '', ''),
(178, 1, 1, '', 'ucp', 0, 15, 28, 'UCP_PROFILE', '', ''),
(179, 1, 1, '', 'ucp', 0, 29, 38, 'UCP_PREFS', '', ''),
(180, 1, 1, 'ucp_pm', 'ucp', 0, 39, 48, 'UCP_PM', '', ''),
(181, 1, 1, '', 'ucp', 0, 49, 54, 'UCP_USERGROUPS', '', ''),
(182, 1, 1, '', 'ucp', 0, 55, 60, 'UCP_ZEBRA', '', ''),
(183, 1, 1, 'ucp_attachments', 'ucp', 177, 10, 11, 'UCP_MAIN_ATTACHMENTS', 'attachments', 'acl_u_attach'),
(184, 1, 1, 'ucp_auth_link', 'ucp', 178, 26, 27, 'UCP_AUTH_LINK_MANAGE', 'auth_link', 'authmethod_oauth'),
(185, 1, 1, 'ucp_groups', 'ucp', 181, 50, 51, 'UCP_USERGROUPS_MEMBER', 'membership', ''),
(186, 1, 1, 'ucp_groups', 'ucp', 181, 52, 53, 'UCP_USERGROUPS_MANAGE', 'manage', ''),
(187, 1, 1, 'ucp_main', 'ucp', 177, 2, 3, 'UCP_MAIN_FRONT', 'front', ''),
(188, 1, 1, 'ucp_main', 'ucp', 177, 4, 5, 'UCP_MAIN_SUBSCRIBED', 'subscribed', ''),
(189, 1, 1, 'ucp_main', 'ucp', 177, 6, 7, 'UCP_MAIN_BOOKMARKS', 'bookmarks', 'cfg_allow_bookmarks'),
(190, 1, 1, 'ucp_main', 'ucp', 177, 8, 9, 'UCP_MAIN_DRAFTS', 'drafts', ''),
(191, 1, 1, 'ucp_notifications', 'ucp', 179, 36, 37, 'UCP_NOTIFICATION_OPTIONS', 'notification_options', ''),
(192, 1, 1, 'ucp_notifications', 'ucp', 177, 12, 13, 'UCP_NOTIFICATION_LIST', 'notification_list', 'cfg_allow_board_notifications'),
(193, 1, 0, 'ucp_pm', 'ucp', 180, 40, 41, 'UCP_PM_VIEW', 'view', 'cfg_allow_privmsg'),
(194, 1, 1, 'ucp_pm', 'ucp', 180, 42, 43, 'UCP_PM_COMPOSE', 'compose', 'cfg_allow_privmsg'),
(195, 1, 1, 'ucp_pm', 'ucp', 180, 44, 45, 'UCP_PM_DRAFTS', 'drafts', 'cfg_allow_privmsg'),
(196, 1, 1, 'ucp_pm', 'ucp', 180, 46, 47, 'UCP_PM_OPTIONS', 'options', 'cfg_allow_privmsg'),
(197, 1, 1, 'ucp_prefs', 'ucp', 179, 30, 31, 'UCP_PREFS_PERSONAL', 'personal', ''),
(198, 1, 1, 'ucp_prefs', 'ucp', 179, 32, 33, 'UCP_PREFS_POST', 'post', ''),
(199, 1, 1, 'ucp_prefs', 'ucp', 179, 34, 35, 'UCP_PREFS_VIEW', 'view', ''),
(200, 1, 1, 'ucp_profile', 'ucp', 178, 16, 17, 'UCP_PROFILE_PROFILE_INFO', 'profile_info', 'acl_u_chgprofileinfo'),
(201, 1, 1, 'ucp_profile', 'ucp', 178, 18, 19, 'UCP_PROFILE_SIGNATURE', 'signature', 'acl_u_sig'),
(202, 1, 1, 'ucp_profile', 'ucp', 178, 20, 21, 'UCP_PROFILE_AVATAR', 'avatar', 'cfg_allow_avatar'),
(203, 1, 1, 'ucp_profile', 'ucp', 178, 22, 23, 'UCP_PROFILE_REG_DETAILS', 'reg_details', ''),
(204, 1, 1, 'ucp_profile', 'ucp', 178, 24, 25, 'UCP_PROFILE_AUTOLOGIN_KEYS', 'autologin_keys', ''),
(205, 1, 1, 'ucp_zebra', 'ucp', 182, 56, 57, 'UCP_ZEBRA_FRIENDS', 'friends', ''),
(206, 1, 1, 'ucp_zebra', 'ucp', 182, 58, 59, 'UCP_ZEBRA_FOES', 'foes', ''),
(207, 1, 1, '\\phpbb\\viglink\\acp\\viglink_module', 'acp', 3, 43, 44, 'ACP_VIGLINK_SETTINGS', 'settings', 'ext_phpbb/viglink && acl_a_board');

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_notifications`
--

CREATE TABLE `phpblun_notifications` (
  `notification_id` int(10) UNSIGNED NOT NULL,
  `notification_type_id` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `item_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `item_parent_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `notification_read` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `notification_time` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `notification_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_notification_types`
--

CREATE TABLE `phpblun_notification_types` (
  `notification_type_id` smallint(5) UNSIGNED NOT NULL,
  `notification_type_name` varchar(255) NOT NULL DEFAULT '',
  `notification_type_enabled` tinyint(3) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_notification_types`
--

INSERT INTO `phpblun_notification_types` (`notification_type_id`, `notification_type_name`, `notification_type_enabled`) VALUES
(1, 'notification.type.topic', 1),
(2, 'notification.type.approve_topic', 1),
(3, 'notification.type.quote', 1),
(4, 'notification.type.bookmark', 1),
(5, 'notification.type.post', 1),
(6, 'notification.type.approve_post', 1),
(7, 'notification.type.topic_in_queue', 1),
(8, 'topic_in_queue', 1),
(9, 'post_in_queue', 1),
(10, 'notification.type.post_in_queue', 1),
(11, 'notification.type.report_post', 1),
(12, 'notification.type.disapprove_topic', 1),
(13, 'notification.type.group_request', 1),
(14, 'notification.type.admin_activate_user', 1),
(15, 'notification.type.disapprove_post', 1),
(16, 'notification.type.group_request_approved', 1),
(17, 'notification.type.pm', 1),
(18, 'notification.type.report_pm', 1),
(19, 'notification.type.report_pm_closed', 1),
(20, 'notification.type.report_post_closed', 1);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_oauth_accounts`
--

CREATE TABLE `phpblun_oauth_accounts` (
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `provider` varchar(255) NOT NULL DEFAULT '',
  `oauth_provider_id` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_oauth_states`
--

CREATE TABLE `phpblun_oauth_states` (
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `session_id` char(32) NOT NULL DEFAULT '',
  `provider` varchar(255) NOT NULL DEFAULT '',
  `oauth_state` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_oauth_tokens`
--

CREATE TABLE `phpblun_oauth_tokens` (
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `session_id` char(32) NOT NULL DEFAULT '',
  `provider` varchar(255) NOT NULL DEFAULT '',
  `oauth_token` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_poll_options`
--

CREATE TABLE `phpblun_poll_options` (
  `poll_option_id` tinyint(4) NOT NULL DEFAULT 0,
  `topic_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `poll_option_text` text NOT NULL,
  `poll_option_total` mediumint(8) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_poll_votes`
--

CREATE TABLE `phpblun_poll_votes` (
  `topic_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `poll_option_id` tinyint(4) NOT NULL DEFAULT 0,
  `vote_user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `vote_user_ip` varchar(40) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_posts`
--

CREATE TABLE `phpblun_posts` (
  `post_id` int(10) UNSIGNED NOT NULL,
  `topic_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `forum_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `poster_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `icon_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `poster_ip` varchar(40) NOT NULL DEFAULT '',
  `post_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `post_reported` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `enable_bbcode` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `enable_smilies` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `enable_magic_url` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `enable_sig` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `post_username` varchar(255) NOT NULL DEFAULT '',
  `post_subject` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `post_text` mediumtext NOT NULL,
  `post_checksum` varchar(32) NOT NULL DEFAULT '',
  `post_attachment` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `bbcode_bitfield` varchar(255) NOT NULL DEFAULT '',
  `bbcode_uid` varchar(8) NOT NULL DEFAULT '',
  `post_postcount` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `post_edit_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `post_edit_reason` varchar(255) NOT NULL DEFAULT '',
  `post_edit_user` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `post_edit_count` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `post_edit_locked` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `post_visibility` tinyint(4) NOT NULL DEFAULT 0,
  `post_delete_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `post_delete_reason` varchar(255) NOT NULL DEFAULT '',
  `post_delete_user` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_posts`
--

INSERT INTO `phpblun_posts` (`post_id`, `topic_id`, `forum_id`, `poster_id`, `icon_id`, `poster_ip`, `post_time`, `post_reported`, `enable_bbcode`, `enable_smilies`, `enable_magic_url`, `enable_sig`, `post_username`, `post_subject`, `post_text`, `post_checksum`, `post_attachment`, `bbcode_bitfield`, `bbcode_uid`, `post_postcount`, `post_edit_time`, `post_edit_reason`, `post_edit_user`, `post_edit_count`, `post_edit_locked`, `post_visibility`, `post_delete_time`, `post_delete_reason`, `post_delete_user`) VALUES
(2, 2, 2, 48, 0, '108.234.210.134', 1488230378, 0, 1, 1, 1, 1, '', 'How do keys work?', '<t>Issuing keys in JobCapper allows the account holder to give access to a location\'s jobs and financial data to any registered user.   This access can be completely controlled by selecting preset permission categories, like sales person, manager, owner, etc.  Permissions are also completely customize-able per user.  So you can assign a key to an office manager, for instance, and allow him/her to enter and view financial data, while denying permission to edit or delete information.  The same would be true with job data, clients, vendors, etc.  You can give as much or as little access as is appropriate to the person you are issuing a key to.<br/>\n<br/>\nKeys/permissions may be edited or suspended easily, at any time and the key fee is always paid by the Pro Plus account that issues the key.<br/>\n<br/>\nHope this helps<br/>\nJobCapper Management</t>', '6198976954caa426ee8312bf7a15ab4d', 0, '', '2u9vi3ye', 1, 0, '', 0, 0, 0, 1, 1488230986, '', 48),
(4, 4, 2, 49, 0, '75.171.212.72', 1488241373, 0, 1, 1, 1, 1, '', 'What is &quot;Single Sheet Accounting&quot;?', '<t>The cornerstone of the JobCapper experience is our printable Job View, which presents the complete job file, including all client information, insurance claim data, client payments, and individual job expenses within a single, interactive report. All job-related expenses are entered directly into the Job View, dynamically updating material, labor, sales commission and miscellaneous expense totals and computing job profits by amount and margin percentage. After the job is COMPLETE AND PAID, update the job status to CAPPED and print hard copies for your permanent files.  <br/>\n<br/>\nSee the attached file for an example of our PDF Job Report using our Single Sheet Accounting theme.</t>', '0a3ad97ebbb23933dd3e28941057eac9', 1, '', 'mfozuiyi', 1, 0, '', 0, 0, 0, 1, 1488255454, '', 49),
(5, 2, 2, 49, 0, '75.171.212.72', 1488243218, 0, 1, 1, 1, 1, '', 'Re: How do keys work?', '<r>Keep in mind that an Access user can receive keys without paying any additional amount because the Plus user already covered that expense since they are the admin for that location.  Keys to that location are only $10 bucks for the boss man!  <E>:mrgreen:</E></r>', '470efa75d440a6ffd4e523803ed325d3', 0, '', '2lf1hc8v', 1, 0, '', 0, 0, 0, 1, 1488243292, '', 49),
(6, 2, 2, 50, 0, '75.171.212.72', 1488246525, 0, 1, 1, 1, 1, '', 'Re: How do keys work?', '<t>Can I give some users more access than others?</t>', '870058d6515f59b31cb74f0a0731f05d', 0, '', '2eo7sdor', 1, 0, '', 0, 0, 0, 1, 1488246573, '', 49),
(7, 5, 4, 48, 0, '108.234.210.134', 1489714151, 0, 1, 1, 1, 1, '', 'Payment Sliders', '<t>Edit labor payment slider - None of the buttons at bottom of slider work - cannot edit a payment with this slider</t>', '1a9b8fa581b2cf66f62b8f9d2767acbd', 0, '', '241ajccs', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(8, 5, 4, 48, 0, '108.234.210.134', 1489714223, 0, 1, 1, 1, 1, '', 'Re: Payment Sliders', '<t>Edit misc. payment slider does not display a payee or drop down</t>', 'f917587fb05f0d53cdad6cbd1fe888a3', 0, '', '2f146y6u', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(9, 6, 4, 48, 0, '108.234.210.134', 1489714594, 0, 1, 1, 1, 1, '', 'Finance Section', '<t>Sorting a filtered report by check number does not work.  In fact, I believe there are problems throughout the site, related to sort functionality, using the table headers.</t>', 'aa321e1f34db48c0370a3e9f2d505a74', 0, '', '1r9e16yg', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(10, 2, 2, 57, 0, '108.234.208.220', 1489721466, 0, 1, 1, 1, 1, '', 'Re: How do keys work?', '<t>Yes, through the admin panel.  Search for the user.</t>', '575b38c9dc1e7cf10c049cf983ff5946', 0, '', '1mksr5lw', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(11, 7, 4, 48, 0, '108.234.210.134', 1490196705, 0, 1, 1, 1, 1, '', 'Editing/viewing deposits in finance section', '<t>Currently within the finance section, when editing/viewing a debit the payment slider opens and the filtered account report remains open.  This is as it should be.  However, when a user needs to view or edit a deposit, the link loads in the current window, which requires the user to use the back button to return to the finance report or start all over, with multiple clicks.  The better solution would be to have the link open in a new tab.</t>', 'ede7065ddcb9a9bd78fc192743fb3456', 0, '', '1pwk5lvx', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(12, 8, 4, 48, 0, '108.234.210.134', 1490196890, 0, 1, 1, 1, 1, '', 'Commission defaults loading, when new job is added', '<t>The current functionality, when adding a new job, is the company default commission structure is populated in the form by default.  The correct way would be to have all zeros by default and only populate the fields, when a sales rep is assigned or when the user enters values manually.</t>', 'da9e8fe3b4488219050dda480a1d98ed', 0, '', '2ky6sliq', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(13, 9, 4, 48, 0, '108.234.210.134', 1490196993, 0, 1, 1, 1, 1, '', 'Link from JobCapper pages to Forum', '<t>The current forum link opens in the current window.  The forum link should open a new tab, so the user can go back and forth, for obvious reasons.</t>', '606221de6bbffcf6f5367f594e1901bd', 0, '', '21vdi3by', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(14, 10, 4, 48, 0, '108.234.210.134', 1490197254, 0, 1, 1, 1, 1, '', 'Site-wide filter related to dropdowns in finance', '<t>The drop downs are better organized now.  However, when making selections (selecting bank/cash - cash) it keeps changing the selection to new roofing account.  In other words, the form does not allow user to select cash.  In addition, whatever the selection, user is directed to the default/main finance page, rather than the specific account selected.</t>', '57121b5f2de5326acbc8bb35ae295680', 0, '', '2o4mnu3f', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(15, 11, 4, 48, 0, '108.234.210.134', 1490198191, 0, 1, 1, 1, 1, '', 'Editing Customer Payments', '<t>The payment slider for editing a customer payment is unresponsive, when clicking the save and close button.  The save and add button appears to work, but doesn\'t actually save the payment.</t>', 'b788a83b1157c1a7fea9ffb848ceefa8', 0, '', '22di4l37', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(16, 12, 4, 48, 0, '108.234.210.134', 1490199359, 0, 1, 1, 1, 1, '', 'Deposit form on Undeposited Funds page', '<t>The \"Make Deposit\" button in the deposit form, on the undeposited funds page, is unresponsive.  I select payments and click make deposit and nothing happens.<br/>\n<br/>\n*Note that this was working yesterday!  Why is it broken today?  These kind of things make it impossible for me to work and make it impossible to launch the product!</t>', '5ed7486d9b453ce516c3b85911c97638', 0, '', 'tixui2ku', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(17, 13, 4, 48, 0, '108.234.210.134', 1490199884, 0, 1, 1, 1, 1, '', 'Search by client,job number', '<t>This is a very old item!  Even with the new site-wide filter system, I WANT THE \"SEARCH BY CLIENT, JOB NUMBER\" FORM AT THE TOP OF EVERY PAGE IN THE JOBS SECTION.  THIS IS VERY IMPORTANT FOR USER PRODUCTIVITY!</t>', '098f8decd0ed83e7b5e8c499ef33c5ba', 0, '', '1tn4y022', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(18, 14, 4, 48, 0, '108.234.210.134', 1490200964, 0, 1, 1, 1, 1, '', 'Processing Errors', '<t>Why do our pages display a processing message, when they time out?  We should have a more apparent icon that indicates processing, and when no returns are found, we should display a message that says no records found</t>', 'bf4cd1c3fa42ad32cc5dc9e20097bdd2', 0, '', '23ydooyv', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(19, 12, 4, 48, 0, '108.234.208.220', 1490276063, 0, 1, 1, 1, 1, '', 'Re: Deposit form on Undeposited Funds page', '<t>Make Deposit is now working.<br/>\n<br/>\nWe are finishing cash only deposits showing up in past deposits either tonight or tomorrow.</t>', 'ff35aed692a7439fcb446312cdee9004', 0, '', '3ntwexnt', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(20, 11, 4, 48, 0, '108.234.208.220', 1490276108, 0, 1, 1, 1, 1, '', 'Re: Editing Customer Payments', '<t>Edit payments are now working.<br/>\n<br/>\nWe temporary removed charge from client payment area.</t>', '347df407bffc937e1caad5a783f6dae5', 0, '', '1ee8bbb9', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(21, 5, 4, 48, 0, '108.234.208.220', 1490276347, 0, 1, 1, 1, 1, '', 'Re: Payment Sliders', '<t>Fixed</t>', '4457d440870ad6d42bab9082d9bf9b61', 0, '', '249a8m5v', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(22, 9, 4, 48, 0, '108.234.208.220', 1490276434, 0, 1, 1, 1, 1, '', 'Re: Link from JobCapper pages to Forum', '<t>The forum link when signed in now opens to a new tab.<br/>\n<br/>\nShould we also change the FAQS link?</t>', '42e729c2d1ab78cf1801d569e01d3b0f', 0, '', '2iia016o', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(23, 8, 4, 48, 0, '108.234.208.220', 1490276832, 0, 1, 1, 1, 1, '', 'Re: Commission defaults loading, when new job is added', '<t>I am curious to how this is an issue if company commission defaults are set to 0?<br/>\n<br/>\nPlease explain further!</t>', '6dceb000cf24dce3fd42a9d4bce45cec', 0, '', '2wczd37g', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(24, 8, 4, 60, 0, '108.234.208.220', 1490302461, 0, 1, 1, 1, 1, '', 'Re: Commission defaults loading, when new job is added', '<t>I am curious to how this is an issue if company commission defaults are set to 0?<br/>\n<br/>\nPlease explain further!<br/>\n<br/>\nRobert</t>', '35c76afffcbe163012f36222c297fcf3', 0, '', '2ir9md5n', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(25, 9, 4, 60, 0, '108.234.208.220', 1490302485, 0, 1, 1, 1, 1, '', 'Re: Link from JobCapper pages to Forum', '<t>The forum link when signed in now opens to a new tab.<br/>\n<br/>\nShould we also change the FAQS link?<br/>\n<br/>\nRobert</t>', '6e2aeb8f215509f49e15c2f62eabe922', 0, '', '3epzx7a5', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(26, 5, 4, 60, 0, '108.234.208.220', 1490302514, 0, 1, 1, 1, 1, '', 'Re: Payment Sliders', '<t>Fixed<br/>\n<br/>\nRobert</t>', 'b194290638b3a59ed67a7c78cf8731d7', 0, '', '3r09d7ht', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(27, 11, 4, 60, 0, '108.234.208.220', 1490302545, 0, 1, 1, 1, 1, '', 'Re: Editing Customer Payments', '<t>Edit payments are now working.<br/>\n<br/>\nWe temporary removed charge from client payment area.<br/>\n<br/>\nRobert</t>', 'b9e1211c342d6e68eaf136dc0b1eba09', 0, '', '12lxt0q2', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(28, 12, 4, 60, 0, '108.234.208.220', 1490302561, 0, 1, 1, 1, 1, '', 'Re: Deposit form on Undeposited Funds page', '<t>Make Deposit is now working.<br/>\n<br/>\nWe are finishing cash only deposits showing up in past deposits either tonight or tomorrow.<br/>\n<br/>\nRobert</t>', '65748a9280d6161305801572c3b86a13', 0, '', '2qou76ck', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(29, 15, 4, 67, 0, '71.218.198.117', 1490322820, 0, 1, 1, 1, 1, '', 'Sign-Up Issues and Recommendations', '<r>See the attached files.  Also, try adding attachments yourself, then clicking on them while making a post.  Seems to be no way other way to minimize attachment to go back to post other than going back on browser but you can easily lose pending post that way.<br/>\n<br/>\nHere is a doc detailing front facing changes to website and to sign up process:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com/document/d/16XQhhVRLo_7ZjpjUO1dbipg2O5fsUXaR6abSW0DMkvo/edit?usp=sharing\"><LINK_TEXT text=\"https://docs.google.com/a/jobcapper.com ... sp=sharing\">https://docs.google.com/a/jobcapper.com/document/d/16XQhhVRLo_7ZjpjUO1dbipg2O5fsUXaR6abSW0DMkvo/edit?usp=sharing</LINK_TEXT></URL><br/>\n\n<ATTACHMENT filename=\"Screen Shot 2017-03-23 at 7.52.36 PM.png\" index=\"0\"><s>[attachment=0]</s>Screen Shot 2017-03-23 at 7.52.36 PM.png<e>[/attachment]</e></ATTACHMENT>\n<ATTACHMENT filename=\"Screen Shot 2017-03-23 at 7.56.03 PM.png\" index=\"1\"><s>[attachment=1]</s>Screen Shot 2017-03-23 at 7.56.03 PM.png<e>[/attachment]</e></ATTACHMENT></r>', 'e67c6d3fb5be8d74b924bc1d633c2c5b', 1, '', 'qd3t0cat', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(30, 16, 4, 67, 0, '71.218.198.117', 1490406730, 0, 1, 1, 1, 1, '', 'Additional Website Edits Needed 3-24-17', '<t>Authorization to have Edgardo or development fix the issues that are attached to this email. If you will see the logo, it is of bad quality, with a faint grey around the logo text itself. Second, I strongly suggest showing the features by default minimized. as shown in screenshot, and change \"Show\" to \"More\".  Also, the sign up should follow the sentence \"Have a question or need a custom quote?\".  I suggest we change this to my calendly link, and change text to \"Schedule A Demo Now\".</t>', '424cc6ad3c420adfcd151fcd1aa737f2', 1, '', '4ywaaiij', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(31, 15, 4, 48, 0, '108.234.208.220', 1490695496, 0, 1, 1, 1, 1, '', 'Re: Sign-Up Issues and Recommendations', '<t>Signup issues have been fixed along with forum issues.<br/>\n<br/>\nIll have the rest of the usernames fixed by tomorrow.</t>', '5b6231f4b184a22c623ea132b9e3fd91', 0, '', '30i7iq8t', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(32, 15, 4, 60, 0, '108.234.208.220', 1490734716, 0, 1, 1, 1, 1, '', 'Re: Sign-Up Issues and Recommendations', '<t>Signup issues have been fixed along with forum issues.<br/>\n<br/>\nIll have the rest of the usernames fixed by tomorrow.</t>', '5b6231f4b184a22c623ea132b9e3fd91', 0, '', '3bswcaai', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(33, 17, 4, 67, 0, '71.218.198.117', 1490897385, 0, 1, 1, 1, 1, '', 'Front Facing Website Mobile Issues', '<r>Attached you will find mobile issues.  The down arrow to go to the bottom of page (which I don\'t see the need in the front facing pages btw) is in front of the mobile Menu, and the text for our number and email at top is too small.<br/>\n<br/>\nLink to more screenshots: <URL url=\"https://drive.google.com/open?id=0B4WukQ9YYgtoOUpRc1VoOXdXVDA\"><LINK_TEXT text=\"https://drive.google.com/open?id=0B4Wuk ... 1VoOXdXVDA\">https://drive.google.com/open?id=0B4WukQ9YYgtoOUpRc1VoOXdXVDA</LINK_TEXT></URL></r>', '5e2543a0e46e9a01a026fc7a8a6e57b5', 1, '', 'nzw2p0e4', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(34, 17, 4, 60, 0, '108.234.208.220', 1491242637, 0, 1, 1, 1, 1, '', 'Re: Front Facing Website Mobile Issues', '<t>Need privileges to view.</t>', 'e0b1614d18af0ce272caff0d2dccf142', 0, '', '1xb3p9pj', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(35, 17, 4, 60, 0, '108.234.208.220', 1491242691, 0, 1, 1, 1, 1, '', 'Re: Front Facing Website Mobile Issues', '<t>Please link all screenshots in this thread.</t>', '01dfd673cce8676d279e82e0ae18e60a', 0, '', 'awrgjq4h', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(36, 18, 4, 60, 0, '108.234.208.220', 1491243070, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Fix Action Header', '<r>Really throws things off with the ACTION header off center to left and then they are all over the place horizontally if you look closely.  Not a good first impression but seems easily fixable. <br/>\n\n<ATTACHMENT filename=\"Job List Header.png\" index=\"0\"><s>[attachment=0]</s>Job List Header.png<e>[/attachment]</e></ATTACHMENT></r>', 'cd93bfa09c02acba5edffa56bf629b6c', 1, '', '3aefa7qm', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(37, 19, 4, 60, 0, '108.234.208.220', 1491243200, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Hide Feature points by default, change show/hide text', '<r><URL url=\"https://jobcapper.com/home/featurelist\">https://jobcapper.com/home/featurelist</URL><br/>\nRecommend by default it shows details for each feature as hidden, with option to see “More”<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing</r>', '6df13c28dbb5c6cbe5f6cbe45002ea9e', 0, '', '35vh9kgm', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(38, 19, 4, 60, 0, '108.234.208.220', 1491243219, 0, 1, 1, 1, 1, '', 'Re: Brad Recommendation - Hide Feature points by default, change show/hide text', '<t>Links are ok but it is better to show page as attachment.</t>', 'a5b10337e6ed93ae0ec2542913d334f2', 0, '', '7qbqa2no', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(39, 20, 4, 60, 0, '108.234.208.220', 1491243265, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Update About Us page text pt 1', '<r><URL url=\"https://jobcapper.com/home/about\">https://jobcapper.com/home/about</URL><br/>\nCall to action button underneath “JobCapper is a contractor management software company that helps solve the ever increasing need for simple and straightforward project specific accounting, allowing contractors to fully manage their business and their jobs. Coupled with unique networking features, JobCapper enables unprecedented access to subcontractors, sales people, tradesmen, suppliers and support industries.” to sign up now.<br/>\n<br/>\nChange Our Vision from:<br/>\n“To connect the contracting world with businesses around the world, thus accelerating the growth of all businesses toward the path of success.” <br/>\nTo<br/>\n“To increase profitability and quality of life for tradesmen and contractors by offering simple and practical solutions and tools that help them manage their businesses and finances.<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com/document/d/16XQhhVRLo_7ZjpjUO1dbipg2O5fsUXaR6abSW0DMkvo/edit?usp=sharing\"><LINK_TEXT text=\"https://docs.google.com/a/jobcapper.com ... sp=sharing\">https://docs.google.com/a/jobcapper.com/document/d/16XQhhVRLo_7ZjpjUO1dbipg2O5fsUXaR6abSW0DMkvo/edit?usp=sharing</LINK_TEXT></URL></r>', '9a33a567ec7789535c8744bd2b5da4ca', 0, '', '1bef7o7x', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(40, 20, 4, 60, 0, '108.234.208.220', 1491243295, 0, 1, 1, 1, 1, '', 'Re: Brad Recommendation - Update About Us page text', '<t>Linking pages is ok but attaching a screenshot with example is better!</t>', 'ca6f7b253341f9a67389bb0934dc1303', 0, '', 'mj8tet9s', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(41, 21, 4, 60, 0, '108.234.208.220', 1491243344, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Update About Us page text pt 2', '<r>Color Idea<br/>\n“To put more bacon on your table and put an ease on your brain since you actually putting a strain on your hands.” Or you could add “Or in other words” but i think you get the attitude. <br/>\n<br/>\nChange Our Mission from:<br/>\n“To help businesses prepare job specific financials for taxes and other business matters which will in turn exponentially grow businesses.”<br/>\nTo<br/>\n“To operate with integrity at all times and to put our users and their needs in regards to networking, accounting, and managing their businesses above all else.”<br/>\n<br/>\nNeed more professional looking pictures and get rid of anything stock.  I will take one by this weekend for myself in a JobCapper Polo.<br/>\n<br/>\nChange:<br/>\nThe Need<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com/document/d/16XQhhVRLo_7ZjpjUO1dbipg2O5fsUXaR6abSW0DMkvo/edit?usp=sharing\"><LINK_TEXT text=\"https://docs.google.com/a/jobcapper.com ... sp=sharing\">https://docs.google.com/a/jobcapper.com/document/d/16XQhhVRLo_7ZjpjUO1dbipg2O5fsUXaR6abSW0DMkvo/edit?usp=sharing</LINK_TEXT></URL></r>', '520148cc3bec9655dd25376f30275154', 0, '', '26o0pdaf', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(42, 22, 4, 60, 0, '108.234.208.220', 1491243573, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Update signup page text pt 1', '<r>The contracting market is enormous yet often neglected in terms of technological advances and software solutions. Many contractors resort to a mixture of spreadsheets and bulky accounting software and a network built on personal interactions alone. While there are other programs that assist with invoicing clients, it is left up to the contractor to estimate actual job production costs. Contractors who fail to accurately estimate their job costs often realize little or no profit on their projects. By utilizing JobCapper, the missing piece is found not only to assist with such accounting items as labor and sales personnel, but also in finding reputable vendors and subcontractors. It gives the general contracting business a bird\'s eye view with accounting and the building blocks and tools for optimal team assembly.<br/>\nTo <br/>\nThe contracting market is enormous yet often neglected in terms of technological advances and software solutions. Many contractors resort to a mixture of spreadsheets and bulky accounting software and a network built on personal interactions alone. Contractors who fail to accurately estimate their job costs often realize little or no profit on their projects. JobCapper not only assists with accounting, but also in finding and connecting tradesmen to reputable vendors and subcontractors. <br/>\n<br/>\nRecommend deleting “the Future” all together. <br/>\n<br/>\n<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com/document/d/16XQhhVRLo_7ZjpjUO1dbipg2O5fsUXaR6abSW0DMkvo/edit?usp=sharing\"><LINK_TEXT text=\"https://docs.google.com/a/jobcapper.com ... sp=sharing\">https://docs.google.com/a/jobcapper.com/document/d/16XQhhVRLo_7ZjpjUO1dbipg2O5fsUXaR6abSW0DMkvo/edit?usp=sharing</LINK_TEXT></URL></r>', '37a2afd220a71c742107678c5bbbcbbd', 0, '', '2sm89cv5', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(43, 23, 4, 60, 0, '108.234.208.220', 1491243621, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Update signup page text pt 2', '<r>Change:<br/>\nOther Benefits<br/>\nOn top of the accounting and networking features are other helpful tools such as document storage and retrieval, stock templates for contracts and more, commission management tools, and geographical data allowing businesses with multiple locations to assess their most profitable areas. Additional features are constantly being looked at by our development team and executives, but the one thing that will always remain integral to our success will be that we are focused on practical solutions, giving every contractor the ability to manage their jobs and projects no matter where they are. JobCapper is located at 214 S Seaman Eastland Texas 76448. Feel free to to stop on by and meet the team or give us a call at 254-853-5070. Unlike some software companies we encourage customer feedback and will always make sure we\'re here if you need us. Rest assured we will always remain on the cutting edge to create Simple Tools for Working Fools<br/>\nTo<br/>\nOn top of the accounting and networking features are other helpful tools such as document storage and retrieval, stock templates for contracts, and much more!  JobCapper’s commission management tools and geographical data allows businesses with multiple locations to assess their most profitable areas and centralized management efforts. Additional features are constantly being looked at by our development team and executives and we encourage your feedback.<br/>\n<br/>\nJobCapper’s headquarters are located at 214 S Seaman in Eastland Texas. Feel free to to stop on by and meet the team or give us a call at 254-853-5070 at anytime between when the rooster crows and the locus hum.  No matter how large we grow, you will always be able to contact a live management member.  Heck, next time you call you may get the man who created Simple Tools for Working Fools himself, CEO Sam Williams!<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing</r>', '109364daa0d63f68563c1a19011b6d15', 0, '', '3e595llk', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(44, 24, 4, 60, 0, '108.234.208.220', 1491243751, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Link Contact link on signup page to base', '<r>Contact link at the bottom goes to Sign-Up, which is not a contact form.  Need to link the contact link to a Base lead form. <br/>\n<br/>\nBase embed code:<br/>\n&lt;script type=\"text/javascript\" src=\"<URL url=\"https://leads-capturer.futuresimple.com/embed.js?token=4117dc733df58edf892e26357a9931f7%22%3E%3C/script\"><LINK_TEXT text=\"https://leads-capturer.futuresimple.com ... &quot;&gt;&lt;/script\">https://leads-capturer.futuresimple.com/embed.js?token=4117dc733df58edf892e26357a9931f7\"&gt;&lt;/script</LINK_TEXT></URL>&gt;<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing<br/>\n<br/>\nNote:<br/>\nWe also have this link:<br/>\n<URL url=\"https://jobcapper.futuresimple.com/\">https://jobcapper.futuresimple.com/</URL><br/>\n<br/>\nStill have Facebook form as well</r>', '2122cd7e66f45221979ea527720ac2b4', 0, '', '18whcidl', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(45, 24, 4, 60, 0, '108.234.208.220', 1491243779, 0, 1, 1, 1, 1, '', 'Re: Brad Recommendation - Link Contact link on signup page to base', '<t>Please provide link to facebook form please</t>', '872cd02d5cba57463e7cf05d384843c2', 0, '', '1hxw5kgx', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(46, 24, 4, 60, 0, '108.234.208.220', 1491243853, 0, 1, 1, 1, 1, '', 'Re: Brad Recommendation - Link Contact link on signup page to base', '<t>Questions:<br/>\nWhere does the messaging pop-up go?</t>', 'a67249b505f89e85c8c98e56b75c5788', 0, '', '35tf4tii', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(47, 25, 4, 60, 0, '108.234.208.220', 1491243989, 0, 1, 1, 1, 1, '', 'Brad Recommendation - signup field matching email error', '<r>Questions:<br/>\nWhere does the messaging pop-up go?<br/>\n<br/>\nProduces the following error in some cases, where you enter the exact email but you get the message “The confirm email is required and should match with email” which is worded improperly.  First, it should not be producing this error in this case, but should a user not enter an email it should simply say “Please enter and confirm your email”.  <br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL><br/>\n ... sp=sharing<ATTACHMENT filename=\"Signup email error.png\" index=\"0\"><s>[attachment=0]</s>Signup email error.png<e>[/attachment]</e></ATTACHMENT></r>', 'eea3f40de0de634429f8d27fa9aef297', 1, '', '207d3odp', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(48, 26, 4, 60, 0, '108.234.208.220', 1491244100, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Reduce logo size in verification email by 50%', '<r>JobCapper logo image needs to be reduced by 50%<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing<br/>\n\n<ATTACHMENT filename=\"Verify email image.png\" index=\"0\"><s>[attachment=0]</s>Verify email image.png<e>[/attachment]</e></ATTACHMENT></r>', '0386ed09f2cb0174606d5fc247276227', 1, '', '35iubqh2', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(49, 27, 4, 60, 0, '108.234.208.220', 1491244192, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Pricing and signup step 4 text changes', '<r><URL url=\"https://jobcapper.com/pricing\">https://jobcapper.com/pricing</URL><br/>\nChange:<br/>\nJobCapper believes in provide a quality product at a fair price. <br/>\nOur slogan is \"Simple Tools for Working Fools\" because we know that hard work is a badge of honor and your software solutions should be direct and simple.  Just like our software, our pricing is simple and straightforward.<br/>\n<br/>\nSays says “Always, Always, Always treat our customers like you would want to be treated!”<br/>\nAnd then have option to expand to see See More “Samisms”<br/>\nAnd list out the other 5 sayings, similar to features expand feature.<br/>\n<br/>\nDelete: Founder and CEO, Sam Williams, says:<br/>\n\"IF WE DELIVER A GOOD PRODUCT, OUR CUSTOMERS WILL NEVER COMPLAIN ABOUT THE PRICE\"<br/>\n<br/>\nChange: Simply put: JobCapper bills on the 1st of each month, for services you actually want and use between the 6th and the end of the previous month, with no prorating, no cancellation fees, and no tricks!<br/>\n<br/>\nTo :Simple Pricing: JobCapper bills on the 1st of each month with no prorating, no cancellation fees, and no tricks!<br/>\n<br/>\nOn the JobCapper account levels table, need to make it more modern and add depth.  Good example: <URL url=\"https://ps.w.org/easy-pricing-table-manager/assets/screenshot-1.png?rev=936294\"><LINK_TEXT text=\"https://ps.w.org/easy-pricing-table-man ... rev=936294\">https://ps.w.org/easy-pricing-table-manager/assets/screenshot-1.png?rev=936294</LINK_TEXT></URL><br/>\n<br/>\nOn the features change, change FEATURES to MAIN FEATURES<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing</r>', 'ba995a94db97469a6d17030f73ec0bb5', 0, '', '3hmltwix', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(50, 28, 4, 60, 0, '108.234.208.220', 1491244306, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Account is active error if you close browser and reopen on step x', '<r>Right now if you try to login after registering and you enter the confirmation code instead of click on the link, it says:<ATTACHMENT filename=\"account is active error.png\" index=\"0\"><s>[attachment=0]</s>account is active error.png<e>[/attachment]</e></ATTACHMENT>\n\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing<br/>\n<br/>\nNote:<br/>\nNeeds to take you to the set details page after entering manually.</r>', 'd6a879b112fec735ee73299839f428bf', 1, '', '39r2d5o4', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(51, 29, 4, 60, 0, '108.234.208.220', 1491244474, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Signup step 4 text changes and name not dynamic', '<r><ATTACHMENT filename=\"signup step 4 text.png\" index=\"0\"><s>[attachment=0]</s>signup step 4 text.png<e>[/attachment]</e></ATTACHMENT>\n\nName merge does not work as I did not enter in “Bill” as my name.<br/>\n<br/>\nChange: features will bring more exposure to your business and our proprietary single-sheet Job View will increase your profitability by providing detailed real time financial information for any job, from any device, in the office or in the field.<br/>\nTo<br/>\nfeatures will bring more exposure to your business and with our proprietary single-sheet Job View will increase your profitability by providing you with detailed real time financial information for any job, from any device, whether in the office or in the field.<br/>\n<br/>\nChange: Complete Your Free JobCapper Profile and Business Card, or complete the location form below to add JobCapper\'s Custom Accounting &amp; Job Management features to your account.<br/>\n<br/>\nTo<br/>\nComplete Your Free JobCapper Profile and Business Card now, or complete the location form below to add JobCapper\'s Custom Accounting &amp; Job Management features to your account.<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing</r>', '1290767c633c21aa99ec5f3650701f90', 1, '', '3l3yzcay', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(52, 30, 4, 60, 0, '108.234.208.220', 1491244584, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Fix Action Header', '<r><ATTACHMENT filename=\"Account levels.png\" index=\"0\"><s>[attachment=0]</s>Account levels.png<e>[/attachment]</e></ATTACHMENT>\n\nAdd “OR” between above text box and red line beneath.<br/>\nAgain make this more modern looking similar to template example and the same for the following jobcapper account levels box as well. Also change “Profile” to “Continue to Profile”<br/>\n<br/>\nAdd “Can” in front of receive keys<br/>\n<br/>\nPut Additional Locations - $25 per month<br/>\nAdditional Keys - $10 per month*<br/>\nAdd after Unlimited Handshakes (Network Connections)<br/>\nLast or make smaller or put directly underneath text box<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing</r>', 'fb379a10c308ce7c7f2be8f5d3fd988b', 1, '', '1utapshc', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(53, 31, 4, 60, 0, '108.234.208.220', 1491244650, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Update copyright in footer to 2017(from 2016)', '<r>Change Copyright 2016 to Copyright 2017 at bottom of site<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing</r>', '9c9048039b58df39fce040ac163fcff6', 0, '', 'vfyvke1h', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(54, 32, 4, 60, 0, '108.234.208.220', 1491244682, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Update Feedback button', '<r>Give Feedback button takes you to an old form plus form.  I recommend using Google Form for now or Smartsheet Form I have already created but we would need to pay 19 to use a public facing form link as its only in testing for free trial (one of the only restrictions while in free trial for 30 days FYI)<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing</r>', '7c0cafa0fc96e1883e771a1957e4559d', 0, '', '3rilqivo', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(55, 33, 4, 60, 0, '108.234.208.220', 1491244751, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Profile edit area small and placeholder for Biography', '<r>Profile Setup:<br/>\nThe edit area is VERY small, should be able to click anywhere in the profile circle pic to upload photo.<br/>\nShould have placeholder text underneath BIOGRAPHY saying “Tell users a little about yourself.<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing</r>', '7d741acc1243cd64e65f80520afc3b24', 0, '', '30gfjt1g', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(56, 34, 4, 60, 0, '108.234.208.220', 1491244811, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Profile setup - no need to reconfirm email', '<r>No need to reconfirm email on this page, only should popup with option to confirm email if you change the email address already populated.<br/>\nWe should distinguish with an asterisk what is required and what is not I recommend requiring First and Last name and email only.<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing</r>', 'f5b629eb773a5fe4a307b1abaf16d077', 0, '', '1p131s77', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(57, 34, 4, 60, 0, '108.234.208.220', 1491244824, 0, 1, 1, 1, 1, '', 'Re: Brad Recommendation - Profile setup - no need to reconfirm email', '<t>Please provide screenshot.</t>', 'c7064efe0550910fa883f88152ca060a', 0, '', 'dwsmmvkc', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(58, 35, 4, 60, 0, '108.234.208.220', 1491244938, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Profile setup text changes', '<r>Recommend instead of button saying “Update Info” it says next, then takes you to business card, then to location settings where you can finally submit/save.<br/>\nInclude prefix in social media accounts such as “facebook.com/”, recommend getting rid of Twitter and Google Plus. <br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing</r>', 'cffd15f261d9340c12f7a8acd38d8d63', 0, '', '1c2ah490', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(59, 36, 4, 60, 0, '108.234.208.220', 1491245054, 0, 1, 1, 1, 1, '', 'Brad Recommendation - No need for filter box nor free user to cancel plan', '<r><ATTACHMENT filename=\"profile edits.png\" index=\"0\"><s>[attachment=0]</s>profile edits.png<e>[/attachment]</e></ATTACHMENT>\n\nNo need for filter box to be on this page above Profile/business card/location setting tabs.<br/>\nNo need for a free user to cancel plan (maybe delete account, but I say get rid of it if possible for free accounts all together.)<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing</r>', '9ac55d44c9e33ec67783734aded41711', 1, '', '15lf97ey', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(60, 37, 4, 60, 0, '108.234.208.220', 1491245119, 0, 1, 1, 1, 1, '', 'Brad Recommendation - Start build to start at 1.0', '<r>Change Version 0.10 to Version 1.0 at bottom left of screen<br/>\n<br/>\nSupport Doc:<br/>\n<URL url=\"https://docs.google.com/a/jobcapper.com\">https://docs.google.com/a/jobcapper.com</URL> ... sp=sharing</r>', 'a41862c288cc73a4611536ec657e45d9', 0, '', '2ga8cmvu', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(61, 37, 4, 60, 0, '108.234.208.220', 1491245137, 0, 1, 1, 1, 1, '', 'Re: Brad Recommendation - Start build to start at 1.0', '<t>Propose 1.01</t>', '7b114bea811b5bb4ce477f42ed14b33e', 0, '', '104ahyzj', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(62, 38, 4, 67, 0, '97.105.249.98', 1491276797, 0, 1, 1, 1, 1, '', 'Trade Specific Marketing', '<r>I have created trade specific marketing materials for each one of the trades listed in our business card section on JobCapper.  These documents serve as starter docs for a marketing strategy to take advantage of specific trade focused materials as well as showing up from general organic searches in relation to each of these specific trades.  <br/>\n<br/>\n  <br/>\nFor each trade:<br/>\nGoogle Doc created<br/>\nPDF created<br/>\nPDF uploaded and attached to row in Smartsheet<br/>\nLink to DOCUMENT attached to row in Smartsheet<br/>\nLink to PDF attached to row in Smartsheet<br/>\n<br/>\nLink to Origin Google Spreadsheet:<br/>\n <URL url=\"https://docs.google.com/a/zway.com/spreadsheets/d/10RflXL4_Gy-qfZ2G1qyTw8qUCzL0QVT8j6DpaE8ryTM/edit?usp=sharing\"><LINK_TEXT text=\"https://docs.google.com/a/zway.com/spre ... sp=sharing\">https://docs.google.com/a/zway.com/spreadsheets/d/10RflXL4_Gy-qfZ2G1qyTw8qUCzL0QVT8j6DpaE8ryTM/edit?usp=sharing</LINK_TEXT></URL><br/>\n<br/>\nNote you can login to Smartsheet for more functionality.<br/>\n<br/>\nLink to Google Drive folder contstaining initial start docs for content:<br/>\n<URL url=\"https://drive.google.com/open?id=0BzhJSH0ayDjPaHlaX0xRZ3pxUjQ\"><LINK_TEXT text=\"https://drive.google.com/open?id=0BzhJS ... 0xRZ3pxUjQ\">https://drive.google.com/open?id=0BzhJSH0ayDjPaHlaX0xRZ3pxUjQ</LINK_TEXT></URL></r>', 'f27612f907dc43bfc6a2ff1825b4e1b8', 0, '', '35gr3vi7', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(63, 39, 4, 67, 0, '24.155.78.193', 1491301405, 0, 1, 1, 1, 1, '', 'Animated Video', '<r><URL url=\"https://youtu.be/5peJNI21tkA\">https://youtu.be/5peJNI21tkA</URL><br/>\n<br/>\n <E>:mrgreen:</E>  <E>:geek:</E></r>', '1961dd3a923b49bc4e12af01bd687e7d', 0, '', '1iu7pkpi', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(64, 38, 4, 60, 0, '108.234.208.220', 1491463110, 0, 1, 1, 1, 1, '', 'Re: Trade Specific Marketing', '<t>FLYER<br/>\nWe would like to see a front and a back to the flyer(different content on both sides).<br/>\n<br/>\nSUBDOMAINS<br/>\nSubdomains page content needs to be different on each page(images, text, ect)</t>', '6d48ff740dc0937284c9f7105ec8063c', 0, '', 'vuzrcq6e', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(65, 39, 4, 60, 0, '108.234.208.220', 1491463166, 0, 1, 1, 1, 1, '', 'Re: Animated Video', '<r>I would like to see illustrations in the video depicting our site features<br/>\n<br/>\nNote:<br/>\nDropbox features page<br/>\n<URL url=\"https://www.dropbox.com/business/tour\">https://www.dropbox.com/business/tour</URL></r>', 'e874737a322dcb28b09a9322b41f2fdf', 0, '', '1m63yliv', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(66, 38, 4, 67, 0, '172.56.14.71', 1491803637, 0, 1, 1, 1, 1, '', 'Re: Trade Specific Marketing', '<t>The into comments on the sub-domain pages are different, but the majority of the text is the same since the program has similar features for everyone.  These were made using merge fields which can be changed as well.<br/>\n<br/>\nAs for the flyer, what content would you like to see on the back?</t>', '33831b5cbe32137474f6c549e9980d3e', 0, '', 'kxlx4npj', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(67, 37, 4, 67, 0, '172.56.14.71', 1491803711, 0, 1, 1, 1, 1, '', 'Re: Brad Recommendation - Start build to start at 1.0', '<t>Small detail, I will defer to Sam\'s opinion on this.</t>', 'dbb3cc8ac863d2cec2e96b7dbca89ac2', 0, '', 'rpzsgcn0', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(68, 34, 4, 67, 0, '172.56.14.71', 1491803993, 0, 1, 1, 1, 1, '', 'Re: Brad Recommendation - Profile setup - no need to reconfirm email', '<t>I did, after posting link to forum it added the \"....\" and link no longer works.  Will try to locate.</t>', '327ccb6d344931da73cae9d4206fc598', 0, '', '1wdu3il6', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(69, 20, 4, 67, 0, '172.56.14.71', 1491804182, 0, 1, 1, 1, 1, '', 'Re: Brad Recommendation - Update About Us page text pt 1', '<t>Again when posting google drive links it is getting messed up.  The text edits are straightforward.</t>', 'b69b80da6ba08f0366bbc4d3ef675f9e', 0, '', '2b6cndsn', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(70, 40, 4, 67, 0, '172.56.14.71', 1491804552, 0, 1, 1, 0, 1, '', 'Link To 1st Tier Mobile Edits', '<r>Robert, I know you wanted all screenshot in the forum, but I have broken each folder up into tiers, with only around 10 screenshots per folder.  All are self explanatory as the nature was to be visual yet write text on screen to be further explanation. <br/>\n<br/>\n<URL url=\"https://drive.google.com/drive/folders/0B4WukQ9YYgtoYnNDeV8wYnYyQnc?usp=sharing\"><s>[url]</s><LINK_TEXT text=\"https://drive.google.com/drive/folders/ ... p=sharing&#10;\">https://drive.google.com/drive/folders/0B4WukQ9YYgtoYnNDeV8wYnYyQnc?usp=sharing\n</LINK_TEXT><e>[/url]</e></URL><br/>\n<br/>\nhttps://drive.google.com/drive/folders/0B4WukQ9YYgtoYnNDeV8wYnYyQnc?usp=sharing<br/>\n<br/>\nAs for links and URL\'s having issues when posting to Forum, I clicked \"Do not automatically parse URLs\" checkbox when posting so hopefully that helps.</r>', 'fe2361ad7e95ff47ecfaa7ba3100dcc9', 0, '', '1rd438r5', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(71, 19, 4, 67, 0, '71.218.214.127', 1491962901, 0, 1, 1, 1, 1, '', 'Re: Brad Recommendation - Hide Feature points by default, change show/hide text', '<t>When a post has been addressed and essentially \"solved\" and \"closed\" I think we should move the post somewhere else or delete it.</t>', '80b78768b39158192495f5182df767a8', 0, '', '3sh2w8h9', 1, 0, '', 0, 0, 0, 1, 0, '', 0),
(72, 41, 2, 82, 0, '111.93.41.194', 1513143589, 0, 1, 1, 1, 1, '', 'test', '<r>test <E>:)</E></r>', 'ae1d4635ea03c9eb7d8921ea2b5ca5a8', 0, '', '2uaexl6x', 1, 0, '', 0, 0, 0, 1, 0, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_privmsgs`
--

CREATE TABLE `phpblun_privmsgs` (
  `msg_id` int(10) UNSIGNED NOT NULL,
  `root_level` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `author_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `icon_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `author_ip` varchar(40) NOT NULL DEFAULT '',
  `message_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `enable_bbcode` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `enable_smilies` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `enable_magic_url` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `enable_sig` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `message_subject` varchar(255) NOT NULL DEFAULT '',
  `message_text` mediumtext NOT NULL,
  `message_edit_reason` varchar(255) NOT NULL DEFAULT '',
  `message_edit_user` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `message_attachment` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `bbcode_bitfield` varchar(255) NOT NULL DEFAULT '',
  `bbcode_uid` varchar(8) NOT NULL DEFAULT '',
  `message_edit_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `message_edit_count` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `to_address` text NOT NULL,
  `bcc_address` text NOT NULL,
  `message_reported` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_privmsgs_folder`
--

CREATE TABLE `phpblun_privmsgs_folder` (
  `folder_id` mediumint(8) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `folder_name` varchar(255) NOT NULL DEFAULT '',
  `pm_count` mediumint(8) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_privmsgs_rules`
--

CREATE TABLE `phpblun_privmsgs_rules` (
  `rule_id` mediumint(8) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `rule_check` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `rule_connection` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `rule_string` varchar(255) NOT NULL DEFAULT '',
  `rule_user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `rule_group_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `rule_action` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `rule_folder_id` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_privmsgs_to`
--

CREATE TABLE `phpblun_privmsgs_to` (
  `msg_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `author_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `pm_deleted` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `pm_new` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `pm_unread` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `pm_replied` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `pm_marked` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `pm_forwarded` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `folder_id` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_profile_fields`
--

CREATE TABLE `phpblun_profile_fields` (
  `field_id` mediumint(8) UNSIGNED NOT NULL,
  `field_name` varchar(255) NOT NULL DEFAULT '',
  `field_type` varchar(100) NOT NULL DEFAULT '',
  `field_ident` varchar(20) NOT NULL DEFAULT '',
  `field_length` varchar(20) NOT NULL DEFAULT '',
  `field_minlen` varchar(255) NOT NULL DEFAULT '',
  `field_maxlen` varchar(255) NOT NULL DEFAULT '',
  `field_novalue` varchar(255) NOT NULL DEFAULT '',
  `field_default_value` varchar(255) NOT NULL DEFAULT '',
  `field_validation` varchar(64) NOT NULL DEFAULT '',
  `field_required` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `field_show_on_reg` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `field_hide` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `field_no_view` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `field_active` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `field_order` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `field_show_profile` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `field_show_on_vt` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `field_show_novalue` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `field_show_on_pm` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `field_show_on_ml` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `field_is_contact` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `field_contact_desc` varchar(255) NOT NULL DEFAULT '',
  `field_contact_url` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_profile_fields`
--

INSERT INTO `phpblun_profile_fields` (`field_id`, `field_name`, `field_type`, `field_ident`, `field_length`, `field_minlen`, `field_maxlen`, `field_novalue`, `field_default_value`, `field_validation`, `field_required`, `field_show_on_reg`, `field_hide`, `field_no_view`, `field_active`, `field_order`, `field_show_profile`, `field_show_on_vt`, `field_show_novalue`, `field_show_on_pm`, `field_show_on_ml`, `field_is_contact`, `field_contact_desc`, `field_contact_url`) VALUES
(1, 'phpbb_location', 'profilefields.type.string', 'phpbb_location', '20', '2', '100', '', '', '.*', 0, 0, 0, 0, 1, 1, 1, 1, 0, 1, 1, 0, '', ''),
(2, 'phpbb_website', 'profilefields.type.url', 'phpbb_website', '40', '12', '255', '', '', '', 0, 0, 0, 0, 1, 2, 1, 1, 0, 1, 1, 1, 'VISIT_WEBSITE', '%s'),
(3, 'phpbb_interests', 'profilefields.type.text', 'phpbb_interests', '3|30', '2', '500', '', '', '.*', 0, 0, 0, 0, 0, 3, 1, 0, 0, 0, 0, 0, '', ''),
(4, 'phpbb_occupation', 'profilefields.type.text', 'phpbb_occupation', '3|30', '2', '500', '', '', '.*', 0, 0, 0, 0, 0, 4, 1, 0, 0, 0, 0, 0, '', ''),
(5, 'phpbb_aol', 'profilefields.type.string', 'phpbb_aol', '40', '5', '255', '', '', '.*', 0, 0, 0, 0, 0, 5, 1, 1, 0, 1, 1, 1, '', ''),
(6, 'phpbb_icq', 'profilefields.type.string', 'phpbb_icq', '20', '3', '15', '', '', '[0-9]+', 0, 0, 0, 0, 0, 6, 1, 1, 0, 1, 1, 1, 'SEND_ICQ_MESSAGE', 'https://www.icq.com/people/%s/'),
(7, 'phpbb_yahoo', 'profilefields.type.string', 'phpbb_yahoo', '40', '5', '255', '', '', '.*', 0, 0, 0, 0, 0, 8, 1, 1, 0, 1, 1, 1, 'SEND_YIM_MESSAGE', 'ymsgr:sendim?%s'),
(8, 'phpbb_facebook', 'profilefields.type.string', 'phpbb_facebook', '20', '5', '50', '', '', '[\\w.]+', 0, 0, 0, 0, 1, 9, 1, 1, 0, 1, 1, 1, 'VIEW_FACEBOOK_PROFILE', 'http://facebook.com/%s/'),
(9, 'phpbb_twitter', 'profilefields.type.string', 'phpbb_twitter', '20', '1', '15', '', '', '[\\w_]+', 0, 0, 0, 0, 1, 10, 1, 1, 0, 1, 1, 1, 'VIEW_TWITTER_PROFILE', 'http://twitter.com/%s'),
(10, 'phpbb_skype', 'profilefields.type.string', 'phpbb_skype', '20', '6', '32', '', '', '[a-zA-Z][\\w\\.,\\-_]+', 0, 0, 0, 0, 1, 11, 1, 1, 0, 1, 1, 1, 'VIEW_SKYPE_PROFILE', 'skype:%s?userinfo'),
(11, 'phpbb_youtube', 'profilefields.type.string', 'phpbb_youtube', '20', '3', '60', '', '', '[a-zA-Z][\\w\\.,\\-_]+', 0, 0, 0, 0, 1, 12, 1, 1, 0, 1, 1, 1, 'VIEW_YOUTUBE_CHANNEL', 'http://youtube.com/user/%s'),
(12, 'phpbb_googleplus', 'profilefields.type.googleplus', 'phpbb_googleplus', '20', '3', '255', '', '', '[\\w]+', 0, 0, 0, 0, 1, 13, 1, 1, 0, 1, 1, 1, 'VIEW_GOOGLEPLUS_PROFILE', 'http://plus.google.com/%s');

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_profile_fields_data`
--

CREATE TABLE `phpblun_profile_fields_data` (
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `pf_phpbb_interests` mediumtext NOT NULL,
  `pf_phpbb_occupation` mediumtext NOT NULL,
  `pf_phpbb_location` varchar(255) NOT NULL DEFAULT '',
  `pf_phpbb_youtube` varchar(255) NOT NULL DEFAULT '',
  `pf_phpbb_facebook` varchar(255) NOT NULL DEFAULT '',
  `pf_phpbb_icq` varchar(255) NOT NULL DEFAULT '',
  `pf_phpbb_skype` varchar(255) NOT NULL DEFAULT '',
  `pf_phpbb_twitter` varchar(255) NOT NULL DEFAULT '',
  `pf_phpbb_googleplus` varchar(255) NOT NULL DEFAULT '',
  `pf_phpbb_website` varchar(255) NOT NULL DEFAULT '',
  `pf_phpbb_yahoo` varchar(255) NOT NULL DEFAULT '',
  `pf_phpbb_aol` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_profile_fields_lang`
--

CREATE TABLE `phpblun_profile_fields_lang` (
  `field_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `lang_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `option_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `field_type` varchar(100) NOT NULL DEFAULT '',
  `lang_value` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_profile_lang`
--

CREATE TABLE `phpblun_profile_lang` (
  `field_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `lang_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `lang_name` varchar(255) NOT NULL DEFAULT '',
  `lang_explain` text NOT NULL,
  `lang_default_value` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_profile_lang`
--

INSERT INTO `phpblun_profile_lang` (`field_id`, `lang_id`, `lang_name`, `lang_explain`, `lang_default_value`) VALUES
(1, 1, 'LOCATION', '', ''),
(2, 1, 'WEBSITE', '', ''),
(3, 1, 'INTERESTS', '', ''),
(4, 1, 'OCCUPATION', '', ''),
(5, 1, 'AOL', '', ''),
(6, 1, 'ICQ', '', ''),
(7, 1, 'YAHOO', '', ''),
(8, 1, 'FACEBOOK', '', ''),
(9, 1, 'TWITTER', '', ''),
(10, 1, 'SKYPE', '', ''),
(11, 1, 'YOUTUBE', '', ''),
(12, 1, 'GOOGLEPLUS', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_ranks`
--

CREATE TABLE `phpblun_ranks` (
  `rank_id` mediumint(8) UNSIGNED NOT NULL,
  `rank_title` varchar(255) NOT NULL DEFAULT '',
  `rank_min` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `rank_special` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `rank_image` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_ranks`
--

INSERT INTO `phpblun_ranks` (`rank_id`, `rank_title`, `rank_min`, `rank_special`, `rank_image`) VALUES
(1, 'Site Admin', 0, 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_reports`
--

CREATE TABLE `phpblun_reports` (
  `report_id` int(10) UNSIGNED NOT NULL,
  `reason_id` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `post_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_notify` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `report_closed` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `report_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `report_text` mediumtext NOT NULL,
  `pm_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `reported_post_enable_bbcode` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `reported_post_enable_smilies` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `reported_post_enable_magic_url` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `reported_post_text` mediumtext NOT NULL,
  `reported_post_uid` varchar(8) NOT NULL DEFAULT '',
  `reported_post_bitfield` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_reports_reasons`
--

CREATE TABLE `phpblun_reports_reasons` (
  `reason_id` smallint(5) UNSIGNED NOT NULL,
  `reason_title` varchar(255) NOT NULL DEFAULT '',
  `reason_description` mediumtext NOT NULL,
  `reason_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_reports_reasons`
--

INSERT INTO `phpblun_reports_reasons` (`reason_id`, `reason_title`, `reason_description`, `reason_order`) VALUES
(1, 'warez', 'The post contains links to illegal or pirated software.', 1),
(2, 'spam', 'The reported post has the only purpose to advertise for a website or another product.', 2),
(3, 'off_topic', 'The reported post is off topic.', 3),
(4, 'other', 'The reported post does not fit into any other category, please use the further information field.', 4);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_search_results`
--

CREATE TABLE `phpblun_search_results` (
  `search_key` varchar(32) NOT NULL DEFAULT '',
  `search_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `search_keywords` mediumtext NOT NULL,
  `search_authors` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_search_results`
--

INSERT INTO `phpblun_search_results` (`search_key`, `search_time`, `search_keywords`, `search_authors`) VALUES
('172a330302608cc814a8112288e160f4', 1562897598, '', ' 57 '),
('2523a94c77805f8ffeea0108829825b0', 1562901962, '', ' 82 '),
('3280ed7beb6b2cd88d373a563613ee33', 1719969816, '', ' 50 '),
('6e1b11d76e0bd1ab88139a19a7dac1dd', 1720392136, '', ' 49 '),
('7a918cc102d87a024ae3e27148c1b07c', 1563146134, '', ' 49 '),
('9423b13647f873c687422932b2ba9724', 1552425916, '', ' 49 '),
('9c8a534ade817e330e6a9669b3a30085', 1720296286, '', ' 82 '),
('c4f6276e057c5ce9fd24842abb55fd11', 1719969816, '', ' 57 '),
('dcbb174214fbdedfbbdd2d5703e29f57', 1563168567, '', ' 50 '),
('df22babb98c90f3155fdc84dc4978244', 1513604118, 'test', '  '),
('e40156e5428a958be379cbe5411dc027', 1513143603, '', ' 82 ');

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_search_wordlist`
--

CREATE TABLE `phpblun_search_wordlist` (
  `word_id` int(10) UNSIGNED NOT NULL,
  `word_text` varchar(255) NOT NULL DEFAULT '',
  `word_common` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `word_count` mediumint(8) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_search_wordlist`
--

INSERT INTO `phpblun_search_wordlist` (`word_id`, `word_text`, `word_common`, `word_count`) VALUES
(1, 'issuing', 0, 1),
(2, 'keys', 0, 7),
(3, 'jobcapper', 0, 26),
(4, 'allows', 0, 2),
(5, 'the', 0, 43),
(6, 'account', 0, 8),
(7, 'holder', 0, 1),
(8, 'give', 0, 4),
(9, 'access', 0, 4),
(10, 'location', 0, 5),
(11, 'jobs', 0, 4),
(12, 'and', 0, 35),
(13, 'financial', 0, 2),
(14, 'data', 0, 3),
(15, 'any', 0, 3),
(16, 'registered', 0, 1),
(17, 'user', 0, 11),
(18, 'this', 0, 16),
(19, 'can', 0, 9),
(20, 'completely', 0, 1),
(21, 'controlled', 0, 1),
(22, 'selecting', 0, 2),
(23, 'preset', 0, 1),
(24, 'permission', 0, 1),
(25, 'categories', 0, 1),
(26, 'like', 0, 5),
(27, 'sales', 0, 5),
(28, 'person', 0, 1),
(29, 'manager', 0, 2),
(30, 'owner', 0, 1),
(31, 'etc', 0, 1),
(32, 'permissions', 0, 1),
(33, 'are', 0, 20),
(34, 'also', 0, 8),
(35, 'customize', 0, 1),
(36, 'able', 0, 3),
(37, 'per', 0, 3),
(38, 'you', 0, 18),
(39, 'assign', 0, 1),
(40, 'key', 0, 1),
(41, 'office', 0, 2),
(42, 'for', 0, 24),
(43, 'instance', 0, 1),
(44, 'allow', 0, 2),
(45, 'him', 0, 1),
(46, 'her', 0, 1),
(47, 'enter', 0, 4),
(48, 'view', 0, 6),
(49, 'while', 0, 4),
(50, 'denying', 0, 1),
(51, 'edit', 0, 13),
(52, 'delete', 0, 4),
(53, 'information', 0, 3),
(54, 'same', 0, 3),
(55, 'would', 0, 8),
(56, 'true', 0, 1),
(57, 'with', 0, 19),
(58, 'job', 0, 11),
(59, 'clients', 0, 2),
(60, 'vendors', 0, 2),
(61, 'much', 0, 2),
(62, 'little', 0, 3),
(63, 'appropriate', 0, 1),
(64, 'may', 0, 2),
(65, 'edited', 0, 1),
(66, 'suspended', 0, 1),
(67, 'easily', 0, 3),
(68, 'time', 0, 4),
(69, 'fee', 0, 1),
(70, 'always', 0, 3),
(71, 'paid', 0, 2),
(72, 'pro', 0, 1),
(73, 'plus', 0, 4),
(74, 'that', 0, 11),
(75, 'issues', 0, 12),
(76, 'hope', 0, 1),
(77, 'helps', 0, 3),
(78, 'management', 0, 4),
(79, 'how', 0, 7),
(80, 'work', 0, 10),
(81, 'single', 0, 3),
(82, 'sheet', 0, 3),
(83, 'accounting', 0, 7),
(84, 'refers', 0, 0),
(85, 'our', 0, 10),
(86, 'printable', 0, 1),
(87, 'which', 0, 7),
(88, 'presents', 0, 1),
(89, 'complete', 0, 2),
(90, 'file', 0, 1),
(91, 'including', 0, 1),
(92, 'all', 0, 10),
(93, 'client', 0, 5),
(94, 'insurance', 0, 1),
(95, 'claim', 0, 1),
(96, 'payments', 0, 7),
(97, 'individual', 0, 1),
(98, 'expenses', 0, 1),
(99, 'within', 0, 2),
(100, 'interactive', 0, 1),
(101, 'report', 0, 3),
(102, 'related', 0, 3),
(103, 'entered', 0, 1),
(104, 'directly', 0, 2),
(105, 'into', 0, 3),
(106, 'dynamically', 0, 1),
(107, 'updating', 0, 1),
(108, 'material', 0, 1),
(109, 'labor', 0, 3),
(110, 'commission', 0, 8),
(111, 'miscellaneous', 0, 1),
(112, 'expense', 0, 2),
(113, 'totals', 0, 1),
(114, 'computing', 0, 1),
(115, 'profits', 0, 1),
(116, 'amount', 0, 2),
(117, 'margin', 0, 1),
(118, 'percentage', 0, 1),
(119, 'after', 0, 4),
(120, 'update', 0, 10),
(121, 'status', 0, 1),
(122, 'capped', 0, 1),
(123, 'print', 0, 1),
(124, 'hard', 0, 2),
(125, 'copies', 0, 1),
(126, 'your', 0, 6),
(127, 'permanent', 0, 1),
(128, 'files', 0, 2),
(129, 'what', 0, 3),
(130, 'cornerstone', 0, 1),
(131, 'experience', 0, 1),
(132, 'see', 0, 9),
(133, 'attached', 0, 5),
(134, 'example', 0, 4),
(135, 'pdf', 0, 2),
(136, 'using', 0, 4),
(137, 'theme', 0, 1),
(138, 'keep', 0, 1),
(139, 'mind', 0, 1),
(140, 'receive', 0, 2),
(141, 'without', 0, 1),
(142, 'paying', 0, 1),
(143, 'additional', 0, 4),
(144, 'because', 0, 2),
(145, 'already', 0, 3),
(146, 'covered', 0, 1),
(147, 'since', 0, 3),
(148, 'they', 0, 4),
(149, 'admin', 0, 2),
(150, 'only', 0, 8),
(151, 'bucks', 0, 1),
(152, 'boss', 0, 1),
(153, 'man', 0, 2),
(154, 'mrgreen', 0, 2),
(155, 'some', 0, 3),
(156, 'users', 0, 3),
(157, 'more', 0, 11),
(158, 'than', 0, 3),
(159, 'others', 0, 1),
(160, 'payment', 0, 10),
(161, 'slider', 0, 4),
(162, 'none', 0, 1),
(163, 'buttons', 0, 1),
(164, 'bottom', 0, 5),
(165, 'cannot', 0, 1),
(166, 'sliders', 0, 4),
(167, 'misc', 0, 1),
(168, 'does', 0, 6),
(169, 'not', 0, 11),
(170, 'display', 0, 2),
(171, 'payee', 0, 1),
(172, 'drop', 0, 2),
(173, 'down', 0, 2),
(174, 'sorting', 0, 1),
(175, 'filtered', 0, 2),
(176, 'check', 0, 1),
(177, 'number', 0, 4),
(178, 'fact', 0, 1),
(179, 'believe', 0, 1),
(180, 'there', 0, 2),
(181, 'problems', 0, 1),
(182, 'throughout', 0, 1),
(183, 'site', 0, 5),
(184, 'sort', 0, 1),
(185, 'functionality', 0, 3),
(186, 'table', 0, 3),
(187, 'headers', 0, 1),
(188, 'finance', 0, 5),
(189, 'section', 0, 5),
(190, 'yes', 0, 1),
(191, 'through', 0, 1),
(192, 'panel', 0, 1),
(193, 'search', 0, 3),
(194, 'currently', 0, 1),
(195, 'when', 0, 14),
(196, 'editing', 0, 6),
(197, 'viewing', 0, 2),
(198, 'debit', 0, 1),
(199, 'opens', 0, 4),
(200, 'remains', 0, 1),
(201, 'open', 0, 4),
(202, 'should', 0, 11),
(203, 'however', 0, 2),
(204, 'needs', 0, 5),
(205, 'deposit', 0, 7),
(206, 'link', 0, 20),
(207, 'loads', 0, 1),
(208, 'current', 0, 3),
(209, 'window', 0, 2),
(210, 'requires', 0, 1),
(211, 'use', 0, 3),
(212, 'back', 0, 5),
(213, 'button', 0, 7),
(214, 'return', 0, 1),
(215, 'start', 0, 5),
(216, 'over', 0, 2),
(217, 'multiple', 0, 2),
(218, 'clicks', 0, 1),
(219, 'better', 0, 4),
(220, 'solution', 0, 1),
(221, 'have', 0, 12),
(222, 'new', 0, 10),
(223, 'tab', 0, 4),
(224, 'deposits', 0, 3),
(225, 'adding', 0, 2),
(226, 'company', 0, 4),
(227, 'default', 0, 7),
(228, 'structure', 0, 1),
(229, 'populated', 0, 2),
(230, 'form', 0, 11),
(231, 'correct', 0, 1),
(232, 'way', 0, 2),
(233, 'zeros', 0, 1),
(234, 'populate', 0, 1),
(235, 'fields', 0, 2),
(236, 'rep', 0, 1),
(237, 'assigned', 0, 1),
(238, 'enters', 0, 1),
(239, 'values', 0, 1),
(240, 'manually', 0, 2),
(241, 'defaults', 0, 5),
(242, 'loading', 0, 3),
(243, 'added', 0, 4),
(244, 'forum', 0, 10),
(245, 'forth', 0, 1),
(246, 'obvious', 0, 1),
(247, 'reasons', 0, 1),
(248, 'from', 0, 10),
(249, 'pages', 0, 7),
(250, 'downs', 0, 1),
(251, 'organized', 0, 1),
(252, 'now', 0, 12),
(253, 'making', 0, 2),
(254, 'selections', 0, 1),
(255, 'bank', 0, 1),
(256, 'cash', 0, 3),
(257, 'keeps', 0, 1),
(258, 'changing', 0, 1),
(259, 'selection', 0, 1),
(260, 'roofing', 0, 1),
(261, 'other', 0, 6),
(262, 'words', 0, 2),
(263, 'select', 0, 2),
(264, 'addition', 0, 1),
(265, 'whatever', 0, 1),
(266, 'directed', 0, 1),
(267, 'main', 0, 2),
(268, 'page', 0, 22),
(269, 'rather', 0, 1),
(270, 'specific', 0, 7),
(271, 'selected', 0, 1),
(272, 'wide', 0, 2),
(273, 'filter', 0, 4),
(274, 'dropdowns', 0, 1),
(275, 'customer', 0, 5),
(276, 'unresponsive', 0, 2),
(277, 'clicking', 0, 2),
(278, 'save', 0, 2),
(279, 'close', 0, 2),
(280, 'add', 0, 5),
(281, 'appears', 0, 1),
(282, 'but', 0, 13),
(283, 'doesn', 0, 1),
(284, 'actually', 0, 3),
(285, 'make', 0, 6),
(286, 'undeposited', 0, 4),
(287, 'funds', 0, 4),
(288, 'click', 0, 3),
(289, 'nothing', 0, 1),
(290, 'happens', 0, 1),
(291, 'note', 0, 5),
(292, 'was', 0, 2),
(293, 'working', 0, 7),
(294, 'yesterday', 0, 1),
(295, 'why', 0, 2),
(296, 'broken', 0, 2),
(297, 'today', 0, 1),
(298, 'these', 0, 3),
(299, 'kind', 0, 1),
(300, 'things', 0, 2),
(301, 'impossible', 0, 1),
(302, 'launch', 0, 1),
(303, 'product', 0, 2),
(304, 'very', 0, 2),
(305, 'old', 0, 2),
(306, 'item', 0, 1),
(307, 'even', 0, 1),
(308, 'system', 0, 1),
(309, 'want', 0, 2),
(310, 'top', 0, 3),
(311, 'every', 0, 2),
(312, 'important', 0, 1),
(313, 'productivity', 0, 1),
(314, 'processing', 0, 2),
(315, 'message', 0, 2),
(316, 'out', 0, 2),
(317, 'apparent', 0, 1),
(318, 'icon', 0, 1),
(319, 'indicates', 0, 1),
(320, 'returns', 0, 1),
(321, 'found', 0, 2),
(322, 'says', 0, 4),
(323, 'records', 0, 1),
(324, 'errors', 0, 1),
(325, 'finishing', 0, 2),
(326, 'showing', 0, 4),
(327, 'past', 0, 2),
(328, 'either', 0, 2),
(329, 'tonight', 0, 2),
(330, 'tomorrow', 0, 4),
(331, 'temporary', 0, 2),
(332, 'removed', 0, 2),
(333, 'charge', 0, 2),
(334, 'area', 0, 4),
(335, 'fixed', 0, 4),
(336, 'signed', 0, 2),
(337, 'change', 0, 15),
(338, 'faqs', 0, 2),
(339, 'curious', 0, 2),
(340, 'issue', 0, 2),
(341, 'set', 0, 3),
(342, 'please', 0, 6),
(343, 'explain', 0, 2),
(344, 'further', 0, 3),
(345, 'robert', 0, 6),
(346, 'try', 0, 3),
(347, 'attachments', 0, 1),
(348, 'yourself', 0, 2),
(349, 'then', 0, 4),
(350, 'them', 0, 2),
(351, 'post', 0, 2),
(352, 'seems', 0, 2),
(353, 'minimize', 0, 1),
(354, 'attachment', 0, 2),
(355, 'going', 0, 1),
(356, 'browser', 0, 2),
(357, 'lose', 0, 1),
(358, 'pending', 0, 1),
(359, 'here', 0, 2),
(360, 'doc', 0, 21),
(361, 'detailing', 0, 1),
(362, 'front', 0, 7),
(363, 'facing', 0, 6),
(364, 'changes', 0, 4),
(365, 'website', 0, 5),
(366, 'sign', 0, 7),
(367, 'process', 0, 1),
(368, 'https', 0, 25),
(369, 'docs', 0, 21),
(370, 'google', 0, 24),
(371, 'com', 0, 24),
(372, 'document', 0, 6),
(373, '16xqhhvrlo', 0, 4),
(374, '7zjpjuo1dbipg2o5fsuxar6absw0dmkvo', 0, 4),
(375, 'usp', 0, 6),
(376, 'sharing', 0, 22),
(377, 'recommendations', 0, 3),
(378, 'authorization', 0, 1),
(379, 'edgardo', 0, 1),
(380, 'development', 0, 2),
(381, 'fix', 0, 3),
(382, 'email', 0, 9),
(383, 'will', 0, 8),
(384, 'logo', 0, 3),
(385, 'bad', 0, 1),
(386, 'quality', 0, 3),
(387, 'faint', 0, 1),
(388, 'grey', 0, 1),
(389, 'around', 0, 3),
(390, 'text', 0, 21),
(391, 'itself', 0, 1),
(392, 'second', 0, 1),
(393, 'strongly', 0, 1),
(394, 'suggest', 0, 1),
(395, 'features', 0, 7),
(396, 'minimized', 0, 1),
(397, 'shown', 0, 1),
(398, 'screenshot', 0, 5),
(399, 'show', 0, 5),
(400, 'follow', 0, 1),
(401, 'sentence', 0, 1),
(402, 'question', 0, 1),
(403, 'need', 0, 15),
(404, 'custom', 0, 2),
(405, 'quote', 0, 1),
(406, 'calendly', 0, 1),
(407, 'schedule', 0, 1),
(408, 'demo', 0, 1),
(409, 'edits', 0, 3),
(410, 'needed', 0, 1),
(411, 'signup', 0, 10),
(412, 'been', 0, 3),
(413, 'along', 0, 2),
(414, 'ill', 0, 2),
(415, 'rest', 0, 3),
(416, 'usernames', 0, 2),
(417, 'find', 0, 1),
(418, 'mobile', 0, 5),
(419, 'arrow', 0, 1),
(420, 'don', 0, 1),
(421, 'btw', 0, 1),
(422, 'menu', 0, 1),
(423, 'too', 0, 1),
(424, 'small', 0, 4),
(425, 'screenshots', 0, 3),
(426, 'drive', 0, 4),
(427, '0b4wukq9yygtoouprc1vooxdxvda', 0, 1),
(428, 'privileges', 0, 1),
(429, 'thread', 0, 1),
(430, 'really', 0, 1),
(431, 'throws', 0, 1),
(432, 'off', 0, 1),
(433, 'action', 0, 4),
(434, 'header', 0, 3),
(435, 'center', 0, 1),
(436, 'left', 0, 3),
(437, 'place', 0, 1),
(438, 'horizontally', 0, 1),
(439, 'look', 0, 1),
(440, 'closely', 0, 1),
(441, 'good', 0, 2),
(442, 'first', 0, 3),
(443, 'impression', 0, 1),
(444, 'fixable', 0, 1),
(445, 'brad', 0, 30),
(446, 'recommendation', 0, 30),
(447, 'home', 0, 2),
(448, 'featurelist', 0, 1),
(449, 'recommend', 0, 5),
(450, 'shows', 0, 1),
(451, 'details', 0, 2),
(452, 'each', 0, 5),
(453, 'feature', 0, 5),
(454, 'hidden', 0, 1),
(455, 'option', 0, 3),
(456, 'hide', 0, 3),
(457, 'points', 0, 3),
(458, 'links', 0, 3),
(459, 'about', 0, 7),
(460, 'call', 0, 2),
(461, 'underneath', 0, 3),
(462, 'contractor', 0, 3),
(463, 'software', 0, 4),
(464, 'solve', 0, 1),
(465, 'ever', 0, 1),
(466, 'increasing', 0, 1),
(467, 'simple', 0, 3),
(468, 'straightforward', 0, 3),
(469, 'project', 0, 1),
(470, 'allowing', 0, 2),
(471, 'contractors', 0, 2),
(472, 'fully', 0, 1),
(473, 'manage', 0, 2),
(474, 'their', 0, 4),
(475, 'business', 0, 8),
(476, 'coupled', 0, 1),
(477, 'unique', 0, 1),
(478, 'networking', 0, 3),
(479, 'enables', 0, 1),
(480, 'unprecedented', 0, 1),
(481, 'subcontractors', 0, 2),
(482, 'people', 0, 1),
(483, 'tradesmen', 0, 2),
(484, 'suppliers', 0, 1),
(485, 'support', 0, 19),
(486, 'industries', 0, 1),
(487, 'vision', 0, 1),
(488, 'connect', 0, 1),
(489, 'contracting', 0, 2),
(490, 'world', 0, 1),
(491, 'businesses', 0, 3),
(492, 'thus', 0, 1),
(493, 'accelerating', 0, 1),
(494, 'growth', 0, 1),
(495, 'toward', 0, 1),
(496, 'path', 0, 1),
(497, 'success', 0, 2),
(498, 'increase', 0, 2),
(499, 'profitability', 0, 2),
(500, 'life', 0, 1),
(501, 'offering', 0, 1),
(502, 'practical', 0, 2),
(503, 'solutions', 0, 4),
(504, 'tools', 0, 4),
(505, 'help', 0, 2),
(506, 'finances', 0, 1),
(507, 'linking', 0, 1),
(508, 'attaching', 0, 1),
(509, 'color', 0, 1),
(510, 'idea', 0, 1),
(511, 'put', 0, 3),
(512, 'bacon', 0, 1),
(513, 'ease', 0, 1),
(514, 'brain', 0, 1),
(515, 'putting', 0, 1),
(516, 'strain', 0, 1),
(517, 'hands', 0, 1),
(518, 'could', 0, 1),
(519, 'think', 0, 2),
(520, 'get', 0, 4),
(521, 'attitude', 0, 1),
(522, 'mission', 0, 1),
(523, 'prepare', 0, 1),
(524, 'financials', 0, 1),
(525, 'taxes', 0, 1),
(526, 'matters', 0, 1),
(527, 'turn', 0, 1),
(528, 'exponentially', 0, 1),
(529, 'grow', 0, 2),
(530, 'operate', 0, 1),
(531, 'integrity', 0, 1),
(532, 'times', 0, 1),
(533, 'regards', 0, 1),
(534, 'managing', 0, 1),
(535, 'above', 0, 3),
(536, 'else', 0, 2),
(537, 'professional', 0, 1),
(538, 'looking', 0, 2),
(539, 'pictures', 0, 1),
(540, 'rid', 0, 3),
(541, 'anything', 0, 1),
(542, 'stock', 0, 2),
(543, 'take', 0, 3),
(544, 'one', 0, 4),
(545, 'weekend', 0, 1),
(546, 'myself', 0, 1),
(547, 'polo', 0, 1),
(548, 'market', 0, 1),
(549, 'enormous', 0, 1),
(550, 'yet', 0, 2),
(551, 'often', 0, 1),
(552, 'neglected', 0, 1),
(553, 'terms', 0, 1),
(554, 'technological', 0, 1),
(555, 'advances', 0, 1),
(556, 'many', 0, 1),
(557, 'resort', 0, 1),
(558, 'mixture', 0, 1),
(559, 'spreadsheets', 0, 2),
(560, 'bulky', 0, 1),
(561, 'network', 0, 2),
(562, 'built', 0, 1),
(563, 'personal', 0, 1),
(564, 'interactions', 0, 1),
(565, 'alone', 0, 1),
(566, 'programs', 0, 1),
(567, 'assist', 0, 1),
(568, 'invoicing', 0, 1),
(569, 'estimate', 0, 1),
(570, 'actual', 0, 1),
(571, 'production', 0, 1),
(572, 'costs', 0, 1),
(573, 'who', 0, 2),
(574, 'fail', 0, 1),
(575, 'accurately', 0, 1),
(576, 'realize', 0, 1),
(577, 'profit', 0, 1),
(578, 'projects', 0, 2),
(579, 'utilizing', 0, 1),
(580, 'missing', 0, 1),
(581, 'piece', 0, 1),
(582, 'such', 0, 3),
(583, 'items', 0, 1),
(584, 'personnel', 0, 1),
(585, 'finding', 0, 1),
(586, 'reputable', 0, 1),
(587, 'gives', 0, 1),
(588, 'general', 0, 2),
(589, 'bird', 0, 1),
(590, 'eye', 0, 1),
(591, 'building', 0, 1),
(592, 'blocks', 0, 1),
(593, 'optimal', 0, 1),
(594, 'team', 0, 2),
(595, 'assembly', 0, 1),
(596, 'assists', 0, 1),
(597, 'connecting', 0, 1),
(598, 'deleting', 0, 1),
(599, 'future', 0, 1),
(600, 'together', 0, 2),
(601, 'benefits', 0, 1),
(602, 'helpful', 0, 1),
(603, 'storage', 0, 1),
(604, 'retrieval', 0, 1),
(605, 'templates', 0, 1),
(606, 'contracts', 0, 1),
(607, 'geographical', 0, 1),
(608, 'locations', 0, 2),
(609, 'assess', 0, 1),
(610, 'most', 0, 1),
(611, 'profitable', 0, 1),
(612, 'areas', 0, 1),
(613, 'constantly', 0, 1),
(614, 'being', 0, 1),
(615, 'looked', 0, 1),
(616, 'executives', 0, 1),
(617, 'thing', 0, 1),
(618, 'remain', 0, 1),
(619, 'integral', 0, 1),
(620, 'focused', 0, 2),
(621, 'giving', 0, 1),
(622, 'ability', 0, 1),
(623, 'matter', 0, 1),
(624, 'where', 0, 4),
(625, 'located', 0, 1),
(626, '214', 0, 1),
(627, 'seaman', 0, 1),
(628, 'eastland', 0, 1),
(629, 'texas', 0, 1),
(630, '76448', 0, 1),
(631, 'feel', 0, 1),
(632, 'free', 0, 5),
(633, 'stop', 0, 1),
(634, 'meet', 0, 1),
(635, '254', 0, 1),
(636, '853', 0, 1),
(637, '5070', 0, 1),
(638, 'unlike', 0, 1),
(639, 'companies', 0, 1),
(640, 'encourage', 0, 1),
(641, 'feedback', 0, 3),
(642, 'sure', 0, 1),
(643, 'assured', 0, 1),
(644, 'cutting', 0, 1),
(645, 'edge', 0, 1),
(646, 'create', 0, 1),
(647, 'fools', 0, 2),
(648, 'centralized', 0, 1),
(649, 'efforts', 0, 1),
(650, 'headquarters', 0, 1),
(651, 'anytime', 0, 1),
(652, 'between', 0, 3),
(653, 'rooster', 0, 1),
(654, 'crows', 0, 1),
(655, 'locus', 0, 1),
(656, 'hum', 0, 1),
(657, 'large', 0, 1),
(658, 'contact', 0, 5),
(659, 'live', 0, 1),
(660, 'member', 0, 1),
(661, 'heck', 0, 1),
(662, 'next', 0, 2),
(663, 'created', 0, 3),
(664, 'himself', 0, 1),
(665, 'ceo', 0, 2),
(666, 'sam', 0, 3),
(667, 'williams', 0, 2),
(668, 'goes', 0, 1),
(669, 'base', 0, 4),
(670, 'lead', 0, 1),
(671, 'embed', 0, 1),
(672, 'code', 0, 2),
(673, 'script', 0, 1),
(674, 'type', 0, 1),
(675, 'javascript', 0, 1),
(676, 'src', 0, 1),
(677, 'leads', 0, 1),
(678, 'capturer', 0, 1),
(679, 'futuresimple', 0, 1),
(680, 'token', 0, 1),
(681, '4117dc733df58edf892e26357a9931f7', 0, 1),
(682, 'still', 0, 1),
(683, 'facebook', 0, 3),
(684, 'well', 0, 4),
(685, 'provide', 0, 3),
(686, 'questions', 0, 2),
(687, 'messaging', 0, 2),
(688, 'pop', 0, 2),
(689, 'produces', 0, 1),
(690, 'following', 0, 2),
(691, 'error', 0, 3),
(692, 'cases', 0, 1),
(693, 'exact', 0, 1),
(694, 'confirm', 0, 2),
(695, 'required', 0, 2),
(696, 'match', 0, 1),
(697, 'worded', 0, 1),
(698, 'improperly', 0, 1),
(699, 'producing', 0, 1),
(700, 'case', 0, 1),
(701, 'simply', 0, 2),
(702, 'say', 0, 2),
(703, 'field', 0, 2),
(704, 'matching', 0, 1),
(705, 'image', 0, 1),
(706, 'reduced', 0, 1),
(707, 'reduce', 0, 1),
(708, 'size', 0, 1),
(709, 'verification', 0, 1),
(710, 'pricing', 0, 2),
(711, 'believes', 0, 1),
(712, 'fair', 0, 1),
(713, 'price', 0, 1),
(714, 'slogan', 0, 1),
(715, 'know', 0, 2),
(716, 'badge', 0, 1),
(717, 'honor', 0, 1),
(718, 'direct', 0, 1),
(719, 'just', 0, 1),
(720, 'treat', 0, 1),
(721, 'customers', 0, 1),
(722, 'treated', 0, 1),
(723, 'expand', 0, 1),
(724, 'samisms', 0, 1),
(725, 'list', 0, 1),
(726, 'sayings', 0, 1),
(727, 'similar', 0, 3),
(728, 'founder', 0, 1),
(729, 'deliver', 0, 1),
(730, 'never', 0, 1),
(731, 'complain', 0, 1),
(732, 'bills', 0, 1),
(733, '1st', 0, 2),
(734, 'month', 0, 2),
(735, 'services', 0, 1),
(736, '6th', 0, 1),
(737, 'end', 0, 1),
(738, 'previous', 0, 1),
(739, 'prorating', 0, 1),
(740, 'cancellation', 0, 1),
(741, 'fees', 0, 1),
(742, 'tricks', 0, 1),
(743, 'levels', 0, 2),
(744, 'modern', 0, 2),
(745, 'depth', 0, 1),
(746, 'org', 0, 1),
(747, 'easy', 0, 1),
(748, 'assets', 0, 1),
(749, 'png', 0, 1),
(750, 'rev', 0, 1),
(751, '936294', 0, 1),
(752, 'step', 0, 3),
(753, 'right', 0, 1),
(754, 'login', 0, 2),
(755, 'registering', 0, 1),
(756, 'confirmation', 0, 1),
(757, 'instead', 0, 2),
(758, 'active', 0, 1),
(759, 'reopen', 0, 1),
(760, 'entering', 0, 1),
(761, 'name', 0, 3),
(762, 'merge', 0, 2),
(763, 'did', 0, 2),
(764, 'bill', 0, 1),
(765, 'bring', 0, 1),
(766, 'exposure', 0, 1),
(767, 'proprietary', 0, 1),
(768, 'providing', 0, 1),
(769, 'detailed', 0, 1),
(770, 'real', 0, 1),
(771, 'device', 0, 1),
(772, 'whether', 0, 1),
(773, 'profile', 0, 9),
(774, 'card', 0, 4),
(775, 'below', 0, 1),
(776, 'dynamic', 0, 1),
(777, 'box', 0, 3),
(778, 'red', 0, 1),
(779, 'line', 0, 1),
(780, 'beneath', 0, 1),
(781, 'again', 0, 2),
(782, 'template', 0, 1),
(783, 'continue', 0, 1),
(784, 'unlimited', 0, 1),
(785, 'handshakes', 0, 1),
(786, 'connections', 0, 1),
(787, 'last', 0, 2),
(788, 'smaller', 0, 1),
(789, 'copyright', 0, 2),
(790, '2016', 0, 2),
(791, '2017', 0, 2),
(792, 'footer', 0, 1),
(793, 'takes', 0, 2),
(794, 'smartsheet', 0, 2),
(795, 'pay', 0, 1),
(796, 'public', 0, 1),
(797, 'its', 0, 1),
(798, 'testing', 0, 1),
(799, 'trial', 0, 1),
(800, 'restrictions', 0, 1),
(801, 'days', 0, 1),
(802, 'fyi', 0, 1),
(803, 'setup', 0, 5),
(804, 'anywhere', 0, 1),
(805, 'circle', 0, 1),
(806, 'pic', 0, 1),
(807, 'upload', 0, 1),
(808, 'photo', 0, 1),
(809, 'placeholder', 0, 2),
(810, 'biography', 0, 2),
(811, 'saying', 0, 2),
(812, 'tell', 0, 1),
(813, 'reconfirm', 0, 4),
(814, 'popup', 0, 1),
(815, 'address', 0, 1),
(816, 'distinguish', 0, 1),
(817, 'asterisk', 0, 1),
(818, 'requiring', 0, 1),
(819, 'info', 0, 1),
(820, 'settings', 0, 1),
(821, 'finally', 0, 1),
(822, 'submit', 0, 1),
(823, 'include', 0, 1),
(824, 'prefix', 0, 1),
(825, 'social', 0, 1),
(826, 'media', 0, 1),
(827, 'accounts', 0, 2),
(828, 'getting', 0, 2),
(829, 'twitter', 0, 1),
(830, 'setting', 0, 1),
(831, 'tabs', 0, 1),
(832, 'cancel', 0, 2),
(833, 'plan', 0, 2),
(834, 'maybe', 0, 1),
(835, 'possible', 0, 1),
(836, 'nor', 0, 1),
(837, 'version', 0, 1),
(838, 'screen', 0, 2),
(839, 'build', 0, 3),
(840, 'propose', 0, 1),
(841, 'trade', 0, 4),
(842, 'marketing', 0, 4),
(843, 'materials', 0, 1),
(844, 'trades', 0, 1),
(845, 'listed', 0, 1),
(846, 'documents', 0, 1),
(847, 'serve', 0, 1),
(848, 'starter', 0, 1),
(849, 'strategy', 0, 1),
(850, 'advantage', 0, 1),
(851, 'organic', 0, 1),
(852, 'searches', 0, 1),
(853, 'relation', 0, 1),
(854, 'uploaded', 0, 1),
(855, 'row', 0, 1),
(856, 'origin', 0, 1),
(857, 'spreadsheet', 0, 1),
(858, 'zway', 0, 1),
(859, '10rflxl4', 0, 1),
(860, 'qfz2g1qytw8quczl0qvt8j6dpae8rytm', 0, 1),
(861, 'folder', 0, 2),
(862, 'contstaining', 0, 1),
(863, 'initial', 0, 1),
(864, 'content', 0, 3),
(865, '0bzhjsh0aydjpahlax0xrz3pxujq', 0, 1),
(866, 'youtu', 0, 1),
(867, '5pejni21tka', 0, 1),
(868, 'geek', 0, 1),
(869, 'animated', 0, 2),
(870, 'video', 0, 3),
(871, 'flyer', 0, 2),
(872, 'different', 0, 2),
(873, 'both', 0, 1),
(874, 'sides', 0, 1),
(875, 'subdomains', 0, 1),
(876, 'images', 0, 1),
(877, 'ect', 0, 1),
(878, 'illustrations', 0, 1),
(879, 'depicting', 0, 1),
(880, 'dropbox', 0, 1),
(881, 'www', 0, 1),
(882, 'tour', 0, 1),
(883, 'comments', 0, 1),
(884, 'sub', 0, 1),
(885, 'domain', 0, 1),
(886, 'majority', 0, 1),
(887, 'program', 0, 1),
(888, 'has', 0, 2),
(889, 'everyone', 0, 1),
(890, 'were', 0, 1),
(891, 'made', 0, 1),
(892, 'changed', 0, 1),
(893, 'detail', 0, 1),
(894, 'defer', 0, 1),
(895, 'opinion', 0, 1),
(896, 'posting', 0, 3),
(897, 'longer', 0, 1),
(898, 'works', 0, 1),
(899, 'locate', 0, 1),
(900, 'messed', 0, 1),
(901, 'wanted', 0, 1),
(902, 'tiers', 0, 1),
(903, 'self', 0, 1),
(904, 'explanatory', 0, 1),
(905, 'nature', 0, 1),
(906, 'visual', 0, 1),
(907, 'write', 0, 1),
(908, 'explanation', 0, 1),
(909, 'folders', 0, 1),
(910, '0b4wukq9yygtoynndev8wynyyqnc', 0, 1),
(911, 'url', 0, 1),
(912, 'having', 0, 1),
(913, 'clicked', 0, 1),
(914, 'automatically', 0, 1),
(915, 'parse', 0, 1),
(916, 'urls', 0, 1),
(917, 'checkbox', 0, 1),
(918, 'hopefully', 0, 1),
(919, 'tier', 0, 1),
(920, 'addressed', 0, 1),
(921, 'essentially', 0, 1),
(922, 'solved', 0, 1),
(923, 'closed', 0, 1),
(924, 'move', 0, 1),
(925, 'somewhere', 0, 1),
(926, 'test', 0, 2);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_search_wordmatch`
--

CREATE TABLE `phpblun_search_wordmatch` (
  `post_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `word_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `title_match` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_search_wordmatch`
--

INSERT INTO `phpblun_search_wordmatch` (`post_id`, `word_id`, `title_match`) VALUES
(2, 1, 0),
(2, 2, 0),
(2, 2, 1),
(5, 2, 0),
(5, 2, 1),
(6, 2, 1),
(10, 2, 1),
(52, 2, 0),
(2, 3, 0),
(4, 3, 0),
(13, 3, 1),
(22, 3, 1),
(25, 3, 1),
(29, 3, 0),
(37, 3, 0),
(39, 3, 0),
(41, 3, 0),
(42, 3, 0),
(43, 3, 0),
(44, 3, 0),
(47, 3, 0),
(48, 3, 0),
(49, 3, 0),
(50, 3, 0),
(51, 3, 0),
(52, 3, 0),
(53, 3, 0),
(54, 3, 0),
(55, 3, 0),
(56, 3, 0),
(58, 3, 0),
(59, 3, 0),
(60, 3, 0),
(62, 3, 0),
(2, 4, 0),
(43, 4, 0),
(2, 5, 0),
(4, 5, 0),
(5, 5, 0),
(7, 5, 0),
(9, 5, 0),
(10, 5, 0),
(11, 5, 0),
(12, 5, 0),
(13, 5, 0),
(14, 5, 0),
(15, 5, 0),
(16, 5, 0),
(17, 5, 0),
(22, 5, 0),
(25, 5, 0),
(29, 5, 0),
(30, 5, 0),
(31, 5, 0),
(32, 5, 0),
(33, 5, 0),
(36, 5, 0),
(39, 5, 0),
(41, 5, 0),
(42, 5, 0),
(43, 5, 0),
(44, 5, 0),
(46, 5, 0),
(47, 5, 0),
(49, 5, 0),
(50, 5, 0),
(51, 5, 0),
(52, 5, 0),
(54, 5, 0),
(55, 5, 0),
(56, 5, 0),
(62, 5, 0),
(64, 5, 0),
(65, 5, 0),
(66, 5, 0),
(68, 5, 0),
(69, 5, 0),
(70, 5, 0),
(71, 5, 0),
(2, 6, 0),
(11, 6, 0),
(14, 6, 0),
(49, 6, 0),
(50, 6, 1),
(51, 6, 0),
(52, 6, 0),
(59, 6, 0),
(2, 7, 0),
(2, 8, 0),
(6, 8, 0),
(43, 8, 0),
(54, 8, 0),
(2, 9, 0),
(5, 9, 0),
(6, 9, 0),
(39, 9, 0),
(2, 10, 0),
(5, 10, 0),
(51, 10, 0),
(58, 10, 0),
(59, 10, 0),
(2, 11, 0),
(17, 11, 0),
(39, 11, 0),
(43, 11, 0),
(2, 12, 0),
(4, 12, 0),
(11, 12, 0),
(12, 12, 0),
(13, 12, 0),
(15, 12, 0),
(16, 12, 0),
(18, 12, 0),
(29, 12, 0),
(29, 12, 1),
(30, 12, 0),
(31, 12, 1),
(32, 12, 1),
(33, 12, 0),
(36, 12, 0),
(39, 12, 0),
(41, 12, 0),
(42, 12, 0),
(43, 12, 0),
(47, 12, 0),
(49, 12, 0),
(49, 12, 1),
(50, 12, 0),
(50, 12, 1),
(51, 12, 0),
(51, 12, 1),
(52, 12, 0),
(55, 12, 1),
(56, 12, 0),
(58, 12, 0),
(62, 12, 0),
(64, 12, 0),
(68, 12, 0),
(70, 12, 0),
(71, 12, 0),
(2, 13, 0),
(51, 13, 0),
(2, 14, 0),
(4, 14, 0),
(43, 14, 0),
(2, 15, 0),
(5, 15, 0),
(51, 15, 0),
(2, 16, 0),
(2, 17, 0),
(5, 17, 0),
(10, 17, 0),
(11, 17, 0),
(12, 17, 0),
(13, 17, 0),
(14, 17, 0),
(17, 17, 0),
(47, 17, 0),
(59, 17, 0),
(59, 17, 1),
(2, 18, 0),
(7, 18, 0),
(11, 18, 0),
(16, 18, 0),
(17, 18, 0),
(23, 18, 0),
(24, 18, 0),
(30, 18, 0),
(35, 18, 0),
(41, 18, 0),
(44, 18, 0),
(47, 18, 0),
(52, 18, 0),
(56, 18, 0),
(59, 18, 0),
(67, 18, 0),
(2, 19, 0),
(5, 19, 0),
(6, 19, 0),
(13, 19, 0),
(29, 19, 0),
(52, 19, 0),
(58, 19, 0),
(62, 19, 0),
(66, 19, 0),
(2, 20, 0),
(2, 21, 0),
(2, 22, 0),
(14, 22, 0),
(2, 23, 0),
(2, 24, 0),
(2, 25, 0),
(2, 26, 0),
(49, 26, 0),
(64, 26, 0),
(65, 26, 0),
(66, 26, 0),
(2, 27, 0),
(4, 27, 0),
(12, 27, 0),
(39, 27, 0),
(42, 27, 0),
(2, 28, 0),
(2, 29, 0),
(49, 29, 0),
(2, 30, 0),
(2, 31, 0),
(2, 32, 0),
(2, 33, 0),
(4, 33, 0),
(5, 33, 0),
(9, 33, 0),
(14, 33, 0),
(18, 33, 0),
(19, 33, 0),
(20, 33, 0),
(23, 33, 0),
(24, 33, 0),
(27, 33, 0),
(28, 33, 0),
(30, 33, 0),
(36, 33, 0),
(38, 33, 0),
(42, 33, 0),
(43, 33, 0),
(66, 33, 0),
(69, 33, 0),
(70, 33, 0),
(2, 34, 0),
(22, 34, 0),
(25, 34, 0),
(29, 34, 0),
(30, 34, 0),
(42, 34, 0),
(44, 34, 0),
(52, 34, 0),
(2, 35, 0),
(2, 36, 0),
(43, 36, 0),
(55, 36, 0),
(2, 37, 0),
(52, 37, 0),
(70, 37, 0),
(2, 38, 0),
(29, 38, 0),
(30, 38, 0),
(33, 38, 0),
(36, 38, 0),
(41, 38, 0),
(43, 38, 0),
(47, 38, 0),
(49, 38, 0),
(50, 38, 0),
(50, 38, 1),
(51, 38, 0),
(54, 38, 0),
(56, 38, 0),
(58, 38, 0),
(62, 38, 0),
(66, 38, 0),
(70, 38, 0),
(2, 39, 0),
(2, 40, 0),
(2, 41, 0),
(51, 41, 0),
(2, 42, 0),
(4, 42, 0),
(5, 42, 0),
(10, 42, 0),
(13, 42, 0),
(15, 42, 0),
(16, 42, 0),
(17, 42, 0),
(33, 42, 0),
(37, 42, 0),
(39, 42, 0),
(41, 42, 0),
(42, 42, 0),
(43, 42, 0),
(49, 42, 0),
(51, 42, 0),
(52, 42, 0),
(54, 42, 0),
(55, 42, 1),
(59, 42, 0),
(59, 42, 1),
(62, 42, 0),
(66, 42, 0),
(70, 42, 0),
(2, 43, 0),
(2, 44, 0),
(14, 44, 0),
(2, 45, 0),
(2, 46, 0),
(2, 47, 0),
(47, 47, 0),
(50, 47, 0),
(51, 47, 0),
(2, 48, 0),
(4, 48, 0),
(11, 48, 0),
(34, 48, 0),
(42, 48, 0),
(51, 48, 0),
(2, 49, 0),
(29, 49, 0),
(42, 49, 0),
(54, 49, 0),
(2, 50, 0),
(2, 51, 0),
(7, 51, 0),
(8, 51, 0),
(11, 51, 0),
(20, 51, 0),
(27, 51, 0),
(29, 51, 0),
(39, 51, 0),
(41, 51, 0),
(42, 51, 0),
(55, 51, 0),
(55, 51, 1),
(62, 51, 0),
(2, 52, 0),
(49, 52, 0),
(59, 52, 0),
(71, 52, 0),
(2, 53, 0),
(4, 53, 0),
(51, 53, 0),
(2, 54, 0),
(52, 54, 0),
(66, 54, 0),
(2, 55, 0),
(11, 55, 0),
(12, 55, 0),
(49, 55, 0),
(54, 55, 0),
(64, 55, 0),
(65, 55, 0),
(66, 55, 0),
(2, 56, 0),
(2, 57, 0),
(7, 57, 0),
(11, 57, 0),
(17, 57, 0),
(30, 57, 0),
(31, 57, 0),
(32, 57, 0),
(36, 57, 0),
(37, 57, 0),
(39, 57, 0),
(40, 57, 0),
(41, 57, 0),
(42, 57, 0),
(43, 57, 0),
(47, 57, 0),
(49, 57, 0),
(51, 57, 0),
(56, 57, 0),
(70, 57, 0),
(2, 58, 0),
(4, 58, 0),
(12, 58, 0),
(12, 58, 1),
(17, 58, 0),
(17, 58, 1),
(23, 58, 1),
(24, 58, 1),
(41, 58, 0),
(42, 58, 0),
(51, 58, 0),
(2, 59, 0),
(42, 59, 0),
(2, 60, 0),
(42, 60, 0),
(2, 61, 0),
(43, 61, 0),
(2, 62, 0),
(42, 62, 0),
(55, 62, 0),
(2, 63, 0),
(2, 64, 0),
(43, 64, 0),
(2, 65, 0),
(2, 66, 0),
(2, 67, 0),
(29, 67, 0),
(36, 67, 0),
(2, 68, 0),
(18, 68, 0),
(43, 68, 0),
(51, 68, 0),
(2, 69, 0),
(2, 70, 0),
(43, 70, 0),
(49, 70, 0),
(2, 71, 0),
(4, 71, 0),
(2, 72, 0),
(2, 73, 0),
(5, 73, 0),
(54, 73, 0),
(58, 73, 0),
(2, 74, 0),
(5, 74, 0),
(16, 74, 0),
(18, 74, 0),
(29, 74, 0),
(30, 74, 0),
(39, 74, 0),
(42, 74, 0),
(43, 74, 0),
(49, 74, 0),
(70, 74, 0),
(2, 75, 0),
(29, 75, 1),
(30, 75, 0),
(31, 75, 0),
(31, 75, 1),
(32, 75, 0),
(32, 75, 1),
(33, 75, 0),
(33, 75, 1),
(34, 75, 1),
(35, 75, 1),
(70, 75, 0),
(2, 76, 0),
(2, 77, 0),
(39, 77, 0),
(70, 77, 0),
(2, 78, 0),
(39, 78, 0),
(43, 78, 0),
(51, 78, 0),
(2, 79, 1),
(5, 79, 1),
(6, 79, 1),
(10, 79, 1),
(23, 79, 0),
(24, 79, 0),
(43, 79, 0),
(2, 80, 1),
(5, 80, 1),
(6, 80, 1),
(7, 80, 0),
(9, 80, 0),
(10, 80, 1),
(15, 80, 0),
(16, 80, 0),
(49, 80, 0),
(51, 80, 0),
(4, 81, 0),
(4, 81, 1),
(51, 81, 0),
(4, 82, 0),
(4, 82, 1),
(51, 82, 0),
(4, 83, 0),
(4, 83, 1),
(39, 83, 0),
(41, 83, 0),
(42, 83, 0),
(43, 83, 0),
(51, 83, 0),
(4, 85, 0),
(18, 85, 0),
(33, 85, 0),
(39, 85, 0),
(41, 85, 0),
(43, 85, 0),
(49, 85, 0),
(51, 85, 0),
(62, 85, 0),
(65, 85, 0),
(4, 86, 0),
(4, 87, 0),
(11, 87, 0),
(33, 87, 0),
(41, 87, 0),
(44, 87, 0),
(47, 87, 0),
(66, 87, 0),
(4, 88, 0),
(4, 89, 0),
(51, 89, 0),
(4, 90, 0),
(4, 91, 0),
(4, 92, 0),
(11, 92, 0),
(12, 92, 0),
(35, 92, 0),
(36, 92, 0),
(39, 92, 0),
(41, 92, 0),
(42, 92, 0),
(59, 92, 0),
(70, 92, 0),
(4, 93, 0),
(17, 93, 0),
(17, 93, 1),
(20, 93, 0),
(27, 93, 0),
(4, 94, 0),
(4, 95, 0),
(4, 96, 0),
(15, 96, 1),
(16, 96, 0),
(20, 96, 0),
(20, 96, 1),
(27, 96, 0),
(27, 96, 1),
(4, 97, 0),
(4, 98, 0),
(4, 99, 0),
(11, 99, 0),
(4, 100, 0),
(4, 101, 0),
(9, 101, 0),
(11, 101, 0),
(4, 102, 0),
(9, 102, 0),
(14, 102, 1),
(4, 103, 0),
(4, 104, 0),
(52, 104, 0),
(4, 105, 0),
(66, 105, 0),
(70, 105, 0),
(4, 106, 0),
(4, 107, 0),
(4, 108, 0),
(4, 109, 0),
(7, 109, 0),
(42, 109, 0),
(4, 110, 0),
(12, 110, 0),
(12, 110, 1),
(23, 110, 0),
(23, 110, 1),
(24, 110, 0),
(24, 110, 1),
(43, 110, 0),
(4, 111, 0),
(4, 112, 0),
(5, 112, 0),
(4, 113, 0),
(4, 114, 0),
(4, 115, 0),
(4, 116, 0),
(5, 116, 0),
(4, 117, 0),
(4, 118, 0),
(4, 119, 0),
(50, 119, 0),
(52, 119, 0),
(68, 119, 0),
(4, 120, 0),
(39, 120, 1),
(40, 120, 1),
(41, 120, 1),
(42, 120, 1),
(43, 120, 1),
(53, 120, 1),
(54, 120, 1),
(58, 120, 0),
(69, 120, 1),
(4, 121, 0),
(4, 122, 0),
(4, 123, 0),
(4, 124, 0),
(49, 124, 0),
(4, 125, 0),
(4, 126, 0),
(41, 126, 0),
(43, 126, 0),
(47, 126, 0),
(49, 126, 0),
(51, 126, 0),
(4, 127, 0),
(4, 128, 0),
(29, 128, 0),
(4, 129, 1),
(56, 129, 0),
(66, 129, 0),
(4, 130, 0),
(4, 131, 0),
(4, 132, 0),
(29, 132, 0),
(30, 132, 0),
(33, 132, 0),
(37, 132, 0),
(49, 132, 0),
(64, 132, 0),
(65, 132, 0),
(66, 132, 0),
(4, 133, 0),
(29, 133, 0),
(30, 133, 0),
(33, 133, 0),
(62, 133, 0),
(4, 134, 0),
(40, 134, 0),
(49, 134, 0),
(52, 134, 0),
(4, 135, 0),
(62, 135, 0),
(4, 136, 0),
(9, 136, 0),
(54, 136, 0),
(66, 136, 0),
(4, 137, 0),
(5, 138, 0),
(5, 139, 0),
(5, 140, 0),
(52, 140, 0),
(5, 141, 0),
(5, 142, 0),
(5, 143, 0),
(30, 143, 1),
(43, 143, 0),
(52, 143, 0),
(5, 144, 0),
(49, 144, 0),
(5, 145, 0),
(54, 145, 0),
(56, 145, 0),
(5, 146, 0),
(5, 147, 0),
(41, 147, 0),
(66, 147, 0),
(5, 148, 0),
(18, 148, 0),
(36, 148, 0),
(43, 148, 0),
(5, 149, 0),
(10, 149, 0),
(5, 150, 0),
(12, 150, 0),
(19, 150, 0),
(28, 150, 0),
(42, 150, 0),
(54, 150, 0),
(56, 150, 0),
(70, 150, 0),
(5, 151, 0),
(5, 152, 0),
(5, 153, 0),
(43, 153, 0),
(5, 154, 0),
(63, 154, 0),
(6, 155, 0),
(43, 155, 0),
(47, 155, 0),
(6, 156, 0),
(41, 156, 0),
(55, 156, 0),
(6, 157, 0),
(18, 157, 0),
(30, 157, 0),
(33, 157, 0),
(37, 157, 0),
(41, 157, 0),
(43, 157, 0),
(49, 157, 0),
(51, 157, 0),
(52, 157, 0),
(62, 157, 0),
(6, 158, 0),
(14, 158, 0),
(29, 158, 0),
(6, 159, 0),
(7, 160, 0),
(7, 160, 1),
(8, 160, 0),
(8, 160, 1),
(11, 160, 0),
(15, 160, 0),
(20, 160, 0),
(21, 160, 1),
(26, 160, 1),
(27, 160, 0),
(7, 161, 0),
(8, 161, 0),
(11, 161, 0),
(15, 161, 0),
(7, 162, 0),
(7, 163, 0),
(7, 164, 0),
(33, 164, 0),
(44, 164, 0),
(53, 164, 0),
(60, 164, 0),
(7, 165, 0),
(7, 166, 1),
(8, 166, 1),
(21, 166, 1),
(26, 166, 1),
(8, 167, 0),
(8, 168, 0),
(9, 168, 0),
(14, 168, 0),
(46, 168, 0),
(47, 168, 0),
(51, 168, 0),
(8, 169, 0),
(9, 169, 0),
(14, 169, 0),
(36, 169, 0),
(42, 169, 0),
(44, 169, 0),
(47, 169, 0),
(51, 169, 0),
(51, 169, 1),
(56, 169, 0),
(70, 169, 0),
(8, 170, 0),
(18, 170, 0),
(8, 171, 0),
(8, 172, 0),
(14, 172, 0),
(8, 173, 0),
(33, 173, 0),
(9, 174, 0),
(9, 175, 0),
(11, 175, 0),
(9, 176, 0),
(9, 177, 0),
(17, 177, 0),
(17, 177, 1),
(33, 177, 0),
(9, 178, 0),
(9, 179, 0),
(9, 180, 0),
(42, 180, 0),
(9, 181, 0),
(9, 182, 0),
(9, 183, 0),
(14, 183, 1),
(17, 183, 0),
(53, 183, 0),
(65, 183, 0),
(9, 184, 0),
(9, 185, 0),
(12, 185, 0),
(62, 185, 0),
(9, 186, 0),
(41, 186, 0),
(49, 186, 0),
(9, 187, 0),
(9, 188, 1),
(11, 188, 0),
(11, 188, 1),
(14, 188, 0),
(14, 188, 1),
(9, 189, 1),
(11, 189, 0),
(11, 189, 1),
(17, 189, 0),
(62, 189, 0),
(10, 190, 0),
(10, 191, 0),
(10, 192, 0),
(10, 193, 0),
(17, 193, 0),
(17, 193, 1),
(11, 194, 0),
(11, 195, 0),
(12, 195, 0),
(12, 195, 1),
(14, 195, 0),
(15, 195, 0),
(18, 195, 0),
(22, 195, 0),
(23, 195, 1),
(24, 195, 1),
(25, 195, 0),
(43, 195, 0),
(69, 195, 0),
(70, 195, 0),
(71, 195, 0),
(11, 196, 0),
(11, 196, 1),
(15, 196, 0),
(15, 196, 1),
(20, 196, 1),
(27, 196, 1),
(11, 197, 0),
(11, 197, 1),
(11, 198, 0),
(11, 199, 0),
(13, 199, 0),
(22, 199, 0),
(25, 199, 0),
(11, 200, 0),
(11, 201, 0),
(13, 201, 0),
(33, 201, 0),
(62, 201, 0),
(11, 202, 0),
(13, 202, 0),
(18, 202, 0),
(22, 202, 0),
(25, 202, 0),
(30, 202, 0),
(47, 202, 0),
(49, 202, 0),
(55, 202, 0),
(56, 202, 0),
(71, 202, 0),
(11, 203, 0),
(14, 203, 0),
(11, 204, 0),
(41, 204, 0),
(48, 204, 0),
(50, 204, 0),
(64, 204, 0),
(11, 205, 0),
(16, 205, 0),
(16, 205, 1),
(19, 205, 0),
(19, 205, 1),
(28, 205, 0),
(28, 205, 1),
(11, 206, 0),
(13, 206, 0),
(13, 206, 1),
(22, 206, 0),
(22, 206, 1),
(25, 206, 0),
(25, 206, 1),
(30, 206, 0),
(33, 206, 0),
(35, 206, 0),
(44, 206, 0),
(44, 206, 1),
(45, 206, 0),
(45, 206, 1),
(46, 206, 1),
(50, 206, 0),
(54, 206, 0),
(62, 206, 0),
(68, 206, 0),
(70, 206, 1),
(11, 207, 0),
(11, 208, 0),
(12, 208, 0),
(13, 208, 0),
(11, 209, 0),
(13, 209, 0),
(11, 210, 0),
(11, 211, 0),
(49, 211, 0),
(54, 211, 0),
(11, 212, 0),
(13, 212, 0),
(29, 212, 0),
(64, 212, 0),
(66, 212, 0),
(11, 213, 0),
(15, 213, 0),
(16, 213, 0),
(39, 213, 0),
(54, 213, 0),
(54, 213, 1),
(58, 213, 0),
(11, 214, 0),
(11, 215, 0),
(60, 215, 1),
(61, 215, 1),
(62, 215, 0),
(67, 215, 1),
(11, 216, 0),
(36, 216, 0),
(11, 217, 0),
(43, 217, 0),
(11, 218, 0),
(11, 219, 0),
(14, 219, 0),
(38, 219, 0),
(40, 219, 0),
(11, 220, 0),
(11, 221, 0),
(12, 221, 0),
(18, 221, 0),
(30, 221, 0),
(31, 221, 0),
(32, 221, 0),
(44, 221, 0),
(49, 221, 0),
(54, 221, 0),
(55, 221, 0),
(62, 221, 0),
(70, 221, 0),
(11, 222, 0),
(12, 222, 0),
(12, 222, 1),
(13, 222, 0),
(14, 222, 0),
(17, 222, 0),
(22, 222, 0),
(23, 222, 1),
(24, 222, 1),
(25, 222, 0),
(11, 223, 0),
(13, 223, 0),
(22, 223, 0),
(25, 223, 0),
(11, 224, 1),
(19, 224, 0),
(28, 224, 0),
(12, 225, 0),
(29, 225, 0),
(12, 226, 0),
(23, 226, 0),
(24, 226, 0),
(39, 226, 0),
(12, 227, 0),
(14, 227, 0),
(30, 227, 0),
(37, 227, 0),
(37, 227, 1),
(38, 227, 1),
(71, 227, 1),
(12, 228, 0),
(12, 229, 0),
(56, 229, 0),
(12, 230, 0),
(14, 230, 0),
(16, 230, 0),
(16, 230, 1),
(17, 230, 0),
(19, 230, 1),
(28, 230, 1),
(44, 230, 0),
(45, 230, 0),
(51, 230, 0),
(54, 230, 0),
(12, 231, 0),
(12, 232, 0),
(29, 232, 0),
(12, 233, 0),
(12, 234, 0),
(12, 235, 0),
(66, 235, 0),
(12, 236, 0),
(12, 237, 0),
(12, 238, 0),
(12, 239, 0),
(12, 240, 0),
(50, 240, 0),
(12, 241, 1),
(23, 241, 0),
(23, 241, 1),
(24, 241, 0),
(24, 241, 1),
(12, 242, 1),
(23, 242, 1),
(24, 242, 1),
(12, 243, 1),
(23, 243, 1),
(24, 243, 1),
(68, 243, 0),
(13, 244, 0),
(13, 244, 1),
(22, 244, 0),
(22, 244, 1),
(25, 244, 0),
(25, 244, 1),
(31, 244, 0),
(32, 244, 0),
(68, 244, 0),
(70, 244, 0),
(13, 245, 0),
(13, 246, 0),
(13, 247, 0),
(13, 248, 1),
(20, 248, 0),
(22, 248, 1),
(25, 248, 1),
(27, 248, 0),
(39, 248, 0),
(41, 248, 0),
(51, 248, 0),
(53, 248, 1),
(62, 248, 0),
(13, 249, 1),
(18, 249, 0),
(22, 249, 1),
(25, 249, 1),
(33, 249, 0),
(40, 249, 0),
(66, 249, 0),
(14, 250, 0),
(14, 251, 0),
(14, 252, 0),
(19, 252, 0),
(20, 252, 0),
(22, 252, 0),
(25, 252, 0),
(27, 252, 0),
(28, 252, 0),
(30, 252, 0),
(39, 252, 0),
(50, 252, 0),
(51, 252, 0),
(54, 252, 0),
(14, 253, 0),
(29, 253, 0),
(14, 254, 0),
(14, 255, 0),
(14, 256, 0),
(19, 256, 0),
(28, 256, 0),
(14, 257, 0),
(14, 258, 0),
(14, 259, 0),
(14, 260, 0),
(14, 261, 0),
(29, 261, 0),
(41, 261, 0),
(42, 261, 0),
(43, 261, 0),
(49, 261, 0),
(14, 262, 0),
(41, 262, 0),
(14, 263, 0),
(16, 263, 0),
(14, 264, 0),
(14, 265, 0),
(14, 266, 0),
(14, 267, 0),
(49, 267, 0),
(14, 268, 0),
(16, 268, 0),
(16, 268, 1),
(17, 268, 0),
(19, 268, 1),
(28, 268, 1),
(33, 268, 0),
(38, 268, 0),
(39, 268, 1),
(40, 268, 1),
(41, 268, 1),
(42, 268, 1),
(43, 268, 1),
(44, 268, 1),
(45, 268, 1),
(46, 268, 1),
(50, 268, 0),
(56, 268, 0),
(59, 268, 0),
(64, 268, 0),
(65, 268, 0),
(69, 268, 1),
(14, 269, 0),
(14, 270, 0),
(39, 270, 0),
(41, 270, 0),
(62, 270, 0),
(62, 270, 1),
(64, 270, 1),
(66, 270, 1),
(14, 271, 0),
(14, 272, 1),
(17, 272, 0),
(14, 273, 1),
(17, 273, 0),
(59, 273, 0),
(59, 273, 1),
(14, 274, 1),
(15, 275, 0),
(15, 275, 1),
(20, 275, 1),
(27, 275, 1),
(43, 275, 0),
(15, 276, 0),
(16, 276, 0),
(15, 277, 0),
(29, 277, 0),
(15, 278, 0),
(58, 278, 0),
(15, 279, 0),
(50, 279, 1),
(15, 280, 0),
(41, 280, 0),
(49, 280, 0),
(51, 280, 0),
(52, 280, 0),
(15, 281, 0),
(15, 282, 0),
(29, 282, 0),
(36, 282, 0),
(38, 282, 0),
(40, 282, 0),
(41, 282, 0),
(42, 282, 0),
(43, 282, 0),
(47, 282, 0),
(54, 282, 0),
(59, 282, 0),
(66, 282, 0),
(70, 282, 0),
(15, 283, 0),
(15, 284, 0),
(41, 284, 0),
(49, 284, 0),
(16, 285, 0),
(19, 285, 0),
(28, 285, 0),
(43, 285, 0),
(49, 285, 0),
(52, 285, 0),
(16, 286, 0),
(16, 286, 1),
(19, 286, 1),
(28, 286, 1),
(16, 287, 0),
(16, 287, 1),
(19, 287, 1),
(28, 287, 1),
(16, 288, 0),
(50, 288, 0),
(55, 288, 0),
(16, 289, 0),
(16, 290, 0),
(16, 291, 0),
(44, 291, 0),
(50, 291, 0),
(62, 291, 0),
(65, 291, 0),
(16, 292, 0),
(70, 292, 0),
(16, 293, 0),
(19, 293, 0),
(20, 293, 0),
(27, 293, 0),
(28, 293, 0),
(43, 293, 0),
(49, 293, 0),
(16, 294, 0),
(16, 295, 0),
(18, 295, 0),
(16, 296, 0),
(70, 296, 0),
(16, 297, 0),
(16, 298, 0),
(62, 298, 0),
(66, 298, 0),
(16, 299, 0),
(16, 300, 0),
(36, 300, 0),
(16, 301, 0),
(16, 302, 0),
(16, 303, 0),
(49, 303, 0),
(17, 304, 0),
(55, 304, 0),
(17, 305, 0),
(54, 305, 0),
(17, 306, 0),
(17, 307, 0),
(17, 308, 0),
(17, 309, 0),
(49, 309, 0),
(17, 310, 0),
(33, 310, 0),
(43, 310, 0),
(17, 311, 0),
(43, 311, 0),
(17, 312, 0),
(17, 313, 0),
(18, 314, 0),
(18, 314, 1),
(18, 315, 0),
(47, 315, 0),
(18, 316, 0),
(49, 316, 0),
(18, 317, 0),
(18, 318, 0),
(18, 319, 0),
(18, 320, 0),
(18, 321, 0),
(42, 321, 0),
(18, 322, 0),
(49, 322, 0),
(50, 322, 0),
(58, 322, 0),
(18, 323, 0),
(18, 324, 1),
(19, 325, 0),
(28, 325, 0),
(19, 326, 0),
(28, 326, 0),
(30, 326, 0),
(62, 326, 0),
(19, 327, 0),
(28, 327, 0),
(19, 328, 0),
(28, 328, 0),
(19, 329, 0),
(28, 329, 0),
(19, 330, 0),
(28, 330, 0),
(31, 330, 0),
(32, 330, 0),
(20, 331, 0),
(27, 331, 0),
(20, 332, 0),
(27, 332, 0),
(20, 333, 0),
(27, 333, 0),
(20, 334, 0),
(27, 334, 0),
(55, 334, 0),
(55, 334, 1),
(21, 335, 0),
(26, 335, 0),
(31, 335, 0),
(32, 335, 0),
(22, 336, 0),
(25, 336, 0),
(22, 337, 0),
(25, 337, 0),
(30, 337, 0),
(37, 337, 1),
(38, 337, 1),
(39, 337, 0),
(41, 337, 0),
(43, 337, 0),
(49, 337, 0),
(51, 337, 0),
(52, 337, 0),
(53, 337, 0),
(56, 337, 0),
(60, 337, 0),
(71, 337, 1),
(22, 338, 0),
(25, 338, 0),
(23, 339, 0),
(24, 339, 0),
(23, 340, 0),
(24, 340, 0),
(23, 341, 0),
(24, 341, 0),
(50, 341, 0),
(23, 342, 0),
(24, 342, 0),
(35, 342, 0),
(45, 342, 0),
(47, 342, 0),
(57, 342, 0),
(23, 343, 0),
(24, 343, 0),
(23, 344, 0),
(24, 344, 0),
(70, 344, 0),
(24, 345, 0),
(25, 345, 0),
(26, 345, 0),
(27, 345, 0),
(28, 345, 0),
(70, 345, 0),
(29, 346, 0),
(50, 346, 0),
(68, 346, 0),
(29, 347, 0),
(29, 348, 0),
(55, 348, 0),
(29, 349, 0),
(36, 349, 0),
(49, 349, 0),
(58, 349, 0),
(29, 350, 0),
(39, 350, 0),
(29, 351, 0),
(71, 351, 0),
(29, 352, 0),
(36, 352, 0),
(29, 353, 0),
(29, 354, 0),
(38, 354, 0),
(29, 355, 0),
(29, 356, 0),
(50, 356, 1),
(29, 357, 0),
(29, 358, 0),
(29, 359, 0),
(43, 359, 0),
(29, 360, 0),
(37, 360, 0),
(39, 360, 0),
(41, 360, 0),
(42, 360, 0),
(43, 360, 0),
(44, 360, 0),
(47, 360, 0),
(48, 360, 0),
(49, 360, 0),
(50, 360, 0),
(51, 360, 0),
(52, 360, 0),
(53, 360, 0),
(54, 360, 0),
(55, 360, 0),
(56, 360, 0),
(58, 360, 0),
(59, 360, 0),
(60, 360, 0),
(62, 360, 0),
(29, 361, 0),
(29, 362, 0),
(33, 362, 0),
(33, 362, 1),
(34, 362, 1),
(35, 362, 1),
(52, 362, 0),
(64, 362, 0),
(29, 363, 0),
(33, 363, 0),
(33, 363, 1),
(34, 363, 1),
(35, 363, 1),
(54, 363, 0),
(29, 364, 0),
(49, 364, 1),
(51, 364, 1),
(58, 364, 1),
(29, 365, 0),
(30, 365, 1),
(33, 365, 1),
(34, 365, 1),
(35, 365, 1),
(29, 366, 0),
(29, 366, 1),
(30, 366, 0),
(31, 366, 1),
(32, 366, 1),
(39, 366, 0),
(44, 366, 0),
(29, 367, 0),
(29, 368, 0),
(33, 368, 0),
(37, 368, 0),
(39, 368, 0),
(41, 368, 0),
(42, 368, 0),
(43, 368, 0),
(44, 368, 0),
(47, 368, 0),
(48, 368, 0),
(49, 368, 0),
(50, 368, 0),
(51, 368, 0),
(52, 368, 0),
(53, 368, 0),
(54, 368, 0),
(55, 368, 0),
(56, 368, 0),
(58, 368, 0),
(59, 368, 0),
(60, 368, 0),
(62, 368, 0),
(63, 368, 0),
(65, 368, 0),
(70, 368, 0),
(29, 369, 0),
(37, 369, 0),
(39, 369, 0),
(41, 369, 0),
(42, 369, 0),
(43, 369, 0),
(44, 369, 0),
(47, 369, 0),
(48, 369, 0),
(49, 369, 0),
(50, 369, 0),
(51, 369, 0),
(52, 369, 0),
(53, 369, 0),
(54, 369, 0),
(55, 369, 0),
(56, 369, 0),
(58, 369, 0),
(59, 369, 0),
(60, 369, 0),
(62, 369, 0),
(29, 370, 0),
(33, 370, 0),
(37, 370, 0),
(39, 370, 0),
(41, 370, 0),
(42, 370, 0),
(43, 370, 0),
(44, 370, 0),
(47, 370, 0),
(48, 370, 0),
(49, 370, 0),
(50, 370, 0),
(51, 370, 0),
(52, 370, 0),
(53, 370, 0),
(54, 370, 0),
(55, 370, 0),
(56, 370, 0),
(58, 370, 0),
(59, 370, 0),
(60, 370, 0),
(62, 370, 0),
(69, 370, 0),
(70, 370, 0),
(29, 371, 0),
(33, 371, 0),
(37, 371, 0),
(39, 371, 0),
(41, 371, 0),
(42, 371, 0),
(43, 371, 0),
(44, 371, 0),
(47, 371, 0),
(48, 371, 0),
(49, 371, 0),
(50, 371, 0),
(51, 371, 0),
(52, 371, 0),
(53, 371, 0),
(54, 371, 0),
(55, 371, 0),
(56, 371, 0),
(58, 371, 0),
(59, 371, 0),
(60, 371, 0),
(62, 371, 0),
(65, 371, 0),
(70, 371, 0),
(29, 372, 0),
(39, 372, 0),
(41, 372, 0),
(42, 372, 0),
(43, 372, 0),
(62, 372, 0),
(29, 373, 0),
(39, 373, 0),
(41, 373, 0),
(42, 373, 0),
(29, 374, 0),
(39, 374, 0),
(41, 374, 0),
(42, 374, 0),
(29, 375, 0),
(39, 375, 0),
(41, 375, 0),
(42, 375, 0),
(62, 375, 0),
(70, 375, 0),
(29, 376, 0),
(37, 376, 0),
(39, 376, 0),
(41, 376, 0),
(42, 376, 0),
(43, 376, 0),
(44, 376, 0),
(47, 376, 0),
(48, 376, 0),
(49, 376, 0),
(50, 376, 0),
(51, 376, 0),
(52, 376, 0),
(53, 376, 0),
(54, 376, 0),
(55, 376, 0),
(56, 376, 0),
(58, 376, 0),
(59, 376, 0),
(60, 376, 0),
(62, 376, 0),
(70, 376, 0),
(29, 377, 1),
(31, 377, 1),
(32, 377, 1),
(30, 378, 0),
(30, 379, 0),
(30, 380, 0),
(43, 380, 0),
(30, 381, 0),
(36, 381, 1),
(52, 381, 1),
(30, 382, 0),
(33, 382, 0),
(47, 382, 0),
(47, 382, 1),
(48, 382, 1),
(56, 382, 0),
(56, 382, 1),
(57, 382, 1),
(68, 382, 1),
(30, 383, 0),
(33, 383, 0),
(41, 383, 0),
(43, 383, 0),
(49, 383, 0),
(51, 383, 0),
(67, 383, 0),
(68, 383, 0),
(30, 384, 0),
(48, 384, 0),
(48, 384, 1),
(30, 385, 0),
(30, 386, 0),
(39, 386, 0),
(49, 386, 0),
(30, 387, 0),
(30, 388, 0),
(30, 389, 0),
(39, 389, 0),
(70, 389, 0),
(30, 390, 0),
(33, 390, 0),
(37, 390, 1),
(38, 390, 1),
(39, 390, 1),
(40, 390, 1),
(41, 390, 1),
(42, 390, 1),
(43, 390, 1),
(44, 390, 0),
(49, 390, 1),
(51, 390, 1),
(52, 390, 0),
(55, 390, 0),
(58, 390, 1),
(64, 390, 0),
(66, 390, 0),
(69, 390, 0),
(69, 390, 1),
(70, 390, 0),
(71, 390, 1),
(30, 391, 0),
(30, 392, 0),
(30, 393, 0),
(30, 394, 0),
(30, 395, 0),
(39, 395, 0),
(43, 395, 0),
(49, 395, 0),
(51, 395, 0),
(65, 395, 0),
(66, 395, 0),
(30, 396, 0),
(30, 397, 0),
(30, 398, 0),
(40, 398, 0),
(49, 398, 0),
(57, 398, 0),
(70, 398, 0),
(30, 399, 0),
(37, 399, 1),
(38, 399, 0),
(38, 399, 1),
(71, 399, 1),
(30, 400, 0),
(30, 401, 0),
(30, 402, 0),
(30, 403, 0),
(33, 403, 0),
(34, 403, 0),
(39, 403, 0),
(41, 403, 0),
(43, 403, 0),
(44, 403, 0),
(49, 403, 0),
(54, 403, 0),
(56, 403, 0),
(56, 403, 1),
(57, 403, 1),
(59, 403, 0),
(59, 403, 1),
(68, 403, 1),
(30, 404, 0),
(51, 404, 0),
(30, 405, 0),
(30, 406, 0),
(30, 407, 0),
(30, 408, 0),
(30, 409, 1),
(69, 409, 0),
(70, 409, 1),
(30, 410, 1),
(31, 411, 0),
(32, 411, 0),
(42, 411, 1),
(43, 411, 1),
(44, 411, 1),
(45, 411, 1),
(46, 411, 1),
(47, 411, 1),
(49, 411, 1),
(51, 411, 1),
(31, 412, 0),
(32, 412, 0),
(71, 412, 0),
(31, 413, 0),
(32, 413, 0),
(31, 414, 0),
(32, 414, 0),
(31, 415, 0),
(32, 415, 0),
(43, 415, 0),
(31, 416, 0),
(32, 416, 0),
(33, 417, 0),
(33, 418, 0),
(33, 418, 1),
(34, 418, 1),
(35, 418, 1),
(70, 418, 1),
(33, 419, 0),
(33, 420, 0),
(33, 421, 0),
(33, 422, 0),
(33, 423, 0),
(33, 424, 0),
(55, 424, 0),
(55, 424, 1),
(67, 424, 0),
(33, 425, 0),
(35, 425, 0),
(70, 425, 0),
(33, 426, 0),
(62, 426, 0),
(69, 426, 0),
(70, 426, 0),
(33, 427, 0),
(34, 428, 0),
(35, 429, 0),
(36, 430, 0),
(36, 431, 0),
(36, 432, 0),
(36, 433, 0),
(36, 433, 1),
(39, 433, 0),
(52, 433, 1),
(36, 434, 0),
(36, 434, 1),
(52, 434, 1),
(36, 435, 0),
(36, 436, 0),
(42, 436, 0),
(60, 436, 0),
(36, 437, 0),
(36, 438, 0),
(36, 439, 0),
(36, 440, 0),
(36, 441, 0),
(49, 441, 0),
(36, 442, 0),
(47, 442, 0),
(56, 442, 0),
(36, 443, 0),
(36, 444, 0),
(36, 445, 1),
(37, 445, 1),
(38, 445, 1),
(39, 445, 1),
(40, 445, 1),
(41, 445, 1),
(42, 445, 1),
(43, 445, 1),
(44, 445, 1),
(45, 445, 1),
(46, 445, 1),
(47, 445, 1),
(48, 445, 1),
(49, 445, 1),
(50, 445, 1),
(51, 445, 1),
(52, 445, 1),
(53, 445, 1),
(54, 445, 1),
(55, 445, 1),
(56, 445, 1),
(57, 445, 1),
(58, 445, 1),
(59, 445, 1),
(60, 445, 1),
(61, 445, 1),
(67, 445, 1),
(68, 445, 1),
(69, 445, 1),
(71, 445, 1),
(36, 446, 1),
(37, 446, 1),
(38, 446, 1),
(39, 446, 1),
(40, 446, 1),
(41, 446, 1),
(42, 446, 1),
(43, 446, 1),
(44, 446, 1),
(45, 446, 1),
(46, 446, 1),
(47, 446, 1),
(48, 446, 1),
(49, 446, 1),
(50, 446, 1),
(51, 446, 1),
(52, 446, 1),
(53, 446, 1),
(54, 446, 1),
(55, 446, 1),
(56, 446, 1),
(57, 446, 1),
(58, 446, 1),
(59, 446, 1),
(60, 446, 1),
(61, 446, 1),
(67, 446, 1),
(68, 446, 1),
(69, 446, 1),
(71, 446, 1),
(37, 447, 0),
(39, 447, 0),
(37, 448, 0),
(37, 449, 0),
(42, 449, 0),
(54, 449, 0),
(56, 449, 0),
(58, 449, 0),
(37, 450, 0),
(37, 451, 0),
(50, 451, 0),
(37, 452, 0),
(49, 452, 0),
(62, 452, 0),
(64, 452, 0),
(70, 452, 0),
(37, 453, 0),
(37, 453, 1),
(38, 453, 1),
(49, 453, 0),
(71, 453, 1),
(37, 454, 0),
(37, 455, 0),
(49, 455, 0),
(56, 455, 0),
(37, 456, 1),
(38, 456, 1),
(71, 456, 1),
(37, 457, 1),
(38, 457, 1),
(71, 457, 1),
(38, 458, 0),
(69, 458, 0),
(70, 458, 0),
(39, 459, 0),
(39, 459, 1),
(40, 459, 1),
(41, 459, 1),
(49, 459, 0),
(55, 459, 0),
(69, 459, 1),
(39, 460, 0),
(43, 460, 0),
(39, 461, 0),
(52, 461, 0),
(55, 461, 0),
(39, 462, 0),
(42, 462, 0),
(43, 462, 0),
(39, 463, 0),
(42, 463, 0),
(43, 463, 0),
(49, 463, 0),
(39, 464, 0),
(39, 465, 0),
(39, 466, 0),
(39, 467, 0),
(43, 467, 0),
(49, 467, 0),
(39, 468, 0),
(49, 468, 0),
(69, 468, 0),
(39, 469, 0),
(39, 470, 0),
(43, 470, 0),
(39, 471, 0),
(42, 471, 0),
(39, 472, 0),
(39, 473, 0),
(43, 473, 0),
(39, 474, 0),
(41, 474, 0),
(42, 474, 0),
(43, 474, 0),
(39, 475, 0),
(41, 475, 0),
(42, 475, 0),
(51, 475, 0),
(58, 475, 0),
(59, 475, 0),
(62, 475, 0),
(65, 475, 0),
(39, 476, 0),
(39, 477, 0),
(39, 478, 0),
(41, 478, 0),
(43, 478, 0),
(39, 479, 0),
(39, 480, 0),
(39, 481, 0),
(42, 481, 0),
(39, 482, 0),
(39, 483, 0),
(42, 483, 0),
(39, 484, 0),
(37, 485, 0),
(39, 485, 0),
(41, 485, 0),
(42, 485, 0),
(43, 485, 0),
(44, 485, 0),
(47, 485, 0),
(48, 485, 0),
(49, 485, 0),
(50, 485, 0),
(51, 485, 0),
(52, 485, 0),
(53, 485, 0),
(54, 485, 0),
(55, 485, 0),
(56, 485, 0),
(58, 485, 0),
(59, 485, 0),
(60, 485, 0),
(39, 486, 0),
(39, 487, 0),
(39, 488, 0),
(39, 489, 0),
(42, 489, 0),
(39, 490, 0),
(39, 491, 0),
(41, 491, 0),
(43, 491, 0),
(39, 492, 0),
(39, 493, 0),
(39, 494, 0),
(39, 495, 0),
(39, 496, 0),
(39, 497, 0),
(43, 497, 0),
(39, 498, 0),
(51, 498, 0),
(39, 499, 0),
(51, 499, 0),
(39, 500, 0),
(39, 501, 0),
(39, 502, 0),
(43, 502, 0),
(39, 503, 0),
(42, 503, 0),
(43, 503, 0),
(49, 503, 0),
(39, 504, 0),
(42, 504, 0),
(43, 504, 0),
(49, 504, 0),
(39, 505, 0),
(41, 505, 0),
(39, 506, 0),
(40, 507, 0),
(40, 508, 0),
(41, 509, 0),
(41, 510, 0),
(41, 511, 0),
(49, 511, 0),
(52, 511, 0),
(41, 512, 0),
(41, 513, 0),
(41, 514, 0),
(41, 515, 0),
(41, 516, 0),
(41, 517, 0),
(41, 518, 0),
(41, 519, 0),
(71, 519, 0),
(41, 520, 0),
(43, 520, 0),
(47, 520, 0),
(59, 520, 0),
(41, 521, 0),
(41, 522, 0),
(41, 523, 0),
(41, 524, 0),
(41, 525, 0),
(41, 526, 0),
(41, 527, 0),
(41, 528, 0),
(41, 529, 0),
(43, 529, 0),
(41, 530, 0),
(41, 531, 0),
(41, 532, 0),
(41, 533, 0),
(41, 534, 0),
(41, 535, 0),
(52, 535, 0),
(59, 535, 0),
(41, 536, 0),
(71, 536, 0),
(41, 537, 0),
(41, 538, 0),
(52, 538, 0),
(41, 539, 0),
(41, 540, 0),
(58, 540, 0),
(59, 540, 0),
(41, 541, 0),
(41, 542, 0),
(43, 542, 0),
(41, 543, 0),
(50, 543, 0),
(62, 543, 0),
(41, 544, 0),
(43, 544, 0),
(54, 544, 0),
(62, 544, 0),
(41, 545, 0),
(41, 546, 0),
(41, 547, 0),
(42, 548, 0),
(42, 549, 0),
(42, 550, 0),
(70, 550, 0),
(42, 551, 0),
(42, 552, 0),
(42, 553, 0),
(42, 554, 0),
(42, 555, 0),
(42, 556, 0),
(42, 557, 0),
(42, 558, 0),
(42, 559, 0),
(62, 559, 0),
(42, 560, 0),
(42, 561, 0),
(52, 561, 0),
(42, 562, 0),
(42, 563, 0),
(42, 564, 0),
(42, 565, 0),
(42, 566, 0),
(42, 567, 0),
(42, 568, 0),
(42, 569, 0),
(42, 570, 0),
(42, 571, 0),
(42, 572, 0),
(42, 573, 0),
(43, 573, 0),
(42, 574, 0),
(42, 575, 0),
(42, 576, 0),
(42, 577, 0),
(42, 578, 0),
(43, 578, 0),
(42, 579, 0),
(42, 580, 0),
(42, 581, 0),
(42, 582, 0),
(43, 582, 0),
(58, 582, 0),
(42, 583, 0),
(42, 584, 0),
(42, 585, 0),
(42, 586, 0),
(42, 587, 0),
(42, 588, 0),
(62, 588, 0),
(42, 589, 0),
(42, 590, 0),
(42, 591, 0),
(42, 592, 0),
(42, 593, 0),
(42, 594, 0),
(43, 594, 0),
(42, 595, 0),
(42, 596, 0),
(42, 597, 0),
(42, 598, 0),
(42, 599, 0),
(42, 600, 0),
(59, 600, 0),
(43, 601, 0),
(43, 602, 0),
(43, 603, 0),
(43, 604, 0),
(43, 605, 0),
(43, 606, 0),
(43, 607, 0),
(43, 608, 0),
(52, 608, 0),
(43, 609, 0),
(43, 610, 0),
(43, 611, 0),
(43, 612, 0),
(43, 613, 0),
(43, 614, 0),
(43, 615, 0),
(43, 616, 0),
(43, 617, 0),
(43, 618, 0),
(43, 619, 0),
(43, 620, 0),
(62, 620, 0),
(43, 621, 0),
(43, 622, 0),
(43, 623, 0),
(43, 624, 0),
(46, 624, 0),
(47, 624, 0),
(58, 624, 0),
(43, 625, 0),
(43, 626, 0),
(43, 627, 0),
(43, 628, 0),
(43, 629, 0),
(43, 630, 0),
(43, 631, 0),
(43, 632, 0),
(51, 632, 0),
(54, 632, 0),
(59, 632, 0),
(59, 632, 1),
(43, 633, 0),
(43, 634, 0),
(43, 635, 0),
(43, 636, 0),
(43, 637, 0),
(43, 638, 0),
(43, 639, 0),
(43, 640, 0),
(43, 641, 0),
(54, 641, 0),
(54, 641, 1),
(43, 642, 0),
(43, 643, 0),
(43, 644, 0),
(43, 645, 0),
(43, 646, 0),
(43, 647, 0),
(49, 647, 0),
(43, 648, 0),
(43, 649, 0),
(43, 650, 0),
(43, 651, 0),
(43, 652, 0),
(49, 652, 0),
(52, 652, 0),
(43, 653, 0),
(43, 654, 0),
(43, 655, 0),
(43, 656, 0),
(43, 657, 0),
(43, 658, 0),
(44, 658, 0),
(44, 658, 1),
(45, 658, 1),
(46, 658, 1),
(43, 659, 0),
(43, 660, 0),
(43, 661, 0),
(43, 662, 0),
(58, 662, 0),
(43, 663, 0),
(54, 663, 0),
(62, 663, 0),
(43, 664, 0),
(43, 665, 0),
(49, 665, 0),
(43, 666, 0),
(49, 666, 0),
(67, 666, 0),
(43, 667, 0),
(49, 667, 0),
(44, 668, 0),
(44, 669, 0),
(44, 669, 1),
(45, 669, 1),
(46, 669, 1),
(44, 670, 0),
(44, 671, 0),
(44, 672, 0),
(50, 672, 0),
(44, 673, 0),
(44, 674, 0),
(44, 675, 0),
(44, 676, 0),
(44, 677, 0),
(44, 678, 0),
(44, 679, 0),
(44, 680, 0),
(44, 681, 0),
(44, 682, 0),
(44, 683, 0),
(45, 683, 0),
(58, 683, 0),
(44, 684, 0),
(52, 684, 0),
(62, 684, 0),
(66, 684, 0),
(45, 685, 0),
(49, 685, 0),
(57, 685, 0),
(46, 686, 0),
(47, 686, 0),
(46, 687, 0),
(47, 687, 0),
(46, 688, 0),
(47, 688, 0),
(47, 689, 0),
(47, 690, 0),
(52, 690, 0),
(47, 691, 0),
(47, 691, 1),
(50, 691, 1),
(47, 692, 0),
(47, 693, 0),
(47, 694, 0),
(56, 694, 0),
(47, 695, 0),
(56, 695, 0),
(47, 696, 0),
(47, 697, 0),
(47, 698, 0),
(47, 699, 0),
(47, 700, 0),
(47, 701, 0),
(49, 701, 0),
(47, 702, 0),
(59, 702, 0),
(47, 703, 1),
(51, 703, 0),
(47, 704, 1),
(48, 705, 0),
(48, 706, 0),
(48, 707, 1),
(48, 708, 1),
(48, 709, 1),
(49, 710, 0),
(49, 710, 1),
(49, 711, 0),
(49, 712, 0),
(49, 713, 0),
(49, 714, 0),
(49, 715, 0),
(70, 715, 0),
(49, 716, 0),
(49, 717, 0),
(49, 718, 0),
(49, 719, 0),
(49, 720, 0),
(49, 721, 0),
(49, 722, 0),
(49, 723, 0),
(49, 724, 0),
(49, 725, 0),
(49, 726, 0),
(49, 727, 0),
(52, 727, 0),
(66, 727, 0),
(49, 728, 0),
(49, 729, 0),
(49, 730, 0),
(49, 731, 0),
(49, 732, 0),
(49, 733, 0),
(70, 733, 1),
(49, 734, 0),
(52, 734, 0),
(49, 735, 0),
(49, 736, 0),
(49, 737, 0),
(49, 738, 0),
(49, 739, 0),
(49, 740, 0),
(49, 741, 0),
(49, 742, 0),
(49, 743, 0),
(52, 743, 0),
(49, 744, 0),
(52, 744, 0),
(49, 745, 0),
(49, 746, 0),
(49, 747, 0),
(49, 748, 0),
(49, 749, 0),
(49, 750, 0),
(49, 751, 0),
(49, 752, 1),
(50, 752, 1),
(51, 752, 1),
(50, 753, 0),
(50, 754, 0),
(62, 754, 0),
(50, 755, 0),
(50, 756, 0),
(50, 757, 0),
(58, 757, 0),
(50, 758, 1),
(50, 759, 1),
(50, 760, 0),
(51, 761, 0),
(51, 761, 1),
(56, 761, 0),
(51, 762, 0),
(66, 762, 0),
(51, 763, 0),
(68, 763, 0),
(51, 764, 0),
(51, 765, 0),
(51, 766, 0),
(51, 767, 0),
(51, 768, 0),
(51, 769, 0),
(51, 770, 0),
(51, 771, 0),
(51, 772, 0),
(51, 773, 0),
(52, 773, 0),
(55, 773, 0),
(55, 773, 1),
(56, 773, 1),
(57, 773, 1),
(58, 773, 1),
(59, 773, 0),
(68, 773, 1),
(51, 774, 0),
(58, 774, 0),
(59, 774, 0),
(62, 774, 0),
(51, 775, 0),
(51, 776, 1),
(52, 777, 0),
(59, 777, 0),
(59, 777, 1),
(52, 778, 0),
(52, 779, 0),
(52, 780, 0),
(52, 781, 0),
(69, 781, 0),
(52, 782, 0),
(52, 783, 0),
(52, 784, 0),
(52, 785, 0),
(52, 786, 0),
(52, 787, 0),
(56, 787, 0),
(52, 788, 0),
(53, 789, 0),
(53, 789, 1),
(53, 790, 0),
(53, 790, 1),
(53, 791, 0),
(53, 791, 1),
(53, 792, 1),
(54, 793, 0),
(58, 793, 0),
(54, 794, 0),
(62, 794, 0),
(54, 795, 0),
(54, 796, 0),
(54, 797, 0),
(54, 798, 0),
(54, 799, 0),
(54, 800, 0),
(54, 801, 0),
(54, 802, 0),
(55, 803, 0),
(56, 803, 1),
(57, 803, 1),
(58, 803, 1),
(68, 803, 1),
(55, 804, 0),
(55, 805, 0),
(55, 806, 0),
(55, 807, 0),
(55, 808, 0),
(55, 809, 0),
(55, 809, 1),
(55, 810, 0),
(55, 810, 1),
(55, 811, 0),
(58, 811, 0),
(55, 812, 0),
(56, 813, 0),
(56, 813, 1),
(57, 813, 1),
(68, 813, 1),
(56, 814, 0),
(56, 815, 0),
(56, 816, 0),
(56, 817, 0),
(56, 818, 0),
(58, 819, 0),
(58, 820, 0),
(58, 821, 0),
(58, 822, 0),
(58, 823, 0),
(58, 824, 0),
(58, 825, 0),
(58, 826, 0),
(58, 827, 0),
(59, 827, 0),
(58, 828, 0),
(69, 828, 0),
(58, 829, 0),
(59, 830, 0),
(59, 831, 0),
(59, 832, 0),
(59, 832, 1),
(59, 833, 0),
(59, 833, 1),
(59, 834, 0),
(59, 835, 0),
(59, 836, 1),
(60, 837, 0),
(60, 838, 0),
(70, 838, 0),
(60, 839, 1),
(61, 839, 1),
(67, 839, 1),
(61, 840, 0),
(62, 841, 0),
(62, 841, 1),
(64, 841, 1),
(66, 841, 1),
(62, 842, 0),
(62, 842, 1),
(64, 842, 1),
(66, 842, 1),
(62, 843, 0),
(62, 844, 0),
(62, 845, 0),
(62, 846, 0),
(62, 847, 0),
(62, 848, 0),
(62, 849, 0),
(62, 850, 0),
(62, 851, 0),
(62, 852, 0),
(62, 853, 0),
(62, 854, 0),
(62, 855, 0),
(62, 856, 0),
(62, 857, 0),
(62, 858, 0),
(62, 859, 0),
(62, 860, 0),
(62, 861, 0),
(70, 861, 0),
(62, 862, 0),
(62, 863, 0),
(62, 864, 0),
(64, 864, 0),
(66, 864, 0),
(62, 865, 0),
(63, 866, 0),
(63, 867, 0),
(63, 868, 0),
(63, 869, 1),
(65, 869, 1),
(63, 870, 1),
(65, 870, 0),
(65, 870, 1),
(64, 871, 0),
(66, 871, 0),
(64, 872, 0),
(66, 872, 0),
(64, 873, 0),
(64, 874, 0),
(64, 875, 0),
(64, 876, 0),
(64, 877, 0),
(65, 878, 0),
(65, 879, 0),
(65, 880, 0),
(65, 881, 0),
(65, 882, 0),
(66, 883, 0),
(66, 884, 0),
(66, 885, 0),
(66, 886, 0),
(66, 887, 0),
(66, 888, 0),
(71, 888, 0),
(66, 889, 0),
(66, 890, 0),
(66, 891, 0),
(66, 892, 0),
(67, 893, 0),
(67, 894, 0),
(67, 895, 0),
(68, 896, 0),
(69, 896, 0),
(70, 896, 0),
(68, 897, 0),
(68, 898, 0),
(68, 899, 0),
(69, 900, 0),
(70, 901, 0),
(70, 902, 0),
(70, 903, 0),
(70, 904, 0),
(70, 905, 0),
(70, 906, 0),
(70, 907, 0),
(70, 908, 0),
(70, 909, 0),
(70, 910, 0),
(70, 911, 0),
(70, 912, 0),
(70, 913, 0),
(70, 914, 0),
(70, 915, 0),
(70, 916, 0),
(70, 917, 0),
(70, 918, 0),
(70, 919, 1),
(71, 920, 0),
(71, 921, 0),
(71, 922, 0),
(71, 923, 0),
(71, 924, 0),
(71, 925, 0),
(72, 926, 0),
(72, 926, 1);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_sessions`
--

CREATE TABLE `phpblun_sessions` (
  `session_id` char(32) NOT NULL DEFAULT '',
  `session_user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `session_last_visit` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `session_start` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `session_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `session_ip` varchar(40) NOT NULL DEFAULT '',
  `session_browser` varchar(150) NOT NULL DEFAULT '',
  `session_forwarded_for` varchar(255) NOT NULL DEFAULT '',
  `session_page` varchar(255) NOT NULL DEFAULT '',
  `session_viewonline` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `session_autologin` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `session_admin` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `session_forum_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_sessions`
--

INSERT INTO `phpblun_sessions` (`session_id`, `session_user_id`, `session_last_visit`, `session_start`, `session_time`, `session_ip`, `session_browser`, `session_forwarded_for`, `session_page`, `session_viewonline`, `session_autologin`, `session_admin`, `session_forum_id`) VALUES
('01bb648858cd1f68802087fc87da56aa', 0, 1744654927, 1744654927, 1744654927, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('027993654bde02b327eaad72a50a9bf6', 0, 1744736865, 1744736865, 1744736865, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('0460ec39f4aa69363787b79253281f09', 0, 1744553584, 1744553584, 1744553584, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/set-details', 1, 0, 0, 0),
('067921907d265e5827a9a5b9d7478eb7', 10, 1744651638, 1744651637, 1744651637, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/set-details', 1, 0, 0, 0),
('08871176f21ee861ea0571cbaff3770e', 0, 1744655116, 1744655116, 1744655116, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('0edcc4b5e0822c69e3e0af38c1c88a4a', 0, 1744654526, 1744654526, 1744654526, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('0fff30390e6293e8a3ab2685587c5f37', 0, 1744546220, 1744546220, 1744546220, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 'index.php', 1, 0, 0, 0),
('10ff12ece3a1b395272feb041dc22f3c', 0, 1744656284, 1744656284, 1744656284, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('1532bad48428f312b81e0e91b990c812', 0, 1744655863, 1744655863, 1744655863, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('172af4dbacb76c5dfdd6d26debf2e391', 0, 1744737311, 1744737311, 1744737311, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('1b1d2fcab9bda9e9c587924b5176409a', 0, 1744546230, 1744546230, 1744546230, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 'index.php', 1, 0, 0, 0),
('219f658d05c2dbc4e25c40860568b098', 0, 1744734455, 1744734455, 1744734455, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('22d00608008022fc6e759c81369a81dc', 0, 1744655200, 1744655200, 1744655200, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('26ee1db2dbd6ec836706b4af27e66432', 0, 1744822707, 1744822707, 1744822707, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('29c57326824c97484ec9650b1a4c6629', 0, 1744735004, 1744735004, 1744735004, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('3000c89866d5313d2981416e3ff56ee3', 0, 1744733645, 1744733645, 1744733645, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('31f0a3615928dd7349ca8c692190aa83', 0, 1744654444, 1744654444, 1744654444, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('334e0c700d0942d2c89ff008b932b1cb', 0, 1744648265, 1744648265, 1744648265, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('38025daa0cec20235def49c3f6d1f493', 12, 1748182756, 1748182755, 1748182755, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', '', '../index.php/set-details', 1, 0, 0, 0),
('395c1bb25022e00c72af3c5096450ebc', 0, 1744656329, 1744656329, 1744656329, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('3c6d680b5cc42d0cc75259bf334c6a1f', 0, 1744546230, 1744546230, 1744546230, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 'cron.php?cron_type=cron.task.core.prune_notifications', 1, 0, 0, 0),
('417cbebfb0d0c7f6fd8d5ac18137de7e', 0, 1744656608, 1744656608, 1744656608, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('44eeea0230d6fcc072cc870d631bf294', 6, 1744542104, 1744656608, 1744656608, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('4624d9f6183b6257e77a80bf87ade633', 0, 1744654322, 1744654322, 1744654322, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('468ad6a56536a5eadfec5b7abb7806c4', 0, 1744822314, 1744822314, 1744822314, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('4e6410ca88bd280268c8c4733a06c002', 0, 1744735144, 1744735144, 1744735144, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('510e76055975f73c90d0d3ff9098686a', 0, 1744822657, 1744822657, 1744822657, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('53f39fb454dc12265e2989f6d66e4438', 0, 1744735677, 1744735676, 1744735676, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('5964c50977586403f3425d09c05d6bf2', 0, 1744823051, 1744823051, 1744823051, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('5ddd63ab801117dca49d0971a624fb49', 0, 1744653860, 1744653860, 1744653860, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('62f8a8b69db771f3f380d57ccd4f1d14', 0, 1744737236, 1744737236, 1744737236, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('66e63456cbd38cc7a4a132b85e38d799', 0, 1744734494, 1744734494, 1744734494, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('69ba2c5b5702808bc1228fcc24aee37b', 0, 1744736737, 1744736737, 1744736737, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('6c9be18f264940f85a902efc7c45887c', 6, 1744542104, 1744822657, 1744822657, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('6e4bbcffc4977088ef50ffac7284179e', 0, 1744734586, 1744734586, 1744734586, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('6ed2f974d02f8a1271e33366238b67a2', 9, 1744553584, 1744553584, 1744553584, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/set-details', 1, 0, 0, 0),
('70f2f4482c07a7400e7b64dbea046802', 0, 1744733822, 1744733822, 1744733822, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('74826b3c77591f29201e2342999629df', 11, 1747974400, 1747974400, 1747974400, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', '', '../index.php/set-details', 1, 0, 0, 0),
('79a661d33b03e6ab0115941f44e38f99', 0, 1744738449, 1744738449, 1744738449, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('7b5ab2fd767454ca3c094c1b0fb21447', 6, 1744542104, 1744737236, 1744737236, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('7b91a1e2fc93a5de1f78f2bf28ff89c9', 8, 1744553175, 1744553174, 1744553174, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/set-details', 1, 0, 0, 0),
('7f9c5fbc21745fe83e1822024f37f3e6', 6, 1744542104, 1744737162, 1744737162, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('8491da81e531b4b4aea8d983ae66ae08', 0, 1744654424, 1744654424, 1744654424, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('8607e8cee15d0c69d41ce20f2fb4ec44', 6, 1744542104, 1744648265, 1744648265, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('8897fec0a721e02774570b12c9661828', 0, 1744733950, 1744733950, 1744733950, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('8fe69901e3162188fab8b122feb29a40', 0, 1744654245, 1744654245, 1744654245, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('902c5f20dd5618609c00e63c07ce0aae', 0, 1748182756, 1748182755, 1748182755, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', '', '../index.php/set-details', 1, 0, 0, 0),
('90eccf3bcac1d7d09e008d50018007be', 0, 1744653917, 1744653917, 1744653917, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('934618423960373deed188a9ace50054', 0, 1744656224, 1744656224, 1744656224, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('934935de10e7322d3864f4f9424a7800', 11, 1747974404, 1747974404, 1747974404, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', '', '../index.php/set-details', 1, 0, 0, 0),
('986e11020546f8febdcd903aba2a233d', 0, 1744656173, 1744656173, 1744656173, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('9b6c21a53bcc05359d1e84455ce88710', 0, 1744822595, 1744822595, 1744822595, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('a1f2ed19eb8849986b46a89dba05897c', 0, 1744822529, 1744822529, 1744822529, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('a266596f620454d9e2b21b91af63fbdb', 0, 1744735623, 1744735623, 1744735623, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('a2ee527a5c44ab090cd2e0339885b7f6', 0, 1744735231, 1744735231, 1744735231, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('aaff4b6a24f3bceaab7bc29fb1add499', 0, 1744553175, 1744553174, 1744553174, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/set-details', 1, 0, 0, 0),
('ad07d100d74814572bd55ea3259f502c', 0, 1744819908, 1744819908, 1744819908, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('b04ce02cd2a5036d87d367279338da7d', 0, 1744655723, 1744655723, 1744655723, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('b0b2e7d35433ad662c7c3f033a87ce2a', 6, 1744542104, 1744738449, 1744738449, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('b129cee9e7a851dd46d032b818a875e7', 0, 1747974400, 1747974400, 1747974400, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', '', '../index.php/set-details', 1, 0, 0, 0),
('b599994568f27ef1b86c3dafeb783b13', 7, 1744548949, 1744548949, 1744548949, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/set-details', 1, 0, 0, 0),
('b7b2ab0a9777c88aa1f62fd880ad7d14', 0, 1744736444, 1744736444, 1744736444, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('bd8ac0b240e1386fd8a97d153cb23f5d', 0, 1744737162, 1744737162, 1744737162, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('be427a5e14b9a180c007ab6f923495e9', 0, 1744546249, 1744546249, 1744546249, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 'cron.php?cron_type=cron.task.core.tidy_sessions', 1, 0, 0, 0),
('c1321ac62e9c85a6cb9caa3a2a943bbc', 0, 1744548949, 1744548949, 1744548949, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/set-details', 1, 0, 0, 0),
('c5c9f5453a07cdb79f8f7065b972d5f7', 0, 1744651637, 1744651637, 1744651637, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/set-details', 1, 0, 0, 0),
('cabacd0c7fe071586640407f5d7db089', 0, 1744819865, 1744819865, 1744819865, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('cbc8097a2187d3143999490d0274dfd5', 6, 1744542104, 1744819908, 1744819908, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('ccd219606c693924731bad51f4fc66a1', 0, 1744656720, 1744656720, 1744656720, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('cce18901b395a0f4b218cb7532aa1840', 0, 1744733367, 1744733367, 1744733367, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('e230b33f9173648c89a0c7748e6b1b48', 0, 1744546249, 1744546249, 1744546249, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 'index.php', 1, 0, 0, 0),
('e3bf117a93f707d1e311ec0f68aa4f02', 6, 1744542104, 1744736865, 1744736865, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('e4cb5eacc9f7e5f70238a126f85fc269', 6, 1744542104, 1744735144, 1744735144, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('ebf83eb1595c0dc8793545353d67b8d0', 0, 1744736808, 1744736808, 1744736808, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('f54f250014aa489aadc1faf32acabb47', 0, 1744655237, 1744655237, 1744655237, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('f572cb6f161fca07103d4ef251fb8dac', 0, 1747974404, 1747974404, 1747974404, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', '', '../index.php/set-details', 1, 0, 0, 0),
('f80d5785a7f21654bf9fadd6fd5413d3', 0, 1744546223, 1744546223, 1744546223, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', 'cron.php?cron_type=cron.task.core.tidy_sessions', 1, 0, 0, 0),
('fa802a6914ed03f9e1c83d070a5840b3', 0, 1744653842, 1744653842, 1744653842, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0),
('ff00ee310d4c71f574b2a6c768dfe315', 0, 1744654905, 1744654905, 1744654905, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', '', '../index.php/login', 1, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_sessions_keys`
--

CREATE TABLE `phpblun_sessions_keys` (
  `key_id` char(32) NOT NULL DEFAULT '',
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `last_ip` varchar(40) NOT NULL DEFAULT '',
  `last_login` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_sitelist`
--

CREATE TABLE `phpblun_sitelist` (
  `site_id` mediumint(8) UNSIGNED NOT NULL,
  `site_ip` varchar(40) NOT NULL DEFAULT '',
  `site_hostname` varchar(255) NOT NULL DEFAULT '',
  `ip_exclude` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_smilies`
--

CREATE TABLE `phpblun_smilies` (
  `smiley_id` mediumint(8) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL DEFAULT '',
  `emotion` varchar(255) NOT NULL DEFAULT '',
  `smiley_url` varchar(50) NOT NULL DEFAULT '',
  `smiley_width` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `smiley_height` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `smiley_order` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `display_on_posting` tinyint(3) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_smilies`
--

INSERT INTO `phpblun_smilies` (`smiley_id`, `code`, `emotion`, `smiley_url`, `smiley_width`, `smiley_height`, `smiley_order`, `display_on_posting`) VALUES
(1, ':D', 'Very Happy', 'icon_e_biggrin.gif', 15, 17, 1, 1),
(2, ':-D', 'Very Happy', 'icon_e_biggrin.gif', 15, 17, 2, 1),
(3, ':grin:', 'Very Happy', 'icon_e_biggrin.gif', 15, 17, 3, 1),
(4, ':)', 'Smile', 'icon_e_smile.gif', 15, 17, 4, 1),
(5, ':-)', 'Smile', 'icon_e_smile.gif', 15, 17, 5, 1),
(6, ':smile:', 'Smile', 'icon_e_smile.gif', 15, 17, 6, 1),
(7, ';)', 'Wink', 'icon_e_wink.gif', 15, 17, 7, 1),
(8, ';-)', 'Wink', 'icon_e_wink.gif', 15, 17, 8, 1),
(9, ':wink:', 'Wink', 'icon_e_wink.gif', 15, 17, 9, 1),
(10, ':(', 'Sad', 'icon_e_sad.gif', 15, 17, 10, 1),
(11, ':-(', 'Sad', 'icon_e_sad.gif', 15, 17, 11, 1),
(12, ':sad:', 'Sad', 'icon_e_sad.gif', 15, 17, 12, 1),
(13, ':o', 'Surprised', 'icon_e_surprised.gif', 15, 17, 13, 1),
(14, ':-o', 'Surprised', 'icon_e_surprised.gif', 15, 17, 14, 1),
(15, ':eek:', 'Surprised', 'icon_e_surprised.gif', 15, 17, 15, 1),
(16, ':shock:', 'Shocked', 'icon_eek.gif', 15, 17, 16, 1),
(17, ':?', 'Confused', 'icon_e_confused.gif', 15, 17, 17, 1),
(18, ':-?', 'Confused', 'icon_e_confused.gif', 15, 17, 18, 1),
(19, ':???:', 'Confused', 'icon_e_confused.gif', 15, 17, 19, 1),
(20, '8-)', 'Cool', 'icon_cool.gif', 15, 17, 20, 1),
(21, ':cool:', 'Cool', 'icon_cool.gif', 15, 17, 21, 1),
(22, ':lol:', 'Laughing', 'icon_lol.gif', 15, 17, 22, 1),
(23, ':x', 'Mad', 'icon_mad.gif', 15, 17, 23, 1),
(24, ':-x', 'Mad', 'icon_mad.gif', 15, 17, 24, 1),
(25, ':mad:', 'Mad', 'icon_mad.gif', 15, 17, 25, 1),
(26, ':P', 'Razz', 'icon_razz.gif', 15, 17, 26, 1),
(27, ':-P', 'Razz', 'icon_razz.gif', 15, 17, 27, 1),
(28, ':razz:', 'Razz', 'icon_razz.gif', 15, 17, 28, 1),
(29, ':oops:', 'Embarrassed', 'icon_redface.gif', 15, 17, 29, 1),
(30, ':cry:', 'Crying or Very Sad', 'icon_cry.gif', 15, 17, 30, 1),
(31, ':evil:', 'Evil or Very Mad', 'icon_evil.gif', 15, 17, 31, 1),
(32, ':twisted:', 'Twisted Evil', 'icon_twisted.gif', 15, 17, 32, 1),
(33, ':roll:', 'Rolling Eyes', 'icon_rolleyes.gif', 15, 17, 33, 1),
(34, ':!:', 'Exclamation', 'icon_exclaim.gif', 15, 17, 34, 1),
(35, ':?:', 'Question', 'icon_question.gif', 15, 17, 35, 1),
(36, ':idea:', 'Idea', 'icon_idea.gif', 15, 17, 36, 1),
(37, ':arrow:', 'Arrow', 'icon_arrow.gif', 15, 17, 37, 1),
(38, ':|', 'Neutral', 'icon_neutral.gif', 15, 17, 38, 1),
(39, ':-|', 'Neutral', 'icon_neutral.gif', 15, 17, 39, 1),
(40, ':mrgreen:', 'Mr. Green', 'icon_mrgreen.gif', 15, 17, 40, 1),
(41, ':geek:', 'Geek', 'icon_e_geek.gif', 17, 17, 41, 1),
(42, ':ugeek:', 'Uber Geek', 'icon_e_ugeek.gif', 17, 18, 42, 1);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_styles`
--

CREATE TABLE `phpblun_styles` (
  `style_id` mediumint(8) UNSIGNED NOT NULL,
  `style_name` varchar(255) NOT NULL DEFAULT '',
  `style_copyright` varchar(255) NOT NULL DEFAULT '',
  `style_active` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `style_path` varchar(100) NOT NULL DEFAULT '',
  `bbcode_bitfield` varchar(255) NOT NULL DEFAULT 'kNg=',
  `style_parent_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `style_parent_tree` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_styles`
--

INSERT INTO `phpblun_styles` (`style_id`, `style_name`, `style_copyright`, `style_active`, `style_path`, `bbcode_bitfield`, `style_parent_id`, `style_parent_tree`) VALUES
(1, 'prosilver', '&copy; phpBB Limited', 0, 'prosilver', 'kNg=', 0, ''),
(7, 'Absolution', '© PlanetStyles.net - Premium phpBB3 Styles', 1, 'Absolution', '+Ng=', 1, 'prosilver');

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_teampage`
--

CREATE TABLE `phpblun_teampage` (
  `teampage_id` mediumint(8) UNSIGNED NOT NULL,
  `group_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `teampage_name` varchar(255) NOT NULL DEFAULT '',
  `teampage_position` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `teampage_parent` mediumint(8) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_teampage`
--

INSERT INTO `phpblun_teampage` (`teampage_id`, `group_id`, `teampage_name`, `teampage_position`, `teampage_parent`) VALUES
(1, 5, '', 1, 0),
(2, 4, '', 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_topics`
--

CREATE TABLE `phpblun_topics` (
  `topic_id` int(10) UNSIGNED NOT NULL,
  `forum_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `icon_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `topic_attachment` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `topic_reported` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `topic_title` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `topic_poster` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_time_limit` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_views` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `topic_status` tinyint(4) NOT NULL DEFAULT 0,
  `topic_type` tinyint(4) NOT NULL DEFAULT 0,
  `topic_first_post_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_first_poster_name` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `topic_first_poster_colour` varchar(6) NOT NULL DEFAULT '',
  `topic_last_post_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_last_poster_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_last_poster_name` varchar(255) NOT NULL DEFAULT '',
  `topic_last_poster_colour` varchar(6) NOT NULL DEFAULT '',
  `topic_last_post_subject` varchar(255) NOT NULL DEFAULT '',
  `topic_last_post_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_last_view_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_moved_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_bumped` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `topic_bumper` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `poll_title` varchar(255) NOT NULL DEFAULT '',
  `poll_start` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `poll_length` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `poll_max_options` tinyint(4) NOT NULL DEFAULT 1,
  `poll_last_vote` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `poll_vote_change` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `topic_visibility` tinyint(4) NOT NULL DEFAULT 0,
  `topic_delete_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_delete_reason` varchar(255) NOT NULL DEFAULT '',
  `topic_delete_user` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_posts_approved` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `topic_posts_unapproved` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `topic_posts_softdeleted` mediumint(8) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_topics`
--

INSERT INTO `phpblun_topics` (`topic_id`, `forum_id`, `icon_id`, `topic_attachment`, `topic_reported`, `topic_title`, `topic_poster`, `topic_time`, `topic_time_limit`, `topic_views`, `topic_status`, `topic_type`, `topic_first_post_id`, `topic_first_poster_name`, `topic_first_poster_colour`, `topic_last_post_id`, `topic_last_poster_id`, `topic_last_poster_name`, `topic_last_poster_colour`, `topic_last_post_subject`, `topic_last_post_time`, `topic_last_view_time`, `topic_moved_id`, `topic_bumped`, `topic_bumper`, `poll_title`, `poll_start`, `poll_length`, `poll_max_options`, `poll_last_vote`, `poll_vote_change`, `topic_visibility`, `topic_delete_time`, `topic_delete_reason`, `topic_delete_user`, `topic_posts_approved`, `topic_posts_unapproved`, `topic_posts_softdeleted`) VALUES
(2, 2, 0, 0, 0, 'How do keys work?', 48, 1488230378, 0, 110905, 0, 0, 2, 'Perdman', 'AA0000', 10, 57, 'robert ham', '', 'Re: How do keys work?', 1489721466, 1737737715, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 48, 4, 0, 0),
(4, 2, 0, 1, 0, 'What is &quot;Single Sheet Accounting&quot;?', 49, 1488241373, 0, 161269, 0, 0, 4, 'JobCapper Sales', '', 4, 49, 'JobCapper Sales', '', 'What is &quot;Single Sheet Accounting&quot;?', 1488241373, 1737745408, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 49, 1, 0, 0),
(5, 4, 0, 0, 0, 'Payment Sliders', 48, 1489714151, 0, 9, 0, 0, 7, 'Perdman', 'AA0000', 26, 60, 'robert hepler', '', 'Re: Payment Sliders', 1490302514, 1490302514, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 4, 0, 0),
(6, 4, 0, 0, 0, 'Finance Section', 48, 1489714594, 0, 6, 0, 0, 9, 'Perdman', 'AA0000', 9, 48, 'Perdman', 'AA0000', 'Finance Section', 1489714594, 1490276452, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(7, 4, 0, 0, 0, 'Editing/viewing deposits in finance section', 48, 1490196705, 0, 3, 0, 0, 11, 'Perdman', 'AA0000', 11, 48, 'Perdman', 'AA0000', 'Editing/viewing deposits in finance section', 1490196705, 1490276630, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(8, 4, 0, 0, 0, 'Commission defaults loading, when new job is added', 48, 1490196890, 0, 6, 0, 0, 12, 'Perdman', 'AA0000', 24, 60, 'robert hepler', '', 'Re: Commission defaults loading, when new job is added', 1490302461, 1490302493, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 3, 0, 0),
(9, 4, 0, 0, 0, 'Link from JobCapper pages to Forum', 48, 1490196993, 0, 4, 0, 0, 13, 'Perdman', 'AA0000', 25, 60, 'robert hepler', '', 'Re: Link from JobCapper pages to Forum', 1490302485, 1490302485, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 3, 0, 0),
(10, 4, 0, 0, 0, 'Site-wide filter related to dropdowns in finance', 48, 1490197254, 0, 3, 0, 0, 14, 'Perdman', 'AA0000', 14, 48, 'Perdman', 'AA0000', 'Site-wide filter related to dropdowns in finance', 1490197254, 1490216611, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(11, 4, 0, 0, 0, 'Editing Customer Payments', 48, 1490198191, 0, 6, 0, 0, 15, 'Perdman', 'AA0000', 27, 60, 'robert hepler', '', 'Re: Editing Customer Payments', 1490302545, 1490302545, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 3, 0, 0),
(12, 4, 0, 0, 0, 'Deposit form on Undeposited Funds page', 48, 1490199359, 0, 5, 0, 0, 16, 'Perdman', 'AA0000', 28, 60, 'robert hepler', '', 'Re: Deposit form on Undeposited Funds page', 1490302561, 1490302561, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 3, 0, 0),
(13, 4, 0, 0, 0, 'Search by client,job number', 48, 1490199884, 0, 3, 0, 0, 17, 'Perdman', 'AA0000', 17, 48, 'Perdman', 'AA0000', 'Search by client,job number', 1490199884, 1490275969, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(14, 4, 0, 0, 0, 'Processing Errors', 48, 1490200964, 0, 3, 0, 0, 18, 'Perdman', 'AA0000', 18, 48, 'Perdman', 'AA0000', 'Processing Errors', 1490200964, 1490275935, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(15, 4, 0, 1, 0, 'Sign-Up Issues and Recommendations', 67, 1490322820, 0, 11, 0, 0, 29, 'brad gill', '', 32, 60, 'robert@jobcapper.com', '', 'Re: Sign-Up Issues and Recommendations', 1490734716, 1491804253, 0, 0, 0, '', 0, 0, 0, 0, 0, 1, 0, '', 0, 3, 0, 0),
(16, 4, 0, 1, 0, 'Additional Website Edits Needed 3-24-17', 67, 1490406730, 0, 5, 0, 0, 30, 'brad@jobcapper.com', '', 30, 67, 'brad@jobcapper.com', '', 'Additional Website Edits Needed 3-24-17', 1490406730, 1490895925, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(17, 4, 0, 1, 0, 'Front Facing Website Mobile Issues', 67, 1490897385, 0, 5, 0, 0, 33, 'brad@jobcapper.com', '', 35, 60, 'robert@jobcapper.com', '', 'Re: Front Facing Website Mobile Issues', 1491242691, 1491804208, 0, 0, 0, '', 0, 0, 0, 0, 0, 1, 0, '', 0, 3, 0, 0),
(18, 4, 0, 1, 0, 'Brad Recommendation - Fix Action Header', 60, 1491243070, 0, 2, 0, 0, 36, 'robert@jobcapper.com', '', 36, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - Fix Action Header', 1491243070, 1491243636, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(19, 4, 0, 0, 0, 'Brad Recommendation - Hide Feature points by default, change show/hide text', 60, 1491243200, 0, 6, 0, 0, 37, 'robert@jobcapper.com', '', 71, 67, 'brad@jobcapper.com', '', 'Re: Brad Recommendation - Hide Feature points by default, change show/hide text', 1491962901, 1492083859, 0, 0, 0, '', 0, 0, 0, 0, 0, 1, 0, '', 0, 3, 0, 0),
(20, 4, 0, 0, 0, 'Brad Recommendation - Update About Us page text pt 1', 60, 1491243265, 0, 8, 0, 0, 39, 'robert@jobcapper.com', '', 69, 67, 'brad@jobcapper.com', '', 'Re: Brad Recommendation - Update About Us page text pt 1', 1491804182, 1492083861, 0, 0, 0, '', 0, 0, 0, 0, 0, 1, 0, '', 0, 3, 0, 0),
(21, 4, 0, 0, 0, 'Brad Recommendation - Update About Us page text pt 2', 60, 1491243344, 0, 4, 0, 0, 41, 'robert@jobcapper.com', '', 41, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - Update About Us page text pt 2', 1491243344, 1491243639, 0, 0, 0, '', 0, 0, 0, 0, 0, 1, 0, '', 0, 1, 0, 0),
(22, 4, 0, 0, 0, 'Brad Recommendation - Update signup page text pt 1', 60, 1491243573, 0, 1, 0, 0, 42, 'robert@jobcapper.com', '', 42, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - Update signup page text pt 1', 1491243573, 1491243574, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(23, 4, 0, 0, 0, 'Brad Recommendation - Update signup page text pt 2', 60, 1491243621, 0, 2, 0, 0, 43, 'robert@jobcapper.com', '', 43, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - Update signup page text pt 2', 1491243621, 1491243995, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(24, 4, 0, 0, 0, 'Brad Recommendation - Link Contact link on signup page to base', 60, 1491243751, 0, 4, 0, 0, 44, 'robert@jobcapper.com', '', 46, 60, 'robert@jobcapper.com', '', 'Re: Brad Recommendation - Link Contact link on signup page to base', 1491243853, 1491804014, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 3, 0, 0),
(25, 4, 0, 1, 0, 'Brad Recommendation - signup field matching email error', 60, 1491243989, 0, 1, 0, 0, 47, 'robert@jobcapper.com', '', 47, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - signup field matching email error', 1491243989, 1491243989, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(26, 4, 0, 1, 0, 'Brad Recommendation - Reduce logo size in verification email by 50%', 60, 1491244100, 0, 1, 0, 0, 48, 'robert@jobcapper.com', '', 48, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - Reduce logo size in verification email by 50%', 1491244100, 1491244100, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(27, 4, 0, 0, 0, 'Brad Recommendation - Pricing and signup step 4 text changes', 60, 1491244192, 0, 3, 0, 0, 49, 'robert@jobcapper.com', '', 49, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - Pricing and signup step 4 text changes', 1491244192, 1491244590, 0, 0, 0, '', 0, 0, 0, 0, 0, 1, 0, '', 0, 1, 0, 0),
(28, 4, 0, 1, 0, 'Brad Recommendation - Account is active error if you close browser and reopen on step x', 60, 1491244306, 0, 6, 0, 0, 50, 'robert@jobcapper.com', '', 50, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - Account is active error if you close browser and reopen on step x', 1491244306, 1491244589, 0, 0, 0, '', 0, 0, 0, 0, 0, 1, 0, '', 0, 1, 0, 0),
(29, 4, 0, 1, 0, 'Brad Recommendation - Signup step 4 text changes and name not dynamic', 60, 1491244474, 0, 3, 0, 0, 51, 'robert@jobcapper.com', '', 51, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - Signup step 4 text changes and name not dynamic', 1491244474, 1491244602, 0, 0, 0, '', 0, 0, 0, 0, 0, 1, 0, '', 0, 1, 0, 0),
(30, 4, 0, 1, 0, 'Brad Recommendation - Fix Action Header', 60, 1491244584, 0, 2, 0, 0, 52, 'robert@jobcapper.com', '', 52, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - Fix Action Header', 1491244584, 1491244587, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(31, 4, 0, 0, 0, 'Brad Recommendation - Update copyright in footer to 2017(from 2016)', 60, 1491244650, 0, 2, 0, 0, 53, 'robert@jobcapper.com', '', 53, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - Update copyright in footer to 2017(from 2016)', 1491244650, 1491245083, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(32, 4, 0, 0, 0, 'Brad Recommendation - Update Feedback button', 60, 1491244682, 0, 1, 0, 0, 54, 'robert@jobcapper.com', '', 54, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - Update Feedback button', 1491244682, 1491244682, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(33, 4, 0, 0, 0, 'Brad Recommendation - Profile edit area small and placeholder for Biography', 60, 1491244751, 0, 1, 0, 0, 55, 'robert@jobcapper.com', '', 55, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - Profile edit area small and placeholder for Biography', 1491244751, 1491244751, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(34, 4, 0, 0, 0, 'Brad Recommendation - Profile setup - no need to reconfirm email', 60, 1491244811, 0, 7, 0, 0, 56, 'robert@jobcapper.com', '', 68, 67, 'brad@jobcapper.com', '', 'Re: Brad Recommendation - Profile setup - no need to reconfirm email', 1491803993, 1492083862, 0, 0, 0, '', 0, 0, 0, 0, 0, 1, 0, '', 0, 3, 0, 0),
(35, 4, 0, 0, 0, 'Brad Recommendation - Profile setup text changes', 60, 1491244938, 0, 2, 0, 0, 58, 'robert@jobcapper.com', '', 58, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - Profile setup text changes', 1491244938, 1491244951, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0),
(36, 4, 0, 1, 0, 'Brad Recommendation - No need for filter box nor free user to cancel plan', 60, 1491245054, 0, 2, 0, 0, 59, 'robert@jobcapper.com', '', 59, 60, 'robert@jobcapper.com', '', 'Brad Recommendation - No need for filter box nor free user to cancel plan', 1491245054, 1491245069, 0, 0, 0, '', 0, 0, 0, 0, 0, 1, 0, '', 0, 1, 0, 0),
(37, 4, 0, 0, 0, 'Brad Recommendation - Start build to start at 1.0', 60, 1491245119, 0, 8, 0, 0, 60, 'robert@jobcapper.com', '', 67, 67, 'brad@jobcapper.com', '', 'Re: Brad Recommendation - Start build to start at 1.0', 1491803711, 1492083864, 0, 0, 0, '', 0, 0, 0, 0, 0, 1, 0, '', 0, 3, 0, 0),
(38, 4, 0, 0, 0, 'Trade Specific Marketing', 67, 1491276797, 0, 6, 0, 0, 62, 'brad@jobcapper.com', '', 66, 67, 'brad@jobcapper.com', '', 'Re: Trade Specific Marketing', 1491803637, 1492083866, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 3, 0, 0),
(39, 4, 0, 0, 0, 'Animated Video', 67, 1491301405, 0, 5, 0, 0, 63, 'brad@jobcapper.com', '', 65, 60, 'robert@jobcapper.com', '', 'Re: Animated Video', 1491463166, 1491962837, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 2, 0, 0),
(40, 4, 0, 0, 0, 'Link To 1st Tier Mobile Edits', 67, 1491804552, 0, 8, 0, 0, 70, 'brad@jobcapper.com', '', 70, 67, 'brad@jobcapper.com', '', 'Link To 1st Tier Mobile Edits', 1491804552, 1492083860, 0, 0, 0, '', 0, 0, 0, 0, 0, 1, 0, '', 0, 1, 0, 0),
(41, 2, 0, 0, 0, 'test', 82, 1513143589, 0, 204108, 0, 0, 72, 'testseller51+2@gmail.com', '', 72, 82, 'testseller51+2@gmail.com', '', 'test', 1513143589, 1737991682, 0, 0, 0, '', 0, 0, 1, 0, 0, 1, 0, '', 0, 1, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_topics_posted`
--

CREATE TABLE `phpblun_topics_posted` (
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_posted` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_topics_track`
--

CREATE TABLE `phpblun_topics_track` (
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `topic_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `forum_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `mark_time` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_topics_watch`
--

CREATE TABLE `phpblun_topics_watch` (
  `topic_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `notify_status` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_users`
--

CREATE TABLE `phpblun_users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `user_type` tinyint(4) NOT NULL DEFAULT 0,
  `group_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 3,
  `user_permissions` mediumtext NOT NULL,
  `user_perm_from` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `user_ip` varchar(40) NOT NULL DEFAULT '',
  `user_regdate` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `username` varchar(255) NOT NULL DEFAULT '',
  `username_clean` varchar(255) NOT NULL DEFAULT '',
  `user_password` varchar(255) NOT NULL DEFAULT '',
  `user_passchg` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_email` varchar(100) NOT NULL DEFAULT '',
  `user_email_hash` bigint(20) NOT NULL DEFAULT 0,
  `user_birthday` varchar(10) NOT NULL DEFAULT '',
  `user_lastvisit` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_lastmark` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_lastpost_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_lastpage` varchar(200) NOT NULL DEFAULT '',
  `user_last_confirm_key` varchar(10) NOT NULL DEFAULT '',
  `user_last_search` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_warnings` tinyint(4) NOT NULL DEFAULT 0,
  `user_last_warning` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_login_attempts` tinyint(4) NOT NULL DEFAULT 0,
  `user_inactive_reason` tinyint(4) NOT NULL DEFAULT 0,
  `user_inactive_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_posts` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `user_lang` varchar(30) NOT NULL DEFAULT '',
  `user_timezone` varchar(100) NOT NULL DEFAULT '',
  `user_dateformat` varchar(64) NOT NULL DEFAULT 'd M Y H:i',
  `user_style` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `user_rank` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `user_colour` varchar(6) NOT NULL DEFAULT '',
  `user_new_privmsg` int(11) NOT NULL DEFAULT 0,
  `user_unread_privmsg` int(11) NOT NULL DEFAULT 0,
  `user_last_privmsg` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_message_rules` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `user_full_folder` int(11) NOT NULL DEFAULT -3,
  `user_emailtime` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_topic_show_days` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `user_topic_sortby_type` varchar(1) NOT NULL DEFAULT 't',
  `user_topic_sortby_dir` varchar(1) NOT NULL DEFAULT 'd',
  `user_post_show_days` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `user_post_sortby_type` varchar(1) NOT NULL DEFAULT 't',
  `user_post_sortby_dir` varchar(1) NOT NULL DEFAULT 'a',
  `user_notify` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `user_notify_pm` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `user_notify_type` tinyint(4) NOT NULL DEFAULT 0,
  `user_allow_pm` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `user_allow_viewonline` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `user_allow_viewemail` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `user_allow_massemail` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `user_options` int(10) UNSIGNED NOT NULL DEFAULT 230271,
  `user_avatar` varchar(255) NOT NULL DEFAULT '',
  `user_avatar_type` varchar(255) NOT NULL DEFAULT '',
  `user_avatar_width` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `user_avatar_height` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `user_sig` mediumtext NOT NULL,
  `user_sig_bbcode_uid` varchar(8) NOT NULL DEFAULT '',
  `user_sig_bbcode_bitfield` varchar(255) NOT NULL DEFAULT '',
  `user_jabber` varchar(255) NOT NULL DEFAULT '',
  `user_actkey` varchar(32) NOT NULL DEFAULT '',
  `user_newpasswd` varchar(255) NOT NULL DEFAULT '',
  `user_form_salt` varchar(32) NOT NULL DEFAULT '',
  `user_new` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `user_reminded` tinyint(4) NOT NULL DEFAULT 0,
  `user_reminded_time` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `website_user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_users`
--

INSERT INTO `phpblun_users` (`user_id`, `user_type`, `group_id`, `user_permissions`, `user_perm_from`, `user_ip`, `user_regdate`, `username`, `username_clean`, `user_password`, `user_passchg`, `user_email`, `user_email_hash`, `user_birthday`, `user_lastvisit`, `user_lastmark`, `user_lastpost_time`, `user_lastpage`, `user_last_confirm_key`, `user_last_search`, `user_warnings`, `user_last_warning`, `user_login_attempts`, `user_inactive_reason`, `user_inactive_time`, `user_posts`, `user_lang`, `user_timezone`, `user_dateformat`, `user_style`, `user_rank`, `user_colour`, `user_new_privmsg`, `user_unread_privmsg`, `user_last_privmsg`, `user_message_rules`, `user_full_folder`, `user_emailtime`, `user_topic_show_days`, `user_topic_sortby_type`, `user_topic_sortby_dir`, `user_post_show_days`, `user_post_sortby_type`, `user_post_sortby_dir`, `user_notify`, `user_notify_pm`, `user_notify_type`, `user_allow_pm`, `user_allow_viewonline`, `user_allow_viewemail`, `user_allow_massemail`, `user_options`, `user_avatar`, `user_avatar_type`, `user_avatar_width`, `user_avatar_height`, `user_sig`, `user_sig_bbcode_uid`, `user_sig_bbcode_bitfield`, `user_jabber`, `user_actkey`, `user_newpasswd`, `user_form_salt`, `user_new`, `user_reminded`, `user_reminded_time`, `website_user_id`) VALUES
(6, 0, 2, '', 0, '', 1743099234, 'danginishit114@gmail.com', 'danginishit114@gmail.com', '$2y$10$i0VCdSILzT8ayQkMQsrfS.CJunlX1MW7MJ.U9XvRXyLby0B0mnHmO', 1743099234, 'danginishit114@gmail.com', 62352810024, '', 1744542104, 1743099234, 0, '../index.php/login', '', 0, 0, 0, 0, 0, 0, 0, 'bg', '0', 'D M d, Y g:i a', 7, 0, '', 0, 0, 0, 0, -3, 0, 0, 't', 'd', 0, 't', 'a', 0, 1, 0, 1, 1, 1, 1, 230271, '', '', 0, 0, '', '', '', '', '', '', '5cf992ca7d7979a6', 0, 0, 0, NULL),
(7, 0, 2, '', 0, '', 1744548949, 'test2@yopmail.com', 'test2@yopmail.com', '$2y$10$SN/hUxZvKqiYUvq7uhtYF.JkQc6gI0R4HRSK/kztvHw.mui4e/YNC', 1744548949, 'test2@yopmail.com', 304946657317, '', 0, 1744548949, 0, '', '', 0, 0, 0, 0, 0, 0, 0, 'bg', '0', 'D M d, Y g:i a', 7, 0, '', 0, 0, 0, 0, -3, 0, 0, 't', 'd', 0, 't', 'a', 0, 1, 0, 1, 1, 1, 1, 230271, '', '', 0, 0, '', '', '', '', '', '', '1ed31252f26f15a5', 0, 0, 0, 13),
(8, 0, 2, '', 0, '', 1744553174, 'test3@gmail.com', 'test3@gmail.com', '$2y$10$QWOjPm0jg2w5/wTgK/N0UegJ05xrT0emHjuduSwxAfZ4mKc1c4k9e', 1744553174, 'test3@gmail.com', 286495548915, '', 0, 1744553174, 0, '', '', 0, 0, 0, 0, 0, 0, 0, 'bg', '0', 'D M d, Y g:i a', 7, 0, '', 0, 0, 0, 0, -3, 0, 0, 't', 'd', 0, 't', 'a', 0, 1, 0, 1, 1, 1, 1, 230271, '', '', 0, 0, '', '', '', '', '', '', '48cc6e26841a1531', 0, 0, 0, 14),
(9, 0, 2, '', 0, '', 1744553584, 'test4@gmail.com', 'test4@gmail.com', '$2y$10$c0go72v500DMph6AIU4yZ.QKH5BmVAAZGutYutzx0VBvCoAE5wsTy', 1744553584, 'test4@gmail.com', 221412297815, '', 0, 1744553584, 0, '', '', 0, 0, 0, 0, 0, 0, 0, 'bg', '0', 'D M d, Y g:i a', 7, 0, '', 0, 0, 0, 0, -3, 0, 0, 't', 'd', 0, 't', 'a', 0, 1, 0, 1, 1, 1, 1, 230271, '', '', 0, 0, '', '', '', '', '', '', '7add967263197186', 0, 0, 0, 15),
(10, 0, 2, '', 0, '', 1744651637, 'nishit123@gmail.com', 'nishit123@gmail.com', '$2y$10$ZYMOWP3NtaJOmDgFozSDbOnQ/MGZdZ/1K/I.DJHexRfUZjhXa2h5a', 1744651637, 'nishit123@gmail.com', 206384932019, '', 0, 1744651637, 0, '', '', 0, 0, 0, 0, 0, 0, 0, 'bg', '0', 'D M d, Y g:i a', 7, 0, '', 0, 0, 0, 0, -3, 0, 0, 't', 'd', 0, 't', 'a', 0, 1, 0, 1, 1, 1, 1, 230271, '', '', 0, 0, '', '', '', '', '', '', '579efae47d4c9a07', 0, 0, 0, 16),
(11, 0, 2, '', 0, '', 1747974400, 'sruiz@alumni.stanford.edu', 'sruiz@alumni.stanford.edu', '$2y$10$9H2LNwK4gaqW.1fAbA2k8.HCAKrtyKB9O0KtbKfxNVQzETFY.VTbe', 1747974400, 'sruiz@alumni.stanford.edu', 278832687625, '', 0, 1747974400, 0, '', '', 0, 0, 0, 0, 0, 0, 0, 'bg', '0', 'D M d, Y g:i a', 7, 0, '', 0, 0, 0, 0, -3, 0, 0, 't', 'd', 0, 't', 'a', 0, 1, 0, 1, 1, 1, 1, 230271, '', '', 0, 0, '', '', '', '', '', '', 'b6be419923030f69', 0, 0, 0, 19),
(12, 0, 2, '', 0, '', 1748182755, 'serge@commodity-watch.com', 'serge@commodity-watch.com', '$2y$10$b2Mk/GSLA/zoFG136v3iPuOOcQN9olVYyvVxPRC6CtheE1hkkb5mG', 1748182755, 'serge@commodity-watch.com', 158839884325, '', 0, 1748182755, 0, '', '', 0, 0, 0, 0, 0, 0, 0, 'bg', '0', 'D M d, Y g:i a', 7, 0, '', 0, 0, 0, 0, -3, 0, 0, 't', 'd', 0, 't', 'a', 0, 1, 0, 1, 1, 1, 1, 230271, '', '', 0, 0, '', '', '', '', '', '', 'db4674e5eeb876b0', 0, 0, 0, 20);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_user_group`
--

CREATE TABLE `phpblun_user_group` (
  `group_id` mediumint(8) UNSIGNED NOT NULL DEFAULT 0,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `group_leader` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `user_pending` tinyint(3) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_user_group`
--

INSERT INTO `phpblun_user_group` (`group_id`, `user_id`, `group_leader`, `user_pending`) VALUES
(2, 1, 0, 0),
(2, 2, 0, 0),
(2, 3, 0, 0),
(2, 4, 0, 0),
(2, 5, 0, 0),
(2, 6, 0, 0),
(2, 7, 0, 0),
(2, 8, 0, 0),
(2, 9, 0, 0),
(2, 10, 0, 0),
(2, 11, 0, 0),
(2, 12, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_user_notifications`
--

CREATE TABLE `phpblun_user_notifications` (
  `item_type` varchar(255) NOT NULL DEFAULT '',
  `item_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `method` varchar(255) NOT NULL DEFAULT '',
  `notify` tinyint(3) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `phpblun_user_notifications`
--

INSERT INTO `phpblun_user_notifications` (`item_type`, `item_id`, `user_id`, `method`, `notify`) VALUES
('notification.type.post', 0, 1, 'notification.method.email', 1),
('notification.type.topic', 0, 1, 'notification.method.email', 1),
('notification.type.post', 0, 2, 'notification.method.email', 1),
('notification.type.topic', 0, 2, 'notification.method.email', 1),
('notification.type.post', 0, 3, 'notification.method.email', 1),
('notification.type.topic', 0, 3, 'notification.method.email', 1),
('notification.type.post', 0, 4, 'notification.method.email', 1),
('notification.type.topic', 0, 4, 'notification.method.email', 1),
('notification.type.post', 0, 5, 'notification.method.email', 1),
('notification.type.topic', 0, 5, 'notification.method.email', 1),
('notification.type.post', 0, 6, 'notification.method.email', 1),
('notification.type.topic', 0, 6, 'notification.method.email', 1),
('notification.type.post', 0, 7, 'notification.method.email', 1),
('notification.type.topic', 0, 7, 'notification.method.email', 1),
('notification.type.post', 0, 8, 'notification.method.email', 1),
('notification.type.topic', 0, 8, 'notification.method.email', 1),
('notification.type.post', 0, 9, 'notification.method.email', 1),
('notification.type.topic', 0, 9, 'notification.method.email', 1),
('notification.type.post', 0, 10, 'notification.method.email', 1),
('notification.type.topic', 0, 10, 'notification.method.email', 1),
('notification.type.post', 0, 11, 'notification.method.email', 1),
('notification.type.topic', 0, 11, 'notification.method.email', 1),
('notification.type.post', 0, 12, 'notification.method.email', 1),
('notification.type.topic', 0, 12, 'notification.method.email', 1);

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_warnings`
--

CREATE TABLE `phpblun_warnings` (
  `warning_id` mediumint(8) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `post_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `log_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `warning_time` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_words`
--

CREATE TABLE `phpblun_words` (
  `word_id` int(10) UNSIGNED NOT NULL,
  `word` varchar(255) NOT NULL DEFAULT '',
  `replacement` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `phpblun_zebra`
--

CREATE TABLE `phpblun_zebra` (
  `user_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `zebra_id` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `friend` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `foe` tinyint(3) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `phpblun_acl_groups`
--
ALTER TABLE `phpblun_acl_groups`
  ADD KEY `group_id` (`group_id`),
  ADD KEY `auth_opt_id` (`auth_option_id`),
  ADD KEY `auth_role_id` (`auth_role_id`);

--
-- Indexes for table `phpblun_acl_options`
--
ALTER TABLE `phpblun_acl_options`
  ADD PRIMARY KEY (`auth_option_id`),
  ADD UNIQUE KEY `auth_option` (`auth_option`);

--
-- Indexes for table `phpblun_acl_roles`
--
ALTER TABLE `phpblun_acl_roles`
  ADD PRIMARY KEY (`role_id`),
  ADD KEY `role_type` (`role_type`),
  ADD KEY `role_order` (`role_order`);

--
-- Indexes for table `phpblun_acl_roles_data`
--
ALTER TABLE `phpblun_acl_roles_data`
  ADD PRIMARY KEY (`role_id`,`auth_option_id`),
  ADD KEY `ath_op_id` (`auth_option_id`);

--
-- Indexes for table `phpblun_acl_users`
--
ALTER TABLE `phpblun_acl_users`
  ADD KEY `user_id` (`user_id`),
  ADD KEY `auth_option_id` (`auth_option_id`),
  ADD KEY `auth_role_id` (`auth_role_id`);

--
-- Indexes for table `phpblun_attachments`
--
ALTER TABLE `phpblun_attachments`
  ADD PRIMARY KEY (`attach_id`),
  ADD KEY `filetime` (`filetime`),
  ADD KEY `post_msg_id` (`post_msg_id`),
  ADD KEY `topic_id` (`topic_id`),
  ADD KEY `poster_id` (`poster_id`),
  ADD KEY `is_orphan` (`is_orphan`);

--
-- Indexes for table `phpblun_banlist`
--
ALTER TABLE `phpblun_banlist`
  ADD PRIMARY KEY (`ban_id`),
  ADD KEY `ban_end` (`ban_end`),
  ADD KEY `ban_user` (`ban_userid`,`ban_exclude`),
  ADD KEY `ban_email` (`ban_email`,`ban_exclude`),
  ADD KEY `ban_ip` (`ban_ip`,`ban_exclude`);

--
-- Indexes for table `phpblun_bbcodes`
--
ALTER TABLE `phpblun_bbcodes`
  ADD PRIMARY KEY (`bbcode_id`),
  ADD KEY `display_on_post` (`display_on_posting`);

--
-- Indexes for table `phpblun_bookmarks`
--
ALTER TABLE `phpblun_bookmarks`
  ADD PRIMARY KEY (`topic_id`,`user_id`);

--
-- Indexes for table `phpblun_bots`
--
ALTER TABLE `phpblun_bots`
  ADD PRIMARY KEY (`bot_id`),
  ADD KEY `bot_active` (`bot_active`);

--
-- Indexes for table `phpblun_config`
--
ALTER TABLE `phpblun_config`
  ADD PRIMARY KEY (`config_name`),
  ADD KEY `is_dynamic` (`is_dynamic`);

--
-- Indexes for table `phpblun_config_text`
--
ALTER TABLE `phpblun_config_text`
  ADD PRIMARY KEY (`config_name`);

--
-- Indexes for table `phpblun_confirm`
--
ALTER TABLE `phpblun_confirm`
  ADD PRIMARY KEY (`session_id`,`confirm_id`),
  ADD KEY `confirm_type` (`confirm_type`);

--
-- Indexes for table `phpblun_disallow`
--
ALTER TABLE `phpblun_disallow`
  ADD PRIMARY KEY (`disallow_id`);

--
-- Indexes for table `phpblun_drafts`
--
ALTER TABLE `phpblun_drafts`
  ADD PRIMARY KEY (`draft_id`),
  ADD KEY `save_time` (`save_time`);

--
-- Indexes for table `phpblun_ext`
--
ALTER TABLE `phpblun_ext`
  ADD UNIQUE KEY `ext_name` (`ext_name`);

--
-- Indexes for table `phpblun_extensions`
--
ALTER TABLE `phpblun_extensions`
  ADD PRIMARY KEY (`extension_id`);

--
-- Indexes for table `phpblun_extension_groups`
--
ALTER TABLE `phpblun_extension_groups`
  ADD PRIMARY KEY (`group_id`);

--
-- Indexes for table `phpblun_forums`
--
ALTER TABLE `phpblun_forums`
  ADD PRIMARY KEY (`forum_id`),
  ADD KEY `left_right_id` (`left_id`,`right_id`),
  ADD KEY `forum_lastpost_id` (`forum_last_post_id`);

--
-- Indexes for table `phpblun_forums_access`
--
ALTER TABLE `phpblun_forums_access`
  ADD PRIMARY KEY (`forum_id`,`user_id`,`session_id`);

--
-- Indexes for table `phpblun_forums_track`
--
ALTER TABLE `phpblun_forums_track`
  ADD PRIMARY KEY (`user_id`,`forum_id`);

--
-- Indexes for table `phpblun_forums_watch`
--
ALTER TABLE `phpblun_forums_watch`
  ADD KEY `forum_id` (`forum_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `notify_stat` (`notify_status`);

--
-- Indexes for table `phpblun_groups`
--
ALTER TABLE `phpblun_groups`
  ADD PRIMARY KEY (`group_id`),
  ADD KEY `group_legend_name` (`group_legend`,`group_name`);

--
-- Indexes for table `phpblun_icons`
--
ALTER TABLE `phpblun_icons`
  ADD PRIMARY KEY (`icons_id`),
  ADD KEY `display_on_posting` (`display_on_posting`);

--
-- Indexes for table `phpblun_lang`
--
ALTER TABLE `phpblun_lang`
  ADD PRIMARY KEY (`lang_id`),
  ADD KEY `lang_iso` (`lang_iso`);

--
-- Indexes for table `phpblun_log`
--
ALTER TABLE `phpblun_log`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `log_type` (`log_type`),
  ADD KEY `forum_id` (`forum_id`),
  ADD KEY `topic_id` (`topic_id`),
  ADD KEY `reportee_id` (`reportee_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `log_time` (`log_time`);

--
-- Indexes for table `phpblun_login_attempts`
--
ALTER TABLE `phpblun_login_attempts`
  ADD KEY `att_ip` (`attempt_ip`,`attempt_time`),
  ADD KEY `att_for` (`attempt_forwarded_for`,`attempt_time`),
  ADD KEY `att_time` (`attempt_time`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `phpblun_migrations`
--
ALTER TABLE `phpblun_migrations`
  ADD PRIMARY KEY (`migration_name`);

--
-- Indexes for table `phpblun_moderator_cache`
--
ALTER TABLE `phpblun_moderator_cache`
  ADD KEY `disp_idx` (`display_on_index`),
  ADD KEY `forum_id` (`forum_id`);

--
-- Indexes for table `phpblun_modules`
--
ALTER TABLE `phpblun_modules`
  ADD PRIMARY KEY (`module_id`),
  ADD KEY `left_right_id` (`left_id`,`right_id`),
  ADD KEY `module_enabled` (`module_enabled`),
  ADD KEY `class_left_id` (`module_class`,`left_id`);

--
-- Indexes for table `phpblun_notifications`
--
ALTER TABLE `phpblun_notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `item_ident` (`notification_type_id`,`item_id`),
  ADD KEY `user` (`user_id`,`notification_read`);

--
-- Indexes for table `phpblun_notification_types`
--
ALTER TABLE `phpblun_notification_types`
  ADD PRIMARY KEY (`notification_type_id`),
  ADD UNIQUE KEY `type` (`notification_type_name`);

--
-- Indexes for table `phpblun_oauth_accounts`
--
ALTER TABLE `phpblun_oauth_accounts`
  ADD PRIMARY KEY (`user_id`,`provider`);

--
-- Indexes for table `phpblun_oauth_states`
--
ALTER TABLE `phpblun_oauth_states`
  ADD KEY `user_id` (`user_id`),
  ADD KEY `provider` (`provider`);

--
-- Indexes for table `phpblun_oauth_tokens`
--
ALTER TABLE `phpblun_oauth_tokens`
  ADD KEY `user_id` (`user_id`),
  ADD KEY `provider` (`provider`);

--
-- Indexes for table `phpblun_poll_options`
--
ALTER TABLE `phpblun_poll_options`
  ADD KEY `poll_opt_id` (`poll_option_id`),
  ADD KEY `topic_id` (`topic_id`);

--
-- Indexes for table `phpblun_poll_votes`
--
ALTER TABLE `phpblun_poll_votes`
  ADD KEY `topic_id` (`topic_id`),
  ADD KEY `vote_user_id` (`vote_user_id`),
  ADD KEY `vote_user_ip` (`vote_user_ip`);

--
-- Indexes for table `phpblun_posts`
--
ALTER TABLE `phpblun_posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `forum_id` (`forum_id`),
  ADD KEY `topic_id` (`topic_id`),
  ADD KEY `poster_ip` (`poster_ip`),
  ADD KEY `poster_id` (`poster_id`),
  ADD KEY `tid_post_time` (`topic_id`,`post_time`),
  ADD KEY `post_username` (`post_username`),
  ADD KEY `post_visibility` (`post_visibility`);

--
-- Indexes for table `phpblun_privmsgs`
--
ALTER TABLE `phpblun_privmsgs`
  ADD PRIMARY KEY (`msg_id`),
  ADD KEY `author_ip` (`author_ip`),
  ADD KEY `message_time` (`message_time`),
  ADD KEY `author_id` (`author_id`),
  ADD KEY `root_level` (`root_level`);

--
-- Indexes for table `phpblun_privmsgs_folder`
--
ALTER TABLE `phpblun_privmsgs_folder`
  ADD PRIMARY KEY (`folder_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `phpblun_privmsgs_rules`
--
ALTER TABLE `phpblun_privmsgs_rules`
  ADD PRIMARY KEY (`rule_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `phpblun_privmsgs_to`
--
ALTER TABLE `phpblun_privmsgs_to`
  ADD KEY `msg_id` (`msg_id`),
  ADD KEY `author_id` (`author_id`),
  ADD KEY `usr_flder_id` (`user_id`,`folder_id`);

--
-- Indexes for table `phpblun_profile_fields`
--
ALTER TABLE `phpblun_profile_fields`
  ADD PRIMARY KEY (`field_id`),
  ADD KEY `fld_type` (`field_type`),
  ADD KEY `fld_ordr` (`field_order`);

--
-- Indexes for table `phpblun_profile_fields_data`
--
ALTER TABLE `phpblun_profile_fields_data`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `phpblun_profile_fields_lang`
--
ALTER TABLE `phpblun_profile_fields_lang`
  ADD PRIMARY KEY (`field_id`,`lang_id`,`option_id`);

--
-- Indexes for table `phpblun_profile_lang`
--
ALTER TABLE `phpblun_profile_lang`
  ADD PRIMARY KEY (`field_id`,`lang_id`);

--
-- Indexes for table `phpblun_ranks`
--
ALTER TABLE `phpblun_ranks`
  ADD PRIMARY KEY (`rank_id`);

--
-- Indexes for table `phpblun_reports`
--
ALTER TABLE `phpblun_reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `pm_id` (`pm_id`);

--
-- Indexes for table `phpblun_reports_reasons`
--
ALTER TABLE `phpblun_reports_reasons`
  ADD PRIMARY KEY (`reason_id`);

--
-- Indexes for table `phpblun_search_results`
--
ALTER TABLE `phpblun_search_results`
  ADD PRIMARY KEY (`search_key`);

--
-- Indexes for table `phpblun_search_wordlist`
--
ALTER TABLE `phpblun_search_wordlist`
  ADD PRIMARY KEY (`word_id`),
  ADD UNIQUE KEY `wrd_txt` (`word_text`),
  ADD KEY `wrd_cnt` (`word_count`);

--
-- Indexes for table `phpblun_search_wordmatch`
--
ALTER TABLE `phpblun_search_wordmatch`
  ADD UNIQUE KEY `un_mtch` (`word_id`,`post_id`,`title_match`),
  ADD KEY `word_id` (`word_id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indexes for table `phpblun_sessions`
--
ALTER TABLE `phpblun_sessions`
  ADD PRIMARY KEY (`session_id`),
  ADD KEY `session_time` (`session_time`),
  ADD KEY `session_user_id` (`session_user_id`),
  ADD KEY `session_fid` (`session_forum_id`);

--
-- Indexes for table `phpblun_sessions_keys`
--
ALTER TABLE `phpblun_sessions_keys`
  ADD PRIMARY KEY (`key_id`,`user_id`),
  ADD KEY `last_login` (`last_login`);

--
-- Indexes for table `phpblun_sitelist`
--
ALTER TABLE `phpblun_sitelist`
  ADD PRIMARY KEY (`site_id`);

--
-- Indexes for table `phpblun_smilies`
--
ALTER TABLE `phpblun_smilies`
  ADD PRIMARY KEY (`smiley_id`),
  ADD KEY `display_on_post` (`display_on_posting`);

--
-- Indexes for table `phpblun_styles`
--
ALTER TABLE `phpblun_styles`
  ADD PRIMARY KEY (`style_id`),
  ADD UNIQUE KEY `style_name` (`style_name`);

--
-- Indexes for table `phpblun_teampage`
--
ALTER TABLE `phpblun_teampage`
  ADD PRIMARY KEY (`teampage_id`);

--
-- Indexes for table `phpblun_topics`
--
ALTER TABLE `phpblun_topics`
  ADD PRIMARY KEY (`topic_id`),
  ADD KEY `forum_id` (`forum_id`),
  ADD KEY `forum_id_type` (`forum_id`,`topic_type`),
  ADD KEY `last_post_time` (`topic_last_post_time`),
  ADD KEY `fid_time_moved` (`forum_id`,`topic_last_post_time`,`topic_moved_id`),
  ADD KEY `topic_visibility` (`topic_visibility`),
  ADD KEY `forum_vis_last` (`forum_id`,`topic_visibility`,`topic_last_post_id`);

--
-- Indexes for table `phpblun_topics_posted`
--
ALTER TABLE `phpblun_topics_posted`
  ADD PRIMARY KEY (`user_id`,`topic_id`);

--
-- Indexes for table `phpblun_topics_track`
--
ALTER TABLE `phpblun_topics_track`
  ADD PRIMARY KEY (`user_id`,`topic_id`),
  ADD KEY `forum_id` (`forum_id`),
  ADD KEY `topic_id` (`topic_id`);

--
-- Indexes for table `phpblun_topics_watch`
--
ALTER TABLE `phpblun_topics_watch`
  ADD KEY `topic_id` (`topic_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `notify_stat` (`notify_status`);

--
-- Indexes for table `phpblun_users`
--
ALTER TABLE `phpblun_users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username_clean` (`username_clean`),
  ADD KEY `user_birthday` (`user_birthday`),
  ADD KEY `user_email_hash` (`user_email_hash`),
  ADD KEY `user_type` (`user_type`),
  ADD KEY `website_user_id` (`website_user_id`);

--
-- Indexes for table `phpblun_user_group`
--
ALTER TABLE `phpblun_user_group`
  ADD KEY `group_id` (`group_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `group_leader` (`group_leader`);

--
-- Indexes for table `phpblun_warnings`
--
ALTER TABLE `phpblun_warnings`
  ADD PRIMARY KEY (`warning_id`);

--
-- Indexes for table `phpblun_words`
--
ALTER TABLE `phpblun_words`
  ADD PRIMARY KEY (`word_id`);

--
-- Indexes for table `phpblun_zebra`
--
ALTER TABLE `phpblun_zebra`
  ADD PRIMARY KEY (`user_id`,`zebra_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `phpblun_acl_options`
--
ALTER TABLE `phpblun_acl_options`
  MODIFY `auth_option_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- AUTO_INCREMENT for table `phpblun_acl_roles`
--
ALTER TABLE `phpblun_acl_roles`
  MODIFY `role_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `phpblun_attachments`
--
ALTER TABLE `phpblun_attachments`
  MODIFY `attach_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `phpblun_banlist`
--
ALTER TABLE `phpblun_banlist`
  MODIFY `ban_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phpblun_bots`
--
ALTER TABLE `phpblun_bots`
  MODIFY `bot_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phpblun_disallow`
--
ALTER TABLE `phpblun_disallow`
  MODIFY `disallow_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phpblun_drafts`
--
ALTER TABLE `phpblun_drafts`
  MODIFY `draft_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phpblun_extensions`
--
ALTER TABLE `phpblun_extensions`
  MODIFY `extension_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `phpblun_extension_groups`
--
ALTER TABLE `phpblun_extension_groups`
  MODIFY `group_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `phpblun_forums`
--
ALTER TABLE `phpblun_forums`
  MODIFY `forum_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `phpblun_groups`
--
ALTER TABLE `phpblun_groups`
  MODIFY `group_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `phpblun_icons`
--
ALTER TABLE `phpblun_icons`
  MODIFY `icons_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `phpblun_lang`
--
ALTER TABLE `phpblun_lang`
  MODIFY `lang_id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `phpblun_log`
--
ALTER TABLE `phpblun_log`
  MODIFY `log_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phpblun_modules`
--
ALTER TABLE `phpblun_modules`
  MODIFY `module_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=208;

--
-- AUTO_INCREMENT for table `phpblun_notifications`
--
ALTER TABLE `phpblun_notifications`
  MODIFY `notification_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phpblun_notification_types`
--
ALTER TABLE `phpblun_notification_types`
  MODIFY `notification_type_id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `phpblun_posts`
--
ALTER TABLE `phpblun_posts`
  MODIFY `post_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `phpblun_privmsgs`
--
ALTER TABLE `phpblun_privmsgs`
  MODIFY `msg_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phpblun_privmsgs_folder`
--
ALTER TABLE `phpblun_privmsgs_folder`
  MODIFY `folder_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phpblun_privmsgs_rules`
--
ALTER TABLE `phpblun_privmsgs_rules`
  MODIFY `rule_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phpblun_profile_fields`
--
ALTER TABLE `phpblun_profile_fields`
  MODIFY `field_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `phpblun_ranks`
--
ALTER TABLE `phpblun_ranks`
  MODIFY `rank_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `phpblun_reports`
--
ALTER TABLE `phpblun_reports`
  MODIFY `report_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phpblun_reports_reasons`
--
ALTER TABLE `phpblun_reports_reasons`
  MODIFY `reason_id` smallint(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `phpblun_search_wordlist`
--
ALTER TABLE `phpblun_search_wordlist`
  MODIFY `word_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=927;

--
-- AUTO_INCREMENT for table `phpblun_sitelist`
--
ALTER TABLE `phpblun_sitelist`
  MODIFY `site_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phpblun_smilies`
--
ALTER TABLE `phpblun_smilies`
  MODIFY `smiley_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `phpblun_styles`
--
ALTER TABLE `phpblun_styles`
  MODIFY `style_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `phpblun_teampage`
--
ALTER TABLE `phpblun_teampage`
  MODIFY `teampage_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `phpblun_topics`
--
ALTER TABLE `phpblun_topics`
  MODIFY `topic_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `phpblun_users`
--
ALTER TABLE `phpblun_users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `phpblun_warnings`
--
ALTER TABLE `phpblun_warnings`
  MODIFY `warning_id` mediumint(8) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phpblun_words`
--
ALTER TABLE `phpblun_words`
  MODIFY `word_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `phpblun_users`
--
ALTER TABLE `phpblun_users`
  ADD CONSTRAINT `phpblun_users_ibfk_1` FOREIGN KEY (`website_user_id`) REFERENCES `jobcapper_jcprodnew`.`user` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
