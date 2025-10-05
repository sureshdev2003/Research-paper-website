-- Research Paper Submission & Review System Database Schema

CREATE DATABASE IF NOT EXISTS research_paper_system;
USE research_paper_system;

-- Users table for storing user information and roles
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('author', 'reviewer', 'admin') NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    institution VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Papers table for storing submitted research papers
CREATE TABLE papers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    abstract TEXT,
    keywords VARCHAR(255),
    file_path VARCHAR(255),
    author_id INT NOT NULL,
    status ENUM('submitted', 'under_review', 'reviewed', 'accepted', 'rejected') DEFAULT 'submitted',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Reviews table for storing peer review feedback
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paper_id INT NOT NULL,
    reviewer_id INT NOT NULL,
    review_text TEXT,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    recommendation ENUM('accept', 'reject', 'revise'),
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paper_id) REFERENCES papers(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Assignments table for managing reviewer-paper assignments
CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paper_id INT NOT NULL,
    reviewer_id INT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deadline DATE,
    status ENUM('assigned', 'completed', 'declined') DEFAULT 'assigned',
    FOREIGN KEY (paper_id) REFERENCES papers(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Paper status history table for tracking status changes
CREATE TABLE paper_status_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paper_id INT NOT NULL,
    status ENUM('submitted', 'under_review', 'reviewed', 'accepted', 'rejected') NOT NULL,
    changed_by INT,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paper_id) REFERENCES papers(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Sample data for testing
INSERT INTO users (username, email, password, role, first_name, last_name, institution) VALUES
('admin', 'admin@research.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'System', 'Administrator', 'Research University'),
('john_author', 'john@research.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'author', 'John', 'Smith', 'MIT'),
('jane_reviewer', 'jane@research.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'reviewer', 'Jane', 'Doe', 'Stanford University'),
('alice_author', 'alice@research.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'author', 'Alice', 'Johnson', 'Harvard University'),
('bob_reviewer', 'bob@research.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'reviewer', 'Bob', 'Wilson', 'Carnegie Mellon');

-- Sample papers for testing
INSERT INTO papers (title, abstract, keywords, author_id, status) VALUES
('Machine Learning Applications in Healthcare', 'This paper explores the various applications of machine learning techniques in healthcare systems, focusing on diagnostic accuracy improvements and patient outcome predictions. We analyze several case studies and present a comprehensive framework for implementing ML solutions in clinical environments.', 'machine learning, healthcare, diagnostics, AI', 2, 'accepted'),
('Quantum Computing: Current State and Future Prospects', 'An in-depth analysis of quantum computing technologies, their current limitations, and potential future applications. This research examines the theoretical foundations and practical implementations of quantum algorithms in various computational domains.', 'quantum computing, algorithms, future technology', 4, 'under_review'),
('Sustainable Energy Solutions for Urban Environments', 'This study investigates sustainable energy solutions specifically designed for urban environments. We propose novel approaches to renewable energy integration and analyze their economic and environmental impacts on metropolitan areas.', 'sustainable energy, urban planning, renewable energy', 2, 'reviewed'),
('Blockchain Technology in Supply Chain Management', 'A comprehensive examination of blockchain implementation in supply chain management systems. This paper discusses the benefits, challenges, and real-world applications of distributed ledger technology in improving supply chain transparency and efficiency.', 'blockchain, supply chain, distributed systems', 4, 'submitted'),
('Neural Networks for Natural Language Processing', 'This research presents advanced neural network architectures for natural language processing tasks. We introduce novel attention mechanisms and demonstrate their effectiveness on various NLP benchmarks including sentiment analysis and machine translation.', 'neural networks, NLP, attention mechanisms, deep learning', 2, 'accepted');

-- Sample status history
INSERT INTO paper_status_history (paper_id, status, changed_by) VALUES
(1, 'submitted', NULL),
(1, 'under_review', 1),
(1, 'reviewed', 1),
(1, 'accepted', 1),
(2, 'submitted', NULL),
(2, 'under_review', 1),
(3, 'submitted', NULL),
(3, 'under_review', 1),
(3, 'reviewed', 1),
(4, 'submitted', NULL),
(5, 'submitted', NULL),
(5, 'under_review', 1),
(5, 'reviewed', 1),
(5, 'accepted', 1);

-- Notifications table for system notifications
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    type VARCHAR(50),
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_status BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Indexes for better query performance
CREATE INDEX idx_papers_author ON papers(author_id);
CREATE INDEX idx_papers_status ON papers(status);
CREATE INDEX idx_reviews_paper ON reviews(paper_id);
CREATE INDEX idx_reviews_reviewer ON reviews(reviewer_id);
CREATE INDEX idx_assignments_paper ON assignments(paper_id);
CREATE INDEX idx_assignments_reviewer ON assignments(reviewer_id);
CREATE INDEX idx_notifications_user ON notifications(user_id);