-- Bus Seat Reservation System Database Schema for SQL Server

-- Create database (run this separately in SQL Server Management Studio)
-- CREATE DATABASE bus_reservation;
-- GO
-- USE bus_reservation;
-- GO

-- Buses table
CREATE TABLE buses (
    id INT IDENTITY(1,1) PRIMARY KEY,
    name NVARCHAR(255) NOT NULL,
    total_seats INT DEFAULT 49,
    created_at DATETIME2 DEFAULT GETDATE()
);

-- Reservations table
CREATE TABLE reservations (
    id INT IDENTITY(1,1) PRIMARY KEY,
    bus_id INT NOT NULL,
    seat_number INT NOT NULL,
    first_name NVARCHAR(100) NOT NULL,
    last_name NVARCHAR(100) NOT NULL,
    id_number NVARCHAR(50) NOT NULL,
    phone_number NVARCHAR(20) NOT NULL,
    created_at DATETIME2 DEFAULT GETDATE(),
    CONSTRAINT FK_reservations_bus_id FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE,
    CONSTRAINT UQ_bus_seat UNIQUE (bus_id, seat_number)
);

-- Insert sample buses
INSERT INTO buses (name) VALUES 
('City Express'),
('Metro Liner'),
('Highway Cruiser');

GO