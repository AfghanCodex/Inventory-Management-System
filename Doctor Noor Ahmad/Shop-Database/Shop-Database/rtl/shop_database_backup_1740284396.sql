

CREATE TABLE `addnewpoor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(90) DEFAULT NULL,
  `jans_name` varchar(100) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `gives` int(11) DEFAULT NULL,
  `phone` varchar(25) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

INSERT INTO addnewpoor VALUES("1","Ú«Ù„ Ø§ØºØ§","Mobiles","10","20000","5000","0703416305");
INSERT INTO addnewpoor VALUES("2","Manif Fardin","note book","50","8","200","0703416305");
INSERT INTO addnewpoor VALUES("3","Sami ullah","paracetamol","12","10","20","0703416305");
INSERT INTO addnewpoor VALUES("4","??? ????","????????,??????,???????????","2","10","0","??????????");



CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `addnewpoors` AS select `addnewpoor`.`id` AS `id`,`addnewpoor`.`name` AS `name`,`addnewpoor`.`jans_name` AS `jans_name`,`addnewpoor`.`qty` AS `qty`,`addnewpoor`.`price` AS `price`,`addnewpoor`.`gives` AS `gives`,`addnewpoor`.`qty` * `addnewpoor`.`price` AS `Total`,`addnewpoor`.`phone` AS `phone` from `addnewpoor`;

INSERT INTO addnewpoors VALUES("1","Ú«Ù„ Ø§ØºØ§","Mobiles","10","20000","5000","200000","0703416305");
INSERT INTO addnewpoors VALUES("2","Manif Fardin","note book","50","8","200","400","0703416305");
INSERT INTO addnewpoors VALUES("3","Sami ullah","paracetamol","12","10","20","120","0703416305");
INSERT INTO addnewpoors VALUES("4","??? ????","????????,??????,???????????","2","10","0","20","??????????");



CREATE TABLE `ajnaas` (
  `jans_id` int(11) NOT NULL AUTO_INCREMENT,
  `jans_name` varchar(200) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `quility` varchar(100) DEFAULT NULL,
  `location` varchar(90) DEFAULT NULL,
  PRIMARY KEY (`jans_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

INSERT INTO ajnaas VALUES("1","Mobile","4","10000","Hight Quility","Dobui");
INSERT INTO ajnaas VALUES("2","Computer","10","5000","Highest","Helmand Afghanistan");



CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `ajnasses` AS select `ajnaas`.`jans_id` AS `jans_id`,`ajnaas`.`jans_name` AS `jans_name`,`ajnaas`.`qty` AS `qty`,`ajnaas`.`price` AS `price`,`ajnaas`.`qty` * `ajnaas`.`price` AS `Total`,`ajnaas`.`quility` AS `quility`,`ajnaas`.`location` AS `location` from `ajnaas`;

INSERT INTO ajnasses VALUES("1","Mobile","4","10000","40000","Hight Quility","Dobui");
INSERT INTO ajnasses VALUES("2","Computer","10","5000","50000","Highest","Helmand Afghanistan");



CREATE TABLE `login` (
  `userName` varchar(40) DEFAULT NULL,
  `passwords` varchar(40) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT INTO login VALUES("admin","admin");
INSERT INTO login VALUES("finance","admin");



CREATE TABLE `notes` (
  `notes_id` int(11) NOT NULL AUTO_INCREMENT,
  `note` varchar(255) DEFAULT NULL,
  `noteDate` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`notes_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

INSERT INTO notes VALUES("1","Hello today i want to meet with master Esmat ullah Afghan He is The CEO of awcc ","2024-06-14");
INSERT INTO notes VALUES("2","Ù†Ù† Ø¯Ø®ÛŒØ±Ù‡ Ø³Ø±Ù‡ Ø¯ Ø®Ø§Ø±Ø¬ÛŒ Ù¾Ù„Ø§ÙˆÙ‡ Ø³Ø±Ù‡ Ø¯ Ú©Ø§Ø±ÙˆØ¨Ø§Ø± Ù¾Ù‡ Ù‡Ú«Ù„Ù‡ Ù…Ù„Ø§Ù‚Ø§Øª","2024-07-24");



CREATE TABLE `productinformation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `productName` varchar(100) DEFAULT NULL,
  `productQty` int(11) DEFAULT NULL,
  `productPrice` int(11) DEFAULT NULL,
  `datas` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

INSERT INTO productinformation VALUES("1","Mobile","5","40000","2024-05-05 00:00:00");
INSERT INTO productinformation VALUES("2","Computer","10","5000","2024-05-09 00:00:00");
INSERT INTO productinformation VALUES("3","Chair","10","120","2024-05-13 00:00:00");
INSERT INTO productinformation VALUES("4","NoteBook","120","10","2024-06-14 00:00:00");
INSERT INTO productinformation VALUES("5","Kolar","5","1200","2024-07-24 00:00:00");



CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `productinformations` AS select `productinformation`.`id` AS `id`,`productinformation`.`productName` AS `productName`,`productinformation`.`productQty` AS `productQty`,`productinformation`.`productPrice` AS `productPrice`,`productinformation`.`productQty` * `productinformation`.`productPrice` AS `Total`,`productinformation`.`datas` AS `datas` from `productinformation`;

INSERT INTO productinformations VALUES("1","Mobile","5","40000","200000","2024-05-05 00:00:00");
INSERT INTO productinformations VALUES("2","Computer","10","5000","50000","2024-05-09 00:00:00");
INSERT INTO productinformations VALUES("3","Chair","10","120","1200","2024-05-13 00:00:00");
INSERT INTO productinformations VALUES("4","NoteBook","120","10","1200","2024-06-14 00:00:00");
INSERT INTO productinformations VALUES("5","Kolar","5","1200","6000","2024-07-24 00:00:00");



CREATE TABLE `usersinformation` (
  `userId` int(11) NOT NULL AUTO_INCREMENT,
  `userName` varchar(60) DEFAULT NULL,
  `userLastName` varchar(80) DEFAULT NULL,
  `userFatherName` varchar(80) DEFAULT NULL,
  `userPhone` varchar(80) DEFAULT NULL,
  `userLocation` varchar(80) DEFAULT NULL,
  `userImage` text DEFAULT NULL,
  `userJob` varchar(80) DEFAULT NULL,
  `userSalary` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`userId`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

INSERT INTO usersinformation VALUES("1","Ahsan ullah","Afghan","zabi ullah","0703416305","helmand Afghanistan","image/kl.jpg","leader","40000");
INSERT INTO usersinformation VALUES("2","Gull Agha","Sahaar","Haji Mirza","0706480409","Helmand Basharan","image/g.jpg","Ù…Ù†Ø´ÛŒ","4000");

