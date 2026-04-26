CREATE TABLE meetings (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT NOT NULL,
    TrainerID INT NOT NULL,
    Date DATETIME NOT NULL,
    Status ENUM('pending', 'approved', 'completed', 'cancelled') DEFAULT 'pending',
    MeetingType ENUM('training', 'medical_consultation') NOT NULL,
    Notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY (UserID),
    KEY (TrainerID),
    KEY (Date)
); 