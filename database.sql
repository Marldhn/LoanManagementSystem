
-- ======================
-- USERS (LOGIN SYSTEM)
-- ======================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255),
    role ENUM('admin','staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ======================
-- BORROWERS
-- ======================
CREATE TABLE borrowers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    status ENUM('active','blocked') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ======================
-- CAPITAL (FUND SOURCE)
-- ======================
CREATE TABLE capital (
    id INT AUTO_INCREMENT PRIMARY KEY,
    capital_name VARCHAR(100),
    amount DECIMAL(12,2),
    source VARCHAR(100),
    type ENUM('investment','added','return'),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ======================
-- EXPENSES
-- ======================
CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    amount DECIMAL(12,2),
    category VARCHAR(100),
    notes TEXT,
    payment_method VARCHAR(50),
    loan_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ======================
-- LOANS (CORE TABLE)
-- ======================
CREATE TABLE loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    borrower_id INT,

    loan_amount DECIMAL(12,2),
    interest_rate DECIMAL(5,2),
    loan_type VARCHAR(50),
    loan_term VARCHAR(50),
    payment_frequency VARCHAR(50),

    release_date DATE,
    payment_start DATE,
    due_date DATE,

    purpose TEXT,
    note TEXT,

    total_interest DECIMAL(12,2),
    total_payable DECIMAL(12,2),
    balance DECIMAL(12,2),

    status ENUM('pending','active','paid','overdue','defaulted') DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (borrower_id) REFERENCES borrowers(id)
);

-- ======================
-- COLLATERAL
-- ======================
CREATE TABLE collateral (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id INT,

    collateral_type VARCHAR(100),
    estimated_value DECIMAL(12,2),
    description TEXT,

    status ENUM('held','released','forfeited') DEFAULT 'held',

    date_pledged DATE,
    date_released DATE,

    FOREIGN KEY (loan_id) REFERENCES loans(id)
);

-- ======================
-- PAYMENTS
-- ======================
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id INT,
    borrower_id INT,

    date_paid DATE,
    amount DECIMAL(12,2),
    principal DECIMAL(12,2),
    interest DECIMAL(12,2),
    fees DECIMAL(12,2),
    tax DECIMAL(12,2),

    remaining_balance DECIMAL(12,2),
    payment_method VARCHAR(50),
    receipt_number VARCHAR(100),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (loan_id) REFERENCES loans(id),
    FOREIGN KEY (borrower_id) REFERENCES borrowers(id)
);

-- ======================
-- LOAN SCHEDULES
-- ======================
CREATE TABLE loan_schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id INT,

    due_date DATE,
    expected_amount DECIMAL(12,2),

    status ENUM('unpaid','paid','late') DEFAULT 'unpaid',
    penalty_applied BOOLEAN DEFAULT 0,

    FOREIGN KEY (loan_id) REFERENCES loans(id)
);

-- ======================
-- PENALTY RULES (LOGIC ENGINE)
-- ======================
CREATE TABLE penalty_rules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),

    type ENUM('fixed','percentage'),
    value DECIMAL(12,2),

    frequency ENUM('daily','weekly','per_due','one_time'),
    grace_period_days INT DEFAULT 0,

    is_active BOOLEAN DEFAULT 1,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ======================
-- LOAN PENALTIES (APPLIED)
-- ======================
CREATE TABLE loan_penalties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loan_id INT,
    borrower_id INT,
    rule_id INT,

    amount DECIMAL(12,2),
    status ENUM('unpaid','paid') DEFAULT 'unpaid',

    due_date DATE,
    applied_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    description TEXT,

    FOREIGN KEY (loan_id) REFERENCES loans(id),
    FOREIGN KEY (borrower_id) REFERENCES borrowers(id),
    FOREIGN KEY (rule_id) REFERENCES penalty_rules(id)
);

-- ======================
-- RECEIPTS
-- ======================
CREATE TABLE receipts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    payment_id INT,

    receipt_number VARCHAR(100),
    issued_by INT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ======================
-- CASH FLOW TRACKING
-- ======================
CREATE TABLE cash_flow (
    id INT AUTO_INCREMENT PRIMARY KEY,

    type ENUM('income','expense','capital_in','capital_out'),
    amount DECIMAL(12,2),

    reference_type VARCHAR(50),
    reference_id INT,

    description TEXT,
    date DATE,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ======================
-- NOTIFICATIONS
-- ======================
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    borrower_id INT,
    loan_id INT,

    type ENUM('due','overdue','penalty','payment'),
    message TEXT,

    status ENUM('unread','read') DEFAULT 'unread',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ======================
-- AUDIT LOGS
-- ======================
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,

    action VARCHAR(255),
    table_name VARCHAR(100),
    record_id INT,

    old_value TEXT,
    new_value TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);