CREATE DATABASE Food_Order;
USE Food_Order;
CREATE TABLE Order_Panel(
	id_order INT AUTO_INCREMENT PRIMARY KEY,
    Client_person VARCHAR(120),
    Price INT,
    Category VARCHAR(100)
);

SELECT * FROM Order_Panel;

CREATE TABLE Orders(
	Id_order_people INT AUTO_INCREMENT PRIMARY KEY,
	Client_name VARCHAR(120),
    Telephone INT,
    Address VARCHAR(200)
);

SELECT * FROM Orders;

CREATE TABLE Products(
	Id_product INT AUTO_INCREMENT PRIMARY KEY,
    Name_of_product VARCHAR(100),
    Price INT,
    Category VARCHAR(100)
);

SELECT * FROM Products;

SHOW TABLES;

ALTER TABLE Orders ADD Type_order VARCHAR(100);

SELECT * FROM Orders;

CREATE TABLE Detail_Order(
	Id_Detail_Order INT AUTO_INCREMENT PRIMARY KEY,
    Id_order_people INT,
	Id_product INT
);

DROP TABLE Pedidos;

CREATE TABLE Employs(
	Id_employ INT AUTO_INCREMENT PRIMARY KEY,
    User VARCHAR(100),
    Password VARCHAR(50)
);

CREATE TABLE Order_state(
	Order_State_ID INT AUTO_INCREMENT PRIMARY KEY,
    State VARCHAR(100)
);

SHOW TABLES FROM Food_Order;

SELECT * FROM detail_order;
SELECT * FROM products;

TRUNCATE TABLE Products;

TRUNCATE TABLE Orders;

ALTER TABLE Orders ADD Order_Type VARCHAR(100);
ALTER TABLE Orders DROP COLUMN Order_Type;

ALTER TABLE Detail_Order ADD CONSTRAINT fk_detail_order FOREIGN KEY (Id_order_people) REFERENCES Orders(Id_order_people);
ALTER TABLE Detail_Order
ADD CONSTRAINT fk_detail_product
FOREIGN KEY (Id_product)
REFERENCES Products(Id_product);

SELECT 
    o.Id_order_people,
    o.Client_name,
    o.Type_order,
    o.Status,
    p.Name_of_product,
    p.Price
FROM Detail_Order d
INNER JOIN Orders o 
    ON d.Id_order_people = o.Id_order_people
INNER JOIN Products p 
    ON d.Id_product = p.Id_product;
    
ALTER TABLE Orders MODIFY Telephone VARCHAR(20);

DROP TABLE Order_Panel;

ALTER TABLE Detail_Order ADD Quantity INT DEFAULT 1;

ALTER TABLE Orders ADD Order_State_ID INT;

SELECT * FROM Detail_Order;

ALTER TABLE Orders
ADD CONSTRAINT fk_order_state
FOREIGN KEY (Order_State_ID)
REFERENCES Order_state(Order_State_ID);

RENAME TABLE Employs TO Employees;

ALTER TABLE Employees MODIFY Password VARCHAR(255);

ALTER TABLE Orders ADD Created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE Products MODIFY Price DECIMAL(10,2);

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE Detail_Order;
TRUNCATE TABLE Orders;
SET FOREIGN_KEY_CHECKS = 1;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE Products;
SET FOREIGN_KEY_CHECKS = 1;

SELECT * FROM Employees;

INSERT INTO Employees(User, Password) VALUES ('orlando_cib','c#86RCtc');

SELECT * FROM Employees;

INSERT INTO Employees(User, Password) VALUES('mauri_cb', 'mco23#RLR');

ALTER TABLE Products ADD Photo VARCHAR(255);

SELECT * FROM Products;

ALTER TABLE Orders ADD Status VARCHAR(50) DEFAULT 'Pending order';

SELECT * FROM Orders;

ALTER TABLE Orders DROP COLUMN Order_State_ID;

ALTER TABLE Orders DROP FOREIGN KEY fk_order_state;
ALTER TABLE Orders DROP COLUMN Order_State_ID;

DROP TABLE Order_state;
ALTER TABLE Detail_Order ADD Price DECIMAL(10,2);

ALTER TABLE Detail_Order DROP FOREIGN KEY fk_detail_order;
ALTER TABLE Detail_Order ADD CONSTRAINT fk_detail_order FOREIGN KEY (Id_order_people) REFERENCES Orders(Id_order_people) ON DELETE CASCADE;

INSERT INTO Detail_Order(Id_order_people, Id_product, Quantity, Price) VALUES(1, 1, 1, 80.00);