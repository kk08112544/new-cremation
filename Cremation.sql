/*
 Navicat Premium Dump SQL

 Source Server         : practice1
 Source Server Type    : SQL Server
 Source Server Version : 17001000 (17.00.1000)
 Source Host           : localhost:1433
 Source Catalog        : Cremation
 Source Schema         : dbo

 Target Server Type    : SQL Server
 Target Server Version : 17001000 (17.00.1000)
 File Encoding         : 65001

 Date: 15/01/2026 14:48:56
*/


-- ----------------------------
-- Table structure for bodyPassPay
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[bodyPassPay]') AND type IN ('U'))
	DROP TABLE [dbo].[bodyPassPay]
GO

CREATE TABLE [dbo].[bodyPassPay] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [paymentID] int  NOT NULL,
  [bodyID] int  NOT NULL,
  [memberID] int  NOT NULL,
  [createdAt] datetime DEFAULT getdate() NOT NULL,
  [deletedAt] datetime  NULL
)
GO

ALTER TABLE [dbo].[bodyPassPay] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of bodyPassPay
-- ----------------------------
SET IDENTITY_INSERT [dbo].[bodyPassPay] ON
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'1', N'57', N'2', N'126', N'2026-01-08 15:29:49.063', N'2026-01-08 15:32:18.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'2', N'57', N'3', N'126', N'2026-01-08 15:29:49.063', N'2026-01-08 15:32:18.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'3', N'58', N'2', N'126', N'2026-01-08 15:33:34.210', N'2026-01-08 15:37:12.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'4', N'58', N'3', N'126', N'2026-01-08 15:33:34.213', N'2026-01-08 15:37:12.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'5', N'59', N'2', N'126', N'2026-01-08 15:37:41.267', N'2026-01-08 15:37:54.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'6', N'59', N'3', N'126', N'2026-01-08 15:37:41.270', N'2026-01-08 15:37:54.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'7', N'60', N'2', N'126', N'2026-01-08 16:09:56.370', N'2026-01-08 16:15:41.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'8', N'60', N'3', N'126', N'2026-01-08 16:09:56.370', N'2026-01-08 16:15:41.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'9', N'61', N'2', N'126', N'2026-01-08 16:18:39.640', N'2026-01-09 14:32:30.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'10', N'61', N'3', N'126', N'2026-01-08 16:18:39.640', N'2026-01-09 14:32:30.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'11', N'62', N'6', N'126', N'2026-01-09 14:33:00.553', N'2026-01-12 13:58:45.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'12', N'62', N'3', N'126', N'2026-01-09 14:33:00.553', N'2026-01-12 13:58:45.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'13', N'62', N'4', N'126', N'2026-01-09 14:33:00.553', N'2026-01-12 13:58:45.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'14', N'62', N'5', N'127', N'2026-01-09 14:33:00.553', N'2026-01-12 13:58:45.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'15', N'65', N'5', N'127', N'2026-01-09 15:08:17.687', N'2026-01-09 15:10:31.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'16', N'65', N'6', N'127', N'2026-01-09 15:08:17.687', N'2026-01-09 15:10:31.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'17', N'67', N'5', N'127', N'2026-01-09 15:13:24.893', N'2026-01-09 15:13:36.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'18', N'68', N'6', N'127', N'2026-01-09 15:13:57.240', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'19', N'69', N'5', N'127', N'2026-01-12 09:11:34.643', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'20', N'70', N'4', N'130', N'2026-01-12 11:03:03.803', N'2026-01-12 11:07:48.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'21', N'70', N'5', N'130', N'2026-01-12 11:03:03.803', N'2026-01-12 11:07:48.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'22', N'70', N'6', N'130', N'2026-01-12 11:03:03.807', N'2026-01-12 11:07:48.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'23', N'71', N'4', N'130', N'2026-01-12 13:49:19.200', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'24', N'71', N'5', N'130', N'2026-01-12 13:49:19.200', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'25', N'71', N'6', N'130', N'2026-01-12 13:49:19.200', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'26', N'72', N'3', N'129', N'2026-01-12 14:10:06.877', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'27', N'72', N'4', N'129', N'2026-01-12 14:10:06.880', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'28', N'72', N'5', N'129', N'2026-01-12 14:10:06.880', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'29', N'72', N'6', N'129', N'2026-01-12 14:10:06.880', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'30', N'73', N'3', N'126', N'2026-01-12 14:56:03.677', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'31', N'73', N'4', N'126', N'2026-01-12 14:56:03.677', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'32', N'73', N'5', N'126', N'2026-01-12 14:56:03.677', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'33', N'73', N'6', N'126', N'2026-01-12 14:56:03.677', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'34', N'74', N'5', N'131', N'2026-01-13 08:18:31.040', N'2026-01-13 08:48:11.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'35', N'74', N'6', N'131', N'2026-01-13 08:18:31.040', N'2026-01-13 08:48:11.000')
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'36', N'75', N'7', N'129', N'2026-01-14 13:15:08.313', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'37', N'75', N'8', N'129', N'2026-01-14 13:15:08.317', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'38', N'75', N'9', N'129', N'2026-01-14 13:15:08.317', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'39', N'76', N'10', N'129', N'2026-01-15 09:55:09.117', NULL)
GO

INSERT INTO [dbo].[bodyPassPay] ([id], [paymentID], [bodyID], [memberID], [createdAt], [deletedAt]) VALUES (N'40', N'76', N'11', N'129', N'2026-01-15 09:55:09.120', NULL)
GO

SET IDENTITY_INSERT [dbo].[bodyPassPay] OFF
GO


-- ----------------------------
-- Table structure for depositType
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[depositType]') AND type IN ('U'))
	DROP TABLE [dbo].[depositType]
GO

CREATE TABLE [dbo].[depositType] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [type] varchar(255) COLLATE Thai_100_CI_AS  NOT NULL,
  [createdAt] datetime DEFAULT getdate() NULL,
  [deletedAt] datetime  NULL
)
GO

ALTER TABLE [dbo].[depositType] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of depositType
-- ----------------------------
SET IDENTITY_INSERT [dbo].[depositType] ON
GO

INSERT INTO [dbo].[depositType] ([id], [type], [createdAt], [deletedAt]) VALUES (N'1', N'รับราชการ', N'2026-01-13 10:40:37.480', NULL)
GO

INSERT INTO [dbo].[depositType] ([id], [type], [createdAt], [deletedAt]) VALUES (N'2', N'บำนาญ / บำเหน็จรายเดือน', N'2026-01-13 10:41:53.870', NULL)
GO

INSERT INTO [dbo].[depositType] ([id], [type], [createdAt], [deletedAt]) VALUES (N'3', N'นอกราชการ', N'2026-01-13 10:42:33.927', NULL)
GO

SET IDENTITY_INSERT [dbo].[depositType] OFF
GO


-- ----------------------------
-- Table structure for Member
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[Member]') AND type IN ('U'))
	DROP TABLE [dbo].[Member]
GO

CREATE TABLE [dbo].[Member] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [idCard] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [department] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [dateOfBirth] datetime2(7)  NOT NULL,
  [dateofApply] datetime2(7) DEFAULT getdate() NOT NULL,
  [workingYear] datetime2(7)  NOT NULL,
  [address] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [telephone] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [mark] nvarchar(1000) COLLATE Thai_100_CI_AS  NULL,
  [createdAt] datetime2(7) DEFAULT getdate() NOT NULL,
  [updatedAt] datetime2(7) DEFAULT getdate() NOT NULL,
  [deletedAt] datetime2(7)  NULL,
  [govType] varchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [fileUrl] varchar(255) COLLATE Thai_100_CI_AS  NULL,
  [memberCode] varchar(100) COLLATE Thai_100_CI_AS  NULL,
  [firstName] varchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [lastName] varchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [sex] varchar(10) COLLATE Thai_100_CI_AS  NOT NULL,
  [mobilephone] varchar(100) COLLATE Thai_100_CI_AS DEFAULT '' NOT NULL,
  [huswife] varchar(100) COLLATE Thai_100_CI_AS  NULL,
  [title] varchar(100) COLLATE Thai_100_CI_AS  NULL,
  [advAllowance] float(53) DEFAULT 100 NOT NULL,
  [bodyId] int  NULL,
  [depositTypeId] int  NULL,
  [status] varchar(20) COLLATE Thai_100_CI_AS DEFAULT N'ปกติ' NULL,
  [terminatedAt] datetime  NULL
)
GO

ALTER TABLE [dbo].[Member] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of Member
-- ----------------------------
SET IDENTITY_INSERT [dbo].[Member] ON
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'4', N'1234567890123', N'กกจ', N'1995-07-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'0971241688', N'', N'2025-12-16 13:57:48.2133333', N'2025-12-16 13:57:48.0000000', N'2025-12-18 10:14:06.0000000', N'ข้าราชการ', N'uploads/1765868268_15011________________________________________________________________________________________________________________________________________API___________________.pdf', N'3035', N'เอ', N'แอนด์', N'male', N'', NULL, NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'5', N'1234567891235', N'ศทส', N'1989-12-07 00:00:00.0000000', N'2025-01-12 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0994874865', N'', N'2025-12-16 14:24:29.5366667', N'2025-12-16 14:24:29.0000000', N'2025-12-26 11:14:38.0000000', N'ข้าราชการ', N'uploads/1765869869_15011________________________________________________________________________________________________________________________________________API___________________.pdf', N'3036', N'บี', N'เบริ์ด', N'female', N'0987561234', NULL, N'นาย', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'6', N'9876543210321', N'ศทส', N'1998-03-06 00:00:00.0000000', N'2025-01-12 00:00:00.0000000', N'2023-01-31 00:00:00.0000000', N'40/78 กทม', N'0971241682', N'พนักงานราชการ ศทส', N'2025-12-16 15:44:16.2100000', N'2025-12-16 15:44:16.0000000', N'2025-12-26 11:06:33.0000000', N'พนักงานราชการ', N'uploads/1765874656____________________________________________686.pdf', N'3037', N'ซี', N'แคท', N'female', N'0971241682', NULL, N'นางสาว', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'8', N'2513694568523', N'กกจ', N'1997-07-08 00:00:00.0000000', N'2025-01-12 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'026354789', N'', N'2025-12-16 15:57:32.9800000', N'2025-12-16 15:57:32.0000000', N'2025-12-26 11:06:26.0000000', N'สมาชิกนอกราชการ', N'uploads/1765875452_15011________________________________________________________________________________________________________________________________________API___________________.pdf', N'3038', N'ดี', N'ดี', N'male', N'026354789', NULL, N'นาย', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'9', N'1234567891234', N'กกจ', N'2002-01-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'0985631235', N'', N'2025-12-17 14:25:30.1266667', N'2025-12-17 14:25:30.0000000', N'2025-12-19 08:58:54.0000000', N'ข้าราชการ', N'uploads/1765956330_register_no-code.pdf', N'3039', N'เอฟ', N'ซี', N'female', N'', NULL, NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'10', N'1234566987456', N'กกจ', N'1993-11-08 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0879631258', N'', N'2025-12-18 08:47:06.9133333', N'2025-12-18 08:47:06.0000000', N'2025-12-18 09:54:20.0000000', N'ข้าราชการ', N'uploads/1766022426___________________________________________________________________________________________________________________________________________________________________________1_.pdf', N'3040', N'Alien', N'Toxicdormitory', N'male', N'', NULL, NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'11', N'1234566987457', N'กกจ', N'1993-11-08 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0879631256', N'', N'2025-12-18 08:47:18.7500000', N'2025-12-18 08:47:18.0000000', N'2025-12-18 09:57:10.0000000', N'ข้าราชการ', N'uploads/1766022438___________________________________________________________________________________________________________________________________________________________________________1_.pdf', N'3041', N'Alien', N'Toxicdormitory', N'male', N'', NULL, NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'12', N'1234566987457', N'กกจ', N'1993-11-08 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0879631256', N'', N'2025-12-18 08:49:22.8733333', N'2025-12-18 08:49:22.0000000', N'2025-12-18 09:58:23.0000000', N'ข้าราชการ', N'uploads/1766022562___________________________________________________________________________________________________________________________________________________________________________1_.pdf', N'3042', N'Alien', N'Toxicdormitory', N'male', N'', NULL, NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'13', N'1234566987457', N'กกจ', N'1993-11-08 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0879631256', N'', N'2025-12-18 08:49:25.0966667', N'2025-12-18 08:49:25.0000000', N'2025-12-18 09:57:06.0000000', N'ข้าราชการ', N'uploads/1766022565___________________________________________________________________________________________________________________________________________________________________________1_.pdf', N'3043', N'Alien', N'Toxicdormitory', N'male', N'', NULL, NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'14', N'1234566987457', N'กกจ', N'1993-11-08 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0879631256', N'', N'2025-12-18 08:50:53.0233333', N'2025-12-18 08:50:53.0000000', N'2025-12-18 09:54:16.0000000', N'ข้าราชการ', NULL, N'3044', N'Alien', N'Toxicdormitory', N'male', N'', NULL, NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'15', N'1234566987754', N'กกจ', N'1993-11-08 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0879634587', N'', N'2025-12-18 08:51:44.1000000', N'2025-12-18 08:51:44.0000000', N'2025-12-18 09:56:31.0000000', N'ข้าราชการ', NULL, N'3045', N'Alien', N'Toxicdormitory', N'male', N'', NULL, NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'25', N'1234566987680', N'กกจ', N'1993-08-11 00:00:00.0000000', N'2025-01-12 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0879634503', N'', N'2025-12-18 09:20:23.7433333', N'2025-12-18 09:20:23.0000000', N'2025-12-26 11:14:42.0000000', N'ข้าราชการ', NULL, N'3046', N'เอฟ', N'ซี', N'male', N'0879634503', NULL, N'นาย', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'26', N'1234567896987', N'ศทส', N'1967-07-08 00:00:00.0000000', N'2025-10-01 00:00:00.0000000', N'2025-10-01 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'025457896', N'', N'2025-12-18 09:25:22.2533333', N'2025-12-18 09:25:22.0000000', N'2025-12-19 08:57:22.0000000', N'ข้าราชการ', NULL, N'3047', N'นำชัย', N'มโนลีวัฒนกุล', N'male', N'', NULL, NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'27', N'1234567896123', N'กกจ', N'1999-07-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'2568-01-23 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'026547891', N'', N'2025-12-18 09:37:01.8366667', N'2025-12-18 09:37:01.0000000', N'2025-12-19 14:30:49.0000000', N'ข้าราชการ', N'uploads/20251219133642______________________________________________.pdf', N'3048', N'ฟาดา', N'นิยมเดชา', N'female', N'026547891', NULL, NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'28', N'1839900670109', N'ศทส', N'2000-01-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'4569871230412', N'', N'2025-12-18 10:11:32.3500000', N'2025-12-18 10:11:32.0000000', N'2025-12-18 10:14:20.0000000', N'พนักงานราชการ', NULL, N'3049', N'Alien Boss', N'Toxicdormitory', N'male', N'', NULL, NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'29', N'1234567890582', N'กกจ', N'1977-10-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'026351236', N'', N'2025-12-18 10:12:37.6433333', N'2025-12-18 10:12:37.0000000', N'2025-12-18 10:14:18.0000000', N'พนักงานราชการ', NULL, N'3050', N'Alien Lek', N'Toxicdormitory', N'female', N'', NULL, NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'30', N'1234567890523', N'กกจ', N'1971-12-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'023645124', N'', N'2025-12-18 10:14:00.9100000', N'2025-12-18 10:14:00.0000000', N'2025-12-18 10:14:16.0000000', N'พนักงานราชการ', NULL, N'3051', N'Alien', N'Toxicdormitory', N'female', N'', NULL, NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'31', N'9876543210320', N'กกจ', N'1976-01-06 00:00:00.0000000', N'2025-12-18 00:00:00.0000000', N'2007-01-16 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'023697854', N'', N'2025-12-18 16:33:30.7600000', N'2025-12-18 16:33:30.0000000', N'2025-12-19 08:31:58.0000000', N'พนักงานราชการ', N'uploads/1766050410______________________________________________.pdf', N'3052', N'Alien Lek', N'Toxicdormitory', N'female', N'023697854', N'', NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'32', N'9876543210320', N'กกจ', N'1981-12-08 00:00:00.0000000', N'2025-12-19 00:00:00.0000000', N'2025-01-08 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'025451478', N'', N'2025-12-19 08:33:27.7933333', N'2025-12-19 08:33:27.0000000', N'2025-12-19 08:50:44.0000000', N'พนักงานราชการ', N'uploads/1766108007______________________________________________.pdf', N'3053', N'Alien Lek', N'Toxicdormitory', N'female', N'0961234785', N'Alien Boss Toxicdormitory', NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'33', N'1963300698123', N'กกจ', N'2000-11-14 00:00:00.0000000', N'2025-12-19 00:00:00.0000000', N'2023-11-21 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'025457896', N'', N'2025-12-19 08:38:39.6400000', N'2025-12-19 08:38:39.0000000', N'2025-12-19 08:55:39.0000000', N'พนักงานราชการ', N'uploads/1766108319______________________________________________.pdf', N'3054', N'Alien Boss', N'Toxicdormitory', N'male', N'0965231489', N'Alien Lek Toxicdormitory', NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'34', N'1234567896358', N'กกจ', N'1976-01-13 00:00:00.0000000', N'2025-12-19 00:00:00.0000000', N'2007-01-14 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'028963258', N'', N'2025-12-19 08:56:53.6966667', N'2025-12-19 08:56:53.0000000', N'2025-12-19 08:56:58.0000000', N'พนักงานราชการ', N'uploads/1766109413______________________________________________.pdf', N'3055', N'Alien Lek', N'Toxicdormitory', N'female', N'0971241658', N'', NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'35', N'1234567894569', N'กกจ', N'1976-01-20 00:00:00.0000000', N'2025-12-19 00:00:00.0000000', N'2025-01-22 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'026934589', N'', N'2025-12-19 09:05:32.0133333', N'2025-12-19 09:05:32.0000000', N'2025-12-19 09:25:35.0000000', N'พนักงานราชการ', N'uploads/1766109932______________________________________________.pdf', N'3056', N'Alien Lek', N'Toxicdormitory', N'female', N'0971241245', N'Alien Boss Toxicdormitory', NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'36', N'1234567896523', N'กกจ', N'1976-01-12 00:00:00.0000000', N'2025-12-19 00:00:00.0000000', N'2025-01-16 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0142563698', N'', N'2025-12-19 10:44:46.2000000', N'2025-12-19 10:44:46.0000000', N'2025-12-19 10:55:12.0000000', N'พนักงานราชการ', N'uploads/1766115886______________________________________________.pdf', N'3057', N'Alien Lek', N'Toxicdormitory', N'female', N'0142563698', N'Alien Boss Toxicdormitory', NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'37', N'1863322014785', N'กกจ', N'1976-01-12 00:00:00.0000000', N'2025-12-19 00:00:00.0000000', N'2025-01-22 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'025451239', N'', N'2025-12-19 10:56:18.8533333', N'2025-12-19 10:56:18.0000000', N'2025-12-19 10:57:28.0000000', N'พนักงานราชการ', N'C:\Users\Lenovo\Downloads\cremation\backend\function\member\create/../../../../uploads/1766116578______________________________________________.pdf', N'3058', N'Alien Lek', N'Toxicdormitory', N'female', N'025451239', N'Alien Boss Toxicdormitory', NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'38', N'9876543210354', N'กกจ', N'1976-01-13 00:00:00.0000000', N'2025-12-19 00:00:00.0000000', N'2025-01-23 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'025451485', N'', N'2025-12-19 10:58:15.5166667', N'2025-12-19 10:58:15.0000000', N'2025-12-19 10:59:00.0000000', N'พนักงานราชการ', N'C:\Users\Lenovo\Downloads\cremation\backend\function\member\create/../../../../uploads/แบบฟอร์มใบสมัคร.pdf', N'3059', N'Alien Lek', N'Toxicdormitory', N'female', N'025451485', N'Alien Boss Toxicdormitory', NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'39', N'1234567890121', N'กกจ', N'1976-01-13 00:00:00.0000000', N'2025-12-19 00:00:00.0000000', N'2007-01-15 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'02369454', N'', N'2025-12-19 11:01:25.6700000', N'2025-12-19 11:01:25.0000000', N'2025-12-19 14:25:23.0000000', N'พนักงานราชการ', N'uploads/1766116885______________________________________________.pdf', N'3060', N'Alien lek', N'Toxicdormitory', N'female', N'02369454', N'Alien Boss Toxicdormitory', NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'40', N'1234567891231', N'กกจ', N'1976-01-19 00:00:00.0000000', N'2025-12-19 00:00:00.0000000', N'2025-01-20 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'023697852', N'', N'2025-12-19 11:29:40.1200000', N'2025-12-19 11:29:40.0000000', N'2025-12-19 14:25:28.0000000', N'พนักงานราชการ', N'uploads/1766118580______________________________________________.pdf', N'3061', N'Alien boss', N'Toxicdormitory', N'male', N'023697852', N'Alien Lek Toxicdormitory', NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'41', N'1234567841236', N'กกจ', N'1976-01-27 00:00:00.0000000', N'2025-12-19 00:00:00.0000000', N'2537-01-25 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'025451987', N'', N'2025-12-19 14:31:59.5666667', N'2025-12-19 14:31:59.0000000', N'2025-12-22 09:12:22.0000000', N'พนักงานราชการ', N'uploads/20251219162656______________________________________________.pdf', N'3062', N'Alien Lek', N'Toxicdormitory', N'male', N'025451987', N'Alien Boss Toxicdormitory', NULL, N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'42', N'1839900670109', N'ศทส', N'2001-11-08 00:00:00.0000000', N'2025-12-22 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0994874865', N'', N'2025-12-22 09:10:38.3033333', N'2025-12-22 09:10:38.0000000', N'2025-12-26 11:14:33.0000000', N'ข้าราชการ', N'uploads/1766369438______________________________________________.pdf', N'3063', N'สุวรา', N'สังข์ทอง', N'male', N'0994874865', N'', N'นาย', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'44', N'1234567841336', N'กกจ', N'1900-01-01 00:00:00.0000000', N'2025-12-22 00:00:00.0000000', N'1900-01-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'025697812', N'พนักงานราชการ ศทส', N'2025-12-22 14:43:08.7400000', N'2025-12-22 14:43:08.0000000', N'2025-12-22 14:43:15.0000000', N'ข้าราชการ', N'uploads/1766389388______________________________________________.pdf', N'3064', N'เอเลี่ยน เล็กซ์', N'ท็อคซิคดอมิทอรี่', N'female', N'0458963214', N'Alien Boss Toxicdormitory', N'other', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'45', N'1234567841238', N'กกจ', N'1984-01-17 00:00:00.0000000', N'2025-12-22 00:00:00.0000000', N'2007-10-23 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'026395412', N'พนักงานราชการ ศทส', N'2025-12-22 14:46:29.4100000', N'2025-12-22 14:46:29.0000000', N'2025-12-22 14:47:24.0000000', N'พนักงานราชการ', N'uploads/1766389589______________________________________________.pdf', N'3065', N'เอเลี่ยน เล็กซ์', N'ท็อคซิคดอมิทอรี่', N'female', N'0923654123', N'เอเลี่ยน บอส  ท็อคซิคดอมิทอรี่', N'other', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'46', N'1234567841239', N'กกจ', N'1984-11-21 00:00:00.0000000', N'2025-12-22 00:00:00.0000000', N'2007-12-01 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'023641235', N'รับราชการ', N'2025-12-22 14:48:33.6300000', N'2025-12-22 14:48:33.0000000', N'2025-12-22 15:58:22.0000000', N'ข้าราชการ', N'uploads/1766389713______________________________________________.pdf', N'3066', N'เอเลี่ยน เล็กซ์', N'ท็อคซิคดอมิทอรี่', N'female', N'0971241221', N'เอเลี่ยน บอส  ท็อคซิคดอมิทอรี่', N'เอเลี่ยน', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'47', N'1234567890100', N'กกจ', N'2007-12-11 00:00:00.0000000', N'2025-12-22 00:00:00.0000000', N'2025-01-15 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'096321452', N'รับราชการ', N'2025-12-22 16:20:22.2066667', N'2025-12-22 16:20:22.0000000', N'2025-12-22 16:20:44.0000000', N'ข้าราชการ', N'uploads/1766395222______________________________________________.pdf', N'3067', N'เอเลี่ยน เล็กซ์', N'ท็อคซิคดอมิทอรี่', N'female', N'096321452', N'Alien Boss Toxicdormitory', N'other', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'48', N'1234567841000', N'กกจ', N'2007-12-10 00:00:00.0000000', N'2025-12-22 00:00:00.0000000', N'2025-01-21 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'0987456333', N'รับราชการ', N'2025-12-22 16:21:24.3400000', N'2025-12-22 16:21:24.0000000', N'2025-12-22 16:21:52.0000000', N'ข้าราชการ', N'uploads/1766395284______________________________________________.pdf', N'3068', N'เอเลี่ยน เล็กซ์', N'ท็อคซิคดอมิทอรี่', N'female', N'0987456333', N'Alien Boss Toxicdormitory', N'other', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'49', N'1234567841222', N'กกจ', N'2007-12-17 00:00:00.0000000', N'2025-12-22 00:00:00.0000000', N'2025-01-28 00:00:00.0000000', N'40/22', N'0846351111', N'รับราชการ', N'2025-12-22 16:22:39.5300000', N'2025-12-22 16:22:39.0000000', N'2025-12-23 08:31:57.0000000', N'ข้าราชการ', N'uploads/1766395359______________________________________________.pdf', N'3069', N'เอเลี่ยน เล็กซ์', N'ท็อคซิคดอมิทอรี่', N'female', N'0846351111', N'Alien Boss Toxicdormitory', N'other', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'50', N'1234567890100', N'กกจ', N'1976-01-21 00:00:00.0000000', N'2025-12-23 00:00:00.0000000', N'1994-01-25 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0872546333', N'รับราชการ', N'2025-12-23 08:32:54.2600000', N'2025-12-23 08:32:54.0000000', N'2025-12-23 09:23:48.0000000', N'ข้าราชการ', N'uploads/1766453574______________________________________________.pdf', N'3070', N'Alien Lek', N'Toxicdormitory', N'female', N'0872546333', N'Alien Boss Toxicdormitory', N'alien', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'51', N'1234567890250', N'กกจ', N'2007-12-11 00:00:00.0000000', N'2025-12-23 00:00:00.0000000', N'2025-10-14 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0754123333', N'รับราชการ', N'2025-12-23 09:25:24.3600000', N'2025-12-23 09:25:24.0000000', N'2025-12-23 09:26:33.0000000', N'ข้าราชการ', N'uploads/1766456724______________________________________________.pdf', N'3071', N'Alien Lek', N'Toxicdormitory', N'female', N'0754123333', N'Alien Boss Toxicdormitory', N'Alien', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'52', N'1234567890250', N'กกจ', N'1997-11-03 00:00:00.0000000', N'2024-02-23 00:00:00.0000000', N'2025-10-14 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0754123333', N'-', N'2025-12-23 09:26:24.1400000', N'2025-12-23 09:26:24.0000000', N'2025-12-30 08:48:37.0000000', N'ข้าราชการ', N'uploads/1766456784______________________________________________.pdf', N'3072', N'Alien Lek', N'Toxicdormitory', N'female', N'0754123333', N'Alien Boss Toxicdormitory', N'Alien', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'53', N'1234567841000', N'กกจ', N'1977-08-01 00:00:00.0000000', N'2025-12-23 00:00:00.0000000', N'2000-02-01 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'0657412233', N'', N'2025-12-23 11:43:29.9133333', N'2025-12-23 11:43:29.0000000', N'2026-01-05 16:07:44.0000000', N'พนักงานราชการ', N'uploads/1766465009______________________________________________.pdf', N'3073', N'นำชัย', N'มโนลีวัฒนกุล', N'male', N'0657412233', N'', N'พล.ต.อ', N'80', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'76', N'1234567841111', N'กกจ', N'1997-11-03 00:00:00.0000000', N'2024-02-23 00:00:00.0000000', N'2024-05-21 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'025451111', N'-', N'2025-12-24 09:20:09.5133333', N'2025-12-24 09:20:09.0000000', N'2025-12-30 08:48:33.0000000', N'พนักงานราชการ', N'uploads/1766542809______________________________________________.pdf', N'3074', N'Alien Boss', N'Toxicdormitory', N'male', N'025451111', N'Alien Lek Toxicdormitory', N'Alien', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'77', N'1739900570007', N'กกจ', N'1999-07-01 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2022-08-15 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'025458888', N'รับราชการ', N'2025-12-24 15:04:54.6366667', N'2025-12-24 15:04:54.0000000', N'1900-01-01 00:00:00.0000000', N'สมาชิกนอกราชการ', N'uploads/1766563494______________________________________________.pdf', N'3075', N'ฟาด้า', N'นิยมเดชา', N'female', N'025458888', N'', N'นางสาว', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'78', N'1839900670111', N'กกจ', N'2000-02-14 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2022-10-01 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'025459999', N'', N'2025-12-24 15:07:11.0833333', N'2025-12-24 15:07:11.0000000', N'2026-01-12 09:10:44.0000000', N'ข้าราชการ', NULL, N'3076', N'ศรัญญา', N'สุวิทยาศิริ', N'female', N'025459999', N'', N'นางสาว', N'100', NULL, N'1', NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'79', N'1234567895555', N'กกจ', N'2000-12-05 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2023-01-18 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'025459994', N'', N'2025-12-24 15:08:53.3866667', N'2025-12-24 15:08:53.0000000', NULL, N'สมาชิกนอกราชการ', NULL, N'3077', N'วรินทร', N'ชุมพล', N'female', N'025459994', N'', N'นางสาว', N'130', N'5', N'3', N'ปกติ', N'2026-01-14 00:00:00.000')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'80', N'1234567895556', N'กกจ', N'2001-09-23 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2025-01-09 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'025457777', N'รับราชการ', N'2025-12-24 15:23:07.5400000', N'2025-12-24 15:23:07.0000000', N'2025-12-24 15:28:51.0000000', N'ข้าราชการ', NULL, N'3078', N'อิศริยา', N'เมย์', N'female', N'025457777', N'', N'', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'81', N'1234567895556', N'กกจ', N'2001-09-17 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2025-01-15 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'025459999', N'รับราชการ', N'2025-12-24 15:29:37.8000000', N'2025-12-24 15:29:37.0000000', N'2025-12-24 15:30:23.0000000', N'ข้าราชการ', NULL, N'3079', N'อิศริยา', N'เมย์', N'female', N'025459999', N'', N'', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'82', N'1234567895577', N'กกจ', N'2001-12-05 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2019-01-08 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'025457412', N'รับราชการ', N'2025-12-24 15:31:16.1133333', N'2025-12-24 15:31:16.0000000', N'2025-12-24 15:31:19.0000000', N'ข้าราชการ', NULL, N'3080', N'กหดหกด', N'หกดหก', N'female', N'025457412', N'', N'', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'83', N'1234567896133', N'ศทส', N'2007-12-23 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2025-01-14 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'036669999', N'', N'2025-12-24 15:34:14.2100000', N'2025-12-24 15:34:14.0000000', N'2025-12-24 15:35:22.0000000', N'ข้าราชการ', NULL, N'3081', N'dfs', N'dsdf', N'female', N'036669999', N'', N'', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'84', N'1234567895500', N'กกจ', N'2007-12-11 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2025-01-28 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'045552222', N'', N'2025-12-24 15:35:12.2600000', N'2025-12-24 15:35:12.0000000', N'2025-12-24 15:35:19.0000000', N'ข้าราชการ', NULL, N'3082', N'sdfsd', N'fsdfsd', N'female', N'045552222', N'', N'', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'85', N'1839900670110', N'กกจ', N'2007-12-17 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2025-01-20 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0875556666', N'', N'2025-12-24 15:37:54.9333333', N'2025-12-24 15:37:54.0000000', N'2025-12-24 15:38:20.0000000', N'ข้าราชการ', NULL, N'3083', N'Alien Lek Hangma', N'Toxicdormitory', N'female', N'0875556666', N'Alien Boss Toxicdormitory', N'', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'86', N'1234567891244', N'กกจ', N'2007-12-22 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2025-01-20 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'0885556621', N'', N'2025-12-24 15:58:27.9400000', N'2025-12-24 15:58:27.0000000', N'2025-12-24 16:02:27.0000000', N'ข้าราชการ', NULL, N'3084', N'erw', N'dsfdf', N'male', N'0885556621', N'', N'', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'87', N'1234567891555', N'ศทส', N'2007-12-30 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2025-01-08 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0994874869', N'', N'2025-12-24 16:02:19.7066667', N'2025-12-24 16:02:19.0000000', N'2025-12-24 16:02:25.0000000', N'ข้าราชการ', NULL, N'3085', N'สุวรา', N'สังข์ทอง', N'male', N'0994874869', N'', N'', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'88', N'1234567896521', N'ศทส', N'1977-12-07 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2001-01-04 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'0256331238', N'', N'2025-12-24 16:13:45.3800000', N'2025-12-24 16:13:45.0000000', N'2026-01-05 16:13:00.0000000', N'สมาชิกนอกราชการ', NULL, N'3086', N'นำชัย', N'มโนลีวัฒนกุล', N'male', N'0256331238', N'', N'พล.อ', N'0', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'89', N'1234567895463', N'กกจ', N'2007-12-10 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2025-01-08 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'0896632233', N'', N'2025-12-24 16:14:45.4266667', N'2025-12-24 16:14:45.0000000', N'2025-12-24 16:16:49.0000000', N'ข้าราชการ', NULL, N'3088', N'นำทาง', N'มโนลีวัฒนกุล', N'male', N'0896632233', N'', N'', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'90', N'1234567895887', N'กกจ', N'2007-12-24 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2025-01-22 00:00:00.0000000', N'40/22', N'0971241623', N'', N'2025-12-24 16:17:34.6166667', N'2025-12-24 16:17:34.0000000', N'2025-12-24 16:19:38.0000000', N'ข้าราชการ', NULL, N'3089', N'นำทาง', N'มโนลีวัฒนกุล', N'male', N'0971241623', N'', N'', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'91', N'1839900670999', N'ศทส', N'2007-12-25 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2025-01-07 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0994874867', N'', N'2025-12-24 16:20:07.7466667', N'2025-12-24 16:20:07.0000000', N'2025-12-24 16:20:58.0000000', N'ข้าราชการ', NULL, N'3090', N'สุวรา', N'สังข์ทอง', N'male', N'0994874867', N'', N'นาย', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'92', N'1234567897410', N'กกจ', N'2007-12-17 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2025-01-20 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0959451977', N'', N'2025-12-24 16:21:36.2333333', N'2025-12-24 16:21:36.0000000', N'2025-12-24 16:21:40.0000000', N'ข้าราชการ', NULL, N'3091', N'sdfsd', N'sdfsdf', N'male', N'0959451977', N'', N'นางสาว', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'93', N'1234567899657', N'กกจ', N'2007-12-17 00:00:00.0000000', N'2025-12-24 00:00:00.0000000', N'2025-01-27 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0959451997', N'', N'2025-12-24 16:22:28.6400000', N'2025-12-24 16:22:28.0000000', N'2025-12-24 16:22:33.0000000', N'ข้าราชการ', NULL, N'3092', N'กหด', N'กหดหกด', N'male', N'0959451997', N'', N'พลโท', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'94', N'1839900670109', N'กกจ', N'2007-12-25 00:00:00.0000000', N'2025-12-25 00:00:00.0000000', N'2025-01-08 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0994874822', N'', N'2025-12-25 09:06:26.9466667', N'2025-12-25 09:06:26.0000000', N'2025-12-25 09:07:41.0000000', N'ข้าราชการ', NULL, N'3093', N'สุวรา', N'สังข์ทอง', N'male', N'0994874822', N'', N'', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'95', N'1839900670199', N'กกจ', N'2007-12-16 00:00:00.0000000', N'2025-12-25 00:00:00.0000000', N'2025-01-27 00:00:00.0000000', N'40/22', N'0971241681', N'', N'2025-12-25 09:08:22.6900000', N'2025-12-25 09:08:22.0000000', N'2025-12-25 09:08:32.0000000', N'ข้าราชการ', NULL, N'3094', N'บุรฉัตร์', N'สังข์ทอง', N'male', N'0971241681', N'', N'นาย', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'96', N'1234567896123', N'กกจ', N'2007-12-09 00:00:00.0000000', N'2025-12-25 00:00:00.0000000', N'2025-01-20 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0971241621', N'', N'2025-12-25 09:11:17.6600000', N'2025-12-25 09:11:17.0000000', N'2025-12-25 09:11:25.0000000', N'ข้าราชการ', NULL, N'3095', N'สุวรา', N'สังข์ทอง', N'male', N'0971241611', N'Alien Boss Toxicdormitory', N'นาย', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'97', N'1839900670109', N'กกจ', N'2007-12-16 00:00:00.0000000', N'2025-12-25 00:00:00.0000000', N'2025-01-06 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0994874111', N'', N'2025-12-25 09:22:55.2033333', N'2025-12-25 09:22:55.0000000', N'2025-12-25 09:23:15.0000000', N'ข้าราชการ', NULL, N'3096', N'สุวรา', N'สังข์ทอง', N'male', N'0994874111', N'', N'นาย', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'98', N'1234567896111', N'กกจ', N'2007-12-23 00:00:00.0000000', N'2025-12-25 00:00:00.0000000', N'2025-01-13 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0994874222', N'', N'2025-12-25 09:23:56.0900000', N'2025-12-25 09:23:56.0000000', N'2025-12-25 09:24:07.0000000', N'ข้าราชการ', NULL, N'3097', N'สุวรา', N'สังข์ทอง', N'male', N'0994874222', N'', N'นาย', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'99', N'1839900670109', N'กกจ', N'2007-12-24 00:00:00.0000000', N'2025-12-25 00:00:00.0000000', N'2025-01-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0994874333', N'', N'2025-12-25 09:27:47.7066667', N'2025-12-25 09:27:47.0000000', N'2025-12-25 09:29:01.0000000', N'ข้าราชการ', NULL, N'3098', N'สุวรา', N'สังข์ทอง', N'male', N'0994874333', N'', N'', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'100', N'1234567891239', N'กกจ', N'2007-12-08 00:00:00.0000000', N'2025-12-25 00:00:00.0000000', N'2025-01-20 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0994874444', N'', N'2025-12-25 09:28:58.1400000', N'2025-12-25 09:28:58.0000000', N'2025-12-25 09:29:11.0000000', N'ข้าราชการ', NULL, N'3099', N'สุวรา', N'สังข์ทอง', N'male', N'0994874444', N'', N'นาย', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'101', N'1234567891293', N'กกจ', N'2007-12-10 00:00:00.0000000', N'2025-12-25 00:00:00.0000000', N'2025-01-20 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'025451967', N'', N'2025-12-25 10:03:11.3766667', N'2025-12-25 10:03:11.0000000', N'2025-12-25 10:03:16.0000000', N'ข้าราชการ', NULL, N'3100', N'สุวรา', N'สังข์ทอง', N'male', N'025451967', N'', N'นาย', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'102', N'1234567896000', N'กกจ', N'2007-01-16 00:00:00.0000000', N'2025-12-25 00:00:00.0000000', N'2025-01-22 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0994874865', N'', N'2025-12-25 10:27:46.5133333', N'2025-12-25 10:27:46.0000000', N'2025-12-25 10:28:21.0000000', N'ข้าราชการ', NULL, N'3101', N'สุวรา', N'สังข์ทอง', N'male', N'0994874865', N'', N'นาย', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'103', N'1234567896001', N'กกจ', N'2007-12-16 00:00:00.0000000', N'2025-12-25 00:00:00.0000000', N'2025-01-22 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'099487666', N'', N'2025-12-25 10:29:13.9300000', N'2025-12-25 10:29:13.0000000', N'2025-12-25 10:29:20.0000000', N'ข้าราชการ', NULL, N'3102', N'สุวรา', N'สังข์ทอง', N'male', N'099487666', N'', N'นาย', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'104', N'1839900670991', N'กกจ', N'1977-12-20 00:00:00.0000000', N'2025-12-25 00:00:00.0000000', N'2001-01-16 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0994874855', N'', N'2025-12-25 10:52:21.2066667', N'2025-12-25 10:52:21.0000000', N'2025-12-25 15:13:10.0000000', N'ข้าราชการ', NULL, N'3103', N'นำชัย', N'มโนลีวัฒนกุล', N'male', N'0994874855', N'', N'พลอากาศเอก', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'105', N'1111111111111', N'ศทส', N'1977-08-15 00:00:00.0000000', N'2025-12-25 00:00:00.0000000', N'1995-01-10 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'011111111', N'', N'2025-12-25 15:12:57.9233333', N'2025-12-25 15:12:57.0000000', N'2025-12-26 11:05:00.0000000', N'ข้าราชการ', NULL, N'3104', N'นำชัย สุดหล่อ', N'มโนลีวัฒนกุลมหาราช', N'male', N'011111111', N'', N'สมเด็จ', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'106', N'1234561222222', N'กกจ', N'1983-07-18 00:00:00.0000000', N'2025-12-29 00:00:00.0000000', N'2017-01-11 00:00:00.0000000', N'PSU Phuket Campus 12 dormitory', N'0854442222', N'', N'2025-12-29 08:32:39.2000000', N'2025-12-29 08:32:39.0000000', N'2025-12-30 08:48:25.0000000', N'สมาชิกนอกราชการ', NULL, N'3105', N'Alien Lek Prabu', N'Toxicdormitory', N'female', N'0854442222', N'', N'Alien', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'107', N'1234567841112', N'กกจ', N'1987-12-21 00:00:00.0000000', N'2025-12-29 00:00:00.0000000', N'2005-01-04 00:00:00.0000000', N'PSU Phuket Campus 12 dormitory', N'0987775632', N'', N'2025-12-29 08:49:15.0333333', N'2025-12-29 08:49:15.0000000', N'2025-12-30 08:48:21.0000000', N'สมาชิกนอกราชการ', NULL, N'3106', N'Alien Lek Hangma', N'Toxicdormitory', N'male', N'0987775632', N'', N'Alien', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'108', N'1839900670000', N'กกจ', N'2007-12-24 00:00:00.0000000', N'2025-12-29 00:00:00.0000000', N'2025-01-08 00:00:00.0000000', N'PSU Phuket Campus 12 dormitory', N'0971241566', N'รับราชการ', N'2025-12-29 09:07:20.1666667', N'2025-12-29 09:07:20.0000000', N'2025-12-29 09:40:55.0000000', N'ข้าราชการ', NULL, N'3107', N'Alien Jaew', N'Toxicdormitory', N'female', N'0971241566', N'', N'Alien', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'109', N'1233335555555', N'กกจ', N'2007-12-17 00:00:00.0000000', N'2025-12-29 00:00:00.0000000', N'2025-06-15 00:00:00.0000000', N'PSU Phuket Campus 12 dormitory', N'0971241685', N'', N'2025-12-29 10:02:53.9366667', N'2025-12-29 10:02:53.0000000', N'2025-12-30 08:48:28.0000000', N'สมาชิกนอกราชการ', NULL, N'3108', N'Alien', N'Toxicdormitory', N'female', N'0254566689', N'Alien Lek Toxicdormitory', N'Alien', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'110', N'1839900670555', N'กกจ', N'2007-12-11 00:00:00.0000000', N'2025-12-29 00:00:00.0000000', N'2025-01-21 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0994874861', N'', N'2025-12-29 15:02:45.7600000', N'2025-12-29 15:02:45.0000000', N'2025-12-29 15:09:15.0000000', N'สมาชิกนอกราชการ', NULL, N'3109', N'ฟหกดก', N'กหกด', N'male', N'0971241655', N'', N'นาย', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'111', N'1234567891111', N'กกจ', N'2007-12-17 00:00:00.0000000', N'2025-12-29 00:00:00.0000000', N'2025-01-14 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0994874888', N'', N'2025-12-29 15:04:51.3433333', N'2025-12-29 15:04:51.0000000', N'2025-12-29 15:09:17.0000000', N'สมาชิกนอกราชการ', NULL, N'3110', N'dsfsd', N'dsfsdf', N'male', N'0994874888', N'', N'นาย', N'530', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'112', N'1234567896125', N'กหดก', N'2007-12-24 00:00:00.0000000', N'2025-12-29 00:00:00.0000000', N'2025-01-07 00:00:00.0000000', N'40/22', N'0971241686', N'', N'2025-12-29 15:40:01.8166667', N'2025-12-29 15:40:01.0000000', N'2025-12-29 15:49:29.0000000', N'ข้าราชการ', NULL, N'3111', N'กหด', N'กด', N'male', N'0971241686', N'', N'นาง', N'100', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'113', N'1288899012369', N'กกจ', N'1999-07-01 00:00:00.0000000', N'2025-12-30 00:00:00.0000000', N'2026-08-10 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'025458889', N'', N'2025-12-30 08:53:07.3800000', N'2025-12-30 08:53:07.0000000', NULL, N'ข้าราชการ', NULL, N'3112', N'ฟาด้า', N'นิยมเดชา', N'female', N'025458889', N'', N'นางสาว', N'100', NULL, N'1', N'ปกติ', N'2026-01-15 00:00:00.000')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'114', N'1234567895574', N'กกจ', N'1985-07-23 00:00:00.0000000', N'2025-12-30 00:00:00.0000000', N'2010-05-16 00:00:00.0000000', N'PSU Phuket Campus 12 dormitory', N'0985663321', N'', N'2025-12-30 08:54:38.8166667', N'2025-12-30 08:54:38.0000000', NULL, N'สมาชิกนอกราชการ', N'uploads/1767059678______________________________________________.pdf', N'3113', N'อินทัช', N'จินดาพล', N'female', N'0985663321', N'ภูมิพัฒน์ สงวนทรัพย์', N'นางสาว', N'956', NULL, N'3', N'เสียชีวิต', NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'115', N'1879966321022', N'กกจ', N'2000-12-06 00:00:00.0000000', N'2025-12-30 00:00:00.0000000', N'2025-01-16 00:00:00.0000000', N'PSU Phuket Campus 12 dormitory', N'0975423621', N'', N'2025-12-30 09:25:40.1000000', N'2025-12-30 09:25:40.0000000', NULL, N'สมาชิกนอกราชการ', N'uploads/1767061540______________________________________________.pdf', N'3114', N'ภูมิพัฒน์', N'สงวนทรัพย์', N'male', N'0975423621', N'อินทัช จินดาพล', N'นาย', N'574', N'5', N'3', N'เสียชีวิต', NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'116', N'1234567896141', N'กกจ', N'1977-11-14 00:00:00.0000000', N'2025-12-30 00:00:00.0000000', N'2001-01-04 00:00:00.0000000', N'PSU Phuket Campus 12 dormitory', N'0994874844', N'', N'2025-12-30 09:31:44.7400000', N'2025-12-30 09:31:44.0000000', N'2026-01-05 16:08:01.0000000', N'สมาชิกนอกราชการ', N'uploads/1767061904______________________________________________.pdf', N'3115', N'สุนีรัตน์', N'ปราการ', N'male', N'0994874844', N'', N'นางสาว', N'250', NULL, N'3', N'เสียชีวิต', NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'121', N'1234567895455', N'ศทส', N'2000-12-13 00:00:00.0000000', N'2025-12-30 00:00:00.0000000', N'2018-01-16 00:00:00.0000000', N'PSU Phuket Campus 12 dormitory', N'0994874235', N'', N'2025-12-30 16:04:23.9800000', N'2025-12-30 16:04:23.0000000', N'2026-01-05 16:08:24.0000000', N'สมาชิกนอกราชการ', N'uploads/1767085463______________________________________________.pdf', N'3116', N'ภูมิพัฒน์', N'สงวนทรัพย์', N'male', N'0994874235', N'', N'นาย', N'100', NULL, N'3', NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'122', N'1234567891238', N'กกจ', N'1977-12-05 00:00:00.0000000', N'2026-01-05 00:00:00.0000000', N'1995-01-23 00:00:00.0000000', N'PSU Phuket Campus 12 dormitory', N'0971241687', N'', N'2026-01-05 12:10:26.9466667', N'2026-01-05 12:10:26.0000000', N'2026-01-05 15:34:45.0000000', N'สมาชิกนอกราชการ', N'uploads/1767589826______________________________________________.pdf', N'3117', N'เล็ก', N'หอพัก', N'female', N'0971241687', N'', N'นาง', N'965', NULL, N'3', NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'123', N'1839900670107', N'กกจ', N'1987-10-11 00:00:00.0000000', N'2026-01-06 00:00:00.0000000', N'2011-01-05 00:00:00.0000000', N'PSU Phuket Campus 12 dormitory', N'0994874868', N'', N'2026-01-06 08:25:30.1166667', N'2026-01-06 08:25:30.0000000', NULL, N'สมาชิกนอกราชการ', N'uploads/1767662730______________________________________________.pdf', N'3118', N'สุนีรัตน์', N'ปราการ', N'female', N'0994874697', N'', N'นางสาว', N'360', N'3', N'3', N'เสียชีวิต', NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'124', N'1234567891245', N'ศทส', N'1977-09-12 00:00:00.0000000', N'2026-01-06 00:00:00.0000000', N'1995-01-08 00:00:00.0000000', N'กรมพัฒนาที่ดิน', N'0994874712', N'', N'2026-01-06 11:05:20.9066667', N'2026-01-06 11:05:20.0000000', N'2026-01-06 11:28:20.0000000', N'สมาชิกนอกราชการ', N'uploads/1767672320______________________________________________.pdf', N'3119', N'นำชัย', N'มโนลีวัฒนกุล', N'male', N'0994874712', N'', N'พลอากาศเอก', N'16121', NULL, N'3', NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'125', N'1879966321028', N'กกจ', N'1979-12-11 00:00:00.0000000', N'2026-01-06 00:00:00.0000000', N'1997-01-22 00:00:00.0000000', N'กรมพัฒนาที่ดิน', N'0994874611', N'', N'2026-01-06 11:24:39.1766667', N'2026-01-06 11:24:39.0000000', N'2026-01-06 11:28:17.0000000', N'สมาชิกนอกราชการ', N'uploads/1767673479______________________________________________.pdf', N'3120', N'นำทาง', N'มโนลีวัฒนกุล', N'male', N'0994874611', N'', N'พลเรือเอก', N'-1948000000', NULL, N'3', NULL, NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'126', N'1839900670456', N'กกจ', N'1981-12-14 00:00:00.0000000', N'2026-01-06 00:00:00.0000000', N'1999-01-25 00:00:00.0000000', N'หอพัก มอ ภูเก็ต', N'024789632', N'', N'2026-01-06 14:06:53.4633333', N'2026-01-06 14:06:53.0000000', NULL, N'สมาชิกนอกราชการ', N'uploads/1767683213______________________________________________.pdf', N'3121', N'เอเลี่ยน เล็กซ์', N'หอพัก', N'female', N'024789632', N'ภูมิพัฒน์ สงวนทรัพย์', N'นาง', N'1720', N'3', N'3', N'ปกติ', N'2026-01-11 00:00:00.000')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'127', N'1839900670008', N'กกจ', N'1983-09-05 00:00:00.0000000', N'2026-01-09 00:00:00.0000000', N'2001-01-24 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'0254577769', N'', N'2026-01-09 14:37:26.9466667', N'2026-01-09 14:37:26.0000000', NULL, N'สมาชิกนอกราชการ', N'uploads/1767944246______________________________________________.pdf', N'3122', N'ศักรินทร์', N'ทองธิเลิศ', N'male', N'0254577769', N'', N'นาย', N'17960', N'5', N'3', N'ตัดออก', N'2026-01-13 00:00:00.000')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'128', N'1234567841115', N'กกจ', N'2000-02-14 00:00:00.0000000', N'2026-01-12 00:00:00.0000000', N'2023-04-10 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'0634561287', N'-', N'2026-01-12 08:56:11.4166667', N'2026-01-12 08:56:11.0000000', NULL, N'ข้าราชการ', N'uploads/1768182971_receipt.pdf', N'3123', N'ศรัญญา', N'สุวิทยาศิริ', N'male', N'0634561287', N'', N'นางสาว', N'100', N'0', N'1', N'ปกติ', N'2026-01-08 00:00:00.000')
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'129', N'1234567841114', N'กกจ', N'2000-10-10 00:00:00.0000000', N'2026-01-12 00:00:00.0000000', N'2024-07-11 00:00:00.0000000', N'89 Vibhavadi Rangsit Road', N'0994874877', N'-', N'2026-01-12 08:58:16.6166667', N'2026-01-12 08:58:16.0000000', NULL, N'สมาชิกนอกราชการ', NULL, N'3124', N'วรินทร', N'ชุมพล', N'female', N'0994874877', N'', N'นาง', N'1320', N'3', N'3', N'ปกติ', NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'130', N'1234567896128', N'กกจ', N'1983-08-16 00:00:00.0000000', N'2026-01-12 00:00:00.0000000', N'2008-08-05 00:00:00.0000000', N'กรมพัฒนาที่ดิน กระทรวงเกษตรและสหกรณ์', N'025458888889', N'-', N'2026-01-12 10:56:54.6000000', N'2026-01-12 10:56:54.0000000', NULL, N'สมาชิกนอกราชการ', N'uploads/1768190214_receipt.pdf', N'3125', N'ประวิทย์', N'ทนุวงศ์', N'male', N'025458888889', N'-', N'นาย', N'1440', N'4', N'3', N'เสียชีวิต', NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'131', N'1254799632104', N'กกจ', N'2003-08-21 00:00:00.0000000', N'2026-01-13 00:00:00.0000000', N'2028-01-18 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'0258966666', N'-', N'2026-01-13 08:16:31.3233333', N'2026-01-13 08:16:31.0000000', NULL, N'สมาชิกนอกราชการ', N'uploads/1768266991_receipt.pdf', N'3126', N'อภิสรา', N'สังข์ทอง', N'female', N'0258966666', N'-', N'นางสาว', N'1500', N'5', N'3', N'เสียชีวิต', NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'132', N'1879966300121', N'กกจ', N'2005-02-04 00:00:00.0000000', N'2026-01-13 00:00:00.0000000', N'2027-09-21 00:00:00.0000000', N'PSU Phuket Campus 12 dormitory', N'0971241680', N'-', N'2026-01-13 09:29:03.8600000', N'2026-01-13 09:29:03.0000000', N'2026-01-13 09:30:00.0000000', N'สมาชิกนอกราชการ', N'uploads/1768271343_receipt.pdf', N'3127', N'ศยามล', N'ทองสม', N'female', N'0971241680', N'-', N'นางสาว', N'100', N'5', N'3', N'เสียชีวิต', NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'134', N'3987744520129', N'ศทส', N'2001-03-24 00:00:00.0000000', N'2026-01-13 00:00:00.0000000', N'2026-09-14 00:00:00.0000000', N'PSU Phuket Campus 12 dormitory', N'0994874862', N'-', N'2026-01-13 10:55:31.4400000', N'2026-01-13 10:55:31.0000000', NULL, N'สมาชิกนอกราชการ', N'uploads/1768276531_receipt.pdf', N'3128', N'กุนต์ธร', N'มณีสะอาด', N'male', N'0994874862', N'-', N'นาย', N'100', N'6', N'3', N'เสียชีวิต', NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'135', N'1839900670109', N'ศทส', N'2001-11-08 00:00:00.0000000', N'2026-01-15 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'076223351', N'', N'2026-01-15 08:39:55.6733333', N'2026-01-15 08:39:55.0000000', N'2026-01-15 09:00:31.0000000', N'ข้าราชการ', NULL, N'3129', N'สุวรา', N'สังข์ทอง', N'male', N'0994874865', N'-', N'นาย', N'100', N'0', N'1', N'ลบทิ้ง', NULL)
GO

INSERT INTO [dbo].[Member] ([id], [idCard], [department], [dateOfBirth], [dateofApply], [workingYear], [address], [telephone], [mark], [createdAt], [updatedAt], [deletedAt], [govType], [fileUrl], [memberCode], [firstName], [lastName], [sex], [mobilephone], [huswife], [title], [advAllowance], [bodyId], [depositTypeId], [status], [terminatedAt]) VALUES (N'136', N'1839900670109', N'ศทส', N'2001-11-08 00:00:00.0000000', N'2026-01-15 00:00:00.0000000', N'2025-12-01 00:00:00.0000000', N'40/22 หมู่ที่ 1', N'076223351', N'-', N'2026-01-15 09:05:28.8966667', N'2026-01-15 09:05:28.0000000', NULL, N'ข้าราชการ', N'uploads/1768442728_receipt.pdf', N'3130', N'สุวรา', N'สังข์ทอง', N'male', N'0994874865', N'-', N'นาย', N'100', N'0', N'1', N'ปกติ', N'2026-01-31 00:00:00.000')
GO

SET IDENTITY_INSERT [dbo].[Member] OFF
GO


-- ----------------------------
-- Table structure for memberGive
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[memberGive]') AND type IN ('U'))
	DROP TABLE [dbo].[memberGive]
GO

CREATE TABLE [dbo].[memberGive] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [memberId] int  NOT NULL,
  [relation] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [createdAt] datetime2(7) DEFAULT getdate() NOT NULL,
  [updatedAt] datetime2(7)  NOT NULL,
  [deletedAt] datetime2(7)  NULL,
  [firstName] varchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [lastName] varchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [title] varchar(100) COLLATE Thai_100_CI_AS DEFAULT '' NOT NULL
)
GO

ALTER TABLE [dbo].[memberGive] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of memberGive
-- ----------------------------
SET IDENTITY_INSERT [dbo].[memberGive] ON
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'12', N'25', N'Alien', N'2025-12-18 09:20:23.0000000', N'2025-12-18 09:20:23.0000000', N'2025-12-19 14:19:36.0000000', N'Alien Lek', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'13', N'26', N'น้องชาย', N'2025-12-18 09:25:22.0000000', N'2025-12-18 09:25:22.0000000', NULL, N'นำทาง', N'มโนลีวัฒนกุล', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'14', N'26', N'น้องชาย', N'2025-12-18 09:25:22.0000000', N'2025-12-18 09:25:22.0000000', NULL, N'นำหน้า', N'มโนลีวัฒนกุล', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'15', N'27', N'น้องสาว', N'2025-12-18 09:37:01.0000000', N'2025-12-18 09:37:01.0000000', N'1900-01-01 00:00:00.0000000', N'ศรัญญา', N'วาเลนไทน์', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'16', N'27', N'น้องสาว', N'2025-12-18 09:37:01.0000000', N'2025-12-18 09:37:01.0000000', N'1900-01-01 00:00:00.0000000', N'วรินทร', N'ชุมพล', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'17', N'31', N'alien', N'2025-12-18 16:33:30.0000000', N'2025-12-18 16:33:30.0000000', NULL, N'Alien Boss', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'18', N'32', N'Alien', N'2025-12-19 08:33:27.0000000', N'2025-12-19 08:33:27.0000000', NULL, N'Alien Boss', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'19', N'33', N'Alien', N'2025-12-19 08:38:39.0000000', N'2025-12-19 08:38:39.0000000', NULL, N'Alien Lek', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'20', N'35', N'alien', N'2025-12-19 09:05:32.0000000', N'2025-12-19 09:05:32.0000000', NULL, N'Alien Boss', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'21', N'36', N'Alien', N'2025-12-19 10:44:46.0000000', N'2025-12-19 10:44:46.0000000', NULL, N'Alien Boss', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'22', N'37', N'Alien', N'2025-12-19 10:56:18.0000000', N'2025-12-19 10:56:18.0000000', NULL, N'Alien Boss', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'23', N'38', N'Alien', N'2025-12-19 10:58:15.0000000', N'2025-12-19 10:58:15.0000000', NULL, N'Alien Boss', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'24', N'39', N'Alien', N'2025-12-19 11:01:25.0000000', N'2025-12-19 11:01:25.0000000', N'2025-12-19 14:24:09.0000000', N'Alien Boss', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'25', N'40', N'Alien', N'2025-12-19 11:29:40.0000000', N'2025-12-19 11:29:40.0000000', N'2025-12-19 14:24:17.0000000', N'Alien Lek', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'26', N'41', N'Alien', N'2025-12-19 14:31:59.0000000', N'2025-12-19 14:31:59.0000000', N'2025-12-19 15:45:47.7000000', N'Alien Boss', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'27', N'41', N'Alien', N'2025-12-19 14:31:59.0000000', N'2025-12-19 14:31:59.0000000', N'2025-12-19 15:45:47.7000000', N'Alien', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'41', N'41', N'ปีศาจ', N'2025-12-19 15:54:53.2433333', N'2025-12-19 15:54:53.2433333', N'2025-12-19 16:07:28.2500000', N'Alien Boss', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'42', N'41', N'Alien', N'2025-12-19 16:07:49.9266667', N'2025-12-19 16:07:49.9266667', N'2025-12-19 16:08:28.5600000', N'Alien Boss', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'43', N'41', N'ปีศาจ', N'2025-12-19 16:08:54.0300000', N'2025-12-19 16:08:54.0300000', N'2025-12-19 16:09:01.9733333', N'Alien Boss', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'44', N'41', N'ปีศาจ', N'2025-12-19 16:09:19.2400000', N'2025-12-19 16:09:19.2400000', N'2025-12-19 16:10:53.7500000', N'Alien Lek', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'45', N'41', N'ปีศาจ', N'2025-12-19 16:11:07.5333333', N'2025-12-19 16:11:07.5333333', N'2025-12-19 16:11:15.7400000', N'Alien Lek', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'46', N'41', N'เอเลี่ยน', N'2025-12-19 16:12:45.3533333', N'2025-12-19 16:12:45.3533333', N'2025-12-19 16:12:54.7266667', N'Alien Lek', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'47', N'41', N'Alien', N'2025-12-19 16:15:29.9466667', N'2025-12-19 16:15:29.9466667', N'2025-12-19 16:15:29.9500000', N'Alien Boss', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'48', N'41', N'Alien', N'2025-12-19 16:15:29.9500000', N'2025-12-19 16:15:29.9500000', N'2025-12-19 16:15:54.6866667', N'Alien Boss', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'49', N'41', N'Alien', N'2025-12-19 16:15:54.6900000', N'2025-12-19 16:15:54.6900000', N'2025-12-19 16:26:30.7700000', N'Alien Lek', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'50', N'41', N'Alien', N'2025-12-19 16:37:51.7366667', N'2025-12-19 16:37:51.7366667', N'2025-12-19 16:38:13.2200000', N'Alien Lek', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'51', N'41', N'น้อง', N'2025-12-19 16:38:13.2233333', N'2025-12-19 16:38:13.2233333', NULL, N'สุวรา', N'สังข์ทอง', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'52', N'42', N'น้องสาว', N'2025-12-22 09:10:38.0000000', N'2025-12-22 09:10:38.0000000', N'2025-12-22 09:11:17.1766667', N'แพรไหม', N'สังข์ทอง', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'53', N'42', N'มารดา', N'2025-12-22 09:11:17.1800000', N'2025-12-22 09:11:17.1800000', N'2025-12-24 13:11:29.4633333', N'สุภาวดี', N'สังข์ทอง', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'54', N'52', N'สามี', N'2025-12-23 09:26:24.0000000', N'2025-12-23 09:26:24.0000000', N'2025-12-24 11:58:46.6166667', N'Alien Boss', N'Toxicdormitory', N'Alien')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'55', N'76', N'Alien', N'2025-12-24 10:54:48.2400000', N'2025-12-24 10:54:48.2400000', N'2025-12-24 11:12:57.5800000', N'Alien Lek', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'56', N'76', N'Alien', N'2025-12-24 11:19:46.9066667', N'2025-12-24 11:19:46.9066667', N'2025-12-24 11:27:03.9300000', N'Alien Lek', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'57', N'76', N'Alien', N'2025-12-24 11:29:33.0600000', N'2025-12-24 11:29:33.0600000', N'2025-12-24 11:34:04.8433333', N'Alien Lek', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'58', N'76', N'Alien', N'2025-12-24 11:34:04.8466667', N'2025-12-24 11:34:04.8466667', N'2025-12-24 11:41:21.9733333', N'Alien Bosss', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'59', N'76', N'Alien', N'2025-12-24 11:42:03.1066667', N'2025-12-24 11:42:03.1066667', N'2025-12-24 11:58:56.8366667', N'Alien Lek', N'Toxicdormitory', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'60', N'42', N'มารดา', N'2025-12-24 13:11:29.4666667', N'2025-12-24 13:11:29.4666667', N'2025-12-24 13:11:57.8600000', N'สุภาวดี', N'สังข์ทอง', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'61', N'42', N'บิดา', N'2025-12-24 13:11:57.8666667', N'2025-12-24 13:11:57.8666667', N'2025-12-24 13:15:57.0700000', N'บุรฉัตร์', N'สังข์ทอง', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'62', N'42', N'บิดา', N'2025-12-24 13:15:57.0700000', N'2025-12-24 13:15:57.0700000', N'2025-12-24 13:17:14.8766667', N'บุรฉัตร์', N'สังข์ทอง', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'63', N'42', N'บิดา', N'2025-12-24 13:17:14.8800000', N'2025-12-24 13:17:14.8800000', N'2025-12-24 13:17:57.5166667', N'บุรฉัตร์', N'สังข์ทอง', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'64', N'42', N'บิดา', N'2025-12-24 13:17:57.5166667', N'2025-12-24 13:17:57.5166667', N'2025-12-24 13:18:54.5733333', N'บุรฉัตร์', N'สังข์ทอง', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'65', N'42', N'บิดา', N'2025-12-24 13:18:54.5733333', N'2025-12-24 13:18:54.5733333', N'2025-12-24 13:21:23.7333333', N'บุรฉัตร์', N'สังข์ทอง', N'')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'66', N'42', N'บิดา', N'2025-12-24 13:22:53.1833333', N'2025-12-24 13:22:53.1833333', N'2025-12-24 13:24:04.9866667', N'บุรฉัตร์', N'สังข์ทอง', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'67', N'42', N'บิดา', N'2025-12-24 13:24:04.9900000', N'2025-12-24 13:24:04.9900000', N'2025-12-24 13:30:52.6366667', N'บุรฉัตร์', N'สังข์ทอง', N'นายแพทย์')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'68', N'42', N'บิดา', N'2025-12-24 13:30:52.6366667', N'2025-12-24 13:30:52.6366667', N'2025-12-24 13:34:24.1400000', N'บุรฉัตร์', N'สังข์ทอง', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'69', N'42', N'บิดา', N'2025-12-24 13:34:24.1433333', N'2025-12-24 13:34:24.1433333', N'2025-12-24 13:36:12.6666667', N'บุรฉัตร์', N'สังข์ทอง', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'70', N'42', N'บิดา', N'2025-12-24 13:36:12.6700000', N'2025-12-24 13:36:12.6700000', N'2025-12-24 13:36:46.9500000', N'บุรฉัตร์', N'สังข์ทอง', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'71', N'42', N'บิดา', N'2025-12-24 13:36:46.9500000', N'2025-12-24 13:36:46.9500000', N'2025-12-24 13:39:12.2800000', N'บุรฉัตร์', N'สังข์ทอง', N'นพ')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'72', N'42', N'บิดา', N'2025-12-24 13:39:12.2800000', N'2025-12-24 13:39:12.2800000', N'2025-12-24 13:44:56.3233333', N'บุรฉัตร์', N'สังข์ทอง', N'นายแพทย์')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'73', N'42', N'บิดา', N'2025-12-24 13:44:56.3233333', N'2025-12-24 15:26:17.9500000', NULL, N'บุรฉัตร์', N'สังข์ทอง', N'นพ.')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'74', N'76', N'ภรรยา', N'2025-12-24 14:36:52.7733333', N'2025-12-29 15:35:01.0766667', NULL, N'Alien Lek Hangma', N'Toxicdormitory', N'Alien')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'75', N'76', N'เมียน้อย', N'2025-12-24 14:38:05.9866667', N'2025-12-29 15:35:01.0766667', NULL, N'Alien Lek Prabu', N'Toxicdormitory', N'Alien')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'76', N'42', N'มารดา', N'2025-12-24 14:40:03.8733333', N'2025-12-24 15:26:17.9500000', NULL, N'สุภาวดี', N'สังข์ทอง', N'นาง')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'77', N'42', N'น้องสาว', N'2025-12-24 14:40:03.8733333', N'2025-12-24 15:26:17.9533333', NULL, N'แพรไหม', N'สังข์ทอง', N'นสพ.')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'78', N'42', N'Alien', N'2025-12-24 14:40:43.1933333', N'2025-12-24 14:40:43.1933333', N'2025-12-24 14:40:49.0400000', N'Alien Lek', N'Toxicdormitory', N'Alien')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'79', N'42', N'Alien', N'2025-12-24 14:44:33.7900000', N'2025-12-24 14:46:06.7300000', N'2025-12-24 14:47:01.1433333', N'Alien Lek', N'Toxicdormitory', N'Alien')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'80', N'42', N'Alien', N'2025-12-24 14:48:08.5533333', N'2025-12-24 14:48:08.5533333', N'2025-12-24 14:48:18.2800000', N'Alien Lek', N'Toxicdormitory', N'Alien')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'81', N'42', N'Alien', N'2025-12-24 14:48:50.8833333', N'2025-12-24 14:49:15.6566667', N'2025-12-24 14:49:25.7033333', N'Alien Lek', N'Toxicdormitory', N'Alien')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'82', N'42', N'Alien', N'2025-12-24 14:49:46.6033333', N'2025-12-24 14:49:46.6033333', N'2025-12-24 14:50:19.8433333', N'Alien Lek', N'Toxicdormitory', N'Alien')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'83', N'42', N'Alien', N'2025-12-24 14:51:59.6333333', N'2025-12-24 14:52:10.9533333', N'2025-12-24 14:55:29.7766667', N'Alien Lek', N'Toxicdormitory', N'Alien')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'84', N'42', N'บิดาบุญธรรม', N'2025-12-24 15:02:14.3700000', N'2025-12-24 15:26:17.9533333', NULL, N'นำชัย', N'มโนลีวัฒนกุล', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'85', N'77', N'น้องสาว', N'2025-12-24 15:04:54.0000000', N'2025-12-29 15:47:17.1333333', NULL, N'ศรัญญา', N'สุวิทยาสิริ', N'นางสาว')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'86', N'77', N'น้องสาว', N'2025-12-24 15:04:54.0000000', N'2025-12-29 15:47:17.1366667', NULL, N'วรินทร', N'ชุมพล', N'นางสาว')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'87', N'78', N'พี่สาว', N'2025-12-24 15:07:11.0000000', N'2026-01-08 16:20:37.0966667', NULL, N'ฟาด้า', N'นิยมเดชา', N'นางสาว')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'88', N'78', N'น้องสาว', N'2025-12-24 15:07:11.0000000', N'2026-01-08 16:20:37.0966667', NULL, N'วรินทร', N'ชุมพล', N'นางสาว')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'89', N'79', N'พี่สาว', N'2025-12-24 15:52:57.4933333', N'2026-01-14 10:44:14.8400000', NULL, N'ฟาด้า', N'นิยมเดชา', N'นางสาว')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'90', N'79', N'พี่สาว', N'2025-12-24 15:52:57.4933333', N'2026-01-14 10:44:14.8433333', NULL, N'ศรัญญา', N'สุวิทยาศิริ', N'นางสาว')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'91', N'105', N'บุตรบุญธรรม', N'2025-12-25 15:16:57.2000000', N'2025-12-25 15:16:57.2000000', NULL, N'นำชัย สุดหล่อ', N'มโนลีวัฒนกุลมหาราช', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'92', N'108', N'Alien', N'2025-12-29 09:07:20.0000000', N'2025-12-29 09:13:04.1200000', NULL, N'Alien Lek', N'Toxicdormitory', N'Alien')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'93', N'108', N'Alien', N'2025-12-29 09:07:20.0000000', N'2025-12-29 09:13:04.1200000', NULL, N'Alien Boss', N'Toxicdormitory', N'Alien')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'94', N'115', N'ภรรยา', N'2025-12-30 09:25:40.0000000', N'2026-01-14 14:39:11.5833333', NULL, N'อินทัช', N'จินดาพล', N'นาง')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'95', N'115', N'น้า', N'2025-12-30 09:25:40.0000000', N'2026-01-14 14:39:11.5833333', NULL, N'สุนีรัตน์', N'ปราการ', N'นางสาว')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'96', N'114', N'สามี', N'2025-12-30 09:28:59.0633333', N'2026-01-06 13:31:54.7900000', NULL, N'ภูมิพัฒน์', N'สงวนทรัพย์', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'97', N'116', N'เพื่อนรวมงาน', N'2025-12-30 09:31:44.0000000', N'2026-01-05 15:12:15.8066667', NULL, N'อินทัช', N'จินดาพล', N'นาง')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'98', N'116', N'หลานชาย', N'2025-12-30 09:31:44.0000000', N'2026-01-05 15:12:15.8066667', NULL, N'ภูมิพัฒน์', N'จินดาพล', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'99', N'124', N'น้องชาย', N'2026-01-06 11:05:20.0000000', N'2026-01-06 11:20:43.4433333', NULL, N'นำทาง', N'มโนลีวัฒนกุล', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'100', N'125', N'พี่ชาย', N'2026-01-06 11:24:39.0000000', N'2026-01-06 11:24:42.2500000', NULL, N'นำชัย', N'มโนลีวัฒนกุล', N'พลอากาศเอก')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'101', N'126', N'สามี', N'2026-01-06 14:06:53.0000000', N'2026-01-14 15:11:19.5600000', NULL, N'ภูมิพัฒน์', N'สงวนทรัพย์', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'102', N'128', N'พี่สาว', N'2026-01-12 08:56:11.0000000', N'2026-01-14 15:33:33.7700000', NULL, N'ฟาด้า', N'มุสลิมีน', N'นางสาว')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'103', N'128', N'น้องสาว', N'2026-01-12 08:56:11.0000000', N'2026-01-14 15:33:33.7700000', NULL, N'วรินทร', N'ชุมพล', N'นางสาว')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'104', N'128', N'น้องชาย', N'2026-01-12 08:56:11.0000000', N'2026-01-14 15:33:33.7700000', NULL, N'สุวรา', N'สังข์ทอง', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'105', N'128', N'น้องสาว', N'2026-01-12 08:56:11.0000000', N'2026-01-14 15:33:33.7700000', NULL, N'อิศริยา', N'-', N'นางสาว')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'106', N'129', N'พี่สาว', N'2026-01-12 08:58:16.0000000', N'2026-01-14 15:33:57.1800000', NULL, N'ศรัญญา', N'สุวิทยาศิริ', N'นางสาว')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'107', N'129', N'พี่สาว', N'2026-01-12 08:58:16.0000000', N'2026-01-14 15:33:57.1800000', NULL, N'ฟาด้า', N'มุสลิมีน', N'นางสาว')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'108', N'129', N'น้องชาย', N'2026-01-12 09:07:45.9533333', N'2026-01-14 15:33:57.1800000', NULL, N'สุวรา', N'สังข์ทอง', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'109', N'130', N'หลาน', N'2026-01-12 10:56:54.0000000', N'2026-01-12 14:56:51.4800000', N'2026-01-13 09:27:43.2966667', N'สุวรา', N'สังข์ทอง', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'110', N'134', N'น้องชาย', N'2026-01-13 10:55:31.0000000', N'2026-01-13 13:25:29.5300000', NULL, N'สุวรา', N'สังข์ทอง', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'111', N'134', N'พี่ชาย', N'2026-01-13 10:55:31.0000000', N'2026-01-13 13:25:29.5300000', NULL, N'ภูริเดช', N'เต๊ะเส้น', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'112', N'136', N'บิดา', N'2026-01-15 09:05:28.0000000', N'2026-01-15 14:28:57.7900000', NULL, N'บุรฉัตร์', N'สังข์ทอง', N'นาย')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'113', N'136', N'มารดา', N'2026-01-15 09:05:28.0000000', N'2026-01-15 14:28:57.7900000', NULL, N'สุภาวดี', N'สังข์ทอง', N'นาง')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'114', N'136', N'น้องสาว', N'2026-01-15 09:05:28.0000000', N'2026-01-15 14:28:57.7900000', NULL, N'แพรไหม', N'สังข์ทอง', N'นางสาว')
GO

INSERT INTO [dbo].[memberGive] ([id], [memberId], [relation], [createdAt], [updatedAt], [deletedAt], [firstName], [lastName], [title]) VALUES (N'115', N'136', N'พี่ชาย', N'2026-01-15 11:37:10.3466667', N'2026-01-15 11:37:10.3466667', N'2026-01-15 11:42:52.0266667', N'นำชัย', N'มโนลีวัฒนกุล', N'นาย')
GO

SET IDENTITY_INSERT [dbo].[memberGive] OFF
GO


-- ----------------------------
-- Table structure for OECMs_ThaiAmphures
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[OECMs_ThaiAmphures]') AND type IN ('U'))
	DROP TABLE [dbo].[OECMs_ThaiAmphures]
GO

CREATE TABLE [dbo].[OECMs_ThaiAmphures] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [name_th] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [name_en] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [province_id] int  NOT NULL,
  [createdAt] datetime2(7) DEFAULT getdate() NOT NULL,
  [updatedAt] datetime2(7)  NOT NULL,
  [deletedAt] datetime2(7)  NULL
)
GO

ALTER TABLE [dbo].[OECMs_ThaiAmphures] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of OECMs_ThaiAmphures
-- ----------------------------
SET IDENTITY_INSERT [dbo].[OECMs_ThaiAmphures] ON
GO

SET IDENTITY_INSERT [dbo].[OECMs_ThaiAmphures] OFF
GO


-- ----------------------------
-- Table structure for OECMs_ThaiGeographies
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[OECMs_ThaiGeographies]') AND type IN ('U'))
	DROP TABLE [dbo].[OECMs_ThaiGeographies]
GO

CREATE TABLE [dbo].[OECMs_ThaiGeographies] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [name] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL
)
GO

ALTER TABLE [dbo].[OECMs_ThaiGeographies] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of OECMs_ThaiGeographies
-- ----------------------------
SET IDENTITY_INSERT [dbo].[OECMs_ThaiGeographies] ON
GO

SET IDENTITY_INSERT [dbo].[OECMs_ThaiGeographies] OFF
GO


-- ----------------------------
-- Table structure for OECMs_ThaiProvinces
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[OECMs_ThaiProvinces]') AND type IN ('U'))
	DROP TABLE [dbo].[OECMs_ThaiProvinces]
GO

CREATE TABLE [dbo].[OECMs_ThaiProvinces] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [name_en] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [name_th] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [geography_id] int  NOT NULL,
  [createdAt] datetime2(7) DEFAULT getdate() NOT NULL,
  [updatedAt] datetime2(7)  NOT NULL,
  [deletedAt] datetime2(7)  NULL
)
GO

ALTER TABLE [dbo].[OECMs_ThaiProvinces] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of OECMs_ThaiProvinces
-- ----------------------------
SET IDENTITY_INSERT [dbo].[OECMs_ThaiProvinces] ON
GO

SET IDENTITY_INSERT [dbo].[OECMs_ThaiProvinces] OFF
GO


-- ----------------------------
-- Table structure for OECMs_ThaiTambons
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[OECMs_ThaiTambons]') AND type IN ('U'))
	DROP TABLE [dbo].[OECMs_ThaiTambons]
GO

CREATE TABLE [dbo].[OECMs_ThaiTambons] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [zip_code] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [name_en] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [name_th] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [amphure_id] int  NOT NULL,
  [createdAt] datetime2(7) DEFAULT getdate() NOT NULL,
  [updatedAt] datetime2(7)  NOT NULL,
  [deletedAt] datetime2(7)  NULL
)
GO

ALTER TABLE [dbo].[OECMs_ThaiTambons] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of OECMs_ThaiTambons
-- ----------------------------
SET IDENTITY_INSERT [dbo].[OECMs_ThaiTambons] ON
GO

SET IDENTITY_INSERT [dbo].[OECMs_ThaiTambons] OFF
GO


-- ----------------------------
-- Table structure for PassMember
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[PassMember]') AND type IN ('U'))
	DROP TABLE [dbo].[PassMember]
GO

CREATE TABLE [dbo].[PassMember] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [deathAt] datetime  NULL,
  [createdAt] datetime DEFAULT getdate() NOT NULL,
  [bodyId] int  NULL,
  [memberCode] int  NULL,
  [memberIdDeath] int  NULL
)
GO

ALTER TABLE [dbo].[PassMember] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of PassMember
-- ----------------------------
SET IDENTITY_INSERT [dbo].[PassMember] ON
GO

INSERT INTO [dbo].[PassMember] ([id], [deathAt], [createdAt], [bodyId], [memberCode], [memberIdDeath]) VALUES (N'13', N'2026-01-06 00:00:00.000', N'2026-01-06 13:31:54.780', N'3', N'3113', N'114')
GO

INSERT INTO [dbo].[PassMember] ([id], [deathAt], [createdAt], [bodyId], [memberCode], [memberIdDeath]) VALUES (N'14', N'2026-01-08 00:00:00.000', N'2026-01-08 16:20:37.090', N'4', N'3076', N'78')
GO

INSERT INTO [dbo].[PassMember] ([id], [deathAt], [createdAt], [bodyId], [memberCode], [memberIdDeath]) VALUES (N'22', N'2026-01-07 00:00:00.000', N'2026-01-14 14:39:11.573', N'11', N'3114', N'115')
GO

INSERT INTO [dbo].[PassMember] ([id], [deathAt], [createdAt], [bodyId], [memberCode], [memberIdDeath]) VALUES (N'23', N'2026-01-14 00:00:00.000', N'2026-01-14 15:12:46.117', N'12', N'3118', N'123')
GO

INSERT INTO [dbo].[PassMember] ([id], [deathAt], [createdAt], [bodyId], [memberCode], [memberIdDeath]) VALUES (N'25', N'2026-01-14 00:00:00.000', N'2026-01-14 15:25:14.317', N'13', N'3125', N'130')
GO

INSERT INTO [dbo].[PassMember] ([id], [deathAt], [createdAt], [bodyId], [memberCode], [memberIdDeath]) VALUES (N'18', N'2026-01-12 00:00:00.000', N'2026-01-13 13:25:29.520', N'8', N'3128', N'134')
GO

INSERT INTO [dbo].[PassMember] ([id], [deathAt], [createdAt], [bodyId], [memberCode], [memberIdDeath]) VALUES (N'19', N'2026-01-13 00:00:00.000', N'2026-01-13 13:31:22.733', N'9', N'3126', N'131')
GO

SET IDENTITY_INSERT [dbo].[PassMember] OFF
GO


-- ----------------------------
-- Table structure for Payment
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[Payment]') AND type IN ('U'))
	DROP TABLE [dbo].[Payment]
GO

CREATE TABLE [dbo].[Payment] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [memberId] int  NOT NULL,
  [newAdvAllowance] decimal(10,2)  NOT NULL,
  [mark] nvarchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [calEnd] nvarchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [createdAt] datetime DEFAULT getdate() NOT NULL,
  [updatedAt] datetime DEFAULT getdate() NOT NULL,
  [bodyPay] varchar(100) COLLATE Thai_100_CI_AS  NULL,
  [totalPay] float(53)  NULL,
  [advAllowance] float(53)  NULL,
  [totalBody] int  NULL,
  [totalAdvAllowance] float(53)  NULL,
  [balance] float(53)  NULL,
  [deletedAt] datetime  NULL
)
GO

ALTER TABLE [dbo].[Payment] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of Payment
-- ----------------------------
SET IDENTITY_INSERT [dbo].[Payment] ON
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'1', N'79', N'0.00', N'-', N'ชำระถึง ธค 2568', N'2025-12-30 13:31:08.080', N'2025-12-30 13:31:08.080', N'1-2', N'40', N'100', N'2', N'100', N'60', N'2026-01-12 13:57:52.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'2', N'116', N'0.00', N'', N'ชำระถึง ธค 2568', N'2025-12-30 13:39:54.333', N'2025-12-30 13:39:54.333', N'1-2', N'40', N'100', N'2', N'100', N'60', N'2026-01-12 13:57:47.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'3', N'78', N'0.00', N'-', N'ชำระถึง ธค 2568', N'2025-12-30 13:45:10.647', N'2025-12-30 13:45:10.647', N'1-2', N'40', N'100', N'2', N'100', N'60', N'2026-01-12 13:57:44.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'4', N'113', N'0.00', N'', N'ชำระถึง ธค 2568', N'2025-12-30 13:50:30.110', N'2025-12-30 13:50:30.110', N'1', N'20', N'100', N'1', N'100', N'80', N'2026-01-12 13:56:02.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'5', N'113', N'0.00', N'', N'ชำระถึง ธค 2568', N'2025-12-30 13:50:54.847', N'2025-12-30 13:50:54.847', N'2', N'20', N'80', N'1', N'80', N'60', N'2026-01-12 13:58:31.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'6', N'53', N'0.00', N'', N'ชำระถึง ธค 2568', N'2025-12-30 15:04:32.510', N'2025-12-30 15:04:32.510', N'1', N'20', N'100', N'1', N'100', N'80', N'2026-01-12 13:55:26.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'7', N'53', N'0.00', N'', N'ชำระถึง ธค 2568', N'2025-12-30 15:07:40.770', N'2025-12-30 15:07:40.770', N'2', N'20', N'80', N'1', N'80', N'60', N'2026-01-12 13:58:34.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'8', N'88', N'0.00', N'', N'ชำระถึง ธค 2568', N'2025-12-30 15:53:47.660', N'2025-12-30 15:53:47.660', N'1-2', N'40', N'100', N'2', N'100', N'60', N'2026-01-12 13:55:12.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'9', N'121', N'0.00', N'', N'ชำระถึง ธค 2568', N'2025-12-30 16:04:44.490', N'2025-12-30 16:04:44.490', N'1', N'20', N'100', N'1', N'100', N'80', N'2026-01-12 13:55:23.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'10', N'121', N'0.00', N'', N'ชำระถึง ธค 2568', N'2025-12-30 16:05:11.117', N'2025-12-30 16:05:11.117', N'2', N'20', N'80', N'1', N'80', N'60', N'2026-01-12 13:55:02.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'11', N'121', N'0.00', N'-', N'ชำระถึง ธค 2568', N'2026-01-05 08:19:37.810', N'2026-01-05 08:19:37.810', N'1-2', N'40', N'60', N'2', N'60', N'20', N'2026-01-12 13:54:53.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'12', N'116', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-05 08:28:03.260', N'2026-01-05 08:28:03.260', N'1-2', N'40', N'60', N'2', N'60', N'20', N'2026-01-12 13:54:51.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'13', N'122', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-05 12:10:53.220', N'2026-01-05 12:10:53.220', N'1', N'20', N'985', N'1', N'985', N'965', N'2026-01-12 13:54:56.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'14', N'122', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-05 12:11:53.713', N'2026-01-05 12:11:53.713', N'2', N'20', N'965', N'1', N'965', N'945', N'2026-01-08 09:29:17.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'15', N'116', N'100.00', N'', N'ชำระถึง ธค 2568', N'2026-01-05 15:11:45.267', N'2026-01-05 15:11:45.267', N'1-2', N'40', N'20', N'2', N'120', N'80', N'2026-01-12 13:54:59.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'16', N'116', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-05 15:35:41.490', N'2026-01-05 15:35:41.490', N'1-2', N'40', N'130', N'2', N'130', N'90', N'2026-01-12 13:55:08.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'17', N'53', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-05 15:48:08.657', N'2026-01-05 15:48:08.657', N'1', N'20', N'60', N'1', N'60', N'40', N'2026-01-12 13:54:38.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'18', N'53', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-05 16:03:59.567', N'2026-01-05 16:03:59.567', N'1', N'20', N'40', N'1', N'40', N'20', N'2026-01-12 13:54:44.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'19', N'53', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-05 16:04:33.117', N'2026-01-05 16:04:33.117', N'1', N'20', N'20', N'1', N'20', N'0', N'2026-01-12 13:54:47.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'20', N'53', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-05 16:04:51.290', N'2026-01-05 16:04:51.290', N'1', N'20', N'0', N'1', N'0', N'-20', N'2026-01-07 09:35:42.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'21', N'88', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-05 16:12:53.713', N'2026-01-05 16:12:53.713', N'1-5', N'100', N'60', N'5', N'60', N'-40', N'2026-01-07 09:35:37.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'22', N'114', N'4000.00', N'', N'ชำระถึง ธค 2568', N'2026-01-05 16:21:45.120', N'2026-01-05 16:21:45.120', N'1-200', N'4000', N'956', N'200', N'4956', N'956', N'2026-01-05 16:28:39.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'23', N'123', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 08:25:56.210', N'2026-01-06 08:25:56.210', N'1-2', N'40', N'1569', N'2', N'1569', N'1529', N'2026-01-06 08:27:01.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'24', N'123', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 08:32:10.450', N'2026-01-06 08:32:10.450', N'1', N'20', N'1569', N'1', N'1569', N'1549', N'2026-01-06 08:32:18.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'25', N'123', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 08:32:33.243', N'2026-01-06 08:32:33.243', N'1-2', N'40', N'1549', N'2', N'1549', N'1509', N'2026-01-06 08:32:37.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'26', N'123', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 08:33:00.867', N'2026-01-06 08:33:00.867', N'1-2', N'40', N'1589', N'2', N'1589', N'1549', N'2026-01-06 08:33:41.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'27', N'123', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 08:34:07.630', N'2026-01-06 08:34:07.630', N'1-2', N'40', N'1589', N'2', N'1589', N'1549', N'2026-01-12 13:54:41.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'28', N'123', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 09:53:23.907', N'2026-01-06 09:53:23.907', N'1-2', N'40', N'1549', N'2', N'1549', N'1509', N'2026-01-06 09:53:28.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'29', N'123', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 10:44:25.667', N'2026-01-06 10:44:25.667', N'3-5', N'60', N'1549', N'3', N'1549', N'1489', N'2026-01-06 10:44:31.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'30', N'124', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 11:05:54.483', N'2026-01-06 11:05:54.483', N'1-2', N'40', N'5988', N'2', N'5988', N'5948', N'2026-01-12 13:55:05.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'31', N'124', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 11:06:34.780', N'2026-01-06 11:06:34.780', N'1-2', N'40', N'5988', N'2', N'5988', N'5948', N'2026-01-06 11:17:01.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'32', N'124', N'0.00', N'-', N'ชำระถึง ธค 2568', N'2026-01-06 11:17:23.380', N'2026-01-06 11:17:23.380', N'3-5', N'60', N'5948', N'3', N'5948', N'5888', N'2026-01-06 11:20:48.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'33', N'124', N'8965.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 11:18:10.187', N'2026-01-06 11:18:10.187', N'6-500', N'9900', N'5888', N'495', N'14853', N'4953', N'2026-01-06 11:20:32.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'34', N'124', N'1000000.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 11:21:09.323', N'2026-01-06 11:21:09.323', N'7-9000', N'179880', N'15961', N'8994', N'1015961', N'836081', N'2026-01-06 11:28:13.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'35', N'124', N'1000000.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 11:22:22.387', N'2026-01-06 11:22:22.387', N'7-9000', N'179880', N'15961', N'8994', N'1015961', N'836081', N'2026-01-06 11:28:12.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'36', N'124', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 11:22:48.143', N'2026-01-06 11:22:48.143', N'9001-50000', N'820000', N'836081', N'41000', N'836081', N'16081', N'2026-01-06 11:28:10.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'38', N'125', N'50000000.00', N'-', N'ชำระถึง ธค 2568', N'2026-01-06 11:26:13.127', N'2026-01-06 11:26:13.127', N'1-100000000', N'2000000000', N'2000000', N'100000000', N'52000000', N'-1948000000', N'2026-01-06 11:28:07.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'42', N'123', N'50.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 11:46:19.293', N'2026-01-06 11:46:19.293', N'3-4', N'40', N'20', N'2', N'70', N'30', N'2026-01-12 14:54:53.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'43', N'123', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 11:48:01.520', N'2026-01-06 11:48:01.520', N'5-7', N'60', N'30', N'3', N'130', N'70', N'2026-01-12 13:54:24.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'44', N'123', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 13:15:29.330', N'2026-01-06 13:15:29.330', N'8-9', N'40', N'70', N'2', N'70', N'30', N'2026-01-12 13:53:52.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'45', N'123', N'150.00', N'', N'ชำระถึง ธค 2568', N'2026-01-06 13:16:33.683', N'2026-01-06 13:16:33.683', N'10-15', N'120', N'30', N'6', N'180', N'60', N'2026-01-12 13:53:48.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'46', N'126', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-08 09:29:42.943', N'2026-01-08 09:29:42.943', N'3', N'20', N'1800', N'1', N'1800', N'1780', N'2026-01-08 09:29:54.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'47', N'126', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-08 09:33:00.310', N'2026-01-08 09:33:00.310', N'3', N'20', N'1800', N'1', N'1800', N'1780', N'2026-01-08 09:33:13.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'48', N'126', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-08 09:38:51.367', N'2026-01-08 09:38:51.367', N'3', N'20', N'1800', N'1', N'1800', N'1780', N'2026-01-08 09:39:18.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'49', N'126', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-08 15:16:44.620', N'2026-01-08 15:16:44.620', N'2-3', N'40', N'1800', N'2', N'1800', N'1760', N'2026-01-08 15:19:12.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'50', N'126', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-08 15:17:20.570', N'2026-01-08 15:17:20.570', N'2-3', N'40', N'1800', N'2', N'1800', N'1760', N'2026-01-08 15:17:25.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'51', N'126', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-08 15:19:20.920', N'2026-01-08 15:19:20.920', N'2-3', N'40', N'1840', N'2', N'1840', N'1800', N'2026-01-08 15:19:40.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'52', N'126', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-08 15:19:58.067', N'2026-01-08 15:19:58.067', N'2-3', N'40', N'1800', N'2', N'1800', N'1760', N'2026-01-08 15:20:27.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'53', N'126', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-08 15:20:37.450', N'2026-01-08 15:20:37.450', N'2-3', N'40', N'1800', N'2', N'1800', N'1760', N'2026-01-08 15:23:24.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'56', N'126', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-08 15:27:31.613', N'2026-01-08 15:27:31.613', N'2-3', N'40', N'1800', N'2', N'1800', N'1760', N'2026-01-08 15:29:24.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'57', N'126', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-08 15:29:49.060', N'2026-01-08 15:29:49.060', N'2-3', N'40', N'1800', N'2', N'1800', N'1760', N'2026-01-08 15:32:36.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'58', N'126', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-08 15:33:34.210', N'2026-01-08 15:33:34.210', N'2-3', N'40', N'1920', N'2', N'1920', N'1880', N'2026-01-08 15:37:12.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'59', N'126', N'0.00', N'', N'ชำระถึง ธค 2568', N'2026-01-08 15:37:41.267', N'2026-01-08 15:37:41.267', N'2-3', N'40', N'1800', N'2', N'1800', N'1760', N'2026-01-08 15:37:54.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'60', N'126', N'0.00', N'', N'ชำระถึง มค 2569', N'2026-01-08 16:09:56.367', N'2026-01-08 16:09:56.367', N'2-3', N'40', N'1800', N'2', N'1800', N'1760', N'2026-01-08 16:15:41.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'61', N'126', N'0.00', N'', N'ชำระถึง มค 2569', N'2026-01-08 16:18:39.640', N'2026-01-08 16:18:39.640', N'2-3', N'40', N'1800', N'2', N'1800', N'1760', N'2026-01-09 14:32:30.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'62', N'126', N'0.00', N'-', N'ชำระถึง ธค 2568', N'2026-01-09 14:33:00.550', N'2026-01-09 14:33:00.550', N'2-5', N'80', N'1800', N'4', N'1800', N'1720', N'2026-01-12 13:58:45.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'63', N'127', N'0.00', N'', N'ชำระถึง มค 2569', N'2026-01-09 14:38:10.880', N'2026-01-09 14:38:10.880', N'5', N'20', N'18000', N'1', N'18000', N'17980', N'2026-01-09 14:46:59.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'64', N'127', N'0.00', N'-', N'ชำระถึง มค 2569', N'2026-01-09 15:04:59.337', N'2026-01-09 15:04:59.337', N'5', N'20', N'18000', N'1', N'18000', N'17980', N'2026-01-09 15:08:02.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'65', N'127', N'0.00', N'', N'ชำระถึง มค 2569', N'2026-01-09 15:08:17.683', N'2026-01-09 15:08:17.683', N'5-6', N'40', N'18000', N'2', N'18000', N'17960', N'2026-01-09 15:10:31.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'66', N'127', N'0.00', N'', N'ชำระถึง มค 2569', N'2026-01-09 15:11:25.030', N'2026-01-09 15:11:25.030', N'5', N'20', N'18000', N'1', N'18000', N'17980', N'2026-01-09 15:13:14.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'67', N'127', N'0.00', N'', N'ชำระถึง มค 2569', N'2026-01-09 15:13:24.890', N'2026-01-09 15:13:24.890', N'5', N'20', N'18000', N'1', N'18000', N'17980', N'2026-01-09 15:13:36.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'68', N'127', N'0.00', N'', N'ชำระถึง มค 2569', N'2026-01-09 15:13:57.240', N'2026-01-09 15:13:57.240', N'6', N'20', N'18000', N'1', N'18000', N'17980', NULL)
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'69', N'127', N'0.00', N'-', N'ชำระถึง มค 2569', N'2026-01-12 09:11:34.643', N'2026-01-12 09:11:34.643', N'5', N'20', N'17980', N'1', N'17980', N'17960', NULL)
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'70', N'130', N'0.00', N'-', N'ชำระถึง มค 2569', N'2026-01-12 11:03:03.800', N'2026-01-12 11:03:03.800', N'4-6', N'60', N'1500', N'3', N'1500', N'1440', N'2026-01-12 11:07:48.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'71', N'130', N'0.00', N'', N'ชำระถึง ธค 2569', N'2026-01-12 13:49:19.200', N'2026-01-12 13:49:19.200', N'4-6', N'60', N'1500', N'3', N'1500', N'1440', NULL)
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'72', N'129', N'0.00', N'', N'ชำระถึง มค 2569', N'2026-01-12 14:10:06.877', N'2026-01-12 14:10:06.877', N'3-6', N'80', N'1500', N'4', N'1500', N'1420', NULL)
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'73', N'126', N'0.00', N'', N'ชำระถึง มค 2569', N'2026-01-12 14:56:03.673', N'2026-01-12 14:56:03.673', N'3-6', N'80', N'1800', N'4', N'1800', N'1720', NULL)
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'74', N'131', N'0.00', N'-', N'ชำระถึง ธค 2569', N'2026-01-13 08:18:31.037', N'2026-01-13 08:18:31.037', N'5-6', N'40', N'1500', N'2', N'1500', N'1460', N'2026-01-13 08:48:11.000')
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'75', N'129', N'0.00', N'-', N'ชำระถึง มค 2569', N'2026-01-14 13:15:08.310', N'2026-01-14 13:15:08.310', N'7-9', N'60', N'1420', N'3', N'1420', N'1360', NULL)
GO

INSERT INTO [dbo].[Payment] ([id], [memberId], [newAdvAllowance], [mark], [calEnd], [createdAt], [updatedAt], [bodyPay], [totalPay], [advAllowance], [totalBody], [totalAdvAllowance], [balance], [deletedAt]) VALUES (N'76', N'129', N'0.00', N'', N'ชำระถึง มค 2569', N'2026-01-15 09:55:09.117', N'2026-01-15 09:55:09.117', N'10-11', N'40', N'1360', N'2', N'1360', N'1320', NULL)
GO

SET IDENTITY_INSERT [dbo].[Payment] OFF
GO


-- ----------------------------
-- Table structure for PER_ORG_FOR_FR
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[PER_ORG_FOR_FR]') AND type IN ('U'))
	DROP TABLE [dbo].[PER_ORG_FOR_FR]
GO

CREATE TABLE [dbo].[PER_ORG_FOR_FR] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [ORG_ID] int  NOT NULL,
  [ORG_CODE] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [ORG_NAME] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [ORG_ZONE] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [ORG_ADDR1] nvarchar(1000) COLLATE Thai_100_CI_AS  NULL,
  [ORG_PHONE] nvarchar(1000) COLLATE Thai_100_CI_AS  NULL,
  [ORG_EMAIL] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [PROVINCE_ID] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [ORG_ID_REF] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [ORG_ORDER] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [ORG_GROUP] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL,
  [ORG_TYPE] nvarchar(1000) COLLATE Thai_100_CI_AS  NOT NULL
)
GO

ALTER TABLE [dbo].[PER_ORG_FOR_FR] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of PER_ORG_FOR_FR
-- ----------------------------
SET IDENTITY_INSERT [dbo].[PER_ORG_FOR_FR] ON
GO

SET IDENTITY_INSERT [dbo].[PER_ORG_FOR_FR] OFF
GO


-- ----------------------------
-- Table structure for transactionRollBack
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[transactionRollBack]') AND type IN ('U'))
	DROP TABLE [dbo].[transactionRollBack]
GO

CREATE TABLE [dbo].[transactionRollBack] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [memberID] int  NOT NULL,
  [advAllowance] float(53)  NOT NULL,
  [newAdvAllowance] float(53)  NULL,
  [totalAdvAllowance] float(53)  NOT NULL,
  [credit] float(53)  NULL,
  [debit] float(53)  NULL,
  [status] varchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [createdAt] datetime2(7) DEFAULT sysdatetime() NOT NULL,
  [updatedAt] datetime2(7)  NULL,
  [deletedAt] datetime2(7)  NULL,
  [remain] float(53)  NULL
)
GO

ALTER TABLE [dbo].[transactionRollBack] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of transactionRollBack
-- ----------------------------
SET IDENTITY_INSERT [dbo].[transactionRollBack] ON
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'2', N'124', N'5988', N'0', N'5988', N'0', N'-40', N'success', N'2026-01-06 11:06:34.7833333', N'2026-01-06 11:06:34.7833333', NULL, N'5948')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'4', N'124', N'5948', N'0', N'5948', N'0', N'-60', N'success', N'2026-01-06 11:17:23.3833333', N'2026-01-06 11:17:23.3833333', NULL, N'5888')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'8', N'124', N'836081', N'0', N'836081', N'0', N'-820000', N'success', N'2026-01-06 11:22:48.1466667', N'2026-01-06 11:22:48.1466667', NULL, N'16081')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'10', N'123', N'20', N'50', N'70', N'50', N'0', N'success', N'2026-01-06 11:46:19.2966667', N'2026-01-06 11:46:19.2966667', NULL, N'70')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'11', N'123', N'70', N'0', N'70', N'0', N'40', N'success', N'2026-01-06 11:46:19.2966667', N'2026-01-06 11:46:19.2966667', NULL, N'30')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'12', N'123', N'20', N'0', N'70', N'0', N'-40', N'success', N'2026-01-06 11:46:19.3000000', N'2026-01-06 11:46:19.3000000', NULL, N'30')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'13', N'123', N'30', N'100', N'130', N'100', N'0', N'success', N'2026-01-06 11:48:01.5133333', N'2026-01-06 11:48:01.5133333', NULL, N'130')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'14', N'123', N'130', N'0', N'130', N'0', N'-60', N'success', N'2026-01-06 11:48:01.5166667', N'2026-01-06 11:48:01.5166667', NULL, N'70')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'15', N'123', N'30', N'0', N'130', N'0', N'-60', N'success', N'2026-01-06 11:48:01.5166667', N'2026-01-06 11:48:01.5166667', NULL, N'70')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'16', N'123', N'70', N'0', N'70', N'0', N'-40', N'success', N'2026-01-06 13:15:29.3300000', N'2026-01-06 13:15:29.3300000', NULL, N'30')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'17', N'123', N'30', N'150', N'180', N'150', N'0', N'success', N'2026-01-06 13:16:33.6766667', N'2026-01-06 13:16:33.6766667', NULL, N'180')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'18', N'123', N'180', N'0', N'180', N'0', N'-120', N'success', N'2026-01-06 13:16:33.6800000', N'2026-01-06 13:16:33.6800000', NULL, N'60')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'19', N'14', N'100', N'20', N'120', N'20', N'0', N'refund', N'2026-01-08 09:29:17.8833333', N'2026-01-08 09:29:17.8833333', NULL, N'120')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'20', N'126', N'1800', N'0', N'1800', N'0', N'-20', N'success', N'2026-01-08 09:29:42.9400000', N'2026-01-08 09:29:42.9400000', NULL, N'1780')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'21', N'46', N'100', N'20', N'120', N'20', N'0', N'refund', N'2026-01-08 09:29:54.0100000', N'2026-01-08 09:29:54.0100000', NULL, N'120')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'22', N'126', N'1800', N'0', N'1800', N'0', N'-20', N'success', N'2026-01-08 09:33:00.3066667', N'2026-01-08 09:33:00.3066667', NULL, N'1780')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'23', N'126', N'1780', N'20', N'1800', N'20', N'0', N'refund', N'2026-01-08 09:33:13.0166667', N'2026-01-08 09:33:13.0166667', NULL, N'1800')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'24', N'126', N'1800', N'0', N'1800', N'0', N'-20', N'success', N'2026-01-08 09:38:51.3633333', N'2026-01-08 09:38:51.3633333', NULL, N'1780')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'25', N'126', N'1780', N'20', N'1800', N'20', N'0', N'refund', N'2026-01-08 09:39:18.7933333', N'2026-01-08 09:39:18.7933333', NULL, N'1800')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'26', N'126', N'1800', N'0', N'1800', N'0', N'-40', N'success', N'2026-01-08 15:16:44.6166667', N'2026-01-08 15:16:44.6166667', NULL, N'1760')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'27', N'126', N'1800', N'0', N'1800', N'0', N'-40', N'success', N'2026-01-08 15:17:20.5666667', N'2026-01-08 15:17:20.5666667', NULL, N'1760')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'28', N'126', N'1760', N'40', N'1800', N'40', N'0', N'refund', N'2026-01-08 15:17:25.8300000', N'2026-01-08 15:17:25.8300000', NULL, N'1800')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'29', N'126', N'1800', N'40', N'1840', N'40', N'0', N'refund', N'2026-01-08 15:19:12.0200000', N'2026-01-08 15:19:12.0200000', NULL, N'1840')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'30', N'126', N'1840', N'0', N'1840', N'0', N'-40', N'success', N'2026-01-08 15:19:20.9166667', N'2026-01-08 15:19:20.9166667', NULL, N'1800')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'31', N'126', N'1800', N'40', N'1840', N'40', N'0', N'refund', N'2026-01-08 15:19:40.2633333', N'2026-01-08 15:19:40.2633333', NULL, N'1840')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'32', N'126', N'1800', N'0', N'1800', N'0', N'-40', N'success', N'2026-01-08 15:19:58.0600000', N'2026-01-08 15:19:58.0600000', NULL, N'1760')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'33', N'126', N'1760', N'40', N'1800', N'40', N'0', N'refund', N'2026-01-08 15:20:27.3100000', N'2026-01-08 15:20:27.3100000', NULL, N'1800')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'34', N'126', N'1800', N'0', N'1800', N'0', N'-40', N'success', N'2026-01-08 15:20:37.4466667', N'2026-01-08 15:20:37.4466667', NULL, N'1760')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'35', N'126', N'1800', N'0', N'1800', N'0', N'-40', N'success', N'2026-01-08 15:23:13.9100000', N'2026-01-08 15:23:13.9100000', NULL, N'1760')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'36', N'126', N'1760', N'40', N'1800', N'40', N'0', N'refund', N'2026-01-08 15:23:24.5566667', N'2026-01-08 15:23:24.5566667', NULL, N'1800')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'37', N'126', N'1800', N'0', N'1800', N'0', N'-40', N'success', N'2026-01-08 15:23:33.1466667', N'2026-01-08 15:23:33.1466667', NULL, N'1760')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'38', N'126', N'1800', N'0', N'1800', N'0', N'-40', N'success', N'2026-01-08 15:27:31.6100000', N'2026-01-08 15:27:31.6100000', NULL, N'1760')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'39', N'126', N'1760', N'40', N'1800', N'40', N'0', N'refund', N'2026-01-08 15:29:24.4000000', N'2026-01-08 15:29:24.4000000', NULL, N'1800')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'40', N'126', N'1800', N'0', N'1800', N'0', N'-40', N'success', N'2026-01-08 15:29:49.0533333', N'2026-01-08 15:29:49.0533333', NULL, N'1760')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'41', N'126', N'1760', N'40', N'1800', N'40', N'0', N'refund', N'2026-01-08 15:31:59.3766667', N'2026-01-08 15:31:59.3766667', NULL, N'1800')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'42', N'126', N'1800', N'40', N'1840', N'40', N'0', N'refund', N'2026-01-08 15:32:07.1533333', N'2026-01-08 15:32:07.1533333', NULL, N'1840')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'43', N'126', N'1840', N'40', N'1880', N'40', N'0', N'refund', N'2026-01-08 15:32:18.6233333', N'2026-01-08 15:32:18.6233333', NULL, N'1880')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'44', N'126', N'1880', N'40', N'1920', N'40', N'0', N'refund', N'2026-01-08 15:32:36.5300000', N'2026-01-08 15:32:36.5300000', NULL, N'1920')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'45', N'126', N'1920', N'0', N'1920', N'0', N'-40', N'success', N'2026-01-08 15:33:34.2066667', N'2026-01-08 15:33:34.2066667', NULL, N'1880')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'46', N'126', N'1880', N'40', N'1920', N'40', N'0', N'refund', N'2026-01-08 15:33:38.7700000', N'2026-01-08 15:33:38.7700000', NULL, N'1920')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'47', N'126', N'1920', N'40', N'1960', N'40', N'0', N'refund', N'2026-01-08 15:34:56.1233333', N'2026-01-08 15:34:56.1233333', NULL, N'1960')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'48', N'126', N'1960', N'40', N'2000', N'40', N'0', N'refund', N'2026-01-08 15:36:30.7566667', N'2026-01-08 15:36:30.7566667', NULL, N'2000')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'49', N'126', N'2000', N'40', N'2040', N'40', N'0', N'refund', N'2026-01-08 15:37:12.2700000', N'2026-01-08 15:37:12.2700000', NULL, N'2040')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'50', N'126', N'1800', N'0', N'1800', N'0', N'-40', N'success', N'2026-01-08 15:37:41.2600000', N'2026-01-08 15:37:41.2600000', NULL, N'1760')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'51', N'126', N'1760', N'40', N'1800', N'40', N'0', N'refund', N'2026-01-08 15:37:54.5000000', N'2026-01-08 15:37:54.5000000', NULL, N'1800')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'52', N'126', N'1800', N'0', N'1800', N'0', N'-40', N'success', N'2026-01-08 16:09:56.3633333', N'2026-01-08 16:09:56.3633333', NULL, N'1760')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'53', N'126', N'1760', N'40', N'1800', N'40', N'0', N'refund', N'2026-01-08 16:15:41.6600000', N'2026-01-08 16:15:41.6600000', NULL, N'1800')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'54', N'126', N'1800', N'0', N'1800', N'0', N'-40', N'success', N'2026-01-08 16:18:39.6333333', N'2026-01-08 16:18:39.6333333', NULL, N'1760')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'55', N'126', N'1760', N'40', N'1800', N'40', N'0', N'refund', N'2026-01-09 14:32:30.5066667', N'2026-01-09 14:32:30.5066667', NULL, N'1800')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'56', N'126', N'1800', N'0', N'1800', N'0', N'-80', N'success', N'2026-01-09 14:33:00.5466667', N'2026-01-09 14:33:00.5466667', NULL, N'1720')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'57', N'127', N'18000', N'0', N'18000', N'0', N'-20', N'success', N'2026-01-09 14:38:10.8733333', N'2026-01-09 14:38:10.8733333', NULL, N'17980')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'58', N'127', N'17980', N'20', N'18000', N'20', N'0', N'refund', N'2026-01-09 14:46:59.2600000', N'2026-01-09 14:46:59.2600000', NULL, N'18000')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'59', N'127', N'18000', N'0', N'18000', N'0', N'-20', N'success', N'2026-01-09 15:04:59.3300000', N'2026-01-09 15:04:59.3300000', NULL, N'17980')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'60', N'127', N'17980', N'20', N'18000', N'20', N'0', N'refund', N'2026-01-09 15:08:02.9566667', N'2026-01-09 15:08:02.9566667', NULL, N'18000')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'61', N'127', N'18000', N'0', N'18000', N'0', N'-40', N'success', N'2026-01-09 15:08:17.6800000', N'2026-01-09 15:08:17.6800000', NULL, N'17960')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'62', N'127', N'17960', N'40', N'18000', N'40', N'0', N'refund', N'2026-01-09 15:10:31.4300000', N'2026-01-09 15:10:31.4300000', NULL, N'18000')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'63', N'127', N'18000', N'0', N'18000', N'0', N'-20', N'success', N'2026-01-09 15:11:25.0266667', N'2026-01-09 15:11:25.0266667', NULL, N'17980')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'64', N'127', N'17980', N'20', N'18000', N'20', N'0', N'refund', N'2026-01-09 15:13:14.9433333', N'2026-01-09 15:13:14.9433333', NULL, N'18000')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'65', N'127', N'18000', N'0', N'18000', N'0', N'-20', N'success', N'2026-01-09 15:13:24.8866667', N'2026-01-09 15:13:24.8866667', NULL, N'17980')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'66', N'127', N'17980', N'20', N'18000', N'20', N'0', N'refund', N'2026-01-09 15:13:36.1433333', N'2026-01-09 15:13:36.1433333', NULL, N'18000')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'67', N'127', N'18000', N'0', N'18000', N'0', N'-20', N'success', N'2026-01-09 15:13:57.2400000', N'2026-01-09 15:13:57.2400000', NULL, N'17980')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'68', N'127', N'17980', N'0', N'17980', N'0', N'-20', N'success', N'2026-01-12 09:11:34.6400000', N'2026-01-12 09:11:34.6400000', NULL, N'17960')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'69', N'130', N'1500', N'0', N'1500', N'0', N'-60', N'success', N'2026-01-12 11:03:03.7966667', N'2026-01-12 11:03:03.7966667', NULL, N'1440')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'70', N'130', N'1440', N'60', N'1500', N'60', N'0', N'refund', N'2026-01-12 11:07:48.7733333', N'2026-01-12 11:07:48.7733333', NULL, N'1500')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'71', N'130', N'1500', N'0', N'1500', N'0', N'-60', N'success', N'2026-01-12 13:49:19.1933333', N'2026-01-12 13:49:19.1933333', NULL, N'1440')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'72', N'123', N'60', N'120', N'180', N'120', N'0', N'refund', N'2026-01-12 13:53:48.3066667', N'2026-01-12 13:53:48.3066667', NULL, N'180')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'73', N'123', N'180', N'40', N'220', N'40', N'0', N'refund', N'2026-01-12 13:53:52.1300000', N'2026-01-12 13:53:52.1300000', NULL, N'220')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'74', N'123', N'220', N'60', N'280', N'60', N'0', N'refund', N'2026-01-12 13:54:24.4466667', N'2026-01-12 13:54:24.4466667', NULL, N'280')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'75', N'53', N'-20', N'20', N'0', N'20', N'0', N'refund', N'2026-01-12 13:54:38.6733333', N'2026-01-12 13:54:38.6733333', NULL, N'0')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'76', N'123', N'280', N'40', N'320', N'40', N'0', N'refund', N'2026-01-12 13:54:41.5466667', N'2026-01-12 13:54:41.5466667', NULL, N'320')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'77', N'53', N'0', N'20', N'20', N'20', N'0', N'refund', N'2026-01-12 13:54:44.4733333', N'2026-01-12 13:54:44.4733333', NULL, N'20')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'78', N'53', N'20', N'20', N'40', N'20', N'0', N'refund', N'2026-01-12 13:54:47.5500000', N'2026-01-12 13:54:47.5500000', NULL, N'40')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'79', N'116', N'90', N'40', N'130', N'40', N'0', N'refund', N'2026-01-12 13:54:51.1466667', N'2026-01-12 13:54:51.1466667', NULL, N'130')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'80', N'121', N'20', N'40', N'60', N'40', N'0', N'refund', N'2026-01-12 13:54:53.5466667', N'2026-01-12 13:54:53.5466667', NULL, N'60')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'81', N'122', N'945', N'20', N'965', N'20', N'0', N'refund', N'2026-01-12 13:54:56.0500000', N'2026-01-12 13:54:56.0500000', NULL, N'965')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'82', N'116', N'130', N'40', N'170', N'40', N'0', N'refund', N'2026-01-12 13:54:59.1200000', N'2026-01-12 13:54:59.1200000', NULL, N'170')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'83', N'121', N'60', N'20', N'80', N'20', N'0', N'refund', N'2026-01-12 13:55:02.2066667', N'2026-01-12 13:55:02.2066667', NULL, N'80')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'84', N'124', N'16081', N'40', N'16121', N'40', N'0', N'refund', N'2026-01-12 13:55:05.4166667', N'2026-01-12 13:55:05.4166667', NULL, N'16121')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'85', N'116', N'170', N'40', N'210', N'40', N'0', N'refund', N'2026-01-12 13:55:08.8733333', N'2026-01-12 13:55:08.8733333', NULL, N'210')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'86', N'88', N'-40', N'40', N'0', N'40', N'0', N'refund', N'2026-01-12 13:55:12.2733333', N'2026-01-12 13:55:12.2733333', NULL, N'0')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'87', N'121', N'80', N'20', N'100', N'20', N'0', N'refund', N'2026-01-12 13:55:23.2966667', N'2026-01-12 13:55:23.2966667', NULL, N'100')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'88', N'53', N'40', N'20', N'60', N'20', N'0', N'refund', N'2026-01-12 13:55:26.0100000', N'2026-01-12 13:55:26.0100000', NULL, N'60')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'89', N'113', N'60', N'20', N'80', N'20', N'0', N'refund', N'2026-01-12 13:56:02.6733333', N'2026-01-12 13:56:02.6733333', NULL, N'80')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'90', N'78', N'60', N'40', N'100', N'40', N'0', N'refund', N'2026-01-12 13:57:44.6500000', N'2026-01-12 13:57:44.6500000', NULL, N'100')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'91', N'116', N'210', N'40', N'250', N'40', N'0', N'refund', N'2026-01-12 13:57:47.1533333', N'2026-01-12 13:57:47.1533333', NULL, N'250')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'92', N'79', N'90', N'40', N'130', N'40', N'0', N'refund', N'2026-01-12 13:57:52.6333333', N'2026-01-12 13:57:52.6333333', NULL, N'130')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'93', N'113', N'80', N'20', N'100', N'20', N'0', N'refund', N'2026-01-12 13:58:31.2800000', N'2026-01-12 13:58:31.2800000', NULL, N'100')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'94', N'53', N'60', N'20', N'80', N'20', N'0', N'refund', N'2026-01-12 13:58:34.1666667', N'2026-01-12 13:58:34.1666667', NULL, N'80')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'95', N'126', N'1720', N'80', N'1800', N'80', N'0', N'refund', N'2026-01-12 13:58:45.5866667', N'2026-01-12 13:58:45.5866667', NULL, N'1800')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'96', N'129', N'1500', N'0', N'1500', N'0', N'-80', N'success', N'2026-01-12 14:10:06.8733333', N'2026-01-12 14:10:06.8733333', NULL, N'1420')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'97', N'123', N'320', N'40', N'360', N'40', N'0', N'refund', N'2026-01-12 14:54:53.7666667', N'2026-01-12 14:54:53.7666667', NULL, N'360')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'98', N'126', N'1800', N'0', N'1800', N'0', N'-80', N'success', N'2026-01-12 14:56:03.6700000', N'2026-01-12 14:56:03.6700000', NULL, N'1720')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'99', N'131', N'1500', N'0', N'1500', N'0', N'-40', N'success', N'2026-01-13 08:18:31.0300000', N'2026-01-13 08:18:31.0300000', NULL, N'1460')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'100', N'131', N'1460', N'40', N'1500', N'40', N'0', N'refund', N'2026-01-13 08:48:11.8933333', N'2026-01-13 08:48:11.8933333', NULL, N'1500')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'101', N'129', N'1420', N'0', N'1420', N'0', N'-60', N'success', N'2026-01-14 13:15:08.3066667', N'2026-01-14 13:15:08.3066667', NULL, N'1360')
GO

INSERT INTO [dbo].[transactionRollBack] ([id], [memberID], [advAllowance], [newAdvAllowance], [totalAdvAllowance], [credit], [debit], [status], [createdAt], [updatedAt], [deletedAt], [remain]) VALUES (N'102', N'129', N'1360', N'0', N'1360', N'0', N'-40', N'success', N'2026-01-15 09:55:09.1100000', N'2026-01-15 09:55:09.1100000', NULL, N'1320')
GO

SET IDENTITY_INSERT [dbo].[transactionRollBack] OFF
GO


-- ----------------------------
-- Table structure for users
-- ----------------------------
IF EXISTS (SELECT * FROM sys.all_objects WHERE object_id = OBJECT_ID(N'[dbo].[users]') AND type IN ('U'))
	DROP TABLE [dbo].[users]
GO

CREATE TABLE [dbo].[users] (
  [id] int  IDENTITY(1,1) NOT NULL,
  [firstName] nvarchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [lastName] nvarchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [idCard] nvarchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [phoneNumber] nvarchar(100) COLLATE Thai_100_CI_AS  NOT NULL,
  [password] nvarchar(255) COLLATE Thai_100_CI_AS  NOT NULL,
  [role] nvarchar(100) COLLATE Thai_100_CI_AS DEFAULT 'benefit' NULL,
  [createdAt] datetime2(7) DEFAULT getdate() NULL,
  [updatedAt] datetime2(7) DEFAULT getdate() NULL,
  [deletedAt] datetime2(7)  NULL,
  [dateOfBirth] datetime  NULL,
  [title] varchar(100) COLLATE Thai_100_CI_AS  NULL,
  [phoneOffice] varchar(100) COLLATE Thai_100_CI_AS  NULL,
  [govType] varchar(100) COLLATE Thai_100_CI_AS  NULL,
  [sex] varchar(100) COLLATE Thai_100_CI_AS  NULL
)
GO

ALTER TABLE [dbo].[users] SET (LOCK_ESCALATION = TABLE)
GO


-- ----------------------------
-- Records of users
-- ----------------------------
SET IDENTITY_INSERT [dbo].[users] ON
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'1', N'สุวรา', N'สังข์ทอง', N'1839900670109', N'0994874865', N'$2y$10$tK9GB9IqZcobP2oicdBOAuGmJk3/xik8L/jhJFdX1H/k/H3Dqscde', N'benefit', N'2025-12-15 08:25:06.9200000', N'2025-12-15 08:25:06.9200000', N'2026-01-14 08:28:42.0000000', N'2001-11-08 00:00:00.000', N'นาย', N'1328', N'ข้าราชการ', N'male')
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'2', N'Alien Lek Hangma', N'Toxicdormitory', N'1234567891235', N'025453698', N'$2y$10$s/Kp7OVGGdh7AXdzedqbAO4NvygG21FAqzWcMJ/ajyYFe2yYQYQYi', N'benefit', N'2025-12-15 08:43:58.3100000', N'2025-12-15 08:43:58.3100000', N'2025-12-30 09:26:11.0000000', N'1981-01-15 00:00:00.000', N'Alien', N'1111', N'ข้าราชการ', N'female')
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'3', N'Alien Boss', N'Toxicdormitory', N'12345678912345', N'0971241688', N'$2y$10$XrOqyWonNnEDd1PxpC9OuOS0BdsFhUs/dKdkPu7/hCTQRLP1B9PGy', N'benefit', N'2025-12-15 09:08:29.8700000', N'2025-12-15 09:08:29.8700000', N'2025-12-30 09:26:09.0000000', N'2000-11-14 00:00:00.000', N'นาย', N'1111', N'พนักงานราชการ', N'male')
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'4', N'นำชัย', N'มโนลีวัฒนกุล', N'1839900670000', N'0994876666', N'$2y$10$yNSQwPvMsy9Iyj5y2e73fuAS1JFbkLgO0Bwiz.Wds5.kLjsZEgJU.', N'benefit', N'2025-12-25 14:32:20.8866667', N'2025-12-25 14:32:20.8866667', NULL, N'2007-12-18 00:00:00.000', N'นาย', N'1328', N'ข้าราชการ', N'male')
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'5', N'สุวรา', N'สังข์ทอง', N'1234567888888', N'0994874867', N'$2y$10$G6tSVagH4i25.IGpdqxm5uzMP0yzWUX/AJmecZwVLOvimMiMuBGgS', N'benefit', N'2025-12-25 14:40:17.2200000', N'2025-12-25 14:40:17.2200000', N'2025-12-26 11:11:13.0000000', N'2007-12-16 00:00:00.000', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'6', N'sdfsd', N'sdfsdf', N'1839900670004', N'0994875555', N'$2y$10$eJZntYdxkeqZtLJ67z.fNexygqKrf0juFsExjVPQWfOcoC8xR.aku', N'benefit', N'2025-12-25 14:43:13.6366667', N'2025-12-25 14:43:13.6366667', N'2025-12-26 11:07:23.0000000', N'2007-12-17 00:00:00.000', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'7', N'sdfdssdfsd', N'sdfsdfsdf', N'1839900670888', N'0994871111', N'$2y$10$PPoX2aXkU8wLU/8rRskvk.0aPrptzUa1Xoj43ioCu5PFZnUP.1LOm', N'benefit', N'2025-12-25 14:46:34.6900000', N'2025-12-25 14:46:34.6900000', N'2025-12-26 11:08:59.0000000', N'2007-12-25 00:00:00.000', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'8', N'sdfsd', N'sdfsd', N'1839900670442', N'0971241111', N'$2y$10$CPYfg7e1lSLaZL5mG4crE.XUTVMmcucizYCVxT20vEOqsdndDdJ1e', N'benefit', N'2025-12-25 14:48:01.1533333', N'2025-12-25 14:48:01.1533333', N'2025-12-26 11:07:28.0000000', N'2007-12-09 00:00:00.000', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'9', N'sdfsd', N'sdfsdf', N'1111111111111', N'01111111111', N'$2y$10$AYZgS41TrX48S8KP01vbUe1ZSo6.fHXQhqExbYG7.kHKW4pscG7S.', N'benefit', N'2025-12-25 15:09:19.6033333', N'2025-12-25 15:09:19.6033333', N'2025-12-26 11:06:53.0000000', N'2007-12-02 00:00:00.000', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'10', N'แอดมินหลัก', N'แอดมินหลัก', N'0000000000000', N'1366', N'$2y$10$IgY9VSbAV8JgAKkcNyCWgOHppzYKbHDtO.zwjVQYgqRbGwEp15lZm', N'MainAdmin', N'2025-12-25 15:48:48.0900000', N'2025-12-25 15:48:48.0900000', NULL, N'1963-05-23 00:00:00.000', N'แอดมินหลัก', N'1366', N'ข้าราชการ', N'other')
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'11', N'สุวรา', N'สังข์ทอง', N'1111111222222', N'0994879999', N'$2y$10$K84C3McBe1ZlE95Tr2H33usevA7a69ZDcpdnlSUOeO4Oi5V.n9lMG', N'benefit', N'2025-12-25 16:16:56.9566667', N'2025-12-25 16:16:56.9566667', N'2025-12-26 11:11:11.0000000', N'2007-12-17 00:00:00.000', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'12', N'โทนี่', N'สตาร์ก', N'1234567890000', N'025459999', N'$2y$10$VnZ8cYx9SCrT916JXjDT2.P2FmtOIT709BVZVVWtx1uMqFWR/QYkW', N'benefit', N'2025-12-25 16:24:10.9300000', N'2025-12-25 16:24:10.9300000', NULL, N'2007-12-17 00:00:00.000', N'นาย', N'1122', N'ลูกจ้างประจำ', N'male')
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'13', N'dfsdf', N'sdfsdf', N'1839900670999', N'09948711111', N'$2y$10$qrdFaHgSPo01vFDBiVGUFOJz3KZvl774TkLIzx1RxK5YTDcrT9B.y', N'benefit', N'2025-12-25 16:26:41.7300000', N'2025-12-25 16:26:41.7300000', N'2025-12-26 11:09:06.0000000', N'2007-12-16 00:00:00.000', NULL, NULL, NULL, NULL)
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'14', N'นำชัย', N'มโนลีวัฒนกุล', N'1234561111111', N'0936531600', N'$2y$10$mPHnDtfAO1gM2FGzHq3lfu5Osn6rba4TPeNuTYNlWkDYxLy/YrAMS', N'benefit', N'2025-12-26 10:46:07.2200000', N'2025-12-26 10:46:07.2200000', NULL, N'1967-08-07 00:00:00.000', N'พลเรือเอก', N'1326', N'ข้าราชการ', N'male')
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'15', N'สุวรา', N'สังข์ทอง', N'1839900620123', N'0999451977', N'$2y$10$4TpkE.3VZhUqsXguFJCe9uhkQyjrIiUtBs/QxIbnHV5fPC/rz3gJ.', N'benefit', N'2025-12-26 11:33:51.7433333', N'2025-12-26 11:33:51.7433333', N'2025-12-26 11:33:57.0000000', N'2007-12-10 00:00:00.000', N'นาย', N'1328', N'ข้าราชการ', N'male')
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'16', N'นำชัย', N'มโนลีวัฒนกุล', N'1839900670555', N'03699944444', N'$2y$10$3mxR2vH9KXoxQhw5Q7t8Du86OrTWkwGHkJH8DxIv.WlM9USDRPzde', N'benefit', N'2025-12-29 11:31:12.2066667', N'2025-12-29 11:31:12.2066667', NULL, N'1967-08-07 00:00:00.000', N'พลอากาศเอก', N'1328', N'ข้าราชการ', N'male')
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'17', N'นำชัย ', N'มโนลีวัฒนกุล', N'1234567841112', N'0587964444', N'$2y$10$FmQxELhu0PEkoqBKf/9kOeKT4R/pywEWKwOThO/QeFIL8//Sh167C', N'benefit', N'2026-01-12 08:49:01.5666667', N'2026-01-12 08:49:01.5666667', N'2026-01-12 08:49:35.0000000', N'1967-08-07 00:00:00.000', N'นาย', N'1328', N'ข้าราชการ', N'male')
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'18', N'นำชัย สุดหล่อ', N'มโนลีวัฒนกุล', N'1234567896123', N'0994874868', N'$2y$10$RSrqH8SMRaKAsiwYNlQUrOP150WqaLQY8c7ti2gH3bg3OQ3BOLiCq', N'benefit', N'2026-01-12 08:50:22.1833333', N'2026-01-12 08:50:22.1833333', N'2026-01-12 10:42:31.0000000', N'1967-08-14 00:00:00.000', N'นาย', N'1328', N'ข้าราชการ', N'male')
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'19', N'นำชัย', N'มโนลีวัฒนกุล', N'1234567894510', N'0254574123', N'$2y$10$E4j.xb8002hd8/OcYoZBx.Dju3zfWtLOEK/9c7M1z16/FVJZiP3oq', N'benefit', N'2026-01-12 10:38:58.5533333', N'2026-01-12 10:38:58.5533333', NULL, N'1967-08-07 00:00:00.000', N'นาย', N'1325', N'ข้าราชการ', N'male')
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'20', N'สุวรา', N'สังข์ทอง', N'1839900670109', N'0994874865', N'$2y$10$2nsENQ2FYSa5cW.wRg.SMOMeZiatsaogg53Wa.LKf3XGKfai6eOj.', N'benefit', N'2026-01-14 08:29:37.7200000', N'2026-01-14 08:29:37.7200000', N'2026-01-15 11:39:52.0000000', N'2001-11-08 00:00:00.000', N'นาย', N'1328', N'ข้าราชการ', N'male')
GO

INSERT INTO [dbo].[users] ([id], [firstName], [lastName], [idCard], [phoneNumber], [password], [role], [createdAt], [updatedAt], [deletedAt], [dateOfBirth], [title], [phoneOffice], [govType], [sex]) VALUES (N'21', N'สุวรา', N'สังข์ทอง', N'1839900670109', N'0994874865', N'$2y$10$hjmTSbqmZIdNIZbB5lXYuOHmONtMG5jZQeK/qe8zd0KlQRlIJFz5i', N'benefit', N'2026-01-15 11:40:13.8366667', N'2026-01-15 11:40:13.8366667', NULL, N'2001-11-08 00:00:00.000', N'นาย', N'1328', N'ข้าราชการ', N'male')
GO

SET IDENTITY_INSERT [dbo].[users] OFF
GO


-- ----------------------------
-- Auto increment value for bodyPassPay
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[bodyPassPay]', RESEED, 40)
GO


-- ----------------------------
-- Primary Key structure for table bodyPassPay
-- ----------------------------
ALTER TABLE [dbo].[bodyPassPay] ADD CONSTRAINT [PK__bodyPass__3213E83FE20FF36E] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for depositType
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[depositType]', RESEED, 3)
GO


-- ----------------------------
-- Primary Key structure for table depositType
-- ----------------------------
ALTER TABLE [dbo].[depositType] ADD CONSTRAINT [PK__depositT__3213E83FC7FE57AE] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for Member
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[Member]', RESEED, 136)
GO


-- ----------------------------
-- Checks structure for table Member
-- ----------------------------
ALTER TABLE [dbo].[Member] ADD CONSTRAINT [CK_Member_sex] CHECK ([sex]='female' OR [sex]='male')
GO

ALTER TABLE [dbo].[Member] ADD CONSTRAINT [CK_Member_Status] CHECK ([status]=N'ตัดออก' OR [status]=N'ปกติ' OR [status]=N'เสียชีวิต' OR [status]=N'ลาออก' OR [status]=N'ลบทิ้ง')
GO

ALTER TABLE [dbo].[Member] ADD CONSTRAINT [CK__Member__status__2D12A970] CHECK ([status]=N'ตัดออก' OR [status]=N'ปกติ' OR [status]=N'เสียชีวิต' OR [status]=N'ลาออก' OR [status]=N'ลบทิ้ง')
GO

ALTER TABLE [dbo].[Member] ADD CONSTRAINT [CK__Member__govType__66EA454A] CHECK ([govType]='สมาชิกนอกราชการ' OR [govType]='ลูกจ้างประจำบำเหน็จรายเดือน' OR [govType]='ข้าราชการบำนาญ' OR [govType]='พนักงานราชการ' OR [govType]='ลูกจ้างประจำ' OR [govType]='ข้าราชการ')
GO


-- ----------------------------
-- Primary Key structure for table Member
-- ----------------------------
ALTER TABLE [dbo].[Member] ADD CONSTRAINT [Member_pkey] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for memberGive
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[memberGive]', RESEED, 115)
GO


-- ----------------------------
-- Primary Key structure for table memberGive
-- ----------------------------
ALTER TABLE [dbo].[memberGive] ADD CONSTRAINT [memberGive_pkey] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for OECMs_ThaiAmphures
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[OECMs_ThaiAmphures]', RESEED, 1)
GO


-- ----------------------------
-- Primary Key structure for table OECMs_ThaiAmphures
-- ----------------------------
ALTER TABLE [dbo].[OECMs_ThaiAmphures] ADD CONSTRAINT [OECMs_ThaiAmphures_pkey] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for OECMs_ThaiGeographies
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[OECMs_ThaiGeographies]', RESEED, 1)
GO


-- ----------------------------
-- Primary Key structure for table OECMs_ThaiGeographies
-- ----------------------------
ALTER TABLE [dbo].[OECMs_ThaiGeographies] ADD CONSTRAINT [OECMs_ThaiGeographies_pkey] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for OECMs_ThaiProvinces
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[OECMs_ThaiProvinces]', RESEED, 1)
GO


-- ----------------------------
-- Primary Key structure for table OECMs_ThaiProvinces
-- ----------------------------
ALTER TABLE [dbo].[OECMs_ThaiProvinces] ADD CONSTRAINT [OECMs_ThaiProvinces_pkey] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for OECMs_ThaiTambons
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[OECMs_ThaiTambons]', RESEED, 1)
GO


-- ----------------------------
-- Primary Key structure for table OECMs_ThaiTambons
-- ----------------------------
ALTER TABLE [dbo].[OECMs_ThaiTambons] ADD CONSTRAINT [OECMs_ThaiTambons_pkey] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for PassMember
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[PassMember]', RESEED, 25)
GO


-- ----------------------------
-- Auto increment value for Payment
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[Payment]', RESEED, 76)
GO


-- ----------------------------
-- Primary Key structure for table Payment
-- ----------------------------
ALTER TABLE [dbo].[Payment] ADD CONSTRAINT [PK__Payment__3213E83F517952C9] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for PER_ORG_FOR_FR
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[PER_ORG_FOR_FR]', RESEED, 1)
GO


-- ----------------------------
-- Primary Key structure for table PER_ORG_FOR_FR
-- ----------------------------
ALTER TABLE [dbo].[PER_ORG_FOR_FR] ADD CONSTRAINT [PER_ORG_FOR_FR_pkey] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for transactionRollBack
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[transactionRollBack]', RESEED, 102)
GO


-- ----------------------------
-- Checks structure for table transactionRollBack
-- ----------------------------
ALTER TABLE [dbo].[transactionRollBack] ADD CONSTRAINT [CK_transactionRollBack_status] CHECK ([status]='refund' OR [status]='success')
GO


-- ----------------------------
-- Primary Key structure for table transactionRollBack
-- ----------------------------
ALTER TABLE [dbo].[transactionRollBack] ADD CONSTRAINT [PK__transact__3213E83FB39B9F80] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Auto increment value for users
-- ----------------------------
DBCC CHECKIDENT ('[dbo].[users]', RESEED, 21)
GO


-- ----------------------------
-- Uniques structure for table users
-- ----------------------------
ALTER TABLE [dbo].[users] ADD CONSTRAINT [UQ_users_id] UNIQUE NONCLUSTERED ([id] ASC)
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Checks structure for table users
-- ----------------------------
ALTER TABLE [dbo].[users] ADD CONSTRAINT [CK_users_govType] CHECK ([govType]='พนักงานจ้างเหมาบริษัทเอกชน' OR [govType]='ลูกจ้างบำเหน็จรายเดือน' OR [govType]='ลูกจ้างประจำ' OR [govType]='พนักงานราชการ' OR [govType]='ข้าราชการ')
GO

ALTER TABLE [dbo].[users] ADD CONSTRAINT [CK_users_sex] CHECK ([sex]='other' OR [sex]='female' OR [sex]='male')
GO


-- ----------------------------
-- Primary Key structure for table users
-- ----------------------------
ALTER TABLE [dbo].[users] ADD CONSTRAINT [PK_users] PRIMARY KEY CLUSTERED ([id])
WITH (PAD_INDEX = OFF, STATISTICS_NORECOMPUTE = OFF, IGNORE_DUP_KEY = OFF, ALLOW_ROW_LOCKS = ON, ALLOW_PAGE_LOCKS = ON)  
ON [PRIMARY]
GO


-- ----------------------------
-- Foreign Keys structure for table memberGive
-- ----------------------------
ALTER TABLE [dbo].[memberGive] ADD CONSTRAINT [memberGive_memberId_fkey] FOREIGN KEY ([memberId]) REFERENCES [dbo].[Member] ([id]) ON DELETE NO ACTION ON UPDATE CASCADE
GO


-- ----------------------------
-- Foreign Keys structure for table OECMs_ThaiAmphures
-- ----------------------------
ALTER TABLE [dbo].[OECMs_ThaiAmphures] ADD CONSTRAINT [OECMs_ThaiAmphures_province_id_fkey] FOREIGN KEY ([province_id]) REFERENCES [dbo].[OECMs_ThaiProvinces] ([id]) ON DELETE NO ACTION ON UPDATE CASCADE
GO


-- ----------------------------
-- Foreign Keys structure for table OECMs_ThaiProvinces
-- ----------------------------
ALTER TABLE [dbo].[OECMs_ThaiProvinces] ADD CONSTRAINT [OECMs_ThaiProvinces_geography_id_fkey] FOREIGN KEY ([geography_id]) REFERENCES [dbo].[OECMs_ThaiGeographies] ([id]) ON DELETE NO ACTION ON UPDATE CASCADE
GO


-- ----------------------------
-- Foreign Keys structure for table OECMs_ThaiTambons
-- ----------------------------
ALTER TABLE [dbo].[OECMs_ThaiTambons] ADD CONSTRAINT [OECMs_ThaiTambons_amphure_id_fkey] FOREIGN KEY ([amphure_id]) REFERENCES [dbo].[OECMs_ThaiAmphures] ([id]) ON DELETE NO ACTION ON UPDATE CASCADE
GO

