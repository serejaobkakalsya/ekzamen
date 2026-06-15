CREATE DATABASE IF NOT EXISTS uchus_rf
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE uchus_rf;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(100) NOT NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  type ENUM('Повышение квалификации','Переподготовка','Охрана труда') NOT NULL,
  description TEXT
) ENGINE=InnoDB;

INSERT INTO courses (name, type, description) VALUES
('Современные педагогические технологии', 'Повышение квалификации', 'Курс для преподавателей по современным методикам обучения'),
('Управление IT-проектами', 'Повышение квалификации', 'Курс по управлению проектами в сфере информационных технологий'),
('Профессиональная переподготовка бухгалтеров', 'Переподготовка', 'Полный курс переподготовки по специальности Бухгалтерский учёт'),
('Переподготовка на веб-разработчика', 'Переподготовка', 'Курс профессиональной переподготовки по веб-разработке'),
('Охрана труда для руководителей', 'Охрана труда', 'Курс по охране труда для руководителей организаций'),
('Пожарная безопасность', 'Охрана труда', 'Курс по пожарно-техническому минимуму');

CREATE TABLE IF NOT EXISTS applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  course_id INT NOT NULL,
  start_date DATE NOT NULL,
  payment_method VARCHAR(50) NOT NULL,
  status ENUM('Новая','Идет обучение','Обучение завершено') NOT NULL DEFAULT 'Новая',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  application_id INT NOT NULL,
  text TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
) ENGINE=InnoDB;
