CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE aircraft (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  registration_number VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE airports (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  code VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE flight_plans (
  id INT AUTO_INCREMENT,
  aircraft_id INT NOT NULL,
  airport_id INT NOT NULL,
  departure_time DATETIME NOT NULL,
  arrival_time DATETIME NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (aircraft_id) REFERENCES aircraft(id),
  FOREIGN KEY (airport_id) REFERENCES airports(id)
);

CREATE TABLE user_aircraft (
  user_id INT NOT NULL,
  aircraft_id INT NOT NULL,
  PRIMARY KEY (user_id, aircraft_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (aircraft_id) REFERENCES aircraft(id)
);

CREATE TABLE user_airport (
  user_id INT NOT NULL,
  airport_id INT NOT NULL,
  PRIMARY KEY (user_id, airport_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (airport_id) REFERENCES airports(id)
);

CREATE TABLE user_flight_plan (
  user_id INT NOT NULL,
  flight_plan_id INT NOT NULL,
  PRIMARY KEY (user_id, flight_plan_id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (flight_plan_id) REFERENCES flight_plans(id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO aircraft (name, registration_number)
VALUES ('Boeing 737', 'ABC123');

INSERT INTO airports (name, code)
VALUES ('John F. Kennedy International Airport', 'JFK');

INSERT INTO flight_plans (aircraft_id, airport_id, departure_time, arrival_time)
VALUES (1, 1, '2024-01-01 08:00:00', '2024-01-01 10:00:00');