set foreign_key_checks=0;
#SQLDELIMETER
CREATE TABLE `tracker_products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `owner` bigint(20) unsigned DEFAULT NULL,
  `parent` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `owner` (`owner`),
  KEY `parent` (`parent`),
  CONSTRAINT `tracker_products_ibfk_1` FOREIGN KEY (`owner`) REFERENCES `users` (`uid`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tracker_products_ibfk_2` FOREIGN KEY (`parent`) REFERENCES `tracker_products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;
#SQLDELIMETER
CREATE TABLE `tracker_questions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uid` bigint(20) unsigned NOT NULL,
  `product` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `text` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `uid` (`uid`),
  KEY `product` (`product`),
  CONSTRAINT `tracker_questions_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `users` (`uid`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tracker_questions_ibfk_2` FOREIGN KEY (`product`) REFERENCES `tracker_products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8;
#SQLDELIMETER
CREATE TABLE `tracker_answers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uid` bigint(20) unsigned NOT NULL,
  `question` bigint(20) unsigned NOT NULL,
  `parent` bigint(20) unsigned DEFAULT NULL,
  `text` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tracker_answers_ibfk_1` (`uid`),
  KEY `parent` (`parent`),
  KEY `tracker_answers_ibfk_3` (`question`),
  CONSTRAINT `tracker_answers_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `users` (`uid`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tracker_answers_ibfk_2` FOREIGN KEY (`parent`) REFERENCES `tracker_answers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `tracker_answers_ibfk_3` FOREIGN KEY (`question`) REFERENCES `tracker_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=latin1;
#SQLDELIMETER
set foreign_key_checks=1;