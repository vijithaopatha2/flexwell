CREATE TABLE medical_meetings (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT NOT NULL,
    ConsultantID INT NOT NULL,
    Date DATETIME NOT NULL,
    Status ENUM('pending', 'approved', 'completed', 'cancelled') DEFAULT 'pending',
    Specialization ENUM('exercise', 'nutrition', 'both') NOT NULL,
    Notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY (UserID),
    KEY (ConsultantID),
    KEY (Date)
); 