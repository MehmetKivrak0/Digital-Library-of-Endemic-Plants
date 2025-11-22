-- Digital Library Database Schema
-- Create database and tables for endemic plants

CREATE DATABASE IF NOT EXISTS digital_library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE digital_library;

-- Countries table
CREATE TABLE IF NOT EXISTS countries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(10) NOT NULL,
    flag_emoji VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Plants table
CREATE TABLE IF NOT EXISTS plants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    country_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    scientific_name VARCHAR(200),
    description TEXT,
    image_path VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (country_id) REFERENCES countries(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample countries (Mediterranean region focus)
INSERT INTO countries (name, code, flag_emoji) VALUES
('Turkey', 'TR', '🇹🇷'),
('Spain', 'ES', '🇪🇸'),
('Italy', 'IT', '🇮🇹'),
('Greece', 'GR', '🇬🇷'),
('Portugal', 'PT', '🇵🇹');

-- Insert sample Turkish endemic plants
INSERT INTO plants (country_id, name, scientific_name, description, image_path) VALUES
(1, 'Turkish Tulip', 'Tulipa armena', 'A beautiful endemic tulip species native to eastern Turkey. Known for its vibrant red petals and historical significance.', NULL),
(1, 'Anatolian Orchid', 'Ophrys anatolica', 'A rare orchid species found only in the Anatolian region. Features distinctive flower patterns.', NULL);


