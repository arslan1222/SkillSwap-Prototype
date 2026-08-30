CREATE DATABASE IF NOT EXISTS skillsharing;
USE skillsharing;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    bio TEXT NULL,
    city VARCHAR(100) NULL,
    role ENUM('user','admin') DEFAULT 'user',
    status ENUM('active','banned') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    skill_name VARCHAR(100) NOT NULL UNIQUE,
    category VARCHAR(100) NULL
) ENGINE=InnoDB;

CREATE TABLE user_skills_offered (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    skill_id INT NOT NULL,
    proficiency ENUM('Beginner','Intermediate','Expert') DEFAULT 'Intermediate',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (skill_id) REFERENCES skills(id) ON DELETE CASCADE,
    UNIQUE KEY unique_offer (user_id, skill_id)
) ENGINE=InnoDB;

CREATE TABLE user_skills_wanted (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    skill_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (skill_id) REFERENCES skills(id) ON DELETE CASCADE,
    UNIQUE KEY unique_want (user_id, skill_id)
) ENGINE=InnoDB;

CREATE TABLE exchange_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    offered_skill_id INT NOT NULL,   -- skill sender will teach
    wanted_skill_id INT NOT NULL,    -- skill sender wants to learn from receiver
    message TEXT NULL,
    status ENUM('pending','accepted','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (offered_skill_id) REFERENCES skills(id),
    FOREIGN KEY (wanted_skill_id) REFERENCES skills(id)
) ENGINE=InnoDB;

CREATE TABLE sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    session_date DATE NOT NULL,
    session_time TIME NOT NULL,
    duration_minutes INT DEFAULT 60,
    meeting_link VARCHAR(255) NULL,
    status ENUM('scheduled','completed','cancelled') DEFAULT 'scheduled',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES exchange_requests(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE disputes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reported_by INT NOT NULL,
    against_user INT NOT NULL,
    session_id INT NULL,
    subject VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('open','under_review','resolved') DEFAULT 'open',
    admin_notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reported_by) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (against_user) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE SET NULL
) ENGINE=InnoDB;


-- Default admin account (login email: admin@gmail.com | password: admin123)
INSERT INTO users (full_name, email, password, bio, city, role, status) VALUES
('Site Admin', 'admin@gmail.com', '$2y$10$hezJ5xyHdVOWVZzscUrBAOsWIojc1W16p3PClKBY8SY7gsh3.hEeC', 'Platform administrator', 'Lahore', 'admin', 'active');

-- Sample skills
INSERT INTO skills (skill_name, category) VALUES
('Graphic Design', 'Design'),
('Web Development', 'Programming'),
('Python Programming', 'Programming'),
('Spanish Language', 'Language'),
('Photography', 'Creative'),
('Public Speaking', 'Soft Skills'),
('Digital Marketing', 'Business'),
('Video Editing', 'Creative'),
('UI/UX Design', 'Design'),
('Guitar Playing', 'Music');
