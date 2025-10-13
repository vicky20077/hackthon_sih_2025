CREATE DATABASE college_account;
USE college_account;

CREATE TABLE staff (
    staff_id VARCHAR(20) PRIMARY KEY,
    password VARCHAR(20)
);

INSERT INTO staff VALUES ('admin', 'admin123');

CREATE TABLE students (
    register_no VARCHAR(20) PRIMARY KEY,
    name VARCHAR(100),
    scholarship VARCHAR(20),
    fee_paid VARCHAR(20)
);