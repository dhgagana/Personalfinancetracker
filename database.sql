CREATE DATABASE finance_tracker;

USE finance_tracker;

CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(100),
    amount DECIMAL(10, 2),
    note TEXT,
    expense_date DATE
);
