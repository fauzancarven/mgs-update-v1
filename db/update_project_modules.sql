-- Migrasi Modul Tambahan Menu Project:
-- 1. Opname Pekerjaan (project_opname, project_opname_detail)
-- 2. Pembelanjaan & Pemakaian Material (project_material_purchase, project_material_purchase_detail, project_material_usage)
-- 3. Gaji / Upah Tukang (project_payroll, project_payroll_detail)

CREATE TABLE IF NOT EXISTS `project_opname` (
    `OpnameId` INT(11) NOT NULL AUTO_INCREMENT,
    `ProjectId` INT(11) NOT NULL,
    `OpnameCode` VARCHAR(50) NULL,
    `OpnameDate` DATE NOT NULL,
    `OpnameMandor` VARCHAR(100) NULL,
    `OpnameStatus` TINYINT(2) NOT NULL DEFAULT 0 COMMENT '0=Draft, 1=Disetujui, 2=Selesai',
    `OpnameTotal` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `OpnameNote` TEXT NULL,
    `OpnameImage` VARCHAR(255) NULL,
    `created_user` INT(11) NOT NULL DEFAULT 0,
    `created_at` DATETIME NULL,
    `updated_user` INT(11) NOT NULL DEFAULT 0,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`OpnameId`),
    KEY `idx_opname_project` (`ProjectId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `project_opname_detail` (
    `OpnameDetailId` INT(11) NOT NULL AUTO_INCREMENT,
    `OpnameId` INT(11) NOT NULL,
    `OpnameItemName` VARCHAR(200) NOT NULL,
    `OpnameUnit` VARCHAR(50) NULL,
    `OpnameVolContract` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `OpnameVolPrev` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `OpnameVolCurr` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `OpnamePrice` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `OpnameSubtotal` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `OpnameDetailNote` VARCHAR(255) NULL,
    PRIMARY KEY (`OpnameDetailId`),
    KEY `idx_opname_detail_parent` (`OpnameId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `project_material_purchase` (
    `MatPurchaseId` INT(11) NOT NULL AUTO_INCREMENT,
    `ProjectId` INT(11) NOT NULL,
    `MatPurchaseCode` VARCHAR(50) NULL,
    `MatPurchaseDate` DATE NOT NULL,
    `MatSupplier` VARCHAR(150) NOT NULL,
    `MatPaymentStatus` TINYINT(2) NOT NULL DEFAULT 1 COMMENT '0=Belum Lunas, 1=Lunas, 2=Reimburse',
    `MatPaymentMethod` VARCHAR(50) NULL,
    `MatPurchaseTotal` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `MatPurchaseNote` TEXT NULL,
    `MatReceiptImage` VARCHAR(255) NULL,
    `created_user` INT(11) NOT NULL DEFAULT 0,
    `created_at` DATETIME NULL,
    `updated_user` INT(11) NOT NULL DEFAULT 0,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`MatPurchaseId`),
    KEY `idx_mat_purchase_project` (`ProjectId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `project_material_purchase_detail` (
    `MatDetailId` INT(11) NOT NULL AUTO_INCREMENT,
    `MatPurchaseId` INT(11) NOT NULL,
    `MatName` VARCHAR(200) NOT NULL,
    `MatUnit` VARCHAR(50) NULL,
    `MatQty` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `MatPrice` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `MatSubtotal` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    PRIMARY KEY (`MatDetailId`),
    KEY `idx_mat_detail_parent` (`MatPurchaseId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `project_material_usage` (
    `MatUsageId` INT(11) NOT NULL AUTO_INCREMENT,
    `ProjectId` INT(11) NOT NULL,
    `MatUsageDate` DATE NOT NULL,
    `MatName` VARCHAR(200) NOT NULL,
    `MatUnit` VARCHAR(50) NULL,
    `MatQtyIn` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `MatQtyUsed` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `MatArea` VARCHAR(150) NULL,
    `MatPic` VARCHAR(100) NULL,
    `MatUsageNote` VARCHAR(255) NULL,
    `created_user` INT(11) NOT NULL DEFAULT 0,
    `created_at` DATETIME NULL,
    `updated_user` INT(11) NOT NULL DEFAULT 0,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`MatUsageId`),
    KEY `idx_mat_usage_project` (`ProjectId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `project_payroll` (
    `PayrollId` INT(11) NOT NULL AUTO_INCREMENT,
    `ProjectId` INT(11) NOT NULL,
    `PayrollCode` VARCHAR(50) NULL,
    `PayrollStartDate` DATE NOT NULL,
    `PayrollEndDate` DATE NOT NULL,
    `PayrollPayDate` DATE NULL,
    `PayrollStatus` TINYINT(2) NOT NULL DEFAULT 0 COMMENT '0=Belum Dibayar, 1=Dibayar',
    `PayrollTotal` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `PayrollNote` TEXT NULL,
    `created_user` INT(11) NOT NULL DEFAULT 0,
    `created_at` DATETIME NULL,
    `updated_user` INT(11) NOT NULL DEFAULT 0,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`PayrollId`),
    KEY `idx_payroll_project` (`ProjectId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `project_payroll_detail` (
    `PayrollDetailId` INT(11) NOT NULL AUTO_INCREMENT,
    `PayrollId` INT(11) NOT NULL,
    `WorkerName` VARCHAR(150) NOT NULL,
    `WorkerRole` VARCHAR(100) NULL,
    `WageType` VARCHAR(20) NOT NULL DEFAULT 'harian',
    `WorkDays` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `DailyRate` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `OvertimePay` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `AllowancePay` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `DeductionPay` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `NetPay` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `WorkerNote` VARCHAR(255) NULL,
    PRIMARY KEY (`PayrollDetailId`),
    KEY `idx_payroll_detail_parent` (`PayrollId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
