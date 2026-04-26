ALTER TABLE medical_meetings ADD COLUMN IF NOT EXISTS prescription_id INT DEFAULT NULL AFTER Notes;
INSERT INTO medical_meetings (UserID, ConsultantID, Date, Status, Specialization, Notes) VALUES (1, 1, NOW() - INTERVAL 2 DAY, 'completed', 'exercise', 'Sample completed meeting');
