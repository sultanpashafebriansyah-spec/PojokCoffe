USE pojokcoffee;
DROP TABLE IF EXISTS order_items, orders;
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  order_type ENUM('Dine In','Take Away') DEFAULT 'Dine In',
  table_no VARCHAR(10) NULL,
  notes VARCHAR(255) NULL,
  total INT NOT NULL,
  status ENUM('Baru','Diproses','Selesai','Dibatalkan') DEFAULT 'Baru',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  menu_id INT NOT NULL,
  item_name VARCHAR(100) NOT NULL,
  price INT NOT NULL,
  qty INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);
