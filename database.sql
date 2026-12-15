-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: localhost    Database: moviestar
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `movies`
--

DROP TABLE IF EXISTS `movies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `movies` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) DEFAULT NULL,
  `description` text,
  `image` varchar(200) DEFAULT NULL,
  `trailer` varchar(150) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `length` varchar(50) DEFAULT NULL,
  `users_id` int unsigned DEFAULT NULL,
  `available` tinyint(1) DEFAULT '1',
  `watched` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `users_id` (`users_id`),
  CONSTRAINT `movies_ibfk_1` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movies`
--

LOCK TABLES `movies` WRITE;
/*!40000 ALTER TABLE `movies` DISABLE KEYS */;
INSERT INTO `movies` VALUES (2,'A Rede Social','A história da criação do Facebook em um dormitório de Harvard por Mark Zuckerberg, mostrando a ascensão meteórica do código, os desafios de escala e as disputas societárias no Vale do Silício.','A_Rede_Social.png','https://www.youtube.com/watch?v=9nPSdIyRgDc&t=1s','Drama','2h 00m',1,1,1),(3,'Steve Jobs','Retrato intenso dos bastidores de três lançamentos icônicos da Apple, explorando a visão de produto, arquitetura de sistemas e obsessão pelo design e perfeição técnica.','Steve-Jobs.jpg','https://www.youtube.com/watch?v=9nPSdIyRgDc&t=1s','Drama','2h 02m',1,1,1),(4,'Snowden: Herói ou Traidor','Ex-analista de infraestrutura e segurança cibernética da NSA expõe ao mundo os sistemas globais de vigilância em massa e vulnerabilidades de privacidade digital.','Snowden - Herói ou Traidor menor.jpg','https://www.youtube.com/watch?v=QlSAiI3xMh4','Suspense / Terror','2h 14m',1,0,0),(5,'Mr. Robot','Um engenheiro de cibersegurança brilhante e introspectivo trabalha como técnico de dia e hacker justiceiro à noite, sendo recrutado para derrubar corporações financeiras globais.','poster do filme do Mr. Robot.jpg','https://www.youtube.com/watch?v=8qZYW_1hj2g','Suspense / Terror','4 Temporadas',1,1,1),(6,'Silicon Valley','Programadores criam um algoritmo revolucionário de compressão de dados e enfrentam os desafios reais de montar uma startup SaaS, escalar servidores e lidar com investidores.','Silicon Valley.jpg','https://www.youtube.com/watch?v=lqgM8ZdAqKo','Comédia','6 Temporadas',1,1,1),(7,'Matrix','Um programador descobre que a realidade percebida pela humanidade é uma simulação computacional criada por máquinas e junta-se à rebelião para libertar as mentes humanas.','Matrix.jpg','https://www.youtube.com/watch?v=vKQi3bBA1y8','Fantasia / Ficção','2h 16m',1,1,1),(8,' Ex Machina: Instinto Artificial','Um jovem programador de uma gigante de tecnologia é selecionado para aplicar o Teste de Turing avançado em uma inteligência artificial humanoide altamente sofisticada.','Ex_Machina_Instinto_Artificial.jpg','https://www.youtube.com/watch?v=sDkEF7Db7Gw','Fantasia / Ficção','1h 48m',1,1,1),(9,'Interestelar (Interstellar)','Uma equipe de exploradores viaja através de um buraco de minhoca no espaço na tentativa de garantir a sobrevivência da humanidade usando física avançada e cálculo gravitacional.','Interstellar_Filme.png','https://www.youtube.com/watch?v=UpGFBQOrZmQ','Fantasia / Ficção','2h 49m',1,0,0),(10,'Ghost in the Shell (O Fantasma do Futuro)','Em um futuro cyberpunk hiperconectado, uma agente cibernética investiga um hacker misterioso conhecido como Mestre das Marcas, questionando os limites entre código e consciência.','Ghost in the Shell (O Fantasma do Futuro).jpg','https://www.youtube.com/watch?v=tRkb1X9ovI4&t=14s','Fantasia / Ficção','1h 23m',1,1,1),(11,'Akira','Na distopica Neo-Tóquio de 2019, o líder de uma gangue de motoqueiros tenta salvar seu amigo de infância após ele despertar poderes telecinéticos descontrolados em um projeto militar secreto.','Akira_pôster.jpg','https://www.youtube.com/watch?v=3IB6pHU8f5E','Ação','2h 04m',1,1,0),(12,'O Jogo da Imitação (The Imitation Game)','Durante a Segunda Guerra Mundial, o matemático britânico Alan Turing lidera uma equipe para decifrar o código Enigma da Alemanha nazista, lançando as bases da computação moderna.','O_Jogo_da_Imitação.jpg','https://www.youtube.com/watch?v=YIkKbMcJL_4','Drama','1h 54m',1,1,0),(13,'Jogador Nº 1 (Ready Player One)','Em 2045, a humanidade escapa da realidade através do OASIS, um universo virtual onde jogadores disputam um easter egg oculto pelo criador do sistema para herdar o controle da plataforma.','Jogador Nº 1 (Ready Player One).jpg','https://www.youtube.com/watch?v=q_1OJNcTld0&t=2s','Ação','2h 20m',1,1,1);
/*!40000 ALTER TABLE `movies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `rating` int DEFAULT NULL,
  `review` text,
  `users_id` int unsigned DEFAULT NULL,
  `movies_id` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `users_id` (`users_id`),
  KEY `movies_id` (`movies_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`),
  CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`movies_id`) REFERENCES `movies` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,5,'Excelente reflexão sobre seus conceitos de resolução de problemas que as vezes custam a nossa nulidade em questões pessoais que alguns prefere que fiquem escondidas; mas não veem que isso não impacta no trabalho desenvolvido. ',1,12);
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `password` varchar(200) DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `token` varchar(200) DEFAULT NULL,
  `bio` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'ALESSANDRO','SOARES','alesoares1975@gmail.com','$2y$10$HDHsfFcASeW9ZU6fd76jUePt5Bo1CCV3/wK2laKYaYnZlb6QtldDK',NULL,'0df86cf0938e83c748789bd0ff3c7299eb72e27337569ce716ab8fa0c4f119e1a9b58445d708fd087dfb4f28a3f86f7d9235',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-15 19:06:55
