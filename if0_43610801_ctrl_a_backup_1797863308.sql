

CREATE TABLE `address` (
  `address_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `recipient_name` varchar(100) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `street` varchar(100) NOT NULL,
  `barangay` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `postal_code` varchar(50) NOT NULL,
  `is_contact` tinyint(1) NOT NULL DEFAULT 0,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`address_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `address_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_account` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;\n\nINSERT INTO address VALUES("1","23","Ice Alvarez","09457210111","Demon Rd.","Loakan","Baguio City","Benguet","2600","0","0");
INSERT INTO address VALUES("2","26","Mama Baterbonia","09990000000","Street","Barangay","Davao City","Mindanao","8000","0","0");
INSERT INTO address VALUES("3","22","caryl boquio","09330000000","purok 1","fort del pilar","baguio city","benguet","2600","0","0");
INSERT INTO address VALUES("4","22","Ice Alvarez","09450000000","Saint Nicholas","Bantug Norte","Cabanatuan City","Nueva Ecija","3100","0","0");
INSERT INTO address VALUES("5","27","Gucci Boquio","09960200000","Gucci Street","Fort Del Pilar","Baguio City","Benguet","2600","0","0");
INSERT INTO address VALUES("6","24","Vitorio Nonato","09452138733","Street","Barangay","Baguio City","Benguet","2600","0","0");



CREATE TABLE `cart_items` (
  `cart_item_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `case_id` varchar(3) NOT NULL,
  `keycaps_id` int(11) NOT NULL,
  `switch_type` varchar(50) NOT NULL,
  `quantity` int(11) NOT NULL,
  `order_date` date NOT NULL,
  `total_amount` int(11) NOT NULL,
  `order_is_placed` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`cart_item_id`),
  KEY `user_id` (`user_id`),
  KEY `keycaps_id` (`keycaps_id`),
  KEY `switch_type` (`switch_type`),
  KEY `case_id` (`case_id`),
  CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_account` (`user_id`),
  CONSTRAINT `cart_items_ibfk_3` FOREIGN KEY (`case_id`) REFERENCES `cases` (`case_id`),
  CONSTRAINT `cart_items_ibfk_4` FOREIGN KEY (`keycaps_id`) REFERENCES `keycaps` (`keycaps_id`),
  CONSTRAINT `cart_items_ibfk_5` FOREIGN KEY (`switch_type`) REFERENCES `switch_type` (`switch_name`),
  CONSTRAINT `cart_items_ibfk_6` FOREIGN KEY (`case_id`) REFERENCES `cases` (`case_id`),
  CONSTRAINT `cart_items_ibfk_7` FOREIGN KEY (`case_id`) REFERENCES `cases` (`case_id`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;\n\nINSERT INTO cart_items VALUES("6","21","60","9","Clicky","1","2026-12-20","4489","1");
INSERT INTO cart_items VALUES("9","21","60","9","Clicky","2","2026-12-20","8978","1");
INSERT INTO cart_items VALUES("10","21","60","6","Clicky","3","2026-12-20","8697","1");
INSERT INTO cart_items VALUES("11","23","75","6","Tactile","1","2026-12-20","3779","1");
INSERT INTO cart_items VALUES("12","23","80","1","Linear","2","2026-12-20","9018","1");
INSERT INTO cart_items VALUES("13","23","60","1","Linear","1","2026-12-21","3909","1");
INSERT INTO cart_items VALUES("15","23","75","20","Silent","3","2026-12-21","13917","1");
INSERT INTO cart_items VALUES("16","22","65","11","Linear","1","2026-12-21","5179","1");
INSERT INTO cart_items VALUES("17","22","96","13","Silent","2","2026-12-21","9678","1");
INSERT INTO cart_items VALUES("18","22","100","13","Silent","3","2026-12-21","13617","1");
INSERT INTO cart_items VALUES("19","22","96","10","Silent","1","2026-12-21","5999","1");
INSERT INTO cart_items VALUES("20","22","75","15","Silent","1","2026-12-21","4639","1");
INSERT INTO cart_items VALUES("21","22","65","15","Silent","1","2026-12-21","4739","1");
INSERT INTO cart_items VALUES("22","22","100","8","Silent","1","2026-12-21","4109","1");
INSERT INTO cart_items VALUES("23","25","80","8","Clicky","3","2026-12-21","10497","1");
INSERT INTO cart_items VALUES("24","25","60","5","Clicky","1","2026-12-21","2899","1");
INSERT INTO cart_items VALUES("25","25","60","1","Linear","1","2026-12-21","3909","0");
INSERT INTO cart_items VALUES("26","22","60","5","Linear","1","2026-12-21","3189","1");
INSERT INTO cart_items VALUES("27","26","75","11","Silent","1","2026-12-21","5799","1");
INSERT INTO cart_items VALUES("28","26","60","5","Clicky","1","2026-12-21","2899","1");
INSERT INTO cart_items VALUES("29","23","100","14","Silent","2","2026-12-21","9078","1");
INSERT INTO cart_items VALUES("30","23","65","1","Linear","1","2026-12-21","4309","1");
INSERT INTO cart_items VALUES("31","23","65","1","Linear","1","2026-12-21","4309","1");
INSERT INTO cart_items VALUES("32","23","65","1","Linear","1","2026-12-21","4309","1");
INSERT INTO cart_items VALUES("33","23","60","1","Linear","1","2026-12-21","3909","1");
INSERT INTO cart_items VALUES("34","23","100","1","Linear","1","2026-12-21","4109","1");
INSERT INTO cart_items VALUES("35","23","100","1","Linear","1","2026-12-21","4109","1");
INSERT INTO cart_items VALUES("36","23","75","1","Linear","1","2026-12-21","4209","1");
INSERT INTO cart_items VALUES("37","23","65","1","Linear","1","2026-12-21","4309","1");
INSERT INTO cart_items VALUES("38","23","96","1","Linear","1","2026-12-21","4409","1");
INSERT INTO cart_items VALUES("39","23","100","16","Silent","1","2026-12-21","4539","1");
INSERT INTO cart_items VALUES("40","23","80","1","Linear","1","2026-12-21","4509","1");
INSERT INTO cart_items VALUES("41","23","60","1","Linear","1","2026-12-21","3909","1");
INSERT INTO cart_items VALUES("42","23","60","1","Linear","1","2026-12-21","3909","1");
INSERT INTO cart_items VALUES("43","26","80","11","Clicky","1","2026-12-21","5089","1");
INSERT INTO cart_items VALUES("44","22","75","1","Linear","1","2026-12-21","4209","1");
INSERT INTO cart_items VALUES("45","22","65","1","Linear","1","2026-12-21","4309","1");
INSERT INTO cart_items VALUES("46","27","60","5","Clicky","2","2026-12-21","5798","1");
INSERT INTO cart_items VALUES("47","27","100","5","Clicky","1","2026-12-21","3099","1");
INSERT INTO cart_items VALUES("48","27","96","5","Clicky","1","2026-12-21","3399","1");
INSERT INTO cart_items VALUES("49","24","65","10","Silent","1","2026-12-21","5899","0");



CREATE TABLE `cases` (
  `case_id` varchar(3) NOT NULL,
  `case_name` varchar(50) NOT NULL,
  `description` varchar(100) NOT NULL,
  `stock_quantity` int(11) DEFAULT NULL,
  `price` int(11) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Available',
  PRIMARY KEY (`case_id`),
  UNIQUE KEY `case_id` (`case_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;\n\nINSERT INTO cases VALUES("100","King","104-key Keyboard | Full Sized Keyboard","10","3099","Available");
INSERT INTO cases VALUES("60","Ace","desc","1","2899","Available");
INSERT INTO cases VALUES("65","Jack","desc","1","3299","Available");
INSERT INTO cases VALUES("75","Knave","desc","1","3199","Available");
INSERT INTO cases VALUES("80","Joker","desc","1","3499","Available");
INSERT INTO cases VALUES("96","Queen","desc","1","3399","Available");



CREATE TABLE `delivers` (
  `delivery_id` int(11) NOT NULL AUTO_INCREMENT,
  `address_id` int(11) NOT NULL,
  `cart_item_id` int(11) NOT NULL,
  `courier` varchar(50) NOT NULL,
  `tracking_number` int(11) NOT NULL,
  `delivery_status` varchar(50) NOT NULL,
  `shipped_date` date NOT NULL,
  `delivered_date` date NOT NULL,
  PRIMARY KEY (`delivery_id`),
  KEY `address_id` (`address_id`),
  KEY `cart_item_id` (`cart_item_id`),
  CONSTRAINT `delivers_ibfk_1` FOREIGN KEY (`address_id`) REFERENCES `address` (`address_id`),
  CONSTRAINT `delivers_ibfk_2` FOREIGN KEY (`cart_item_id`) REFERENCES `cart_items` (`cart_item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;\n\n


CREATE TABLE `keycaps` (
  `keycaps_id` int(11) NOT NULL AUTO_INCREMENT,
  `theme` varchar(50) NOT NULL,
  `profile` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `keycaps_stocks` int(11) DEFAULT NULL,
  PRIMARY KEY (`keycaps_id`),
  UNIQUE KEY `keycaps_id` (`keycaps_id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;\n\nINSERT INTO keycaps VALUES("1","Heart","Cherry","720","9");
INSERT INTO keycaps VALUES("2","Club","Cherry","720","15");
INSERT INTO keycaps VALUES("3","Diamond","Cherry","720","1");
INSERT INTO keycaps VALUES("4","Spade","Cherry","720","1");
INSERT INTO keycaps VALUES("5","Heart","OEM","0","1");
INSERT INTO keycaps VALUES("6","Club","OEM","0","1");
INSERT INTO keycaps VALUES("7","Diamond","OEM","0","1");
INSERT INTO keycaps VALUES("8","Spade","OEM","0","1");
INSERT INTO keycaps VALUES("9","Heart","SA","1590","1");
INSERT INTO keycaps VALUES("10","Club","SA","1590","1");
INSERT INTO keycaps VALUES("11","Diamond","SA","1590","1");
INSERT INTO keycaps VALUES("12","Spade","SA","1590","1");
INSERT INTO keycaps VALUES("13","Heart","XDA","430","1");
INSERT INTO keycaps VALUES("14","Club","XDA","430","1");
INSERT INTO keycaps VALUES("15","Diamond","XDA","430","1");
INSERT INTO keycaps VALUES("16","Spade","XDA","430","1");
INSERT INTO keycaps VALUES("17","Heart","DSA","430","1");
INSERT INTO keycaps VALUES("18","Club","DSA","430","1");
INSERT INTO keycaps VALUES("19","Diamond","DSA","430","1");
INSERT INTO keycaps VALUES("20","Spade","DSA","430","1");



CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `cart_item_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`order_id`),
  KEY `user_id` (`user_id`),
  KEY `cart_item_id` (`cart_item_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_account` (`user_id`),
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`cart_item_id`) REFERENCES `cart_items` (`cart_item_id`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;\n\nINSERT INTO orders VALUES("1","6","21");
INSERT INTO orders VALUES("2","9","21");
INSERT INTO orders VALUES("3","10","21");
INSERT INTO orders VALUES("4","11","23");
INSERT INTO orders VALUES("5","12","23");
INSERT INTO orders VALUES("9","13","23");
INSERT INTO orders VALUES("10","15","23");
INSERT INTO orders VALUES("14","16","22");
INSERT INTO orders VALUES("15","17","22");
INSERT INTO orders VALUES("19","18","22");
INSERT INTO orders VALUES("20","19","22");
INSERT INTO orders VALUES("21","20","22");
INSERT INTO orders VALUES("24","21","22");
INSERT INTO orders VALUES("25","22","22");
INSERT INTO orders VALUES("27","23","25");
INSERT INTO orders VALUES("28","24","25");
INSERT INTO orders VALUES("30","26","22");
INSERT INTO orders VALUES("31","27","26");
INSERT INTO orders VALUES("32","28","26");
INSERT INTO orders VALUES("34","29","23");
INSERT INTO orders VALUES("35","30","23");
INSERT INTO orders VALUES("36","31","23");
INSERT INTO orders VALUES("37","32","23");
INSERT INTO orders VALUES("38","33","23");
INSERT INTO orders VALUES("39","34","23");
INSERT INTO orders VALUES("40","35","23");
INSERT INTO orders VALUES("41","36","23");
INSERT INTO orders VALUES("42","37","23");
INSERT INTO orders VALUES("43","38","23");
INSERT INTO orders VALUES("44","39","23");
INSERT INTO orders VALUES("45","40","23");
INSERT INTO orders VALUES("46","41","23");
INSERT INTO orders VALUES("47","42","23");
INSERT INTO orders VALUES("48","43","26");
INSERT INTO orders VALUES("49","44","22");
INSERT INTO orders VALUES("50","45","22");
INSERT INTO orders VALUES("51","46","27");
INSERT INTO orders VALUES("52","47","27");
INSERT INTO orders VALUES("53","48","27");



CREATE TABLE `pays` (
  `user_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_amount` int(11) NOT NULL,
  `payment_status` varchar(50) NOT NULL,
  `transaction_ref` int(11) NOT NULL,
  `payment_date` date NOT NULL,
  PRIMARY KEY (`order_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `pays_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_account` (`user_id`),
  CONSTRAINT `pays_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;\n\nINSERT INTO pays VALUES("23","1","","4309","paid","1","2026-12-21");
INSERT INTO pays VALUES("23","4","","9078","paid","4","2026-12-21");
INSERT INTO pays VALUES("23","5","","4309","paid","5","2026-12-21");
INSERT INTO pays VALUES("23","9","","4309","paid","9","2026-12-21");
INSERT INTO pays VALUES("22","49","e-wallet","4209","paid","49","2026-12-21");
INSERT INTO pays VALUES("22","50","cash on delivery","4309","pending payment","50","2026-12-21");
INSERT INTO pays VALUES("27","53","cash on delivery","12296","pending payment","53","2026-12-21");



CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `cart_item_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `feedback` varchar(100) NOT NULL,
  `updated_at` date NOT NULL,
  PRIMARY KEY (`review_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;\n\n


CREATE TABLE `switch_type` (
  `switch_name` varchar(50) NOT NULL,
  `price` int(11) NOT NULL,
  `switch_stocks` int(11) DEFAULT NULL,
  PRIMARY KEY (`switch_name`),
  UNIQUE KEY `switch_name` (`switch_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;\n\nINSERT INTO switch_type VALUES("Clicky","0","1");
INSERT INTO switch_type VALUES("Linear","290","1");
INSERT INTO switch_type VALUES("Silent","1010","1");
INSERT INTO switch_type VALUES("Tactile","580","1");



CREATE TABLE `user_account` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `f_name` varchar(50) NOT NULL,
  `l_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `password_hash` varchar(260) NOT NULL,
  `create_date` date NOT NULL,
  `admin` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `user_id` (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;\n\nINSERT INTO user_account VALUES("21","ice","alvarez","ice10@gmail.com","12345678","$2y$10$.y2bdkSZAEBo69E.l906IOe8crE3MzTY97kk7B8DtKyyvBGQ9H9eu","2026-12-19","0");
INSERT INTO user_account VALUES("22","caryl","boquio","caryl@gmail.com","hello123456","$2y$10$cpGBp8onJLNWG/55IzF6DupjUE17UtfOVtNwy87YxaEeF5PgnJ..a","2026-12-19","0");
INSERT INTO user_account VALUES("23","bobby","diaz","bobby@gmail.com","12345678","$2y$10$TaK70HbV5lqvYITp1r29j.62cDaOpRZjf5eNrKF9vOkY5q9OPdOoS","2026-12-19","0");
INSERT INTO user_account VALUES("24","admin","admin","admin@email.com","87654321","$2y$10$dl9d1/hCEh04hNCfSTdhT.ZeGTypQTXLJ1ojvvcvQCtcjld2vy8Fu","2026-12-20","1");
INSERT INTO user_account VALUES("25","anjoelli","tamayo","anjoelli@email.com","0928506xxxx","$2y$10$HRIy5sZwPheGBFn7AikAx.alxWKhrogPu70R066Cf3TC9noAPdqji","2026-12-21","0");
INSERT INTO user_account VALUES("26","Rene","Baterbonia","rene@gmail.com","09457210XXX","$2y$10$ZgnT161QKyzSqifkiRmGb.jU0ZT/tBjBFk/1RKpelAwrI5z.m/K7K","2026-12-21","0");
INSERT INTO user_account VALUES("27","Ice","Alvarez","gucci@gmail.com","09450000000","$2y$10$UGN8ssdn5uFwnZEDpcRDC.2S8IpeDXpmN5gnA7Z5N857SScVLGRFG","2026-12-21","0");

