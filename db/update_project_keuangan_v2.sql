-- Tabel untuk Menu Project V2 (Konsep Rekening & Arus Kas per Project)

CREATE TABLE IF NOT EXISTS `project_keuangan` (
    `ProjectId` INT(11) NOT NULL AUTO_INCREMENT,
    `ProjectCode` VARCHAR(50) NULL,
    `ProjectName` VARCHAR(255) NOT NULL,
    `CustomerName` VARCHAR(150) NULL,
    `ProjectLocation` VARCHAR(255) NULL,
    `ProjectDate` DATE NULL,
    `ProjectStatus` VARCHAR(30) NOT NULL DEFAULT 'Berjalan',
    `ProjectNote` TEXT NULL,
    `created_user` INT(11) NOT NULL DEFAULT 0,
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`ProjectId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `project_rekening` (
    `RekId` INT(11) NOT NULL AUTO_INCREMENT,
    `ProjectId` INT(11) NOT NULL,
    `RekName` VARCHAR(100) NOT NULL,
    `RekOrder` INT(11) NOT NULL DEFAULT 1,
    `created_at` DATETIME NULL,
    PRIMARY KEY (`RekId`),
    KEY `idx_rek_project` (`ProjectId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `project_modal_transfer` (
    `MutasiId` INT(11) NOT NULL AUTO_INCREMENT,
    `ProjectId` INT(11) NOT NULL,
    `MutasiDate` DATE NOT NULL,
    `MutasiDesc` VARCHAR(255) NOT NULL,
    `MutasiType` VARCHAR(20) NOT NULL DEFAULT 'Modal' COMMENT 'Modal | Transfer',
    `FromRekId` INT(11) NULL DEFAULT NULL,
    `ToRekId` INT(11) NOT NULL,
    `MutasiAmount` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `AttachmentPath` VARCHAR(255) NULL DEFAULT NULL,
    `created_user` INT(11) NOT NULL DEFAULT 0,
    `created_at` DATETIME NULL,
    PRIMARY KEY (`MutasiId`),
    KEY `idx_mutasi_project` (`ProjectId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `project_expense` (
    `ExpenseId` INT(11) NOT NULL AUTO_INCREMENT,
    `ProjectId` INT(11) NOT NULL,
    `ExpenseCategory` VARCHAR(30) NOT NULL COMMENT 'material | operasional | pekerja',
    `ExpenseDate` DATE NOT NULL,
    `ExpenseDesc` VARCHAR(255) NOT NULL,
    `RekId` INT(11) NOT NULL,
    `ExpenseAmount` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `AttachmentPath` VARCHAR(255) NULL DEFAULT NULL,
    `created_user` INT(11) NOT NULL DEFAULT 0,
    `created_at` DATETIME NULL,
    PRIMARY KEY (`ExpenseId`),
    KEY `idx_expense_project_cat` (`ProjectId`, `ExpenseCategory`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `project_expense_detail` (
    `DetailId` INT(11) NOT NULL AUTO_INCREMENT,
    `ExpenseId` INT(11) NOT NULL,
    `ItemName` VARCHAR(255) NOT NULL,
    `ItemQty` DECIMAL(12,2) NOT NULL DEFAULT 1.00,
    `ItemUnit` VARCHAR(50) NULL DEFAULT NULL,
    `ItemPrice` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    `ItemSubtotal` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    PRIMARY KEY (`DetailId`),
    KEY `idx_exp_detail` (`ExpenseId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `project_progress` (
    `ProgressId` INT(11) NOT NULL AUTO_INCREMENT,
    `ProjectId` INT(11) NOT NULL,
    `ProgressDate` DATE NOT NULL,
    `ProgressItem` VARCHAR(255) NOT NULL,
    `ProgressPct` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `ProgressPic` VARCHAR(100) NULL,
    `ProgressNote` VARCHAR(255) NULL,
    `created_user` INT(11) NOT NULL DEFAULT 0,
    `created_at` DATETIME NULL,
    PRIMARY KEY (`ProgressId`),
    KEY `idx_progress_project` (`ProjectId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
