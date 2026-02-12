-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 14, 2025 at 12:43 PM
-- Server version: 9.2.0
-- PHP Version: 8.3.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sasap_registrations_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('translation.en.welcome', 's:7:\"Welcome\";', 2055774704);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `memberships`
--

CREATE TABLE `memberships` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `institution` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pib` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `register_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bank',
  `price` double NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Submitted',
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_01_16_000100_create_translations_table', 1),
(5, '2024_01_16_000200_create_permissions_table', 1),
(6, '2024_01_16_000201_create_roles_table', 1),
(7, '2024_01_16_000202_create_role_user_table', 1),
(8, '2024_01_16_000203_create_permission_role_table', 1),
(9, '2024_01_16_000300_create_registrations_table', 1),
(10, '2024_01_16_000301_create_registration_sections_table', 1),
(11, '2024_01_16_000302_create_registration_section_fields_table', 1),
(12, '2024_01_16_000303_create_registration_section_field_values_table', 1),
(13, '2024_01_16_000304_create_registration_fees_table', 2),
(14, '2024_01_16_000305_create_registration_fee_field_table', 3),
(15, '2024_01_16_000400_create_payment_methods_table', 4),
(16, '2024_01_16_000500_create_options_table', 5),
(17, '2025_02_16_183628_create_memberships_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'main_currency', 'eur', NULL, NULL),
(2, 'eur_exchange', '120', NULL, '2025-02-24 13:58:18'),
(3, 'price_rsd_sign', 'rsd', NULL, '2025-03-14 08:45:09'),
(4, 'price_eur_sign', '€', NULL, NULL),
(5, 'registration_key_prefix', 'SA', NULL, '2025-02-16 16:11:48'),
(6, 'bank_invoice_notification_html', '<p>Udruženje veterinara male prakse Srbije<strong><br></strong>Vojvode Bogdana 25, lokal 4<br>11120 Beograd, Srbija<br>PIB: 104020727<br>E: sasap_posta@yahoo.com</p>\r\n<p><strong>Pro-Forma INVOICE No.: [$r-key]</strong></p>\r\n<p>INSTITUTION: [$institution]<br>ADDRESS: [$address]<br>ZIP CITY: [$zip] [$city]<br>COUNTRY: [$country]<br>VAT: [$vat]<br>PARTICIPANT: [$first_name] [$last_name]</p>\r\n<p><strong>Serbian Association of Small Animal Practitioner ,Belgrade, Serbia, May 9-11, 2025</strong></p>\r\n<p><strong>Description and amount:</strong> <br>[$r-payment_text]</p>\r\n<p><strong>Total:</strong> <br>[$r-price_vat]</p>\r\n<p>PLEASE TRANSFER PAYMENT TO THE FOLLOWING ACCOUNT:<br><strong>Account with Institution / Beneficiary&rsquo;s Bank:</strong> <br>SWIFT - BIC: RZBSRSBG<br>Name: RAIFEISEN BANK AD BEOGRAD, RS <br><strong>Beneficiary:</strong> <br>IBAN / Account Number: RS35265100000002722647 <br>Name: Udruženje veterinara male prakse, Vojvode Bogdana 25/4, Beograd, Serbia</p>\r\n<p><strong>PAYMENT DUE DATE</strong>: Immediately, upon receiving the pro-forma invoice, at latest April 15, 2025.</p>\r\n<p>Should you have any queries with regard to this invoice or how to pay, please email the contact stated above.</p>\r\n<p>PRO-FORMA INVOICE IS VALID WITHOUT SIGNATURE AND STAMP</p>', NULL, '2025-03-14 09:18:05'),
(7, 'bank_invoice_notification_rs_html', '<p>Udruženje veterinara male prakse Srbije<br>Vojvode Bogdana 25, lokal 4<br>11120 Beograd, Srbija<br>PIB: 104020727<br>E: <a href=\"mailto:sasap_posta@yahoo.com\" target=\"_blank\" rel=\"noopener noreferrer nofollow\">sasap_posta@yahoo.com</a></p>\r\n<p><strong>PREDRAČUN br: [$r-key]</strong></p>\r\n<p>INSTITUCIJA: [$institution]<br>ADRESA: [$address]<br>ZIP GRAD: [$zip] [$city]<br>DRŽAVA: [$country]<br>VAT: [$vat]<br>UČESNIK:[$first_name] [$last_name]</p>\r\n<p><strong>Udruženje veterinara male prakse Serbije ,Beograd, Srbija, 9 do 11 Maja , 2025</strong></p>\r\n<p><strong>Opis i iznos</strong> <br>[$r-payment_text]</p>\r\n<p><strong>Ukupno za uplatu:</strong> <br>[$r-price_rsd_vat]</p>\r\n<p>UPLATU IZVR&Scaron;ITE NA SLEDEĆI RAČUN:<br><strong>Udruženje veterinara male prakse Srbij ,Beograd<br></strong><strong>ŽIRO RAČUN: 265-1100310006268-63 Raiffeisenbank a.d. Beograd</strong></p>\r\n<p><strong>ROK ZA PLAĆANJE</strong>: Odmah po prijemu predračuna, najkasnije do 15. aprila 2025.</p>\r\n<p>Ukoliko imate bilo kakvih pitanja vezanih za registraciju učesnika ili kako izvr&scaron;iti uplatu, molimo Vas da nas kontaktirate na e-mail&nbsp;<a href=\"mailto:sasap_posta@yahoo.com\" target=\"_blank\" rel=\"noopener noreferrer nofollow\">sasap_posta@yahoo.com</a></p>\r\n<p>PREDRAČUN JE VALIDAN BEZ POTPISA I PEČATA</p>', NULL, '2025-03-14 11:20:35'),
(8, 'chipcard_merchant_name', NULL, NULL, NULL),
(9, 'chipcard_merchant_username', NULL, NULL, NULL),
(10, 'chipcard_merchant_password', NULL, NULL, NULL),
(11, 'chipcard_api_link', NULL, NULL, NULL),
(12, 'chipcard_hpp_link', NULL, NULL, NULL),
(13, 'chipcard_return_url', NULL, NULL, NULL),
(14, 'app_name', 'SASAP 2025', NULL, '2025-02-08 19:30:13'),
(15, 'app_return_url', 'https://sasap.org.rs', NULL, '2025-02-16 16:11:48'),
(16, 'email_copy', 'srdjank90@gmail.com', NULL, '2025-02-24 12:42:59'),
(17, 'bank_invoice_notification_sponsor_html', '<p>Udruženje veterinara male prakse Srbije<strong><br></strong>Vojvode Bogdana 25, lokal 4<br>11120 Beograd, Srbija<br>PIB: 104020727<br>E: sasap_posta@yahoo.com</p>\r\n<p><strong>Pro-Forma INVOICE No.: [$r-key]</strong></p>\r\n<p>INSTITUTION: [$sponsor_name]<br>ADDRESS: [$sponsor_address]<br>ZIP CITY: [$sponsor_zip] [$sponsor_city]<br>COUNTRY: [$sponsor_country]<br>VAT: [$sponsor_vat]<br>PARTICIPANT: [$first_name] [$last_name]</p>\r\n<p><strong>Serbian Association of Small Animal Practitioner ,Belgrade, Serbia, May 9-11, 2025</strong></p>\r\n<p><strong>Description and amount:</strong> <br>[$r-payment_text]</p>\r\n<p><strong>Total:</strong> <br>[$r-price_vat]</p>\r\n<p>PLEASE TRANSFER PAYMENT TO THE FOLLOWING ACCOUNT:<br><strong>Account with Institution / Beneficiary&rsquo;s Bank:</strong> <br>SWIFT - BIC: RZBSRSBG<br>Name: RAIFEISEN BANK AD BEOGRAD, RS <br><strong>Beneficiary:</strong> <br>IBAN / Account Number: RS35265100000002722647 <br>Name: Udruženje veterinara male prakse, Vojvode Bogdana 25/4, Beograd, Serbia</p>\r\n<p><strong>PAYMENT DUE DATE</strong>: Immediately, upon receiving the pro-forma invoice, at latest April 15, 2025.</p>\r\n<p>Should you have any queries with regard to this invoice or how to pay, please email the contact stated above.</p>\r\n<p>PRO-FORMA INVOICE IS VALID WITHOUT SIGNATURE AND STAMP</p>', NULL, '2025-03-14 09:18:05'),
(18, 'bank_invoice_notification_rs_sponsor_html', '<p>Udruženje veterinara male prakse Srbije<br>Vojvode Bogdana 25, lokal4<br>11120 Beograd, Srbija<br>PIB: 104020727<br>E: <a href=\"mailto:sasap_posta@yahoo.com\" target=\"_blank\" rel=\"noopener noreferrer nofollow\">sasap_posta@yahoo.com</a></p>\r\n<p><strong>PREDRAČUN br: [$r-key]</strong></p>\r\n<p>INSTITUCIJA: [$sponsor_name]<br><span style=\"font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Oxygen, Ubuntu, Cantarell, \'Open Sans\', \'Helvetica Neue\', sans-serif;\">ADRESA: [$sponsor_address]<br></span>ZIP GRAD: [$sponsor_zip] [$sponsor_city]<br>DRŽAVA: [$sponsor_country]<br>VAT: [$sponsor_vat]<br>UČESNIK:[$first_name] [$last_name]</p>\r\n<p><strong>Udruženje veterinara male prakse Serbije ,Beograd, Srbija, 9 do 11 Maja , 2025</strong></p>\r\n<p><strong>Opis i iznos</strong> <br>[$r-payment_text]</p>\r\n<p><strong>Ukupno za uplatu:</strong> <br>[$r-price_rsd_vat]</p>\r\n<p>UPLATU IZVR&Scaron;ITE NA SLEDEĆI RAČUN:<br><strong>Udruženje veterinara male prakse Srbij ,Beograd<br></strong><strong>ŽIRO RAČUN: 265-1100310006268-63 Raiffeisenbank a.d. Beograd</strong></p>\r\n<p><strong>ROK ZA PLAĆANJE</strong>: Odmah po prijemu predračuna, najkasnije do 15. aprila 2025.</p>\r\n<p>Ukoliko imate bilo kakvih pitanja vezanih za registraciju učesnika ili kako izvr&scaron;iti uplatu, molimo Vas da nas kontaktirate na e-mail&nbsp;<a href=\"mailto:sasap_posta@yahoo.com\" target=\"_blank\" rel=\"noopener noreferrer nofollow\">sasap_posta@yahoo.com</a></p>\r\n<p>PREDRAČUN JE VALIDAN BEZ POTPISA I PEČATA</p>', NULL, '2025-03-14 11:20:35'),
(20, '_token', 'aCvKx1YDpLCqzwhE29yMHiFO7w3ottTyMk7lDKDB', '2025-02-04 10:30:56', '2025-03-14 08:45:09'),
(21, 'registrations_per_page', '5', NULL, '2025-02-25 11:14:00'),
(22, 'registrations_export_columns', NULL, NULL, '2025-02-25 10:54:27'),
(23, 'registrations_table_columns', NULL, NULL, NULL),
(24, 'registrations_late_start_date', '2025-04-15', NULL, '2025-02-16 17:18:03'),
(25, 'registrations_fee_global_js', NULL, '2025-02-07 10:52:06', '2025-02-16 17:18:07'),
(26, 'app_full_name', 'Serbian Association of Small Animal Practitioners <br> Udruženje veterinara male prakse Srbije', NULL, '2025-02-24 10:01:02'),
(27, 'app_location', '9th – 10th May 2025 – 9. do 10. maj 2025. Hotel M, Belgrade/Beograd', NULL, '2025-03-10 20:18:53'),
(28, 'memberships_per_page', '5', '2025-02-25 11:13:02', '2025-02-25 11:14:13'),
(29, 'email_template_membership_confirmation_en', '<p data-start=\"0\" data-end=\"34\">Dear [$first_name] [$last_name],</p>\r\n<p data-start=\"36\" data-end=\"89\">Thank you for your interest in becoming our member.</p>\r\n<p data-start=\"91\" data-end=\"152\">Your membership has been recorded under the number: <strong>[$key]</strong>.</p>\r\n<p data-start=\"154\" data-end=\"250\">An invoice with payment details has been automatically sent to the email address you provided.</p>\r\n<h3 data-start=\"252\" data-end=\"278\">Membership Overview:</h3>\r\n<p data-start=\"280\" data-end=\"586\">First name: <strong>[$first_name]</strong><br data-start=\"299\" data-end=\"302\">Last name: <strong>[$last_name]</strong><br data-start=\"323\" data-end=\"326\">License number: <strong>[$register_number]</strong><br data-start=\"360\" data-end=\"363\">Institution: <strong>[$institution]<br></strong>VAT no:&nbsp;<strong>[$pib]</strong><br data-start=\"390\" data-end=\"393\">Address: <strong>[$address]</strong><br data-start=\"412\" data-end=\"415\">City: <strong>[$city]</strong><br data-start=\"428\" data-end=\"431\">Postal Code: <strong>[$postal_code]</strong><br data-start=\"458\" data-end=\"461\">Country: <strong>[$country]</strong><br data-start=\"480\" data-end=\"483\">Phone: <strong>[$phone]</strong><br data-start=\"498\" data-end=\"501\">Email: <strong>[$email]</strong><br data-start=\"516\" data-end=\"519\">Payment Method: <strong>[$payment_method]</strong><br data-start=\"552\" data-end=\"555\">Price: <strong>[$formatted_price]</strong></p>\r\n<p data-start=\"588\" data-end=\"619\" data-is-last-node=\"\" data-is-only-node=\"\">Best regards,<br>UVMPS/SASAP</p>', '2025-02-25 11:17:48', '2025-03-14 10:38:18'),
(30, 'email_template_membership_confirmation_sr', '<p>Dragi/a [$first_name] [$last_name],</p>\r\n<p>Hvala Vam &scaron;to želite da postanete na&scaron; član.</p>\r\n<p>Va&scaron;a članarina je evidentirana pod brojem:<strong> [$key]<br><br></strong>Faktura sa detaljima plaćanja je automatski poslata na va&scaron;u e-mail adresu koju ste naveli.<strong><br><br></strong></p>\r\n<p><strong>Pregled članarine:</strong></p>\r\n<p>Ime: <strong>[$first_name]&nbsp;<br></strong>Prezime:<strong> [$last_name]<br></strong>Broj licence:<strong> [$register_number]<br></strong>Institucija:<strong> [$institution]<br></strong>PIB:<strong>&nbsp;[$pib]<br></strong><span style=\"font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Oxygen, Ubuntu, Cantarell, \'Open Sans\', \'Helvetica Neue\', sans-serif;\">Adresa: <strong>[$address]</strong><br>Grad: <strong>[$city]</strong><br>Po&scaron;tanski broj: <strong>[$postal_code]</strong><br>Država: <strong>[$country]</strong><br>Telefon: <strong>[$phone]</strong><br>Email: <strong>[$email]<br></strong>Način plaćanja:<strong> [$payment_method]<br></strong>Cena:<strong> [$formatted_price_rsd]</strong></span></p>\r\n<p><span style=\"font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Oxygen, Ubuntu, Cantarell, \'Open Sans\', \'Helvetica Neue\', sans-serif;\">S po&scaron;tovanjem,<br></span>UVMPS/SASAP</p>\r\n<p><span style=\"font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Oxygen, Ubuntu, Cantarell, \'Open Sans\', \'Helvetica Neue\', sans-serif;\">&nbsp;</span></p>', '2025-02-25 11:17:48', '2025-03-14 10:38:18'),
(31, 'email_template_membership_invoice_en', '<p>Udruženje veterinara male prakse Srbije<strong><br></strong>Vojvode Bogdana 25, lokal 4<br>11120 Beograd, Srbija<br>PIB: 104020727<br>E: sasap_posta@yahoo.com</p>\r\n<p><strong>Pro-Forma INVOICE No.: [$key]</strong></p>\r\n<p>First name: <strong>[$first_name]</strong><br data-start=\"299\" data-end=\"302\">Last name: <strong>[$last_name]</strong><br data-start=\"323\" data-end=\"326\">License number: <strong>[$register_number]</strong><br data-start=\"360\" data-end=\"363\">Institution: <strong>[$institution]<br></strong>VAT no:<strong>&nbsp;[$pib]</strong><br data-start=\"390\" data-end=\"393\">Address: <strong>[$address]</strong><br data-start=\"412\" data-end=\"415\">City: <strong>[$city]</strong><br data-start=\"428\" data-end=\"431\">Postal Code: <strong>[$postal_code]</strong><br data-start=\"458\" data-end=\"461\">Country: <strong>[$country]</strong></p>\r\n<p><strong>Serbian Association of Small Animal Practitioner&nbsp;</strong></p>\r\n<p><strong>Description and amount:</strong> <br>Membership fee for 2025</p>\r\n<p><strong>Total:</strong> <br>[$formatted_price]</p>\r\n<p>PLEASE TRANSFER PAYMENT TO THE FOLLOWING ACCOUNT:<br><strong>Account with Institution / Beneficiary&rsquo;s Bank:</strong> <br>SWIFT - BIC: RZBSRSBG<br>Name: RAIFEISEN BANK AD BEOGRAD, RS <br><strong>Beneficiary:</strong> <br>IBAN / Account Number: RS35265100000002722647 <br>Name: Udruženje veterinara male prakse, Vojvode Bogdana 25/4, Beograd, Serbia</p>\r\n<p><strong>PAYMENT DUE DATE</strong>: Immediately, upon receiving the pro-forma invoice, at latest April 15, 2025.</p>\r\n<p>Should you have any queries with regard to this invoice or how to pay, please email the contact stated above.</p>\r\n<p>PRO-FORMA INVOICE IS VALID WITHOUT SIGNATURE AND STAMP</p>', '2025-02-25 11:17:48', '2025-03-14 10:38:18'),
(32, 'email_template_membership_invoice_sr', '<p>Udruženje veterinara male prakse Srbije<br>Vojvode Bogdana 25, lokal 4<br>11120 Beograd, Srbija<br>PIB: 104020727<br>E: <a href=\"mailto:sasap_posta@yahoo.com\" target=\"_blank\" rel=\"noopener noreferrer nofollow\">sasap_posta@yahoo.com</a></p>\r\n<p><strong>PREDRAČUN br: [$key]</strong></p>\r\n<p>Ime: <strong>[$first_name]&nbsp;<br></strong>Prezime<strong>: [$last_name]<br></strong>Broj licence<strong>: [$register_number]<br></strong>Institucija<strong>: [$institution]<br></strong>PIB:<strong>&nbsp;[$pib]<br></strong><span style=\"font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Oxygen, Ubuntu, Cantarell, \'Open Sans\', \'Helvetica Neue\', sans-serif;\">Adresa: <strong>[$address]</strong><br>Grad: <strong>[$city]</strong><br>Po&scaron;tanski broj: <strong>[$postal_code]</strong><br>Država: <strong>[$country]</strong></span></p>\r\n<p><strong>Udruženje veterinara male prakse Srbije, Beograd</strong></p>\r\n<p><strong>Opis i iznos</strong> <br>Članarina za 2025. godinu</p>\r\n<p><strong>Ukupno za uplatu:</strong> <br>[$formatted_price_rsd]</p>\r\n<p>UPLATU IZVR&Scaron;ITE NA SLEDEĆI RAČUN:<br><strong>Udruženje veterinara male prakse&nbsp;- Srbije, Beograd<br>Raiffeisenbank a.d. Beograd<br></strong><strong>265-1100310006268-63</strong></p>\r\n<p><strong>ROK ZA PLAĆANJE</strong>: Odmah po prijemu predračuna, najkasnije do 15. aprila 2025.</p>\r\n<p>Ukoliko imate bilo kakvih pitanja vezanih za registraciju učesnika ili kako izvr&scaron;iti uplatu, molimo Vas da nas kontaktirate na e-mail <a href=\"mailto:sasap_posta@yahoo.com\" target=\"_blank\" rel=\"noopener noreferrer nofollow\">sasap_posta@yahoo.com</a></p>\r\n<p>PREDRAČUN JE VALIDAN BEZ POTPISA I PEČATA</p>', '2025-02-25 11:17:48', '2025-03-14 10:52:00'),
(33, 'memberships_email_copy', 'srdjank90@gmail.com', '2025-02-25 11:18:34', '2025-02-25 11:21:08');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bank-transfer',
  `info` text COLLATE utf8mb4_unicode_ci,
  `description` text COLLATE utf8mb4_unicode_ci,
  `mode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'testing',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `name`, `type`, `info`, `description`, `mode`, `created_at`, `updated_at`) VALUES
(2, 'BANK TRANSFER PAYMENT (Pro Forma Invoice with instruction will be sent to you via email)/PLAĆANJE BANKOVNIM PRENOSOM (Predračun sa uputstvom biće vam poslat na mejl) \r\n', 'bank-transfer', '<br><p><b>Bank Transfer:</b> All payments must be made in Euros (€), except for residents of Serbia who should pay in local currency (RSD). After submitting the form, an invoice with detailed instructions for payment by bank transfer will be automatically generated and sent to you via email.</p><br>\n<p><b>The prices for the conference are NET prices Bank transfer fees are not included.</b></p>\n<p>The total amount must be received in full; sharing bank charges is not accepted. If the received amount is less, the difference will be compensated on-site at the registration desk in cash.</p><br>\n<p><b>Bankovni transfer:</b> Sva plaćanja moraju biti izvršena u evrima (€), osim za stanovnike Srbije koji plaćaju u lokalnoj valuti (RSD). Nakon slanja obrasca, faktura sa detaljnim instrukcijama za plaćanje bankovnim transferom biće automatski generisana i poslata putem e-maila.</p><br>\n        <p><b>Cene konferencije su NET cene. Bankarske naknade za transfer nisu uključene.</b></p>\n        <p>Ukupan iznos mora biti primljen u celosti; podela bankarskih troškova nije prihvaćena. Ako primljeni iznos bude manji, razlika će biti nadoknađena na licu mesta na registracionom pultu u gotovini.</p>', NULL, 'testing', '2024-11-10 08:06:28', '2024-11-10 08:06:28');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'user-view', 'View Users', NULL, NULL),
(2, 'user-create', 'Create users for system', NULL, NULL),
(3, 'user-edit', 'Update user data in system', NULL, NULL),
(4, 'user-delete', 'Remove users from system', NULL, NULL),
(6, 'permissions', 'Manage Permissions', '2024-11-13 09:48:56', '2024-11-13 09:50:33'),
(10, 'registrations-fees', 'Manage Registration Fees', '2024-11-13 09:50:52', '2024-11-13 09:50:52'),
(11, 'registrations-setup', 'Manage registrations setup', '2024-11-13 09:51:16', '2024-11-13 09:51:16'),
(12, 'roles', 'Manage User Roles', '2024-11-13 09:51:33', '2024-11-13 09:51:33'),
(13, 'registrations', 'Manage Registrations', '2024-11-13 09:55:50', '2024-11-13 09:55:50'),
(14, 'registrations-emails', 'Manage registration emails', NULL, NULL),
(15, 'settings-view', 'View settings data', NULL, NULL),
(16, 'payment-methods', 'Payment methods manage', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `permission_role`
--

CREATE TABLE `permission_role` (
  `id` bigint UNSIGNED NOT NULL,
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_role`
--

INSERT INTO `permission_role` (`id`, `permission_id`, `role_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 2, 1, NULL, NULL),
(3, 3, 1, NULL, NULL),
(4, 4, 1, NULL, NULL),
(6, 6, 1, NULL, NULL),
(7, 10, 1, NULL, NULL),
(8, 11, 1, NULL, NULL),
(9, 12, 1, NULL, NULL),
(10, 13, 1, NULL, NULL),
(11, 13, 2, NULL, NULL),
(12, 14, 1, NULL, NULL),
(13, 15, 1, NULL, NULL),
(14, 16, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` float DEFAULT NULL,
  `payment_text` text COLLATE utf8mb4_unicode_ci,
  `payment_method_id` int DEFAULT NULL,
  `payment_method_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sent_confirmation_email` tinyint(1) NOT NULL DEFAULT '0',
  `sent_invoice_email` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `registration_fees`
--

CREATE TABLE `registration_fees` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price_early` float DEFAULT NULL,
  `text_early` text COLLATE utf8mb4_unicode_ci,
  `price_early_vat` float DEFAULT NULL,
  `text_early_vat` text COLLATE utf8mb4_unicode_ci,
  `price_late` float DEFAULT NULL,
  `text_late` text COLLATE utf8mb4_unicode_ci,
  `price_late_vat` float DEFAULT NULL,
  `text_late_vat` text COLLATE utf8mb4_unicode_ci,
  `conditions_js` text COLLATE utf8mb4_unicode_ci,
  `has_payment` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registration_fees`
--

INSERT INTO `registration_fees` (`id`, `name`, `description`, `price_early`, `text_early`, `price_early_vat`, `text_early_vat`, `price_late`, `text_late`, `price_late_vat`, `text_late_vat`, `conditions_js`, `has_payment`, `created_at`, `updated_at`) VALUES
(1, 'DELEGATE SASAP/FECAVA/WSAVA MEMBER 2025 / DELEGAT SASAP/FECAVA/WSAVA ČLAN 2025', NULL, 120, '120,00 € (14.400,00 RSD)', NULL, NULL, 150, '150,00 € (18.000,00 RSD)', NULL, NULL, NULL, 1, '2024-11-06 09:02:31', '2025-02-24 13:56:48'),
(3, 'UNDERGRADUATE STUDENT/STUDENTI OSNOVNIH STUDIJA', 'Please upload a copy of your student ID with valid dates. Only undergraduate students can\r\nqualify for the student registration rates. Please note, in case of uploading an invalid\r\ndocument (copy of index), the Organizer will not refund paid Student Registration fee. It is\r\nonly possible to pay supplement up to the full Delegate Registration fee. In such case, you will receive a note from the Organizer by email.', 60, '60,00 € (7.200,00 RSD)', NULL, NULL, 80, '80,00 € (9.600,00 RSD)', NULL, NULL, 'if(formData.registration_fee_id == 3){\r\n	document.getElementById(\"registrationFeeFields-3\").classList.remove(\"d-none\");\r\n}else{\r\n	document.getElementById(\"registrationFeeFields-3\").classList.add(\"d-none\");\r\n}\r\n\r\nlet radioStudent = document.getElementById(\"registrationFee-3\");\r\nlet labelStudent = document.querySelector(\'label[for=\"registrationFee-3\"]\');\r\n\r\nif(formData.country == \'Serbia\'){\r\n  radioStudent.setAttribute(\"data-text\", \"UNDERGRADUATE STUDENT/STUDENTI OSNOVNIH STUDIJA (Early) - Free\");\r\n  radioStudent.setAttribute(\"data-price\", \"0\");\r\n  labelStudent.textContent = \"UNDERGRADUATE STUDENT/STUDENTI OSNOVNIH STUDIJA (Early) - Free\";\r\n} else {\r\n  radioStudent.setAttribute(\"data-text\", \"UNDERGRADUATE STUDENT/STUDENTI OSNOVNIH STUDIJA (Early) - 60,00 € (7.200,00 RSD)\");\r\n  radioStudent.setAttribute(\"data-price\", \"60\");\r\n  labelStudent.textContent = \"UNDERGRADUATE STUDENT/STUDENTI OSNOVNIH STUDIJA (Early) - 60,00 € (7.200,00 RSD)\";\r\n}', 1, '2024-11-06 09:09:19', '2025-02-24 14:09:30'),
(4, 'OTHERS / OSTALI', NULL, 200, '200,00 € (24.000,00 RSD)', NULL, NULL, 240, '240,00 € (28.800,00 RSD)', NULL, NULL, NULL, 1, '2024-11-06 09:25:15', '2025-02-24 13:57:55'),
(5, 'VISITOR Daily Ticket / POSETILAC Dnevna karta 25€ (3000 RSD)', 'The VISITORS Daily ticket for visiting the SIVEMAP Exhibition, only includes the admission to the exhibition area for\r\none day and coffee refreshment but does NOT include the scientific program.\r\nAnyone who already has a Delegate or Student Registration fee, does not need to register separately for visiting the\r\nexhibition. Conversely, however, this is not the case.', NULL, NULL, 0, NULL, NULL, NULL, 0, NULL, 'if(formData.registration_fee_id == 5){\r\n	document.getElementById(\"registrationFeeFields-5\").classList.remove(\"d-none\");\r\n}else{\r\n	document.getElementById(\"registrationFeeFields-5\").classList.add(\"d-none\");\r\n}', 0, '2024-11-06 09:25:53', '2025-03-14 10:58:00');

-- --------------------------------------------------------

--
-- Table structure for table `registration_fee_field`
--

CREATE TABLE `registration_fee_field` (
  `id` bigint UNSIGNED NOT NULL,
  `registration_fee_id` bigint UNSIGNED NOT NULL,
  `registration_field_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registration_fee_field`
--

INSERT INTO `registration_fee_field` (`id`, `registration_fee_id`, `registration_field_id`, `created_at`, `updated_at`) VALUES
(16, 5, 70, NULL, NULL),
(17, 5, 71, NULL, NULL),
(18, 5, 72, NULL, NULL),
(21, 3, 62, NULL, NULL),
(22, 3, 78, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `registration_sections`
--

CREATE TABLE `registration_sections` (
  `id` bigint UNSIGNED NOT NULL,
  `selector` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `settings` text COLLATE utf8mb4_unicode_ci,
  `show_name` tinyint(1) NOT NULL DEFAULT '1',
  `show_description` tinyint(1) NOT NULL DEFAULT '1',
  `is_initial_visible` tinyint(1) NOT NULL DEFAULT '1',
  `conditions_js` text COLLATE utf8mb4_unicode_ci,
  `position` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registration_sections`
--

INSERT INTO `registration_sections` (`id`, `selector`, `name`, `description`, `settings`, `show_name`, `show_description`, `is_initial_visible`, `conditions_js`, `position`, `created_at`, `updated_at`) VALUES
(2, 'participantInformationSection', 'Participant Information / Informacije o učesniku', NULL, NULL, 1, 1, 1, NULL, 1, '2024-11-05 08:35:36', '2025-02-24 13:00:00'),
(3, 'registrationFeeSection', 'Registration Fee/Cene kotizacije', NULL, NULL, 1, 1, 1, NULL, 2, '2024-11-06 08:42:50', '2025-02-24 12:57:28'),
(4, 'cancelationPolicy', 'Registration Cancellation Policy / Politika otkazivanja registracije', NULL, NULL, 1, 1, 0, NULL, 9, '2024-11-07 12:03:07', '2025-02-18 21:55:45'),
(6, 'ackEmail', 'Acknowledgment E-mail/E-mail za potvrdu', NULL, NULL, 1, 1, 1, NULL, 5, '2024-11-07 12:36:22', '2025-02-18 21:35:32'),
(9, 'dietaryRequirementsSection', 'Dietary requirements / Zahtevi za ishranu', NULL, NULL, 1, 1, 1, NULL, 4, '2024-11-10 05:34:06', '2025-02-18 21:30:57'),
(10, 'paymentOptionSection', 'Payment Option / Način plaćanja', NULL, NULL, 1, 1, 0, 'if(formData.total_price > 0){\r\n  paymentOptionSection.classList.remove(\'d-none\');  \r\n  paymentMethodsSection.classList.remove(\'d-none\');\r\n  cancelationPolicy.classList.remove(\'d-none\');\r\n}else{\r\n	paymentOptionSection.classList.add(\'d-none\');  \r\n  paymentMethodsSection.classList.add(\'d-none\');\r\n  cancelationPolicy.classList.add(\'d-none\');\r\n}', 6, '2024-11-10 07:19:04', '2025-02-18 21:40:49'),
(11, 'sponsorInformationSection', 'Sponsor Information / Informacije sponzora', NULL, NULL, 1, 1, 0, '// Ukoliko je payment type Sponsor prikazi informacije za sponzora\r\nif (formData.hasOwnProperty(\"payment_type\") && formData.payment_type == \"Sponsor\") {\r\n  sponsorInformationSection.classList.remove(\"d-none\");\r\n} else {\r\n  sponsorInformationSection.classList.add(\"d-none\");\r\n}', 7, '2024-11-10 07:35:37', '2025-02-18 21:46:07'),
(12, 'paymentMethodsSection', 'Payment Methods / Način plaćanja', NULL, NULL, 1, 1, 0, NULL, 8, '2024-11-10 08:29:25', '2025-02-18 21:46:33');

-- --------------------------------------------------------

--
-- Table structure for table `registration_section_fields`
--

CREATE TABLE `registration_section_fields` (
  `id` bigint UNSIGNED NOT NULL,
  `registration_section_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` text COLLATE utf8mb4_unicode_ci,
  `placeholder` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `info` text COLLATE utf8mb4_unicode_ci,
  `required` tinyint(1) NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `has_payment` tinyint(1) NOT NULL DEFAULT '0',
  `price` float DEFAULT NULL,
  `price_text` text COLLATE utf8mb4_unicode_ci,
  `price_vat` float DEFAULT NULL,
  `price_text_vat` text COLLATE utf8mb4_unicode_ci,
  `class` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `input_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `options` text COLLATE utf8mb4_unicode_ci,
  `predefined_content` text COLLATE utf8mb4_unicode_ci,
  `conditions_js` text COLLATE utf8mb4_unicode_ci,
  `position` int NOT NULL DEFAULT '0',
  `for_fees` tinyint NOT NULL DEFAULT '0',
  `display_registration_view` tinyint(1) NOT NULL DEFAULT '1',
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registration_section_fields`
--

INSERT INTO `registration_section_fields` (`id`, `registration_section_id`, `name`, `label`, `placeholder`, `info`, `required`, `description`, `has_payment`, `price`, `price_text`, `price_vat`, `price_text_vat`, `class`, `input_type`, `options`, `predefined_content`, `conditions_js`, `position`, `for_fees`, `display_registration_view`, `active`, `created_at`, `updated_at`) VALUES
(3, 2, 'country', 'Country/Država', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-2', 'dropdown', '\"Afghanistan|Albania|Algeria|Andorra|Angola|Antigua and Barbuda|Argentina|Armenia|Australia|Austria|Azerbaijan|Bahamas|Bahrain|Bangladesh|Barbados|Belarus|Belgium|Belize|Benin|Bhutan|Bolivia|Bosnia and Herzegovina|Botswana|Brazil|Brunei|Bulgaria|Burkina Faso|Burundi|Cambodia|Cameroon|Canada|Cape Verde|Central African Republic|Chad|Chile|China|Colombia|Comoros|Congo-Brazzaville|Congo-Kinshasa|Costa Rica|Croatia|Cuba|Cyprus|Czech Republic|C\\u00f4te d\'Ivoire|Democratic People\\u2019s Republic of Korea|Democratic Republic of the Congo|Denmark|Djibouti|Dominica|Dominican Republic|East Timor|Ecuador|Egypt|El Salvador|Equatorial Guinea|Eritrea|Estonia|Eswatini|Ethiopia|Fiji|Finland|France|Gabon|Gambia|Georgia|Germany|Ghana|Greece|Grenada|Guatemala|Guinea|Guinea-Bissau|Guyana|Haiti|Honduras|Hungary|Iceland|India|Indonesia|Iran|Iraq|Ireland|Israel|Italy|Jamaica|Japan|Jordan|Kazakhstan|Kenya|Kiribati|Kosovo*|Kuwait|Kyrgyzstan|Laos|Latvia|Lebanon|Lesotho|Liberia|Libya|Liechtenstein|Lithuania|Luxembourg|Madagascar|Malawi|Malaysia|Maldives|Mali|Malta|Marshall Islands|Mauritania|Mauritius|Mexico|Micronesia|Moldova|Monaco|Mongolia|Montenegro|Morocco|Mozambique|Myanmar|Namibia|Nauru|Nepal|Netherlands|New Zealand|Nicaragua|Niger|Nigeria|North Korea|North Macedonia|Norway|Oman|Pakistan|Palau|Palestine|Panama|Papua New Guinea|Paraguay|Peru|Philippines|Poland|Portugal|Qatar|Romania|Russia|Rwanda|Samoa|San Marino|Sao Tome and Principe|Saudi Arabia|Senegal|Srbija|Seychelles|Sierra Leone|Singapore|Slovakia|Slovenia|Solomon Islands|Somalia|South Africa|South Korea|South Sudan|Spain|Sri Lanka|St. Kitts and Nevis|St. Lucia|St. Vincent and the Grenadines|Sudan|Suriname|Sweden|Switzerland|Syria|Tajikistan|Tanzania|Timor-Leste|Thailand|Togo|Tokelau|Tonga|Trinidad and Tobago|Tunisia|Turkey|Turkmenistan|Tuvalu|Uganda|Ukraine|United Arab Emirates|United Kingdom|United States of America|Uruguay|Uzbekistan|Vanuatu|Vatican City|Venezuela|Vietnam|Yemen|Zambia|Zimbabwe\"', NULL, NULL, 9, 0, 1, 1, '2024-11-05 08:47:18', '2025-03-14 11:42:26'),
(5, 2, 'first_name', 'First Name/Ime', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-5', 'text', NULL, NULL, NULL, 1, 0, 1, 1, '2024-11-05 08:49:40', '2025-03-14 09:47:35'),
(6, 2, 'last_name', 'Last Name/Prezime', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-4', 'text', NULL, NULL, NULL, 2, 0, 1, 1, '2024-11-05 08:49:54', '2025-03-14 09:47:30'),
(7, 2, 'institution', 'Institution, Company/Institucija, Kompanija', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-9', 'text', NULL, NULL, NULL, 4, 0, 1, 1, '2024-11-05 09:54:37', '2025-02-24 13:30:27'),
(8, 2, 'vat', 'Vat No/PIB', NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-3', 'text', NULL, NULL, NULL, 5, 0, 1, 1, '2024-11-05 09:55:57', '2025-02-18 20:48:18'),
(9, 2, 'address', 'Address/Adresa', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-5', 'text', NULL, NULL, NULL, 6, 0, 1, 1, '2024-11-05 09:56:27', '2025-02-18 20:48:32'),
(10, 2, 'city', 'City/Grad', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-2', 'text', NULL, NULL, NULL, 7, 0, 1, 1, '2024-11-05 09:56:40', '2025-02-18 20:48:38'),
(11, 2, 'postal_code', 'Postal Code/Poštanski broj', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-3', 'text', NULL, NULL, NULL, 8, 0, 1, 1, '2024-11-05 09:57:16', '2025-02-18 20:51:17'),
(12, 2, 'phone', 'Phone/Telefon (00123-12-1234567)', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-6', 'text', NULL, NULL, NULL, 10, 0, 1, 1, '2024-11-05 09:58:06', '2025-02-24 12:55:59'),
(13, 2, 'email', 'Email Address/Email adresa', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-6', 'text', NULL, NULL, NULL, 11, 0, 1, 1, '2024-11-05 09:58:28', '2025-02-24 12:56:05'),
(15, 3, 'registration_fee_id', 'Choose the relevant Registration Fee until April 15, 2025 / Odaberite odgovarajuću kotizaciju do 15. aprila 2025.', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-12', 'registration-fees-radio', NULL, NULL, NULL, 1, 0, 1, 1, '2024-11-06 09:03:18', '2025-02-24 12:57:14'),
(17, 4, 'cancelation_refund', 'Cancelation and Refund Policy / ', NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-12', 'placeholder', NULL, '<p>We understand that cancellations are sometimes necessary. Delegates may receive a refund less 50€ processing fee for cancellation.</p><p>If you have to cancel your participation and would like to be refunded, please send by e-mail a written request to&nbsp;<a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"mailto:sasap_posta@yahoo.com\">sasap_posta@yahoo.com</a> .</p><p>Refunds will be issued after the event. Bank charges will be deducted from the refund. Refunds will be paid in Euros. SIVEMAP Organisers will not be responsible for any losses incurred by attendees, including (but not limited to) airline cancellation charges or hotel deposits.</p><p>By registering, you agree with the cancellation policy.</p><p></p><p>The following cancellation conditions apply:</p><ul><li><p>Cancellations received 30 days before the EVENT – full refund</p></li><li><p>Cancellations received 15 days before the EVENT 50% of the total registration</p></li><li><p>No refund will be possible if the cancellation is made 7 days before the EVENT</p></li><li><p>It is possible to exchange registration for different EVENT with price adjustment 15 days before the first booked EVENT</p></li><li><p>In case of cancellation at any stage, a bank transfer handling fee (50 EUR) will not be refunded</p></li></ul><p>If you have any difficulties or additional question, please contact the SIVEMAP Office:&nbsp;<a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"mailto:sasap_posta@yahoo.com\">sasap_posta@yahoo.com</a></p><p></p><p></p><p>Razumemo da su otkazivanja ponekad neophodna. Delegati mogu dobiti refundaciju umanjenu za 50€ naknade za obradu za otkazivanje.</p><p>Ako morate da otkažete svoje učešće i želite da vam novac bude refundiran, pošaljite pisani zahtev e-poštom na&nbsp; <a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"mailto:sasap_posta@yahoo.com\">sasap_posta@yahoo.com</a>.</p><p>Povrat novca će biti izdat nakon događaja. Bankarski troškovi će biti odbijeni od povraćaja sredstava. Povrat novca će biti isplaćen u evrima.</p><p>Organizatori SIVEMAP-a neće biti odgovorni za bilo kakve gubitke koje pretrpe učesnici, uključujući (ali ne ograničavajući se na) naknade za otkazivanje avio-kompanije ili hotelske depozite.</p><p>Registracijom se slažete sa politikom otkazivanja.</p><p></p><p>Važe sledeći uslovi za otkazivanje:</p><ul><li><p>Otkazivanje primljeno 30 dana pre DOGAĐAJA – pun povrat novca</p></li><li><p>Otkazivanje primljeno 15 dana pre DOGAĐAJA – 50% od ukupne registracije</p></li><li><p>Povraćaj novca neće biti moguć ako se otkaže 7 dana pre DOGAĐAJA</p></li><li><p>Moguća je zamena registracije za drugi DOGAĐAJ uz prilagođavanje cene 15 dana pre prvog rezervisanog DOGAĐAJA</p></li><li><p>U slučaju otkazivanja u bilo kojoj fazi, naknada za rukovanje bankovnim transferom (50 EUR) neće biti vraćena</p></li></ul><p>Ako imate bilo kakvih poteškoća ili dodatnih pitanja, kontaktirajte SIVEMAP kancelariju:&nbsp; <a target=\"_blank\" rel=\"noopener noreferrer nofollow\" href=\"mailto:sasap_posta@yahoo.com\">sasap_posta@yahoo.com</a></p>', NULL, 1, 0, 1, 1, '2024-11-07 12:30:47', '2025-02-18 21:59:26'),
(19, 6, 'ack_email_placeholder', 'Letter of Invitation', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-12', 'placeholder', NULL, '<p><span style=\"font-size: 14px;\"><span style=\"color: #000000;\">After your complete on-line registration, a reply e-mail will be sent to your registered e-mail address automatically along with a pro-forma invoice with payment instruction. If you do not receive it within 24 hours, please contact </span><a href=\"mailto:sasap_posta@yahoo.com\" target=\"_blank\" rel=\"noopener noreferrer nofollow\"><span style=\"color: #0000ff;\"><u>sasap_posta@yahoo.com</u></span></a><span style=\"color: #0000ff;\"><u>.<br></u></span></span><span style=\"font-size: 14px;\"><span style=\"color: #000000;\">A final invoice will be sent after the event. <br></span></span><span style=\"color: #000000; font-size: 14px;\">Please review it carefully and take note of your registration number. This number will be requested for any change or check.</span></p>\r\n<p>&nbsp;</p>\r\n<p><span style=\"font-size: 14px;\"><span style=\"color: #000000;\">Nakon popunjavanja on-line registracije, na va&scaron;u registrovanu e-mail adresu automatski će biti poslat odgovor e-po&scaron;te zajedno sa profakturom sa uputstvom za plaćanje. Ako ga ne dobijete u roku od 24 sata, kontaktirajte&nbsp; </span><a href=\"mailto:sasap_posta@yahoo.com\" target=\"_blank\" rel=\"noopener noreferrer nofollow\"><span style=\"color: #0000ff;\"><u>sasap_posta@yahoo.com</u></span></a><span style=\"color: #000000;\"> .<br></span></span><span style=\"color: #000000; font-size: 14px;\">Konačna faktura će biti poslata nakon događaja. <br></span><span style=\"color: #000000; font-size: 14px;\">Pažljivo pregledajte i zabeležite svoj registracioni broj. Ovaj broj će biti zatražen za bilo kakvu promenu ili proveru.</span></p>', NULL, 1, 0, 1, 1, '2024-11-07 12:38:35', '2025-02-25 10:36:17'),
(31, 9, 'dietary_requirements', 'Dietary requirements? (if applicable) / Zahtevi za ishranu? (ako je primenljivo)', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-12', 'radio', '\"None\\/Nijedan,Vegan\\/Vegan,Vegetarian\\/Vegetarijanac,Allergies\\/Alergije\"', NULL, NULL, 1, 0, 1, 0, '2024-11-09 21:35:03', '2025-02-18 21:32:40'),
(33, 10, 'payment_type', 'Payment Type/Vrsta plaćanja', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-12', 'radio-multi', '\"Personally\\/Li\\u010dno:Registration fee will pay personally, as an individual. \\/ Kotizaciju plac\\u0301am li\\u010dno, kao fizi\\u010dko lice \\r\\n|My Company\\/Moja kompanija:Registration fee for me will pay my company (institution) \\/ Kotizaciju za mene plac\\u0301a moja kompanija (institucija) |Sponsor\\/Sponzor:Registration fee for me will pay sponsor \\/ Kotizaciju za mene platic\\u0301e sponzor\"', NULL, NULL, 1, 0, 1, 0, '2024-11-10 07:22:07', '2025-03-14 11:24:57'),
(34, 11, 'sponsor_name', 'Organization, Institution, Sponsor / Organizacija, institucija, sponzor', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-9', 'text', NULL, NULL, NULL, 1, 0, 1, 0, '2024-11-10 07:36:43', '2025-02-18 21:42:33'),
(35, 11, 'sponsor_vat', 'Vat No/PIB', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-3', 'text', NULL, NULL, NULL, 2, 0, 1, 0, '2024-11-10 07:37:24', '2025-02-18 21:42:50'),
(36, 11, 'sponsor_address', 'Address/Adresa', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-5', 'text', NULL, NULL, NULL, 3, 0, 1, 0, '2024-11-10 07:37:59', '2025-02-18 21:43:03'),
(37, 11, 'sponsor_city', 'City/Grad', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-5', 'text', NULL, NULL, NULL, 4, 0, 1, 0, '2024-11-10 07:38:36', '2025-02-18 21:43:12'),
(38, 11, 'sponsor_zip', 'Postal Code/Poštanski broj', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-2', 'text', NULL, NULL, NULL, 5, 0, 1, 0, '2024-11-10 07:39:19', '2025-02-18 21:43:41'),
(39, 11, 'sponsor_country', 'Country/Država', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-4', 'dropdown', '\"Afghanistan|Albania|Algeria|Andorra|Angola|Antigua and Barbuda|Argentina|Armenia|Australia|Austria|Azerbaijan|Bahamas|Bahrain|Bangladesh|Barbados|Belarus|Belgium|Belize|Benin|Bhutan|Bolivia|Bosnia and Herzegovina|Botswana|Brazil|Brunei|Bulgaria|Burkina Faso|Burundi|Cambodia|Cameroon|Canada|Cape Verde|Central African Republic|Chad|Chile|China|Colombia|Comoros|Congo-Brazzaville|Congo-Kinshasa|Costa Rica|Croatia|Cuba|Cyprus|Czech Republic|C\\u00f4te d\'Ivoire|Democratic People\\u2019s Republic of Korea|Democratic Republic of the Congo|Denmark|Djibouti|Dominica|Dominican Republic|East Timor|Ecuador|Egypt|El Salvador|Equatorial Guinea|Eritrea|Estonia|Eswatini|Ethiopia|Fiji|Finland|France|Gabon|Gambia|Georgia|Germany|Ghana|Greece|Grenada|Guatemala|Guinea|Guinea-Bissau|Guyana|Haiti|Honduras|Hungary|Iceland|India|Indonesia|Iran|Iraq|Ireland|Israel|Italy|Jamaica|Japan|Jordan|Kazakhstan|Kenya|Kiribati|Kosovo*|Kuwait|Kyrgyzstan|Laos|Latvia|Lebanon|Lesotho|Liberia|Libya|Liechtenstein|Lithuania|Luxembourg|Madagascar|Malawi|Malaysia|Maldives|Mali|Malta|Marshall Islands|Mauritania|Mauritius|Mexico|Micronesia|Moldova|Monaco|Mongolia|Montenegro|Morocco|Mozambique|Myanmar|Namibia|Nauru|Nepal|Netherlands|New Zealand|Nicaragua|Niger|Nigeria|North Korea|North Macedonia|Norway|Oman|Pakistan|Palau|Palestine|Panama|Papua New Guinea|Paraguay|Peru|Philippines|Poland|Portugal|Qatar|Romania|Russia|Rwanda|Samoa|San Marino|Sao Tome and Principe|Saudi Arabia|Senegal|Serbia|Seychelles|Sierra Leone|Singapore|Slovakia|Slovenia|Solomon Islands|Somalia|South Africa|South Korea|South Sudan|Spain|Sri Lanka|St. Kitts and Nevis|St. Lucia|St. Vincent and the Grenadines|Sudan|Suriname|Sweden|Switzerland|Syria|Tajikistan|Tanzania|Timor-Leste|Thailand|Togo|Tokelau|Tonga|Trinidad and Tobago|Tunisia|Turkey|Turkmenistan|Tuvalu|Uganda|Ukraine|United Arab Emirates|United Kingdom|United States of America|Uruguay|Uzbekistan|Vanuatu|Vatican City|Venezuela|Vietnam|Yemen|Zambia|Zimbabwe\"', NULL, NULL, 6, 0, 1, 0, '2024-11-10 07:40:40', '2025-02-18 21:44:36'),
(40, 11, 'sponsor_phone', 'Phone/Telefon', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-4', 'text', NULL, NULL, NULL, 7, 0, 1, 0, '2024-11-10 07:42:57', '2025-02-18 21:44:49'),
(41, 11, 'sponsor_email', 'Email Address / Email adresa * \r\nSponsor / Sponzor – Contact / Kontakt', NULL, NULL, 1, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-4', 'text', NULL, NULL, NULL, 8, 0, 1, 0, '2024-11-10 07:43:28', '2025-02-18 21:45:41'),
(42, 12, 'payment_intro_text', 'Payment Intro Text', NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-12', 'placeholder', NULL, '<p></p><p><br></p>', NULL, 1, 0, 1, 0, '2024-11-10 08:31:42', '2025-02-18 21:55:03'),
(43, 12, 'payment_method_id', 'Payment Method', NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-12', 'payment-options', NULL, '<p><br></p>', NULL, 2, 0, 1, 0, '2024-11-10 08:32:54', '2024-11-11 06:29:37'),
(62, 3, 'student_card', 'First index page/Slika prve strane indeksa', NULL, NULL, 0, 'Student card. Only image (first index page),.jpg, .png files are acceptable (max 1MB) / Studentska kartica/indeks* Prihvatljive su samo slike (prva strana indeksa), .jpg, .png datoteke (maksimalno 1 MB)', 0, NULL, NULL, NULL, NULL, 'col-md-12', 'file', NULL, NULL, NULL, 2, 1, 0, 0, '2024-11-19 20:34:38', '2025-03-13 07:19:52'),
(68, 9, 'allergy_note', 'Allergy note/Napomena o alergijama', NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-12 d-none', 'text', NULL, '<p><span style=\"color: #000000; font-size: 11pt;\">After your complete on-line registration, a reply e-mail will be sent to your registered e-mail address automatically along with a pro-forma invoice with payment instruction. If you do not receive it within 24 hours, please contact </span><a href=\"mailto:sasap_posta@yahoo.com\" target=\"_blank\" rel=\"noopener noreferrer nofollow\"><span style=\"color: #0000ff; font-size: 11pt;\"><u>sasap_posta@yahoo.com</u></span></a><span style=\"color: #0000ff; font-size: 11pt;\"><u>.</u></span><span style=\"color: #000000; font-size: 11pt;\"><br>A final invoice will be sent after the event.&nbsp;</span></p>\r\n<p><span style=\"color: #000000; font-size: 11pt;\">Please review it carefully and take note of your registration number. This number will be requested for any change or check.</span></p>\r\n<p>&nbsp;</p>\r\n<p><span style=\"color: #000000; font-size: 11pt;\">Nakon popunjavanja on-line registracije, na va&scaron;u registrovanu e-mail adresu automatski će biti poslat odgovor e-po&scaron;te zajedno sa profakturom sa uputstvom za plaćanje. Ako ga ne dobijete u roku od 24 sata, kontaktirajte&nbsp; </span><a href=\"mailto:sasap_posta@yahoo.com\" target=\"_blank\" rel=\"noopener noreferrer nofollow\"><span style=\"color: #0000ff; font-size: 11pt;\"><u>sasap_posta@yahoo.com</u></span></a><span style=\"color: #000000; font-size: 11pt;\"> .</span></p>\r\n<p><span style=\"color: #000000; font-size: 11pt;\">Konačna faktura će biti poslata nakon događaja.&nbsp;</span></p>\r\n<p><span style=\"color: #000000; font-size: 11pt;\">Pažljivo pregledajte i zabeležite svoj registracioni broj. Ovaj broj će biti zatražen za bilo kakvu promenu ili proveru.</span></p>', 'let dietaryRestrictionOther = document.getElementById(\'allergy_note\');\r\nif(formData.dietary_requirements == \'Allergies/Alergije\'){\r\n  dietaryRestrictionOther.parentElement.parentElement.classList.remove(\'d-none\');\r\n}else{\r\n	dietaryRestrictionOther.parentElement.parentElement.classList.add(\'d-none\');\r\n}', 7, 0, 0, 0, '2025-01-30 19:29:57', '2025-03-10 22:05:16'),
(70, 3, 'visitor_info', NULL, NULL, NULL, 0, 'The VISITORS Daily ticket for visiting the EERVC Exhibition, only includes the admission to\r\nthe exhibition area for one day and coffee refreshment but does NOT include the scientific\r\nprogram. Anyone who already has a Delegate or Student Registration fee does not need to\r\nregister separately for visiting the exhibition. Conversely, however, this is not the case.', 0, NULL, NULL, NULL, NULL, 'col-md-12', 'placeholder', NULL, '<p>The VISITORS Daily ticket for visiting the EERVC Exhibition, only includes the admission to the exhibition area for one day and coffee refreshment but does NOT include the scientific program. Anyone who already has a Delegate or Student Registration fee does not need to register separately for visiting the exhibition. Conversely, however, this is not the case.</p>\r\n<p>&nbsp;</p>\r\n<p><span style=\"color: #000000; font-size: 11pt;\">Dnevna karta POSETILAC za posetu izložbe SIVEMAP uključuje samo ulaz u izložbeni prostor na jedan dan, ali NE uključuje naučni program. Svako ko već ima kotizaciju za delegate ili studente, ne mora se posebno registrovati za posetu izložbi. Obrnuto, međutim, to nije slučaj.</span></p>', NULL, 7, 1, 0, 0, '2025-02-04 07:23:22', '2025-03-13 07:07:01'),
(71, 3, 'daily_ticket_1', 'Day 1, May 9 / 1. dan, 9. maj', NULL, NULL, 0, NULL, 1, 25, '25,00 € (3.000,00 RSD)', NULL, NULL, NULL, 'checkbox', NULL, NULL, NULL, 8, 1, 1, 0, '2025-02-05 10:12:09', '2025-03-13 07:07:09'),
(72, 3, 'daily_ticket_2', 'Day 2, May 10 / 2. dan, 10. maj', NULL, NULL, 0, NULL, 1, 25, '25,00 € (3.000,00 RSD)', NULL, NULL, NULL, 'checkbox', NULL, NULL, NULL, 9, 1, 1, 0, '2025-02-05 10:14:03', '2025-03-13 07:07:22'),
(76, 2, 'registration_number', 'Registration number/Broj licence', NULL, NULL, 0, NULL, 0, NULL, NULL, NULL, NULL, 'col-md-3', 'text', NULL, NULL, NULL, 3, 0, 0, 1, '2025-02-21 10:45:24', '2025-03-06 22:08:42'),
(77, 3, 'student_card_pos', 'Student Card/Studentski index', NULL, NULL, 0, 'Send a copy of the certificate of completion of studies/diploma / Poslati kopiju potvrde o završetku studija/diplome', 0, NULL, NULL, NULL, NULL, 'col-md-12', 'file', NULL, NULL, NULL, 5, 1, 0, 0, '2025-03-10 20:26:00', '2025-03-13 07:08:54'),
(78, 3, 'student_card_2', 'Last semester page/Slika zadnjeg semestra', NULL, NULL, 0, 'Student card. Only image (Last semester page),.jpg, .png files are acceptable (max 1MB) / Studentska kartica/indeks* Prihvatljive su samo slike (strana poslednjeg semestra), .jpg, .png datoteke (maksimalno 1 MB)', 0, NULL, NULL, NULL, NULL, NULL, 'file', NULL, NULL, NULL, 6, 1, 0, 0, '2025-03-13 07:13:32', '2025-03-13 07:19:36');

-- --------------------------------------------------------

--
-- Table structure for table `registration_section_field_values`
--

CREATE TABLE `registration_section_field_values` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `registration_id` bigint UNSIGNED NOT NULL,
  `registration_section_field_id` bigint UNSIGNED NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Developer', 'Main role for system', '2024-11-05 11:04:16', '2024-11-05 11:04:16'),
(2, 'Administrator', 'Administration of Systen', '2024-11-13 09:56:25', '2024-11-13 09:56:25');

-- --------------------------------------------------------

--
-- Table structure for table `role_user`
--

CREATE TABLE `role_user` (
  `id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_user`
--

INSERT INTO `role_user` (`id`, `role_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 2, 2, NULL, NULL),
(3, 2, 3, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('tfaCYcicpluXLU3hZKawGewM8JVWJWMJCtxTjn3M', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiYUN2S3gxWURwTENxendoRTI5eU1IaUZPN3czb3R0VHlNazdsREtEQiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjA6e31zOjU0OiJsb2dpbl9iYWNrZW5kXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1741956148);

-- --------------------------------------------------------

--
-- Table structure for table `translations`
--

CREATE TABLE `translations` (
  `id` bigint UNSIGNED NOT NULL,
  `locale` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `translations`
--

INSERT INTO `translations` (`id`, `locale`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'en', 'welcome', 'Welcome', NULL, NULL),
(2, 'sr', 'welcome', 'Dobrodošli', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `backend` tinyint(1) NOT NULL DEFAULT '0',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `backend`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Srdjan Kordic', 'srdjank90@gmail.com', NULL, '$2y$12$diX8KoxnL6MrieL9PIS.XuZUJIqqMNpJ6sVGYWGJMOcYHinrOvDPi', 1, NULL, '2024-11-05 11:04:16', '2024-11-05 11:04:16'),
(2, 'Kostadin Mihailovic', 'kosta@gmail.com', NULL, '$2y$12$UPLnFJVUV.UH8QlZYE/uo.QdXof2n.9ceaYgMbXbammCvROylBUou', 1, NULL, '2024-11-13 09:56:59', '2024-11-13 09:56:59'),
(3, 'Admin', 'admin@sasap.org.rs', NULL, '$2y$12$euR9cRUAOxMJ9WwN44H2peTW4C/kZfNUDc7JdzgNoTVH1MY.Cgh0S', 1, NULL, '2024-11-15 12:19:28', '2025-02-25 14:09:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `memberships`
--
ALTER TABLE `memberships`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_unique` (`name`);

--
-- Indexes for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD PRIMARY KEY (`id`),
  ADD KEY `permission_role_permission_id_foreign` (`permission_id`),
  ADD KEY `permission_role_role_id_foreign` (`role_id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration_fees`
--
ALTER TABLE `registration_fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration_fee_field`
--
ALTER TABLE `registration_fee_field`
  ADD PRIMARY KEY (`id`),
  ADD KEY `registration_fee_field_registration_fee_id_foreign` (`registration_fee_id`),
  ADD KEY `registration_fee_field_registration_field_id_foreign` (`registration_field_id`);

--
-- Indexes for table `registration_sections`
--
ALTER TABLE `registration_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registration_sections_name_unique` (`name`);

--
-- Indexes for table `registration_section_fields`
--
ALTER TABLE `registration_section_fields`
  ADD PRIMARY KEY (`id`),
  ADD KEY `registration_section_fields_registration_section_id_foreign` (`registration_section_id`);

--
-- Indexes for table `registration_section_field_values`
--
ALTER TABLE `registration_section_field_values`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indexes for table `role_user`
--
ALTER TABLE `role_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_user_role_id_foreign` (`role_id`),
  ADD KEY `role_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `translations`
--
ALTER TABLE `translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `translations_locale_key_unique` (`locale`,`key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `memberships`
--
ALTER TABLE `memberships`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `permission_role`
--
ALTER TABLE `permission_role`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=535;

--
-- AUTO_INCREMENT for table `registration_fees`
--
ALTER TABLE `registration_fees`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `registration_fee_field`
--
ALTER TABLE `registration_fee_field`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `registration_sections`
--
ALTER TABLE `registration_sections`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `registration_section_fields`
--
ALTER TABLE `registration_section_fields`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `registration_section_field_values`
--
ALTER TABLE `registration_section_field_values`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14092;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `role_user`
--
ALTER TABLE `role_user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `translations`
--
ALTER TABLE `translations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `registration_fee_field`
--
ALTER TABLE `registration_fee_field`
  ADD CONSTRAINT `registration_fee_field_registration_fee_id_foreign` FOREIGN KEY (`registration_fee_id`) REFERENCES `registration_fees` (`id`),
  ADD CONSTRAINT `registration_fee_field_registration_field_id_foreign` FOREIGN KEY (`registration_field_id`) REFERENCES `registration_section_fields` (`id`);

--
-- Constraints for table `registration_section_fields`
--
ALTER TABLE `registration_section_fields`
  ADD CONSTRAINT `registration_section_fields_registration_section_id_foreign` FOREIGN KEY (`registration_section_id`) REFERENCES `registration_sections` (`id`);

--
-- Constraints for table `role_user`
--
ALTER TABLE `role_user`
  ADD CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
