-- =====================================================================
--  أبطال السكر — قاعدة البيانات
--  ---------------------------------------------------------------------
--  تُضاف على نفس قاعدة البيانات الموجودة (login) ولا تحذف أي بيانات.
--  التشغيل: phpMyAdmin ← اختاري قاعدة login ← تبويب SQL (أو Import) ← هذا الملف
--  يمكن تشغيله أكثر من مرة بأمان (IF NOT EXISTS).
-- =====================================================================

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS login CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE login;

-- ---------------------------------------------------------------------
-- 1) المستخدمون (الجدول الموجود مسبقًا — يُنشأ فقط إن لم يكن موجودًا)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  Id        INT AUTO_INCREMENT PRIMARY KEY,
  Username  VARCHAR(100) NOT NULL,
  Password  VARCHAR(255) NOT NULL,
  Email     VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- إضافة اسم الطفل (حقل موجود في صفحة التسجيل لكنه لم يكن يُحفظ)
ALTER TABLE users ADD COLUMN IF NOT EXISTS ChildName VARCHAR(100) NULL AFTER Username;
ALTER TABLE users ADD COLUMN IF NOT EXISTS ChildGender ENUM('boy','girl') NULL AFTER ChildName;

-- ---------------------------------------------------------------------
-- 2) الأطعمة — قائمة حاسبة الكربوهيدرات
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS foods (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL UNIQUE,
  carbs      DECIMAL(6,1) NOT NULL COMMENT 'غرام كربوهيدرات في الحصة الواحدة',
  sugar_level ENUM('low','mid','high') NOT NULL DEFAULT 'mid' COMMENT 'قليلة / متوسطة / مرتفعة السكر',
  is_active  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- نفس الأصناف الموجودة في الحاسبة
INSERT IGNORE INTO foods (name, carbs, sugar_level) VALUES
  ('تفاحة متوسطة',            20, 'low'),
  ('موزة متوسطة',             27, 'mid'),
  ('خبز أبيض (شريحة)',        14, 'mid'),
  ('أرز أبيض (كوب)',          45, 'mid'),
  ('حليب (كوب)',              12, 'mid'),
  ('زبادي بالفواكه (كوب)',    30, 'mid'),
  ('بطاطس مسلوقة (متوسطة)',   27, 'mid'),
  ('عصير برتقال (كوب)',       26, 'mid'),
  ('دونات',                   22, 'high'),
  ('مشروب غازي (كوب)',        39, 'high'),
  ('كيك (قطعة)',              35, 'high'),
  ('مكسرات (حفنة)',            6, 'low');

-- ---------------------------------------------------------------------
-- 3) الوجبات المسجّلة من الحاسبة + أصناف كل وجبة
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS meals (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  total_carbs  DECIMAL(7,1) NOT NULL,
  items_count  INT NOT NULL,
  level        ENUM('normal','moderate','high') NOT NULL COMMENT 'ضمن الحد الطبيعي / معتدل / مرتفع',
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_meals_user_date (user_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS meal_items (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  meal_id   INT NOT NULL,
  food_id   INT NULL,
  food_name VARCHAR(100) NOT NULL,
  quantity  INT NOT NULL DEFAULT 1,
  carbs     DECIMAL(7,1) NOT NULL COMMENT 'إجمالي كارب الصنف (الحصة × الكمية)',
  CONSTRAINT fk_items_meal FOREIGN KEY (meal_id) REFERENCES meals(id) ON DELETE CASCADE,
  CONSTRAINT fk_items_food FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- 4) المهام اليومية المنجزة (صفحة التحديات)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS mission_log (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  mission    ENUM('water','move','healthy') NOT NULL COMMENT 'الماء / الحركة / الاختيار الصحي',
  points     INT NOT NULL,
  done_date  DATE NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_mission_day (user_id, mission, done_date)  -- المهمة تُحسب مرة واحدة في اليوم
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- 5) القصص المكتملة (صفحة القصص)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS story_progress (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  story_id     VARCHAR(30) NOT NULL,
  completed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_story (user_id, story_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- 6) رسائل التشجيع من ولي الأمر (صفحة الأم)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS encouragement_messages (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  recipient  VARCHAR(100) NOT NULL,
  message    TEXT NOT NULL,
  sent_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_msg_user (user_id, sent_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
