/*
 Navicat Premium Dump SQL

 Source Server         : 172.0.0.1
 Source Server Type    : MySQL
 Source Server Version : 80030 (8.0.30)
 Source Host           : localhost:3306
 Source Schema         : group04db

 Target Server Type    : MySQL
 Target Server Version : 80030 (8.0.30)
 File Encoding         : 65001

 Date: 17/12/2026 18:00:24
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for tblproducts
-- ----------------------------
DROP TABLE IF EXISTS `tblproducts`;
CREATE TABLE `tblproducts`  (
  `ProductID` int NOT NULL AUTO_INCREMENT,
  `ProductName` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Qty` int NOT NULL,
  `Price` decimal(10, 2) NOT NULL,
  `Amount` decimal(12, 2) GENERATED ALWAYS AS ((`Qty` * `Price`)) STORED NULL,
  `Description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL,
  `Create_Date` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ProductID`) USING BTREE,
  UNIQUE INDEX `ProductName`(`ProductName` ASC) USING BTREE,
  CONSTRAINT `tblproducts_chk_1` CHECK (`Price` > 0)
) ENGINE = InnoDB AUTO_INCREMENT = 9 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of tblproducts
-- ----------------------------
INSERT INTO `tblproducts` VALUES (1, 'Laptop', 2, 500.00, DEFAULT, 'Dell Laptop', '2026-12-02 20:17:48');
INSERT INTO `tblproducts` VALUES (2, 'Mouse', 5, 10.50, DEFAULT, 'Wireless Mouse', '2026-12-02 20:17:48');
INSERT INTO `tblproducts` VALUES (3, 'Keyboard', 3, 25.00, DEFAULT, 'Mechanical Keyboard', '2026-12-02 20:17:48');
INSERT INTO `tblproducts` VALUES (4, 'Monitor', 2, 150.00, DEFAULT, 'LED Monitor', '2026-12-02 20:17:48');
INSERT INTO `tblproducts` VALUES (5, 'USB Cable', 10, 5.00, DEFAULT, NULL, '2026-12-02 20:17:48');
INSERT INTO `tblproducts` VALUES (6, 'iPhone 16', 3, 999.99, DEFAULT, 'Apple Smartphone', '2026-12-02 20:19:14');
INSERT INTO `tblproducts` VALUES (7, 'Samsung S25', 10, 1200.99, DEFAULT, 'Model 2026', '2026-12-17 17:19:02');
INSERT INTO `tblproducts` VALUES (8, 'Samsung S24', 10, 1200.99, DEFAULT, 'Model 2026', '2026-12-17 17:24:28');

-- ----------------------------
-- View structure for view_list_product
-- ----------------------------
DROP VIEW IF EXISTS `view_list_product`;
CREATE ALGORITHM = UNDEFINED SQL SECURITY DEFINER VIEW `view_list_product` AS select lpad(`tblproducts`.`ProductID`,3,'0') AS `ProductID`,`tblproducts`.`ProductName` AS `ProductName`,`tblproducts`.`Qty` AS `Qty`,`tblproducts`.`Price` AS `Price`,concat('$',format(`tblproducts`.`Amount`,2)) AS `Amount`,concat(format((`tblproducts`.`Amount` * 4100),0),' ៛') AS `Amount_Riel`,upper(`tblproducts`.`Description`) AS `Description`,date_format(`tblproducts`.`Create_Date`,'%d-%M-%Y %h:%i:%s %p') AS `Create_Date` from `tblproducts`;

-- ----------------------------
-- Procedure structure for pro_getProductByID
-- ----------------------------
DROP PROCEDURE IF EXISTS `pro_getProductByID`;
delimiter ;;
CREATE PROCEDURE `pro_getProductByID`(IN p_ProductID INT)
BEGIN
    SELECT *
    FROM TblProducts
    WHERE ProductID = p_ProductID;
END
;;
delimiter ;

-- ----------------------------
-- Procedure structure for pro_getProductByName
-- ----------------------------
DROP PROCEDURE IF EXISTS `pro_getProductByName`;
delimiter ;;
CREATE PROCEDURE `pro_getProductByName`(IN p_ProductName VARCHAR(100))
BEGIN
    SELECT *
    FROM TblProducts
    WHERE ProductName LIKE CONCAT('%', p_ProductName, '%');
END
;;
delimiter ;

-- ----------------------------
-- Procedure structure for pro_insertProduct
-- ----------------------------
DROP PROCEDURE IF EXISTS `pro_insertProduct`;
delimiter ;;
CREATE PROCEDURE `pro_insertProduct`(IN p_ProductName VARCHAR(100),
    IN p_Qty INT,
    IN p_Price DECIMAL(10,2),
    IN p_Description TEXT)
BEGIN
    INSERT INTO TblProducts (
        ProductName,
        Qty,
        Price,
        Description
    )
    VALUES (
        p_ProductName,
        p_Qty,
        p_Price,
        p_Description
    );
END
;;
delimiter ;

SET FOREIGN_KEY_CHECKS = 1;
