-- products テーブル（初回）
CREATE TABLE IF NOT EXISTS products (
  id INT NOT NULL AUTO_INCREMENT,
  product_name VARCHAR(100) NOT NULL,
  category VARCHAR(100),
  price INT,
  popularity INT,
  image_file VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_product (product_name),
  KEY idx_category (category),
  KEY idx_popularity (popularity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 初期データ（重複時は更新）
INSERT INTO products (id, product_name, category, price, popularity, image_file) VALUES
(1,'おにぎり（ツナマヨ）','おにぎり',130,87,'onigiri_tunamayo.jpg'),
(2,'からあげ棒','惣菜',169,95,'karaage_bou.jpg'),
(3,'なめらかプリン','スイーツ',210,90,'pudding.jpg'),
(4,'アイスコーヒー（R）','ドリンク',110,88,'iced_coffee.jpg'),
(5,'チョコレート','お菓子',150,70,'chocolate.jpg')
ON DUPLICATE KEY UPDATE
  category   = VALUES(category),
  price      = VALUES(price),
  popularity = VALUES(popularity),
  image_file = VALUES(image_file);

-- users テーブル（登録/ログイン用）
CREATE TABLE IF NOT EXISTS users (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(255),
  password_hash VARCHAR(255) NOT NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
