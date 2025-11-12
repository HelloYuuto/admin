/*
SQLyog Community v13.3.0 (64 bit)
MySQL - 10.11.6-MariaDB : Database - admin
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`admin` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `admin`;

/*Table structure for table `admin_members` */

DROP TABLE IF EXISTS `admin_members`;

CREATE TABLE `admin_members` (
  `idx` int(10) NOT NULL AUTO_INCREMENT,
  `login_id` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `manage_level` int(10) NOT NULL DEFAULT 2,
  PRIMARY KEY (`idx`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci ROW_FORMAT=COMPACT;

/*Data for the table `admin_members` */

insert  into `admin_members`(`idx`,`login_id`,`password`,`manage_level`) values
(1,'yuuto','$2y$10$qIYnojIEJhA2Uht1GnAcuufvhVcsGni4na6S1L7wkK0tMazB39NWO',3),
(2,'test','$2y$10$8N9KHitMLKlL5uPmUftLb.tbc80DA34.NwdlzZOpBAqz5IK/EO9UC',3);

/*Table structure for table `admin_menus` */

DROP TABLE IF EXISTS `admin_menus`;

CREATE TABLE `admin_menus` (
  `idx` int(10) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `parent_idx` int(10) DEFAULT NULL,
  `seq` int(10) NOT NULL,
  PRIMARY KEY (`idx`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

/*Data for the table `admin_menus` */

insert  into `admin_menus`(`idx`,`name`,`parent_idx`,`seq`) values
(1,'상품관리',NULL,1),
(2,'주문관리',NULL,2),
(3,'클레임관리',NULL,3),
(4,'기획전관리',NULL,4),
(5,'쇼핑몰관리',NULL,5),
(6,'메인관리',NULL,6),
(7,'입점업체관리',NULL,7),
(8,'게시판관리',NULL,8),
(9,'매출통계',NULL,9);

/*Table structure for table `admin_permissions` */

DROP TABLE IF EXISTS `admin_permissions`;

CREATE TABLE `admin_permissions` (
  `user_idx` int(10) NOT NULL,
  `menu_idx` text NOT NULL,
  PRIMARY KEY (`user_idx`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

/*Data for the table `admin_permissions` */

insert  into `admin_permissions`(`user_idx`,`menu_idx`) values
(1,'1,2,3,4,5,6,7,8,9'),
(2,'1,2,3,4,5,8');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
