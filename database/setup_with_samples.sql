-- Research Paper Submission & Review System Database Setup with Sample Data
-- Run this script to set up the complete database with sample data for testing

-- Create database
CREATE DATABASE IF NOT EXISTS research_paper_system;
USE research_paper_system;

-- Drop existing tables if they exist (for clean setup)
DROP TABLE IF EXISTS paper_status_history;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS assignments;
DROP TABLE IF EXISTS papers;
DROP TABLE IF EXISTS users;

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
    deadline DATE NULL,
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

-- Sample users (password for all users is 'password123')
INSERT INTO users (username, email, password, role, first_name, last_name, institution) VALUES
('admin', 'admin@research.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'System', 'Administrator', 'Research University'),
('john_author', 'john@research.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'author', 'John', 'Smith', 'MIT'),
('jane_reviewer', 'jane@research.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'reviewer', 'Jane', 'Doe', 'Stanford University'),
('alice_author', 'alice@research.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'author', 'Alice', 'Johnson', 'Harvard University'),
('bob_reviewer', 'bob@research.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'reviewer', 'Bob', 'Wilson', 'Carnegie Mellon'),
('sarah_author', 'sarah@research.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'author', 'Sarah', 'Davis', 'Oxford University'),
('mike_reviewer', 'mike@research.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'reviewer', 'Michael', 'Brown', 'Cambridge University');

-- Sample papers for testing
INSERT INTO papers (title, abstract, keywords, author_id, status, submitted_at) VALUES
('Machine Learning Applications in Healthcare', 
 'This paper explores the various applications of machine learning techniques in healthcare systems, focusing on diagnostic accuracy improvements and patient outcome predictions. We analyze several case studies and present a comprehensive framework for implementing ML solutions in clinical environments. Our research demonstrates significant improvements in early disease detection and treatment optimization through the application of advanced algorithms including neural networks, random forests, and support vector machines.',
 'machine learning, healthcare, diagnostics, AI, neural networks', 
 2, 'accepted', '2023-11-01 10:00:00'),

('Quantum Computing: Current State and Future Prospects', 
 'An in-depth analysis of quantum computing technologies, their current limitations, and potential future applications. This research examines the theoretical foundations and practical implementations of quantum algorithms in various computational domains. We discuss quantum supremacy, error correction methods, and the timeline for practical quantum computers. The paper also addresses the implications for cryptography, optimization problems, and scientific simulations.',
 'quantum computing, algorithms, future technology, cryptography', 
 4, 'under_review', '2023-11-15 14:30:00'),

('Sustainable Energy Solutions for Urban Environments', 
 'This study investigates sustainable energy solutions specifically designed for urban environments. We propose novel approaches to renewable energy integration and analyze their economic and environmental impacts on metropolitan areas. The research includes case studies from major cities worldwide and presents a comprehensive model for urban energy transition. Our findings suggest that integrated smart grid systems combined with distributed renewable sources can reduce urban carbon footprint by up to 60%.',
 'sustainable energy, urban planning, renewable energy, smart grid', 
 2, 'reviewed', '2023-10-20 09:15:00'),

('Blockchain Technology in Supply Chain Management', 
 'A comprehensive examination of blockchain implementation in supply chain management systems. This paper discusses the benefits, challenges, and real-world applications of distributed ledger technology in improving supply chain transparency and efficiency. We present multiple case studies from different industries and analyze the cost-benefit implications of blockchain adoption. The research also addresses scalability issues and proposes solutions for enterprise-level implementation.',
 'blockchain, supply chain, distributed systems, transparency', 
 4, 'submitted', '2023-12-01 16:45:00'),

('Neural Networks for Natural Language Processing', 
 'This research presents advanced neural network architectures for natural language processing tasks. We introduce novel attention mechanisms and demonstrate their effectiveness on various NLP benchmarks including sentiment analysis and machine translation. The paper includes comprehensive performance comparisons with existing models and discusses the implications for multilingual processing. Our proposed architecture achieves state-of-the-art results on several benchmark datasets.',
 'neural networks, NLP, attention mechanisms, deep learning, transformers', 
 2, 'accepted', '2023-09-10 11:20:00'),

('Climate Change Impact on Marine Ecosystems', 
 'An extensive study on the effects of climate change on marine biodiversity and ecosystem health. This research combines field observations, satellite data, and predictive modeling to assess current and future impacts on ocean environments. We examine coral reef degradation, species migration patterns, and ocean acidification effects. The study provides recommendations for marine conservation strategies and policy interventions.',
 'climate change, marine biology, ecosystem, conservation, oceanography', 
 6, 'under_review', '2023-11-25 13:10:00'),

('Artificial Intelligence Ethics in Healthcare Decision Making', 
 'This paper addresses the ethical considerations surrounding AI implementation in healthcare decision-making processes. We analyze current regulatory frameworks, discuss bias in AI algorithms, and propose guidelines for ethical AI development in medical applications. The research includes surveys of healthcare professionals and patients regarding AI acceptance and trust. We present a comprehensive ethical framework for AI deployment in clinical settings.',
 'AI ethics, healthcare, decision making, bias, regulation', 
 6, 'submitted', '2023-12-05 08:30:00'),

('Advanced Materials for Space Exploration', 
 'Research on next-generation materials designed for extreme space environments. This study focuses on developing lightweight, radiation-resistant materials for spacecraft construction and space habitat development. We present experimental results on novel composite materials and their performance under simulated space conditions. The paper also discusses manufacturing challenges and cost implications for space missions.',
 'space materials, composites, radiation resistance, space exploration', 
 4, 'reviewed', '2023-10-30 15:45:00');

-- Sample status history
INSERT INTO paper_status_history (paper_id, status, changed_by, changed_at) VALUES
-- Paper 1 (ML in Healthcare) - Complete journey
(1, 'submitted', NULL, '2023-11-01 10:00:00'),
(1, 'under_review', 1, '2023-11-02 09:00:00'),
(1, 'reviewed', 1, '2023-11-10 14:30:00'),
(1, 'accepted', 1, '2023-11-12 16:00:00'),

-- Paper 2 (Quantum Computing) - Under review
(2, 'submitted', NULL, '2023-11-15 14:30:00'),
(2, 'under_review', 1, '2023-11-16 10:00:00'),

-- Paper 3 (Sustainable Energy) - Reviewed
(3, 'submitted', NULL, '2023-10-20 09:15:00'),
(3, 'under_review', 1, '2023-10-21 11:00:00'),
(3, 'reviewed', 1, '2023-10-28 13:45:00'),

-- Paper 4 (Blockchain) - Just submitted
(4, 'submitted', NULL, '2023-12-01 16:45:00'),

-- Paper 5 (Neural Networks) - Complete journey
(5, 'submitted', NULL, '2023-09-10 11:20:00'),
(5, 'under_review', 1, '2023-09-11 09:30:00'),
(5, 'reviewed', 1, '2023-09-20 14:15:00'),
(5, 'accepted', 1, '2023-09-22 10:45:00'),

-- Paper 6 (Climate Change) - Under review
(6, 'submitted', NULL, '2023-11-25 13:10:00'),
(6, 'under_review', 1, '2023-11-26 08:00:00'),

-- Paper 7 (AI Ethics) - Just submitted
(7, 'submitted', NULL, '2023-12-05 08:30:00'),

-- Paper 8 (Space Materials) - Reviewed
(8, 'submitted', NULL, '2023-10-30 15:45:00'),
(8, 'under_review', 1, '2023-10-31 09:00:00'),
(8, 'reviewed', 1, '2023-11-07 16:20:00');

-- Sample assignments
INSERT INTO assignments (paper_id, reviewer_id, assigned_at, status) VALUES
(1, 3, '2023-11-02 09:30:00', 'completed'),
(1, 5, '2023-11-02 09:30:00', 'completed'),
(2, 3, '2023-11-16 10:30:00', 'assigned'),
(2, 7, '2023-11-16 10:30:00', 'assigned'),
(3, 5, '2023-10-21 11:30:00', 'completed'),
(5, 3, '2023-09-11 10:00:00', 'completed'),
(5, 7, '2023-09-11 10:00:00', 'completed'),
(6, 5, '2023-11-26 08:30:00', 'assigned'),
(8, 3, '2023-10-31 09:30:00', 'completed'),
(8, 7, '2023-10-31 09:30:00', 'completed');

-- Sample reviews
INSERT INTO reviews (paper_id, reviewer_id, review_text, rating, recommendation, submitted_at) VALUES
(1, 3, 'This paper presents a comprehensive analysis of machine learning applications in healthcare. The methodology is sound and the case studies are well-documented. The framework proposed is practical and could be implemented in real clinical settings. I recommend acceptance with minor revisions to address some statistical analysis concerns.', 4, 'accept', '2023-11-08 14:00:00'),

(1, 5, 'Excellent work on ML applications in healthcare. The paper is well-written, technically sound, and addresses important clinical needs. The experimental validation is thorough and the results are convincing. This work will be valuable for both researchers and practitioners in the field.', 5, 'accept', '2023-11-09 16:30:00'),

(3, 5, 'The paper addresses important sustainability challenges in urban environments. While the research is comprehensive, some of the proposed solutions lack detailed economic analysis. The environmental impact assessment is thorough. I recommend revision to include more detailed cost-benefit analysis.', 3, 'revise', '2023-10-26 11:15:00'),

(5, 3, 'Outstanding contribution to NLP research. The novel attention mechanisms are well-designed and the experimental results are impressive. The paper is clearly written and the methodology is reproducible. This work advances the state-of-the-art significantly.', 5, 'accept', '2023-09-18 13:20:00'),

(5, 7, 'Strong paper with novel contributions to neural network architectures for NLP. The attention mechanisms are innovative and the benchmark results are convincing. The paper would benefit from additional discussion on computational complexity, but overall it is a solid contribution.', 4, 'accept', '2023-09-19 10:45:00'),

(8, 3, 'Interesting research on space materials with practical applications. The experimental methodology is appropriate and the results are promising. However, the paper lacks discussion on manufacturing scalability and cost implications for actual space missions. Recommend revision.', 3, 'revise', '2023-11-05 14:30:00'),

(8, 7, 'Good work on advanced materials for space applications. The material characterization is thorough and the testing under simulated space conditions is valuable. The paper addresses important engineering challenges. Minor revisions needed to improve clarity in some sections.', 4, 'accept', '2023-11-06 09:15:00');

-- Create indexes for better performance
CREATE INDEX idx_papers_author ON papers(author_id);
CREATE INDEX idx_papers_status ON papers(status);
CREATE INDEX idx_reviews_paper ON reviews(paper_id);
CREATE INDEX idx_assignments_paper ON assignments(paper_id);
CREATE INDEX idx_assignments_reviewer ON assignments(reviewer_id);
CREATE INDEX idx_status_history_paper ON paper_status_history(paper_id);
CREATE INDEX idx_notifications_user ON notifications(user_id);

-- Display setup completion message
SELECT 'Database setup completed successfully!' as message;
SELECT 'Default login credentials:' as info;
SELECT 'Admin: admin / password123' as admin_login;
SELECT 'Author: john_author / password123' as author_login;
SELECT 'Reviewer: jane_reviewer / password123' as reviewer_login;

