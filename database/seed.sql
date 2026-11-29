-- Seed data for AirAsia Rewards HW4
-- Passwords for grading accounts are stored as password_hash() hashes only.
-- Admin: bsmith / mysecret
-- Customer: pjones / acrobat

PRAGMA foreign_keys = ON;

DELETE FROM REDEMPTION;
DELETE FROM GIFTCARD;
DELETE FROM ACCOUNT;
DELETE FROM USER;

INSERT INTO USER (userId, userName, password, firstName, lastName, role) VALUES
    (1, 'bsmith', '$2y$12$zK6UX1IJRTT5vSo4dPT4JuJ7x/53NAz/uQPNmptSQ1nyurQRpkXIa', 'Bob', 'Smith', 'Admin'),
    (2, 'pjones', '$2y$12$zabe.polFjntAMRBNAb43essNBVGVWzsHFtLFv1tn8GAST5GklNCO', 'Patty', 'Jones', 'Customer'),
    (3, 'alee', '$2y$12$ZvpQ/2iQs.T/2S3Q3EGqVOTPVbgIVffc/zzUQYhShoc9/M4LN/PAi', 'Alex', 'Lee', 'Customer'),
    (4, 'mchen', '$2y$12$ZvpQ/2iQs.T/2S3Q3EGqVOTPVbgIVffc/zzUQYhShoc9/M4LN/PAi', 'Mei', 'Chen', 'Customer'),
    (5, 'rjames', '$2y$12$ZvpQ/2iQs.T/2S3Q3EGqVOTPVbgIVffc/zzUQYhShoc9/M4LN/PAi', 'Riley', 'James', 'Customer'),
    (6, 'skumar', '$2y$12$ZvpQ/2iQs.T/2S3Q3EGqVOTPVbgIVffc/zzUQYhShoc9/M4LN/PAi', 'Sam', 'Kumar', 'Customer');

INSERT INTO ACCOUNT (userId, accountType, points) VALUES
    (1, 'Miles', 20000),
    (2, 'Miles', 8500),
    (3, 'Miles', 4500),
    (4, 'Miles', 12000),
    (5, 'Miles', 1500),
    (6, 'Miles', 9800);

INSERT INTO GIFTCARD (cardName, cardType, cardValue, points) VALUES
    ('Amazon $25 Gift Card', 'Retail', 25.00, 5000),
    ('Amazon $50 Gift Card', 'Retail', 50.00, 9500),
    ('Starbucks $15 Gift Card', 'Dining', 15.00, 3000),
    ('Starbucks $25 Gift Card', 'Dining', 25.00, 4800),
    ('Grab $20 Gift Card', 'Travel', 20.00, 4000),
    ('Grab $40 Gift Card', 'Travel', 40.00, 7500),
    ('Target $25 Gift Card', 'Retail', 25.00, 5000),
    ('Target $100 Gift Card', 'Retail', 100.00, 18000),
    ('Uber Eats $20 Gift Card', 'Dining', 20.00, 4000),
    ('Uber Eats $50 Gift Card', 'Dining', 50.00, 9000),
    ('Nike $50 Gift Card', 'Retail', 50.00, 9500),
    ('Apple $25 Gift Card', 'Entertainment', 25.00, 5000),
    ('Apple $100 Gift Card', 'Entertainment', 100.00, 18000),
    ('Netflix $30 Gift Card', 'Entertainment', 30.00, 5500),
    ('Spotify $15 Gift Card', 'Entertainment', 15.00, 2800),
    ('Shell $50 Gift Card', 'Travel', 50.00, 9000),
    ('Marriott $100 Gift Card', 'Travel', 100.00, 17500),
    ('Chipotle $20 Gift Card', 'Dining', 20.00, 3800),
    ('Best Buy $50 Gift Card', 'Retail', 50.00, 9500),
    ('Airbnb $75 Gift Card', 'Travel', 75.00, 14000);
