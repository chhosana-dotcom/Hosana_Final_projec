-- Insert Staff
INSERT INTO staff (Name, Department, Position, ContactInfo, created_at, updated_at) VALUES
('John Doe', 'Pharmacy', 'Pharmacist Assistant', '0700123456', NOW(), NOW()),
('Jane Smith', 'Pharmacy', 'Stock Manager', '0700123457', NOW(), NOW()),
('Mike Johnson', 'Pharmacy', 'Dispenser', '0700123458', NOW(), NOW());

-- Insert Items
INSERT INTO items (ItemName, Category, Description, Supplier, UnitPrice, InitialQuantity, ExpiryDate, CurrentStock, ReorderLevel, Status, created_at, updated_at) VALUES
('Paracetamol 500mg', 'Pain Relief', 'Paracetamol tablets 500mg', 'Medical Suppliers Ltd', 0.50, 1000, '2026-12-31', 950, 100, 'Active', NOW(), NOW()),
('Amoxicillin 250mg', 'Antibiotics', 'Antibiotic capsules', 'Health Pharma Inc', 2.50, 500, '2026-06-30', 480, 50, 'Active', NOW(), NOW()),
('Vitamin C 1000mg', 'Supplements', 'Vitamin C supplement', 'Wellness Products', 1.20, 800, '2027-03-15', 760, 100, 'Active', NOW(), NOW()),
('Ibuprofen 400mg', 'Pain Relief', 'Anti-inflammatory tablets', 'Medical Suppliers Ltd', 0.75, 600, '2026-09-20', 550, 80, 'Active', NOW(), NOW()),
('Cough Syrup', 'Respiratory', 'Relief cough syrup 100ml', 'Health Pharma Inc', 3.00, 200, '2025-08-10', 180, 30, 'Active', NOW(), NOW());

-- Insert Patients
INSERT INTO patients (Name, DOB, Age, Sex, ContactInfo, created_at, updated_at) VALUES
('Alice Brown', '1985-03-15', 39, 'Female', '0712345678', NOW(), NOW()),
('Robert Wilson', '1975-07-22', 49, 'Male', '0712345679', NOW(), NOW()),
('Sarah Davis', '1995-11-08', 29, 'Female', '0712345680', NOW(), NOW()),
('David Miller', '1980-05-30', 44, 'Male', '0712345681', NOW(), NOW());

-- Insert Pharmacists
INSERT INTO pharmacists (Name, LicenseNumber, ContactInfo, Status, created_at, updated_at) VALUES
('Dr. Emily Chen', 'PH-001-2025', '0700111222', 'Active', NOW(), NOW()),
('Dr. Marcus Thompson', 'PH-002-2025', '0700111223', 'Active', NOW(), NOW()),
('Dr. Lisa Anderson', 'PH-003-2025', '0700111224', 'Active', NOW(), NOW());

-- Insert Requisitions
INSERT INTO requisitions (StaffID, ItemID, QuantityRequested, RequestedDate, created_at, updated_at) VALUES
(1, 1, 100, NOW(), NOW(), NOW()),
(2, 2, 50, NOW(), NOW(), NOW()),
(1, 3, 75, NOW(), NOW(), NOW()),
(3, 4, 120, NOW(), NOW(), NOW());

-- Insert Prescriptions
INSERT INTO prescriptions (PatientID, DocterName, PrescriptionDate, Status, created_at, updated_at) VALUES
(1, 'Dr. Ahmed Hassan', NOW(), 'Pending', NOW(), NOW()),
(2, 'Dr. Fatima Mohamed', NOW(), 'Completed', NOW(), NOW()),
(3, 'Dr. Ahmed Hassan', NOW(), 'Pending', NOW(), NOW()),
(4, 'Dr. Yusuf Ibrahim', NOW(), 'Completed', NOW(), NOW());
