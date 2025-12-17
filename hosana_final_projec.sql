-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2025 at 04:07 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hosana_final_projec`
--

-- --------------------------------------------------------

--
-- Table structure for table `acknowledgments`
--

CREATE TABLE `acknowledgments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `RequisitionID` bigint(20) UNSIGNED NOT NULL,
  `StaffID` bigint(20) UNSIGNED NOT NULL,
  `AcknowledgmentDate` datetime NOT NULL,
  `Status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dispenses`
--

CREATE TABLE `dispenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ItemID` bigint(20) UNSIGNED DEFAULT NULL,
  `PrescriptionID` bigint(20) UNSIGNED NOT NULL,
  `QuantityDispensed` int(11) NOT NULL,
  `BatchNumber` varchar(255) DEFAULT NULL,
  `ExpiryDate` date DEFAULT NULL,
  `DispenseDate` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `issuances`
--

CREATE TABLE `issuances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ItemID` bigint(20) UNSIGNED NOT NULL,
  `RecipientType` varchar(255) NOT NULL,
  `RecipientID` bigint(20) UNSIGNED DEFAULT NULL,
  `DateIssued` datetime NOT NULL,
  `ReasonOfIssuance` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ItemName` varchar(255) NOT NULL,
  `Category` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL,
  `Supplier` varchar(255) NOT NULL,
  `UnitPrice` decimal(10,2) NOT NULL,
  `InitialQuantity` int(11) NOT NULL DEFAULT 0,
  `ExpiryDate` date DEFAULT NULL,
  `CurrentStock` int(11) NOT NULL DEFAULT 0,
  `ReorderLevel` int(11) NOT NULL DEFAULT 10,
  `Status` enum('Active','Inactive','Discontinued') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `ItemName`, `Category`, `Description`, `Supplier`, `UnitPrice`, `InitialQuantity`, `ExpiryDate`, `CurrentStock`, `ReorderLevel`, `Status`, `created_at`, `updated_at`) VALUES
(1, 'Paracetamol 500mg', 'Pain Relief', 'Paracetamol tablets 500mg - for fever and pain relief', 'Medical Suppliers Ltd', 8.50, 1000, '2026-12-31', 950, 100, 'Active', '2025-12-17 02:59:21', '2025-12-16 19:05:42'),
(2, 'Amoxicillin 250mg', 'Antibiotics', 'Antibiotic capsules - broad spectrum antibiotic', 'Health Pharma Inc', 2.50, 500, '2026-06-30', 480, 50, 'Active', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(3, 'Vitamin C 1000mg', 'Supplements', 'Vitamin C supplement for immune support', 'Wellness Products', 1.20, 800, '2027-03-15', 760, 100, 'Active', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(4, 'Ibuprofen 400mg', 'Pain Relief', 'Anti-inflammatory tablets for pain and inflammation', 'Medical Suppliers Ltd', 0.75, 600, '2026-09-20', 550, 80, 'Active', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(5, 'Cough Syrup', 'Respiratory', 'Relief cough syrup 100ml bottle', 'Health Pharma Inc', 3.00, 200, '2025-08-10', 180, 30, 'Active', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(6, 'Aspirin 325mg', 'Pain Relief', 'Aspirin for pain and heart health', 'Medical Suppliers Ltd', 5.35, 1200, '2026-11-15', 1100, 150, 'Active', '2025-12-17 02:59:21', '2025-12-16 19:06:00'),
(7, 'Cetirizine 10mg', 'Allergy', 'Antihistamine for allergies', 'Health Pharma Inc', 1.50, 400, '2026-08-22', 350, 60, 'Active', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(8, 'Omeprazole 20mg', 'Digestive', 'Acid reflux and ulcer treatment', 'Wellness Products', 2.00, 300, '2026-07-10', 280, 40, 'Active', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(9, 'Metformin 500mg', 'Diabetes', 'Diabetes management medication', 'Health Pharma Inc', 1.80, 250, '2026-05-30', 230, 35, 'Active', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(10, 'Lisinopril 10mg', 'Cardiovascular', 'Blood pressure control medication', 'Medical Suppliers Ltd', 2.20, 180, '2026-09-15', 160, 25, 'Active', '2025-12-17 02:59:21', '2025-12-17 02:59:21');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_11_24_000001_create_staff_table', 1),
(6, '2025_11_24_000002_create_items_table', 1),
(7, '2025_11_24_000003_create_patients_table', 1),
(8, '2025_11_24_000004_create_pharmacists_table', 1),
(9, '2025_11_24_000005_create_requisitions_table', 1),
(10, '2025_11_24_000006_create_acknowledgments_table', 1),
(11, '2025_11_24_000007_create_issuances_table', 1),
(12, '2025_11_24_000008_create_stock_adjustments_table', 1),
(13, '2025_11_24_000009_create_prescriptions_table', 1),
(14, '2025_11_24_000010_create_dispenses_table', 1),
(15, '2025_11_24_000011_create_returns_table', 1),
(16, '2025_11_26_000001_remove_pharmacist_from_prescriptions', 1),
(17, '2025_12_15_000001_add_pharmacist_to_prescriptions', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `Name` varchar(255) NOT NULL,
  `DOB` date DEFAULT NULL,
  `Age` int(11) NOT NULL,
  `Sex` varchar(255) NOT NULL,
  `ContactInfo` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `Name`, `DOB`, `Age`, `Sex`, `ContactInfo`, `created_at`, `updated_at`) VALUES
(1, 'Alice Brown', '1985-03-15', 39, 'Female', '09185551001', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(2, 'Robert Wilson', '1975-07-22', 49, 'Male', '09185551002', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(3, 'Sarah Davis', '1995-11-08', 29, 'Female', '09185551003', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(4, 'David Miller', '1980-05-30', 44, 'Male', '09185551004', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(5, 'Jennifer Taylor', '1988-12-10', 36, 'Female', '09185551005', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(6, 'Michael Anderson', '1992-02-14', 32, 'Male', '09185551006', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(7, 'Lisa Martinez', '1987-06-25', 37, 'Female', '09185551007', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(8, 'James Thompson', '1979-09-18', 45, 'Male', '09185551008', '2025-12-17 02:59:21', '2025-12-17 02:59:21');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pharmacists`
--

CREATE TABLE `pharmacists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `Name` varchar(255) NOT NULL,
  `LicenseNumber` varchar(255) NOT NULL,
  `ContactInfo` varchar(255) NOT NULL,
  `Status` varchar(255) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pharmacists`
--

INSERT INTO `pharmacists` (`id`, `Name`, `LicenseNumber`, `ContactInfo`, `Status`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Emily Chen', 'PH-001-2025', '09175552001', 'Active', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(2, 'Dr. Marcus Thompson', 'PH-002-2025', '09175552002', 'Active', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(3, 'Dr. Lisa Anderson', 'PH-003-2025', '09175552003', 'Active', '2025-12-17 02:59:21', '2025-12-17 02:59:21');

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `PatientID` bigint(20) UNSIGNED NOT NULL,
  `PharmacistID` bigint(20) UNSIGNED DEFAULT NULL,
  `DocterName` varchar(255) NOT NULL,
  `PrescriptionDate` datetime NOT NULL,
  `Status` varchar(255) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `PatientID`, `PharmacistID`, `DocterName`, `PrescriptionDate`, `Status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Dr. Ahmed Hassan', '2025-12-15 14:30:00', 'Pending', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(2, 2, 2, 'Dr. Fatima Mohamed', '2025-12-15 15:00:00', 'Completed', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(3, 3, 1, 'Dr. Ahmed Hassan', '2025-12-16 09:30:00', 'Pending', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(4, 4, 3, 'Dr. Yusuf Ibrahim', '2025-12-16 10:15:00', 'Completed', '2025-12-17 02:59:21', '2025-12-17 02:59:21');

-- --------------------------------------------------------

--
-- Table structure for table `requisitions`
--

CREATE TABLE `requisitions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `StaffID` bigint(20) UNSIGNED NOT NULL,
  `ItemID` bigint(20) UNSIGNED NOT NULL,
  `QuantityRequested` int(11) NOT NULL,
  `RequestedDate` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `requisitions`
--

INSERT INTO `requisitions` (`id`, `StaffID`, `ItemID`, `QuantityRequested`, `RequestedDate`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 100, '2025-12-15 08:30:00', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(2, 2, 2, 50, '2025-12-17 00:00:00', '2025-12-17 02:59:21', '2025-12-16 19:06:32'),
(3, 1, 3, 75, '2025-12-25 00:00:00', '2025-12-17 02:59:21', '2025-12-16 19:06:45'),
(4, 3, 4, 120, '2025-12-16 08:00:00', '2025-12-17 02:59:21', '2025-12-17 02:59:21');

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE `returns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ItemID` bigint(20) UNSIGNED NOT NULL,
  `DispenseID` bigint(20) UNSIGNED NOT NULL,
  `QuantityReturned` int(11) NOT NULL,
  `Condition` varchar(255) NOT NULL,
  `ReturnDate` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Department` varchar(255) NOT NULL,
  `Position` varchar(255) NOT NULL,
  `ContactInfo` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `Name`, `Department`, `Position`, `ContactInfo`, `created_at`, `updated_at`) VALUES
(1, 'John Doe', 'Pharmacy', 'Pharmacist Assistant', '09175551234', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(2, 'Jane Smith', 'Pharmacy', 'Stock Manager', '09175551235', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(3, 'Mike Johnson', 'Pharmacy', 'Dispenser', '09175551236', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(4, 'Sarah Williams', 'Pharmacy', 'Senior Pharmacist', '09175551237', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(5, 'Robert Brown', 'Inventory', 'Stock Checker', '09175551238', '2025-12-17 02:59:21', '2025-12-17 02:59:21'),
(6, 'Emily Davis', 'Pharmacy', 'Pharmacy Technician', '09175551239', '2025-12-17 02:59:21', '2025-12-17 02:59:21');

-- --------------------------------------------------------

--
-- Table structure for table `stock_adjustments`
--

CREATE TABLE `stock_adjustments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ItemID` bigint(20) UNSIGNED NOT NULL,
  `AdjustmentType` varchar(255) NOT NULL,
  `QuantityAdjusted` int(11) NOT NULL,
  `Reason` text DEFAULT NULL,
  `DateAdjusted` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `acknowledgments`
--
ALTER TABLE `acknowledgments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `acknowledgments_requisitionid_foreign` (`RequisitionID`),
  ADD KEY `acknowledgments_staffid_foreign` (`StaffID`);

--
-- Indexes for table `dispenses`
--
ALTER TABLE `dispenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dispenses_itemid_foreign` (`ItemID`),
  ADD KEY `dispenses_prescriptionid_foreign` (`PrescriptionID`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `issuances`
--
ALTER TABLE `issuances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `issuances_itemid_foreign` (`ItemID`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `pharmacists`
--
ALTER TABLE `pharmacists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pharmacists_licensenumber_unique` (`LicenseNumber`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `prescriptions_patientid_foreign` (`PatientID`),
  ADD KEY `prescriptions_pharmacistid_foreign` (`PharmacistID`);

--
-- Indexes for table `requisitions`
--
ALTER TABLE `requisitions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `requisitions_staffid_foreign` (`StaffID`),
  ADD KEY `requisitions_itemid_foreign` (`ItemID`);

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `returns_itemid_foreign` (`ItemID`),
  ADD KEY `returns_dispenseid_foreign` (`DispenseID`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_adjustments`
--
ALTER TABLE `stock_adjustments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_adjustments_itemid_foreign` (`ItemID`);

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
-- AUTO_INCREMENT for table `acknowledgments`
--
ALTER TABLE `acknowledgments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dispenses`
--
ALTER TABLE `dispenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `issuances`
--
ALTER TABLE `issuances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pharmacists`
--
ALTER TABLE `pharmacists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `requisitions`
--
ALTER TABLE `requisitions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `stock_adjustments`
--
ALTER TABLE `stock_adjustments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `acknowledgments`
--
ALTER TABLE `acknowledgments`
  ADD CONSTRAINT `acknowledgments_requisitionid_foreign` FOREIGN KEY (`RequisitionID`) REFERENCES `requisitions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `acknowledgments_staffid_foreign` FOREIGN KEY (`StaffID`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `dispenses`
--
ALTER TABLE `dispenses`
  ADD CONSTRAINT `dispenses_itemid_foreign` FOREIGN KEY (`ItemID`) REFERENCES `items` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `dispenses_prescriptionid_foreign` FOREIGN KEY (`PrescriptionID`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `issuances`
--
ALTER TABLE `issuances`
  ADD CONSTRAINT `issuances_itemid_foreign` FOREIGN KEY (`ItemID`) REFERENCES `items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_patientid_foreign` FOREIGN KEY (`PatientID`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `prescriptions_pharmacistid_foreign` FOREIGN KEY (`PharmacistID`) REFERENCES `pharmacists` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `requisitions`
--
ALTER TABLE `requisitions`
  ADD CONSTRAINT `requisitions_itemid_foreign` FOREIGN KEY (`ItemID`) REFERENCES `items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `requisitions_staffid_foreign` FOREIGN KEY (`StaffID`) REFERENCES `staff` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `returns`
--
ALTER TABLE `returns`
  ADD CONSTRAINT `returns_dispenseid_foreign` FOREIGN KEY (`DispenseID`) REFERENCES `dispenses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `returns_itemid_foreign` FOREIGN KEY (`ItemID`) REFERENCES `items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_adjustments`
--
ALTER TABLE `stock_adjustments`
  ADD CONSTRAINT `stock_adjustments_itemid_foreign` FOREIGN KEY (`ItemID`) REFERENCES `items` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
