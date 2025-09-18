-- This table will store the user's shopping cart items.
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    schedule_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    seats TEXT, -- Stores comma-separated seat numbers, will be populated after seat selection
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (schedule_id) REFERENCES schedules(id) ON DELETE CASCADE,
    UNIQUE KEY `user_schedule` (`user_id`, `schedule_id`)
); 