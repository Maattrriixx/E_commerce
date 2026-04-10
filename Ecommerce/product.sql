/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

INSERT INTO `products` (`id`, `category_id`, `name`, `image`, `description`, `price`, `quantity`) VALUES
	(1, 2, 'برغر', 'assets\\img\\products\\burger.jpg', NULL, 1500, 50),
	(2, 3, 'مسكرة', 'assets\\img\\products\\maskra3.jpg', NULL, 500, 20),
	(3, 3, 'شادو', 'assets\\img\\products\\maskra1.jpg', NULL, 400, 20),
	(4, 2, 'سلطة', 'assets\\img\\products\\salad.jpg', NULL, 200, NULL),
	(5, 2, 'بيتزا', 'assets\\img\\products\\pitza.jpg\r\n\r\n', NULL, 900, NULL),
	(6, 2, 'منسف', 'assets\\img\\products\\mansaf.jpg\r\n\r\n', NULL, 2000, NULL),
	(7, 3, 'ايلاينر', 'assets\\img\\products\\maskra2.jpg', NULL, 350, 20),
	(8, 3, 'روج', 'assets\\img\\products\\maskra3.jpg', NULL, 600, 20),
	(9, 4, 'سامسونج', 'assets\\img\\products\\mob.jpg', NULL, 2200, 20),
	(10, 4, 'سامسونج', 'assets\\img\\products\\mob1.jpg', NULL, 2300, 20),
	(11, 4, 'سامسونج', 'assets\\img\\products\\mob2.jpg', NULL, 1570, 20),
	(12, 4, 'سامسونج', 'assets\\img\\products\\mob3.jpg', NULL, 800, 20),
	(13, 5, 'ساعة حائط', 'assets\\img\\products\\watch4.jpg', NULL, 500, 20),
	(14, 5, 'ساعة يد', 'assets\\img\\products\\watch3.jpg', NULL, 255, 20),
	(15, 5, 'رولكس', 'assets\\img\\products\\watch2.jpg', NULL, 2500, 20),
	(16, 5, 'ساعة بنات', 'assets\\img\\products\\watch1.jpg', NULL, 1000, 20),
	(17, 6, 'حقيبة رسمية', 'assets\\img\\products\\bag2.jpg', NULL, 500, 20),
	(18, 6, 'حقيبة اغراض', 'assets\\img\\products\\bag1.jpg', NULL, 500, 20),
	(19, 6, 'حقيبة شبابية', 'assets\\img\\products\\bag3.jpg', NULL, 500, 20),
	(20, 1, 'كانون', 'assets\\img\\products\\bag1.jpg', NULL, 3000, 20),
	(21, 1, 'سوني', 'assets\\img\\products\\bag2.jpg', NULL, 3500, 20),
	(22, 1, 'شاومي', 'assets\\img\\products\\cmra.jpg', NULL, 2000, 20);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
