-- Database: myf_creative

CREATE DATABASE IF NOT EXISTS myf_creative;
USE myf_creative;

-- Table: users (for admin login)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: services
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(50) DEFAULT 'fa-code', -- FontAwesome icon class
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: projects (portfolio)
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
-- Note: In a real app, use password_hash(). For this setup, we'll handle hashing in PHP or insert a pre-hashed one.
-- Let's insert a pre-hashed password for 'admin123' (BCRYPT)
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample services
INSERT INTO services (title, description, icon) VALUES 
('Web Development', 'Membangun website responsif dan modern dengan teknologi terbaru.', 'fa-laptop-code'),
('UI/UX Design', 'Desain antarmuka yang user-friendly dan estetis.', 'fa-pen-nib'),
('Digital Marketing', 'Strategi pemasaran digital untuk meningkatkan jangkauan bisnis Anda.', 'fa-bullhorn');

-- Insert sample projects
INSERT INTO projects (title, description, image_url, category) VALUES 
('E-Commerce App', 'Aplikasi toko online dengan fitur lengkap.', 'https://placehold.co/600x400/6d28d9/ffffff?text=E-Commerce', 'Web App'),
('Company Profile', 'Website profil perusahaan modern.', 'https://placehold.co/600x400/4c1d95/ffffff?text=Company+Profile', 'Website'),
('Landing Page', 'Halaman promosi produk yang menarik.', 'https://placehold.co/600x400/8b5cf6/ffffff?text=Landing+Page', 'Design');
