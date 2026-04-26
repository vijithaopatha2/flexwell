CREATE TABLE consultant_availability (
    id INT AUTO_INCREMENT PRIMARY KEY,
    consultant_id INT NOT NULL,
    date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_booked TINYINT DEFAULT 0,
    client_id INT DEFAULT NULL,
    meeting_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY (consultant_id),
    KEY (date),
    KEY (client_id),
    KEY (meeting_id)
); 