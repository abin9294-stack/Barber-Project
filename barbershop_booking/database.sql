CREATE DATABASE IF NOT EXISTS barbershop_db;
USE barbershop_db;

CREATE TABLE branches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL
);

CREATE TABLE barbers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    branch_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    specialty VARCHAR(100) NOT NULL,
    FOREIGN KEY (branch_id) REFERENCES branches(id) ON DELETE CASCADE
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(30) UNIQUE NOT NULL,
    branch_id INT NOT NULL,
    barber_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    booking_date DATE NOT NULL,
    booking_time VARCHAR(10) NOT NULL,
    service_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_slot (barber_id, booking_date, booking_time),
    FOREIGN KEY (branch_id) REFERENCES branches(id),
    FOREIGN KEY (barber_id) REFERENCES barbers(id)
);

-- Data Cabang
INSERT INTO branches (name, address) VALUES
('Kelapa Gading', 'Jl. Boulevard Raya No. 12, Jakarta Utara'),
('BSD City', 'Ruko The Breeze Blok A5, Tangerang Selatan'),
('Senopati', 'Jl. Senopati Raya No. 45, Jakarta Selatan'),
('Pondok Indah', 'Jl. Metro Pondok Indah No. 8, Jakarta Selatan');

-- Data Barber (4 orang per cabang)
INSERT INTO barbers (branch_id, name, specialty) VALUES
(1, 'Raka Pratama', 'Skin Fade & Taper'),
(1, 'Dimas Saputra', 'Classic Pompadour'),
(1, 'Bima Nugroho', 'Beard Trim & Styling'),
(1, 'Fajar Hidayat', 'Modern Mullet'),
(2, 'Arif Kurniawan', 'Textured Crop'),
(2, 'Gilang Ramadhan', 'Executive Cut'),
(2, 'Yoga Permana', 'Buzz & Fade'),
(2, 'Kevin Wijaya', 'Perm & Coloring'),
(3, 'Reza Mahendra', 'Signature Fade'),
(3, 'Taufik Rahman', 'Scissor Cut'),
(3, 'Andi Susanto', 'Classic Gentleman'),
(3, 'Niko Setiawan', 'Hair Tattoo & Design'),
(4, 'Derry Gunawan', 'Korean Two-Block'),
(4, 'Rian Firmansyah', 'Slick Back'),
(4, 'Hendra Kusuma', 'High Fade'),
(4, 'Farhan Akbar', 'Beard Grooming');
