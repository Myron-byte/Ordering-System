/*
  Automotive Vehicle Ordering System Database Schema
  Thesis Project - Vehicle Dealership Management System
  Based on: MySQL Sample Database (classicmodels)
  Updated: May 2026
  Theme: Automotive Vehicles instead of Scale Models
*/

/* Create the database */
CREATE DATABASE IF NOT EXISTS vehicle_ordering_system;

/* Switch to the vehicle_ordering_system database */
USE vehicle_ordering_system;

/* Drop existing tables  */
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS orderdetails;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS offices;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS productlines;

/* Create the tables */

/* ProductLines: Vehicle Categories */
CREATE TABLE productlines (
  productLine varchar(50),
  textDescription varchar(4000) DEFAULT NULL,
  htmlDescription mediumtext,
  image mediumblob,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (productLine)
);

/* Products: Individual Vehicles with Specifications */
CREATE TABLE products (
  productCode varchar(15),
  productName varchar(100) NOT NULL,
  productLine varchar(50) NOT NULL,
  modelYear int NOT NULL,
  make varchar(50) NOT NULL,
  model varchar(50) NOT NULL,
  trim varchar(50) NOT NULL,
  bodyType varchar(30) NOT NULL,
  color varchar(30) NOT NULL,
  engineType varchar(30) NOT NULL,
  engineDisplacement decimal(5,2) DEFAULT NULL,
  transmission varchar(30) NOT NULL,
  fuelType varchar(20) NOT NULL,
  horsepower int DEFAULT NULL,
  productDescription text NOT NULL,
  features text DEFAULT NULL,
  quantityInStock int NOT NULL,
  buyPrice decimal(10,2) NOT NULL,
  MSRP decimal(10,2) NOT NULL,
  created_at timestamp DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (productCode),
  FOREIGN KEY (productLine) REFERENCES productlines (productLine)
);

/* Offices: Dealership Locations */
CREATE TABLE offices (
  officeCode varchar(10),
  city varchar(50) NOT NULL,
  phone varchar(50) NOT NULL,
  addressLine1 varchar(50) NOT NULL,
  addressLine2 varchar(50) DEFAULT NULL,
  state varchar(50) DEFAULT NULL,
  country varchar(50) NOT NULL,
  postalCode varchar(15) NOT NULL,
  territory varchar(10) NOT NULL,
  PRIMARY KEY (officeCode)
);

/* Employees: Sales Representatives and Managers */
CREATE TABLE employees (
  employeeNumber int,
  lastName varchar(50) NOT NULL,
  firstName varchar(50) NOT NULL,
  extension varchar(10) NOT NULL,
  email varchar(100) NOT NULL,
  officeCode varchar(10) NOT NULL,
  reportsTo int DEFAULT NULL,
  jobTitle varchar(50) NOT NULL,
  PRIMARY KEY (employeeNumber),
  FOREIGN KEY (reportsTo) REFERENCES employees (employeeNumber),
  FOREIGN KEY (officeCode) REFERENCES offices (officeCode)
);

/* Customers: Dealership Customers and Fleet Companies */
CREATE TABLE customers (
  customerNumber int,
  customerName varchar(50) NOT NULL,
  contactLastName varchar(50) NOT NULL,
  contactFirstName varchar(50) NOT NULL,
  phone varchar(50) NOT NULL,
  addressLine1 varchar(50) NOT NULL,
  addressLine2 varchar(50) DEFAULT NULL,
  city varchar(50) NOT NULL,
  state varchar(50) DEFAULT NULL,
  postalCode varchar(15) DEFAULT NULL,
  country varchar(50) NOT NULL,
  salesRepEmployeeNumber int DEFAULT NULL,
  creditLimit decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (customerNumber),
  FOREIGN KEY (salesRepEmployeeNumber) REFERENCES employees (employeeNumber)
);

/* Payments: Customer Payment Transactions */
CREATE TABLE payments (
  customerNumber int,
  checkNumber varchar(50) NOT NULL,
  paymentDate date NOT NULL,
  amount decimal(10,2) NOT NULL,
  PRIMARY KEY (customerNumber,checkNumber),
  FOREIGN KEY (customerNumber) REFERENCES customers (customerNumber)
);

/* Orders: Vehicle Purchase Orders */
CREATE TABLE orders (
  orderNumber int,
  orderDate date NOT NULL,
  requiredDate date NOT NULL,
  shippedDate date DEFAULT NULL,
  status varchar(15) NOT NULL,
  comments text,
  customerNumber int NOT NULL,
  PRIMARY KEY (orderNumber),
  FOREIGN KEY (customerNumber) REFERENCES customers (customerNumber)
);

/* OrderDetails: Order Line Items */
CREATE TABLE orderdetails (
  orderNumber int,
  productCode varchar(15) NOT NULL,
  quantityOrdered int NOT NULL,
  priceEach decimal(10,2) NOT NULL,
  orderLineNumber smallint(6) NOT NULL,
  PRIMARY KEY (orderNumber,productCode),
  FOREIGN KEY (orderNumber) REFERENCES orders (orderNumber),
  FOREIGN KEY (productCode) REFERENCES products (productCode)
);

/* ==================== SAMPLE DATA ==================== */

/* Insert Product Lines (Vehicle Categories) */
INSERT INTO productlines (productLine, textDescription, htmlDescription) VALUES
('Sedans', 'Premium and comfortable sedan vehicles for business and personal use', '<p>Our sedan collection includes the latest models with advanced safety features, comfortable interiors, and fuel-efficient engines.</p>'),
('SUVs', 'Sport Utility Vehicles with advanced features and spacious interiors', '<p>Explore our range of SUVs designed for families and adventure seekers with premium comfort and performance.</p>'),
('Trucks', 'Robust trucks for commercial and industrial use', '<p>Heavy-duty trucks with powerful engines and large cargo capacity for commercial operations.</p>'),
('Vans', 'Spacious vans for passenger and cargo transport', '<p>Versatile vans designed for both passenger comfort and cargo flexibility.</p>');

/* Insert Offices (Dealership Locations) */
INSERT INTO offices (officeCode, city, phone, addressLine1, addressLine2, state, country, postalCode, territory) VALUES
('JKT', 'Jakarta', '+62-21-1234567', 'Jl. Sudirman 10', NULL, 'DKI Jakarta', 'Indonesia', '12190', 'Asia'),
('SBY', 'Surabaya', '+62-31-7654321', 'Jl. Pemuda 50', NULL, 'Jawa Timur', 'Indonesia', '60123', 'Asia'),
('BDG', 'Bandung', '+62-22-1111111', 'Jl. Ahmad Yani 100', NULL, 'Jawa Barat', 'Indonesia', '40123', 'Asia');

/* Insert Employees (Sales Representatives and Managers) */
INSERT INTO employees (employeeNumber, lastName, firstName, extension, email, officeCode, reportsTo, jobTitle) VALUES
(1001, 'Santoso', 'Ali', 'x101', 'ali.santoso@dealership.com', 'JKT', NULL, 'Sales Manager'),
(1002, 'Wijaya', 'Budi', 'x102', 'budi.wijaya@dealership.com', 'JKT', 1001, 'Sales Representative'),
(1003, 'Raharjo', 'Citra', 'x103', 'citra.raharjo@dealership.com', 'SBY', 1001, 'Sales Representative'),
(1004, 'Kusuma', 'Dewi', 'x104', 'dewi.kusuma@dealership.com', 'BDG', 1001, 'Sales Representative');

/* Insert Customers (Fleet Companies and Dealership Customers) */
INSERT INTO customers (customerNumber, customerName, contactLastName, contactFirstName, phone, addressLine1, addressLine2, city, state, postalCode, country, salesRepEmployeeNumber, creditLimit) VALUES
(101, 'PT Maju Jaya Transportasi', 'Setiawan', 'Ahmad', '081234567890', 'Jl. Merdeka 10', NULL, 'Jakarta', 'DKI Jakarta', '12110', 'Indonesia', 1002, 500000000.00),
(102, 'CV Logistik Indonesia', 'Gunawan', 'Rudi', '081987654321', 'Jl. Ahmad Yani 5', NULL, 'Surabaya', 'Jawa Timur', '60123', 'Indonesia', 1003, 350000000.00),
(103, 'PT Angkutan Profesional', 'Hartono', 'Slamet', '082123456789', 'Jl. Sudirman 150', NULL, 'Bandung', 'Jawa Barat', '40124', 'Indonesia', 1004, 400000000.00);

/* Insert Products (Vehicles with Specifications) */
INSERT INTO products (productCode, productName, productLine, modelYear, make, model, trim, bodyType, color, engineType, engineDisplacement, transmission, fuelType, horsepower, productDescription, features, quantityInStock, buyPrice, MSRP) VALUES
('VH001', '2024 Honda Accord EX Sedan', 'Sedans', 2024, 'Honda', 'Accord', 'EX', 'Sedan', 'Pearl White', 'V6', 3.50, 'Automatic', 'Petrol', 355, 'Premium sedan with advanced safety features, leather interior, and hybrid efficiency', 'Honda Sensing, Lane Keep Assist, Adaptive Cruise Control, Premium Audio System, Navigation, Sunroof', 15, 250000000.00, 320000000.00),
('VH002', '2024 Toyota Fortuner 4x4 SUV', 'SUVs', 2024, 'Toyota', 'Fortuner', '4x4 VRZ', 'SUV', 'Black Mica', 'V4', 2.80, 'Automatic', 'Diesel', 177, 'Rugged SUV with 4x4 capability, spacious interior for 7 passengers, advanced off-road features', 'All-Terrain Control, Multi-Terrain Select, Hill Descent Control, Panoramic Sunroof, 8-inch Touchscreen, Reverse Camera', 12, 420000000.00, 549000000.00),
('VH003', '2024 Ford Ranger Double Cab Truck', 'Trucks', 2024, 'Ford', 'Ranger', 'Wildtrak', 'Pickup Truck', 'Meteor Gray', 'V4', 2.00, 'Automatic', 'Petrol', 210, 'Powerful pickup truck with 4-wheel drive, large cargo bed, and advanced safety features', 'Terrain Response, Rear Underbody Protection, Integrated Tie Downs, Power Rear Window, Reverse Camera, Cruise Control', 8, 380000000.00, 499000000.00),
('VH004', '2024 Hyundai H350 Van', 'Vans', 2024, 'Hyundai', 'H350', 'Cargo', 'Commercial Van', 'White', 'V4', 2.50, 'Manual', 'Diesel', 170, 'Spacious commercial van with large cargo capacity, ideal for logistics and transport businesses', 'Steel Cargo Flooring, Cargo Tie Points, Dual Sliding Doors, Roof Racks, ABS, Electronic Stability Control', 10, 280000000.00, 359000000.00),
('VH005', '2024 BMW 320i Executive Sedan', 'Sedans', 2024, 'BMW', '320i', 'Executive', 'Sedan', 'Glacier Silver', 'V4', 2.00, 'Automatic', 'Petrol', 184, 'Luxury sedan with premium comfort, advanced technology, and superior performance', 'iDrive System, Leather Interior, Panoramic Sunroof, Adaptive Headlights, Power Seats, Ambient Lighting', 6, 550000000.00, 680000000.00),
('VH006', '2024 Daihatsu Xenia Compact MPV', 'Vans', 2024, 'Daihatsu', 'Xenia', 'R Premium', 'MPV', 'Bordeaux Red Metallic', 'V4', 1.50, 'Automatic', 'Petrol', 105, 'Versatile MPV perfect for families and small businesses with flexible seating', 'Dual Sliding Doors, Captain Seats, Roof Carrier Rack, Power Windows, Air Conditioning, Audio System', 20, 130000000.00, 169000000.00);

/* Insert Orders */
INSERT INTO orders (orderNumber, orderDate, requiredDate, shippedDate, status, comments, customerNumber) VALUES
(1001, '2026-05-15', '2026-05-22', '2026-05-28', 'Shipped', 'Priority delivery requested', 101),
(1002, '2026-05-22', '2026-06-06', NULL, 'Processing', 'Waiting for customer documentation', 102),
(1003, '2026-05-27', '2026-06-16', NULL, 'Pending', 'Fleet order - multiple vehicles', 103);

/* Insert Order Details */
INSERT INTO orderdetails (orderNumber, productCode, quantityOrdered, priceEach, orderLineNumber) VALUES
(1001, 'VH001', 3, 320000000.00, 1),
(1001, 'VH002', 2, 549000000.00, 2),
(1002, 'VH003', 5, 499000000.00, 1),
(1003, 'VH004', 10, 359000000.00, 1),
(1003, 'VH006', 8, 169000000.00, 2);

/* Insert Payments */
INSERT INTO payments (customerNumber, checkNumber, paymentDate, amount) VALUES
(101, 'CHK001', '2026-05-29', 1920000000.00),
(102, 'CHK002', '2026-05-25', 2495000000.00),
(103, 'CHK003', '2026-05-28', 1352000000.00);

/* ==================== SUMMARY ==================== */
/*
Database created with the following entities:
- 4 Vehicle Categories (ProductLines)
- 6 Vehicle Models (Products) with complete specifications
- 3 Dealership Locations (Offices)
- 4 Sales Employees (Employees)
- 3 Transportation Companies (Customers)
- 3 Sample Orders with multiple line items
- 3 Payment records

Total records:
- ProductLines: 4
- Products: 6
- Offices: 3
- Employees: 4
- Customers: 3
- Orders: 3
- OrderDetails: 5
- Payments: 3
*/
