/*
SQLyog Ultimate v12.4.3 (64 bit)
MySQL - 5.7.40 : Database - ecole
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;
/*!40101 SET SQL_MODE=''*/;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `ltpa25` /*!40100 DEFAULT CHARACTER SET latin1 */;
USE `ltpa25`;

/*Table structure for table `absences` */
DROP TABLE IF EXISTS `absences`;
CREATE TABLE `absences` (
                            `absences_id` int(10) NOT NULL AUTO_INCREMENT,
                            `eleve_id` int(10) NOT NULL,
                            `classe_id` int(11) DEFAULT NULL,
                            `matiere_id` int(10) NOT NULL,
                            `minutes` int(11) NOT NULL,
                            `date_absence` date NOT NULL,
                            PRIMARY KEY (`absences_id`),
                            KEY `id_eleve` (`eleve_id`),
                            KEY `id_matiere` (`matiere_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*Table structure for table `classes` */
DROP TABLE IF EXISTS `classes`;
CREATE TABLE `classes` (
                           `classe_id` int(10) NOT NULL AUTO_INCREMENT,
                           `nom_classe` varchar(100) NOT NULL,
                           `niveau` varchar(50) DEFAULT NULL,
                           `annee_debut` year(4) DEFAULT NULL,
                           `annee_fin` year(4) DEFAULT NULL,
                           `salle` varchar(50) DEFAULT NULL,
                           PRIMARY KEY (`classe_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*Table structure for table `cours` */
DROP TABLE IF EXISTS `cours`;
CREATE TABLE `cours` (
                         `cours_id` int(11) NOT NULL AUTO_INCREMENT,
                         `classe_id` int(11) DEFAULT NULL,
                         `matiere_id` int(11) DEFAULT NULL,
                         PRIMARY KEY (`cours_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*Table structure for table `eleves` */
DROP TABLE IF EXISTS `eleves`;
CREATE TABLE `eleves` (
                          `eleve_id` int(10) NOT NULL AUTO_INCREMENT,
                          `numero` int(10) DEFAULT NULL,
                          `nom_eleve` varchar(100) DEFAULT NULL,
                          `prenom_eleve` varchar(100) DEFAULT NULL,
                          `sexe_eleve` varchar(50) DEFAULT NULL,
                          `date_naissance` date DEFAULT NULL,
                          `lieu_naissance` varchar(50) DEFAULT NULL,
                          `status` varchar(50) DEFAULT NULL,
                          `adresse` varchar(50) DEFAULT NULL,
                          `tel_eleve` varchar(50) DEFAULT NULL,
                          `etablissement_orign` varchar(50) DEFAULT NULL,
                          `annee_scolaire` varchar(50) DEFAULT NULL,
                          `date_inscrit` date DEFAULT NULL,
                          `nom_pere` varchar(100) DEFAULT NULL,
                          `profession_pere` varchar(50) DEFAULT NULL,
                          `tel_pere` varchar(50) DEFAULT NULL,
                          `nom_mere` varchar(100) DEFAULT NULL,
                          `profession_mere` varchar(50) DEFAULT NULL,
                          `tel_mere` varchar(50) DEFAULT NULL,
                          `nom_tuteur` varchar(100) DEFAULT NULL,
                          `profession_tuteur` varchar(50) DEFAULT NULL,
                          `tel_tuteur` varchar(50) DEFAULT NULL,
                          `classe_id` int(10) DEFAULT NULL,
                          PRIMARY KEY (`eleve_id`),
                          KEY `classe_id` (`classe_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*Table structure for table `matieres` */
DROP TABLE IF EXISTS `matieres`;
CREATE TABLE `matieres` (
                            `matiere_id` int(10) NOT NULL AUTO_INCREMENT,
                            `nom_matiere` varchar(100) NOT NULL,
                            `coefficient` int(5) DEFAULT NULL,
                            `classe` int(10) DEFAULT NULL,
                            PRIMARY KEY (`matiere_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*Table structure for table `notes` */
DROP TABLE IF EXISTS `notes`;
CREATE TABLE `notes` (
                         `note_id` int(10) NOT NULL AUTO_INCREMENT,
                         `session` int(5) NOT NULL,
                         `type` varchar(50) NOT NULL,
                         `note` float NOT NULL,
                         `classe_id` int(10) NOT NULL,
                         `matiere_id` int(10) NOT NULL,
                         `eleve_id` int(10) NOT NULL,
                         PRIMARY KEY (`note_id`),
                         KEY `fk_classe_note` (`classe_id`),
                         KEY `fk_matiere_note` (`matiere_id`),
                         KEY `fk_eleve_note` (`eleve_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*Table structure for table `responsable` */
DROP TABLE IF EXISTS `responsable`;
CREATE TABLE `responsable` (
                               `responsable_id` int(10) NOT NULL AUTO_INCREMENT,
                               `nom_responsable` varchar(100) NOT NULL,
                               `prenom_responsable` varchar(100) NOT NULL,
                               `username` varchar(100) NOT NULL,
                               `password` varchar(100) DEFAULT NULL,
                               `compte` varchar(100) NOT NULL,
                               `image` varchar(100) DEFAULT NULL,
                               PRIMARY KEY (`responsable_id`),
                               UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
