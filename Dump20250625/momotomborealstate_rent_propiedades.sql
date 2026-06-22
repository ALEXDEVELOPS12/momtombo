-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: localhost    Database: momotomborealstate_rent
-- ------------------------------------------------------
-- Server version	8.0.42

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `propiedades`
--

DROP TABLE IF EXISTS `propiedades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `propiedades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_propiedad` varchar(45) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `imagen` varchar(200) DEFAULT NULL,
  `descripcion` longtext,
  `habitaciones` int DEFAULT NULL,
  `wc` int DEFAULT NULL,
  `parqueo` int DEFAULT NULL,
  `agregado` date DEFAULT NULL,
  `vendedores_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_propiedades_vendedores_idx` (`vendedores_id`),
  CONSTRAINT `fk_propiedades_vendedores` FOREIGN KEY (`vendedores_id`) REFERENCES `vendedores` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `propiedades`
--

LOCK TABLES `propiedades` WRITE;
/*!40000 ALTER TABLE `propiedades` DISABLE KEYS */;
INSERT INTO `propiedades` VALUES (3,'CVR-11204',1800.00,'7f1b1066f9af12161d8f505b247ec8fd.jpg','Descubre esta preciosa casa construida en un impresionante terreno de 2227 v² con 496 m² de elegante construcción. Ideal para familias grandes o para quienes buscan amplitud y comfort.\r\nDisfruta de un oasis personal con su hermosa piscina, convenientemente equipada con su propio baño. La casa está totalmente climatizada y cuenta con agua caliente y tanque de agua para tu total tranquilidad,',4,4,5,'2025-06-24',2),(4,'CV-11117',1500.00,'65f9d976b93365e63027776592fa0424.jpg','Hermosa propiedad de 2,500 v2 se encuentra a solo 800 metros del centro de Masatepe, en un reparto privado de clima fresco, rodeado de paz y tranquilidad.\r\nSu hermoso jardín incluye un patio engramado con flores, árboles de sombra y frutales como aguacate, mandarina, limón y banano. Además, está protegida por muros perimetrales de piedra cantera, portón eléctrico, cámaras de seguridad, sistema de alarma y paneles solares, mientras que el patio cuenta con luces solares exteriores. Dispone de agua potable suministrada por Enacal, un tanque de almacenamiento y un pozo séptico.',3,2,4,'2025-06-24',3),(5,'CVR-11089',1500.00,'bdd705e64604b99daa8dae2ee43d8ff3.jpg','Descubre esta espectacular casa moderna de 610m2 ubicada en una zona exclusiva de Carretera Sur, que ofrece un ambiente único de confort y privacidad.\r\nLos elegantes jardines proporcionan un entorno tranquilo y natural, mientras que el área de servicio y el garaje completan esta increíble propiedad. ¡Tu hogar soñado te está esperando!',3,4,4,'2025-06-24',5),(6,'AV-8944',900.00,'27f06b6046735019ff171093fddae683.jpg','apartamento de 105 mt2 construidos con estacionamiento propio, completamente amoblado y equipado, en condominio céntrico de 9 unidades rodeado de muro perimetral con cerca eléctrica, en zona segura y tranquila a unos pasos de restaurantes, supermercados, panaderías, farmacias, ferreterías, bancos y centros comerciales, en el corazón de la nueva managua. este apartamento de construcción sólida incluye una holgada habitación con su propio baño y espacioso closet con caja de seguridad así como amplios espacios internos como sala, comedor, cocina, baño de visitas y área de lavandería con lavadora y secadora',1,1,1,'2025-06-24',2),(7,'AVR-11004',1500.00,'63f4b05ee8ba3b78e00f56771260875b.jpg','Apartamento de 126 m2 en condominio exclusivo y seguro en El Mirador de Santo Domingo con estricto control de acceso, seguridad 24/7, piscina compartida, barbacoa, gimnasio, juegos infantiles y muros perimetrales. ',2,2,1,'2025-06-24',5),(8,'CPR-11022',300.00,'461f4ea981a1d5910b5a4778ddab9105.jpg','Práctico condominio en renta en San Juan del Sur, a unos pasos de la playa en La Talanguera, con muebles y un total de 5 habitaciones, 5 baños, área social y 2 cocinas',5,5,2,'2025-06-24',2),(9,'CPR-10649',1500.00,'071ee65df50c7bcfdfdae1ad2c7cf012.jpg','Hermosa Casa Playa en Miramar totalmente equipada con piscina en Puerto Sandino Playa Miramar, para sus vacaciones en familia, con capacidad hasta para 18 personas máximo',6,9,8,'2025-06-24',4),(10,'COR-10960',1500.00,'89c906252cd7a3d4d702388ce877272a.jpg','Casa con muebles en condominio con acceso privado, seguridad 24/7, muros perimetrales y área social con piscina en Las Colinas, cerca de Galerías Santo Domingo',3,3,2,'2025-06-24',4),(11,'COR-10821',900.00,'89feb577e921f5fca92856bb3b44f9ce.jpg','Acogedora y práctica vivienda en condominio seguro de cinco unidades con hermosa área de esparcimiento que incluye piscina y área de barbacoa en un ambiente tranquilo, fresco y campestre lleno de verdor',3,2,1,'2025-06-24',4),(12,'QVR-10336',1200.00,'c7115b702732ff09500eef0f651818c3.jpg','Hermosa quinta de 500 mt2 en un terreno de 3,546 vr2 con piscina, preciosa vista panorámica al Lago de Managua y montañas, clima fresco',4,3,1,'2025-06-24',5);
/*!40000 ALTER TABLE `propiedades` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-06-25  9:42:24
