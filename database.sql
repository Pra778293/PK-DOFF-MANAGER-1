CREATE DATABASE pk_factory_db;
USE pk_factory_db;

CREATE TABLE production_report (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doff_number VARCHAR(50) NOT NULL,
    material VARCHAR(20),
    denier VARCHAR(20),
    machine VARCHAR(10),
    cords INT,
    tpm INT,
    doff_time DATETIME,
    use_after DATETIME,
    scan_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    raw_data TEXT,
    UNIQUE(doff_number)
);