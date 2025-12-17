-- Insert Staff Members
INSERT INTO staff (Name, Department, Position, ContactInfo, created_at, updated_at) VALUES
('John Doe', 'Pharmacy', 'Pharmacist Assistant', '09175551234', NOW(), NOW()),
('Jane Smith', 'Pharmacy', 'Stock Manager', '09175551235', NOW(), NOW()),
('Mike Johnson', 'Pharmacy', 'Dispenser', '09175551236', NOW(), NOW()),
('Sarah Williams', 'Pharmacy', 'Senior Pharmacist', '09175551237', NOW(), NOW()),
('Robert Brown', 'Inventory', 'Stock Checker', '09175551238', NOW(), NOW()),
('Emily Davis', 'Pharmacy', 'Pharmacy Technician', '09175551239', NOW(), NOW());

-- Insert Pharmacy Items
INSERT INTO items (ItemName, Category, Description, Supplier, UnitPrice, InitialQuantity, ExpiryDate, CurrentStock, ReorderLevel, Status, created_at, updated_at) VALUES
('Paracetamol 500mg', 'Pain Relief', 'Paracetamol tablets 500mg - for fever and pain relief', 'Medical Suppliers Ltd', 0.50, 1000, '2026-12-31', 950, 100, 'Active', NOW(), NOW()),
('Amoxicillin 250mg', 'Antibiotics', 'Antibiotic capsules - broad spectrum antibiotic', 'Health Pharma Inc', 2.50, 500, '2026-06-30', 480, 50, 'Active', NOW(), NOW()),
('Vitamin C 1000mg', 'Supplements', 'Vitamin C supplement for immune support', 'Wellness Products', 1.20, 800, '2027-03-15', 760, 100, 'Active', NOW(), NOW()),
('Ibuprofen 400mg', 'Pain Relief', 'Anti-inflammatory tablets for pain and inflammation', 'Medical Suppliers Ltd', 0.75, 600, '2026-09-20', 550, 80, 'Active', NOW(), NOW()),
('Cough Syrup', 'Respiratory', 'Relief cough syrup 100ml bottle', 'Health Pharma Inc', 3.00, 200, '2025-08-10', 180, 30, 'Active', NOW(), NOW()),
('Aspirin 325mg', 'Pain Relief', 'Aspirin for pain and heart health', 'Medical Suppliers Ltd', 0.35, 1200, '2026-11-15', 1100, 150, 'Active', NOW(), NOW()),
('Cetirizine 10mg', 'Allergy', 'Antihistamine for allergies', 'Health Pharma Inc', 1.50, 400, '2026-08-22', 350, 60, 'Active', NOW(), NOW()),
('Omeprazole 20mg', 'Digestive', 'Acid reflux and ulcer treatment', 'Wellness Products', 2.00, 300, '2026-07-10', 280, 40, 'Active', NOW(), NOW()),
('Metformin 500mg', 'Diabetes', 'Diabetes management medication', 'Health Pharma Inc', 1.80, 250, '2026-05-30', 230, 35, 'Active', NOW(), NOW()),
('Lisinopril 10mg', 'Cardiovascular', 'Blood pressure control medication', 'Medical Suppliers Ltd', 2.20, 180, '2026-09-15', 160, 25, 'Active', NOW(), NOW());

-- Insert Patients
INSERT INTO patients (Name, DOB, Age, Sex, ContactInfo, created_at, updated_at) VALUES
('Alice Brown', '1985-03-15', 39, 'Female', '09185551001', NOW(), NOW()),
('Robert Wilson', '1975-07-22', 49, 'Male', '09185551002', NOW(), NOW()),
('Sarah Davis', '1995-11-08', 29, 'Female', '09185551003', NOW(), NOW()),
('David Miller', '1980-05-30', 44, 'Male', '09185551004', NOW(), NOW()),
('Jennifer Taylor', '1988-12-10', 36, 'Female', '09185551005', NOW(), NOW()),
('Michael Anderson', '1992-02-14', 32, 'Male', '09185551006', NOW(), NOW()),
('Lisa Martinez', '1987-06-25', 37, 'Female', '09185551007', NOW(), NOW()),
('James Thompson', '1979-09-18', 45, 'Male', '09185551008', NOW(), NOW());

-- Insert Pharmacists
INSERT INTO pharmacists (Name, LicenseNumber, ContactInfo, Status, created_at, updated_at) VALUES
('Dr. Emily Chen', 'PH-001-2025', '09175552001', 'Active', NOW(), NOW()),
('Dr. Marcus Thompson', 'PH-002-2025', '09175552002', 'Active', NOW(), NOW()),
('Dr. Lisa Anderson', 'PH-003-2025', '09175552003', 'Active', NOW(), NOW());

-- Insert Requisitions
INSERT INTO requisitions (StaffID, ItemID, QuantityRequested, RequestedDate, created_at, updated_at) VALUES
(1, 1, 100, '2025-12-15 08:30:00', NOW(), NOW()),
(2, 2, 50, '2025-12-15 09:15:00', NOW(), NOW()),
(1, 3, 75, '2025-12-15 10:45:00', NOW(), NOW()),
(3, 4, 120, '2025-12-16 08:00:00', NOW(), NOW());

-- Insert Prescriptions
INSERT INTO prescriptions (PatientID, PharmacistID, DocterName, PrescriptionDate, Status, created_at, updated_at) VALUES
(1, 1, 'Dr. Ahmed Hassan', '2025-12-15 14:30:00', 'Pending', NOW(), NOW()),
(2, 2, 'Dr. Fatima Mohamed', '2025-12-15 15:00:00', 'Completed', NOW(), NOW()),
(3, 1, 'Dr. Ahmed Hassan', '2025-12-16 09:30:00', 'Pending', NOW(), NOW()),
(4, 3, 'Dr. Yusuf Ibrahim', '2025-12-16 10:15:00', 'Completed', NOW(), NOW());
