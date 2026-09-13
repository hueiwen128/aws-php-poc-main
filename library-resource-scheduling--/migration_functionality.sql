USE library_booking_db;

ALTER TABLE rooms ADD COLUMN hourly_rate DECIMAL(10,2) NOT NULL DEFAULT 0;
ALTER TABLE bookings ADD COLUMN status ENUM('pending', 'confirmed', 'done') NOT NULL DEFAULT 'pending';

CREATE TABLE chat_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  sender_id INT NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_chat_user_created (user_id, created_at)
);