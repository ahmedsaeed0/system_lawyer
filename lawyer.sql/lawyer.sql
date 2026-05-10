-- phpMyAdmin SQL Dump
-- version 4.6.6
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 16, 2023 at 10:30 PM
-- Server version: 5.7.17-log
-- PHP Version: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lawyer`
--

-- --------------------------------------------------------

--
-- Table structure for table `attachment`
--

CREATE TABLE `attachment` (
  `ID` int(11) NOT NULL,
  `msg_ID` int(11) NOT NULL DEFAULT '0',
  `Attachment` varchar(255) NOT NULL,
  `extension` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `Branches_ID` int(11) NOT NULL,
  `Branches_name` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_ID` int(11) NOT NULL,
  `stop` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`Branches_ID`, `Branches_name`, `date`, `user_ID`, `stop`) VALUES
(1, 'الادارة الرئيسية', '2022-05-12 07:38:46', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `ID` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_ID` int(11) NOT NULL,
  `stop` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`ID`, `name`, `date`, `user_ID`, `stop`) VALUES
(1, 'مدعي', '2022-07-05 05:21:33', 1, 1),
(2, 'مدعى عليه', '2022-07-05 05:22:25', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `contract_attachments`
--

CREATE TABLE `contract_attachments` (
  `attachments_ID` int(11) NOT NULL,
  `attachments_date` date NOT NULL,
  `invoice_ID` int(11) NOT NULL,
  `attachments_title` varchar(255) NOT NULL,
  `attachments_file` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `contract_notes`
--

CREATE TABLE `contract_notes` (
  `notes_ID` int(11) NOT NULL,
  `notes_date` date NOT NULL,
  `invoice_ID` int(11) NOT NULL,
  `notes_title` text NOT NULL,
  `notes_file` varchar(255) NOT NULL,
  `show_client` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `customer_ID` int(11) NOT NULL,
  `ID_Number` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_mobile` varchar(255) NOT NULL,
  `customer_Nationality` varchar(255) NOT NULL,
  `customer_Date_Birth` varchar(255) NOT NULL,
  `customer_Occupation` varchar(255) NOT NULL,
  `customer_address` varchar(255) NOT NULL,
  `customer_sex` varchar(255) NOT NULL,
  `Workplace` varchar(255) NOT NULL,
  `customer_mail` varchar(255) NOT NULL,
  `insurance_class` varchar(255) NOT NULL,
  `Insurance_Expiry` date NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_ID` int(11) NOT NULL,
  `weight` varchar(255) NOT NULL,
  `height` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `exchange_item`
--

CREATE TABLE `exchange_item` (
  `ID` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_ID` int(11) NOT NULL,
  `stop` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `exchange_item`
--

INSERT INTO `exchange_item` (`ID`, `name`, `date`, `user_ID`, `stop`) VALUES
(1, 'ضيافة', '2023-01-16 20:55:33', 1, 1),
(2, 'رواتب', '2023-01-16 20:55:43', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `ID` int(11) NOT NULL,
  `exchange_date` date NOT NULL,
  `exchange_amount` varchar(255) NOT NULL,
  `exchange_item` varchar(255) NOT NULL,
  `exchange_notes` text NOT NULL,
  `exchange_type` varchar(255) NOT NULL,
  `attachments_file` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `inbox`
--

CREATE TABLE `inbox` (
  `msg_ID` int(11) NOT NULL,
  `Sender` int(11) DEFAULT '0',
  `Recepion` int(11) DEFAULT '0',
  `address` varchar(255) DEFAULT NULL,
  `message` longtext,
  `date` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `msg_read` int(11) DEFAULT '0',
  `time` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `msg_delete` int(11) DEFAULT '0',
  `send_delete` int(11) DEFAULT '0',
  `Attachment` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `invoice_ID` int(11) NOT NULL,
  `customer_ID` int(11) NOT NULL,
  `invoice_date` date NOT NULL,
  `Opponent_Name` varchar(255) NOT NULL,
  `Opponent_phone` varchar(255) NOT NULL,
  `Opponent_nationality` varchar(255) NOT NULL,
  `client_type` varchar(255) NOT NULL,
  `Opponent_address` varchar(255) NOT NULL,
  `Opponent_representative` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `case_type` varchar(255) NOT NULL,
  `Case_number` varchar(255) NOT NULL,
  `case_lawyer` varchar(255) NOT NULL,
  `case_side` varchar(255) NOT NULL,
  `relevant_department` varchar(255) NOT NULL,
  `title_lawsuit` varchar(255) NOT NULL,
  `Contract_amount` varchar(255) NOT NULL,
  `Case_details` longtext NOT NULL,
  `promissory_note` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_ID` int(11) NOT NULL,
  `Approval` int(11) NOT NULL,
  `Discount` int(11) NOT NULL,
  `com` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `nationality`
--

CREATE TABLE `nationality` (
  `code` varchar(255) NOT NULL,
  `Country_ar` varchar(255) NOT NULL,
  `Country_en` varchar(255) NOT NULL,
  `Nationality_en` varchar(255) NOT NULL,
  `Nationality_ar` varchar(255) NOT NULL,
  `ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `nationality`
--

INSERT INTO `nationality` (`code`, `Country_ar`, `Country_en`, `Nationality_en`, `Nationality_ar`, `ID`) VALUES
('AF', 'Afghanistan', 'أفغانستان', 'Afghan', 'أفغانستاني', 1),
('AL', 'Albania', 'ألبانيا', 'Albanian', 'ألباني', 2),
('AX', 'Aland Islands', 'جزر آلاند', 'Aland Islander', 'آلاندي', 3),
('DZ', 'Algeria', 'الجزائر', 'Algerian', 'جزائري', 4),
('AS', 'American Samoa', 'ساموا-الأمريكي', 'American Samoan', 'أمريكي سامواني', 5),
('AD', 'Andorra', 'أندورا', 'Andorran', 'أندوري', 6),
('AO', 'Angola', 'أنغولا', 'Angolan', 'أنقولي', 7),
('AI', 'Anguilla', 'أنغويلا', 'Anguillan', 'أنغويلي', 8),
('AQ', 'Antarctica', 'أنتاركتيكا', 'Antarctican', 'أنتاركتيكي', 9),
('AG', 'Antigua and Barbuda', 'أنتيغوا وبربودا', 'Antiguan', 'بربودي', 10),
('AR', 'Argentina', 'الأرجنتين', 'Argentinian', 'أرجنتيني', 11),
('AM', 'Armenia', 'أرمينيا', 'Armenian', 'أرميني', 12),
('AW', 'Aruba', 'أروبه', 'Aruban', 'أوروبهيني', 13),
('AU', 'Australia', 'أستراليا', 'Australian', 'أسترالي', 14),
('AT', 'Austria', 'النمسا', 'Austrian', 'نمساوي', 15),
('AZ', 'Azerbaijan', 'أذربيجان', 'Azerbaijani', 'أذربيجاني', 16),
('BS', 'Bahamas', 'الباهاماس', 'Bahamian', 'باهاميسي', 17),
('BH', 'Bahrain', 'البحرين', 'Bahraini', 'بحريني', 18),
('BD', 'Bangladesh', 'بنغلاديش', 'Bangladeshi', 'بنغلاديشي', 19),
('BB', 'Barbados', 'بربادوس', 'Barbadian', 'بربادوسي', 20),
('BY', 'Belarus', 'روسيا البيضاء', 'Belarusian', 'روسي', 21),
('BE', 'Belgium', 'بلجيكا', 'Belgian', 'بلجيكي', 22),
('BZ', 'Belize', 'بيليز', 'Belizean', 'بيليزي', 23),
('BJ', 'Benin', 'بنين', 'Beninese', 'بنيني', 24),
('BL', 'Saint Barthelemy', 'سان بارتيلمي', 'Saint Barthelmian', 'سان بارتيلمي', 25),
('BM', 'Bermuda', 'جزر برمودا', 'Bermudan', 'برمودي', 26),
('BT', 'Bhutan', 'بوتان', 'Bhutanese', 'بوتاني', 27),
('BO', 'Bolivia', 'بوليفيا', 'Bolivian', 'بوليفي', 28),
('BA', 'Bosnia and Herzegovina', 'البوسنة و الهرسك', 'Bosnian / Herzegovinian', 'بوسني/هرسكي', 29),
('BW', 'Botswana', 'بوتسوانا', 'Botswanan', 'بوتسواني', 30),
('BV', 'Bouvet Island', 'جزيرة بوفيه', 'Bouvetian', 'بوفيهي', 31),
('BR', 'Brazil', 'البرازيل', 'Brazilian', 'برازيلي', 32),
('IO', 'British Indian Ocean Territory', 'إقليم المحيط الهندي البريطاني', 'British Indian Ocean Territory', 'إقليم المحيط الهندي البريطاني', 33),
('BN', 'Brunei Darussalam', 'بروني', 'Bruneian', 'بروني', 34),
('BG', 'Bulgaria', 'بلغاريا', 'Bulgarian', 'بلغاري', 35),
('BF', 'Burkina Faso', 'بوركينا فاسو', 'Burkinabe', 'بوركيني', 36),
('BI', 'Burundi', 'بوروندي', 'Burundian', 'بورونيدي', 37),
('KH', 'Cambodia', 'كمبوديا', 'Cambodian', 'كمبودي', 38),
('CM', 'Cameroon', 'كاميرون', 'Cameroonian', 'كاميروني', 39),
('CA', 'Canada', 'كندا', 'Canadian', 'كندي', 40),
('CV', 'Cape Verde', 'الرأس الأخضر', 'Cape Verdean', 'الرأس الأخضر', 41),
('KY', 'Cayman Islands', 'جزر كايمان', 'Caymanian', 'كايماني', 42),
('CF', 'Central African Republic', 'جمهورية أفريقيا الوسطى', 'Central African', 'أفريقي', 43),
('TD', 'Chad', 'تشاد', 'Chadian', 'تشادي', 44),
('CL', 'Chile', 'شيلي', 'Chilean', 'شيلي', 45),
('CN', 'China', 'الصين', 'Chinese', 'صيني', 46),
('CX', 'Christmas Island', 'جزيرة عيد الميلاد', 'Christmas Islander', 'جزيرة عيد الميلاد', 47),
('CC', 'Cocos (Keeling) Islands', 'جزر كوكوس', 'Cocos Islander', 'جزر كوكوس', 48),
('CO', 'Colombia', 'كولومبيا', 'Colombian', 'كولومبي', 49),
('KM', 'Comoros', 'جزر القمر', 'Comorian', 'جزر القمر', 50),
('CG', 'Congo', 'الكونغو', 'Congolese', 'كونغي', 51),
('CK', 'Cook Islands', 'جزر كوك', 'Cook Islander', 'جزر كوك', 52),
('CR', 'Costa Rica', 'كوستاريكا', 'Costa Rican', 'كوستاريكي', 53),
('HR', 'Croatia', 'كرواتيا', 'Croatian', 'كوراتي', 54),
('CU', 'Cuba', 'كوبا', 'Cuban', 'كوبي', 55),
('CY', 'Cyprus', 'قبرص', 'Cypriot', 'قبرصي', 56),
('CW', 'Curaçao', 'كوراساو', 'Curacian', 'كوراساوي', 57),
('CZ', 'Czech Republic', 'الجمهورية التشيكية', 'Czech', 'تشيكي', 58),
('DK', 'Denmark', 'الدانمارك', 'Danish', 'دنماركي', 59),
('DJ', 'Djibouti', 'جيبوتي', 'Djiboutian', 'جيبوتي', 60),
('DM', 'Dominica', 'دومينيكا', 'Dominican', 'دومينيكي', 61),
('DO', 'Dominican Republic', 'الجمهورية الدومينيكية', 'Dominican', 'دومينيكي', 62),
('EC', 'Ecuador', 'إكوادور', 'Ecuadorian', 'إكوادوري', 63),
('EG', 'Egypt', 'مصر', 'Egyptian', 'مصري', 64),
('SV', 'El Salvador', 'إلسلفادور', 'Salvadoran', 'سلفادوري', 65),
('GQ', 'Equatorial Guinea', 'غينيا الاستوائي', 'Equatorial Guinean', 'غيني', 66),
('ER', 'Eritrea', 'إريتريا', 'Eritrean', 'إريتيري', 67),
('EE', 'Estonia', 'استونيا', 'Estonian', 'استوني', 68),
('ET', 'Ethiopia', 'أثيوبيا', 'Ethiopian', 'أثيوبي', 69),
('FK', 'Falkland Islands (Malvinas)', 'جزر فوكلاند', 'Falkland Islander', 'فوكلاندي', 70),
('FO', 'Faroe Islands', 'جزر فارو', 'Faroese', 'جزر فارو', 71),
('FJ', 'Fiji', 'فيجي', 'Fijian', 'فيجي', 72),
('FI', 'Finland', 'فنلندا', 'Finnish', 'فنلندي', 73),
('FR', 'France', 'فرنسا', 'French', 'فرنسي', 74),
('GF', 'French Guiana', 'غويانا الفرنسية', 'French Guianese', 'غويانا الفرنسية', 75),
('PF', 'French Polynesia', 'بولينيزيا الفرنسية', 'French Polynesian', 'بولينيزيي', 76),
('TF', 'French Southern and Antarctic Lands', 'أراض فرنسية جنوبية وأنتارتيكية', 'French', 'أراض فرنسية جنوبية وأنتارتيكية', 77),
('GA', 'Gabon', 'الغابون', 'Gabonese', 'غابوني', 78),
('GM', 'Gambia', 'غامبيا', 'Gambian', 'غامبي', 79),
('GE', 'Georgia', 'جيورجيا', 'Georgian', 'جيورجي', 80),
('DE', 'Germany', 'ألمانيا', 'German', 'ألماني', 81),
('GH', 'Ghana', 'غانا', 'Ghanaian', 'غاني', 82),
('GI', 'Gibraltar', 'جبل طارق', 'Gibraltar', 'جبل طارق', 83),
('GG', 'Guernsey', 'غيرنزي', 'Guernsian', 'غيرنزي', 84),
('GR', 'Greece', 'اليونان', 'Greek', 'يوناني', 85),
('GL', 'Greenland', 'جرينلاند', 'Greenlandic', 'جرينلاندي', 86),
('GD', 'Grenada', 'غرينادا', 'Grenadian', 'غرينادي', 87),
('GP', 'Guadeloupe', 'جزر جوادلوب', 'Guadeloupe', 'جزر جوادلوب', 88),
('GU', 'Guam', 'جوام', 'Guamanian', 'جوامي', 89),
('GT', 'Guatemala', 'غواتيمال', 'Guatemalan', 'غواتيمالي', 90),
('GN', 'Guinea', 'غينيا', 'Guinean', 'غيني', 91),
('GW', 'Guinea-Bissau', 'غينيا-بيساو', 'Guinea-Bissauan', 'غيني', 92),
('GY', 'Guyana', 'غيانا', 'Guyanese', 'غياني', 93),
('HT', 'Haiti', 'هايتي', 'Haitian', 'هايتي', 94),
('HM', 'Heard and Mc Donald Islands', 'جزيرة هيرد وجزر ماكدونالد', 'Heard and Mc Donald Islanders', 'جزيرة هيرد وجزر ماكدونالد', 95),
('HN', 'Honduras', 'هندوراس', 'Honduran', 'هندوراسي', 96),
('HK', 'Hong Kong', 'هونغ كونغ', 'Hongkongese', 'هونغ كونغي', 97),
('HU', 'Hungary', 'المجر', 'Hungarian', 'مجري', 98),
('IS', 'Iceland', 'آيسلندا', 'Icelandic', 'آيسلندي', 99),
('IN', 'India', 'الهند', 'Indian', 'هندي', 100),
('IM', 'Isle of Man', 'جزيرة مان', 'Manx', 'ماني', 101),
('ID', 'Indonesia', 'أندونيسيا', 'Indonesian', 'أندونيسيي', 102),
('IR', 'Iran', 'إيران', 'Iranian', 'إيراني', 103),
('IQ', 'Iraq', 'العراق', 'Iraqi', 'عراقي', 104),
('IE', 'Ireland', 'إيرلندا', 'Irish', 'إيرلندي', 105),
('IL', 'Israel', 'إسرائيل', 'Israeli', 'إسرائيلي', 106),
('IT', 'Italy', 'إيطاليا', 'Italian', 'إيطالي', 107),
('CI', 'Ivory Coast', 'ساحل العاج', 'Ivory Coastian', 'ساحل العاج', 108),
('JE', 'Jersey', 'جيرزي', 'Jersian', 'جيرزي', 109),
('JM', 'Jamaica', 'جمايكا', 'Jamaican', 'جمايكي', 110),
('JP', 'Japan', 'اليابان', 'Japanese', 'ياباني', 111),
('JO', 'Jordan', 'الأردن', 'Jordanian', 'أردني', 112),
('KZ', 'Kazakhstan', 'كازاخستان', 'Kazakh', 'كازاخستاني', 113),
('KE', 'Kenya', 'كينيا', 'Kenyan', 'كيني', 114),
('KI', 'Kiribati', 'كيريباتي', 'I-Kiribati', 'كيريباتي', 115),
('KP', 'Korea(North Korea)', 'كوريا الشمالية', 'North Korean', 'كوري', 116),
('KR', 'Korea(South Korea)', 'كوريا الجنوبية', 'South Korean', 'كوري', 117),
('XK', 'Kosovo', 'كوسوفو', 'Kosovar', 'كوسيفي', 118),
('KW', 'Kuwait', 'الكويت', 'Kuwaiti', 'كويتي', 119),
('KG', 'Kyrgyzstan', 'قيرغيزستان', 'Kyrgyzstani', 'قيرغيزستاني', 120),
('LA', 'Lao PDR', 'لاوس', 'Laotian', 'لاوسي', 121),
('LV', 'Latvia', 'لاتفيا', 'Latvian', 'لاتيفي', 122),
('LB', 'Lebanon', 'لبنان', 'Lebanese', 'لبناني', 123),
('LS', 'Lesotho', 'ليسوتو', 'Basotho', 'ليوسيتي', 124),
('LR', 'Liberia', 'ليبيريا', 'Liberian', 'ليبيري', 125),
('LY', 'Libya', 'ليبيا', 'Libyan', 'ليبي', 126),
('LI', 'Liechtenstein', 'ليختنشتين', 'Liechtenstein', 'ليختنشتيني', 127),
('LT', 'Lithuania', 'لتوانيا', 'Lithuanian', 'لتوانيي', 128),
('LU', 'Luxembourg', 'لوكسمبورغ', 'Luxembourger', 'لوكسمبورغي', 129),
('LK', 'Sri Lanka', 'سريلانكا', 'Sri Lankian', 'سريلانكي', 130),
('MO', 'Macau', 'ماكاو', 'Macanese', 'ماكاوي', 131),
('MK', 'Macedonia', 'مقدونيا', 'Macedonian', 'مقدوني', 132),
('MG', 'Madagascar', 'مدغشقر', 'Malagasy', 'مدغشقري', 133),
('MW', 'Malawi', 'مالاوي', 'Malawian', 'مالاوي', 134),
('MY', 'Malaysia', 'ماليزيا', 'Malaysian', 'ماليزي', 135),
('MV', 'Maldives', 'المالديف', 'Maldivian', 'مالديفي', 136),
('ML', 'Mali', 'مالي', 'Malian', 'مالي', 137),
('MT', 'Malta', 'مالطا', 'Maltese', 'مالطي', 138),
('MH', 'Marshall Islands', 'جزر مارشال', 'Marshallese', 'مارشالي', 139),
('MQ', 'Martinique', 'مارتينيك', 'Martiniquais', 'مارتينيكي', 140),
('MR', 'Mauritania', 'موريتانيا', 'Mauritanian', 'موريتانيي', 141),
('MU', 'Mauritius', 'موريشيوس', 'Mauritian', 'موريشيوسي', 142),
('YT', 'Mayotte', 'مايوت', 'Mahoran', 'مايوتي', 143),
('MX', 'Mexico', 'المكسيك', 'Mexican', 'مكسيكي', 144),
('FM', 'Micronesia', 'مايكرونيزيا', 'Micronesian', 'مايكرونيزيي', 145),
('MD', 'Moldova', 'مولدافيا', 'Moldovan', 'مولديفي', 146),
('MC', 'Monaco', 'موناكو', 'Monacan', 'مونيكي', 147),
('MN', 'Mongolia', 'منغوليا', 'Mongolian', 'منغولي', 148),
('ME', 'Montenegro', 'الجبل الأسود', 'Montenegrin', 'الجبل الأسود', 149),
('MS', 'Montserrat', 'مونتسيرات', 'Montserratian', 'مونتسيراتي', 150),
('MA', 'Morocco', 'المغرب', 'Moroccan', 'مغربي', 151),
('MZ', 'Mozambique', 'موزمبيق', 'Mozambican', 'موزمبيقي', 152),
('MM', 'Myanmar', 'ميانمار', 'Myanmarian', 'ميانماري', 153),
('NA', 'Namibia', 'ناميبيا', 'Namibian', 'ناميبي', 154),
('NR', 'Nauru', 'نورو', 'Nauruan', 'نوري', 155),
('NP', 'Nepal', 'نيبال', 'Nepalese', 'نيبالي', 156),
('NL', 'Netherlands', 'هولندا', 'Dutch', 'هولندي', 157),
('AN', 'Netherlands Antilles', 'جزر الأنتيل الهولندي', 'Dutch Antilier', 'هولندي', 158),
('NC', 'New Caledonia', 'كاليدونيا الجديدة', 'New Caledonian', 'كاليدوني', 159),
('NZ', 'New Zealand', 'نيوزيلندا', 'New Zealander', 'نيوزيلندي', 160),
('NI', 'Nicaragua', 'نيكاراجوا', 'Nicaraguan', 'نيكاراجوي', 161),
('NE', 'Niger', 'النيجر', 'Nigerien', 'نيجيري', 162),
('NG', 'Nigeria', 'نيجيريا', 'Nigerian', 'نيجيري', 163),
('NU', 'Niue', 'ني', 'Niuean', 'ني', 164),
('NF', 'Norfolk Island', 'جزيرة نورفولك', 'Norfolk Islander', 'نورفوليكي', 165),
('MP', 'Northern Mariana Islands', 'جزر ماريانا الشمالية', 'Northern Marianan', 'ماريني', 166),
('NO', 'Norway', 'النرويج', 'Norwegian', 'نرويجي', 167),
('OM', 'Oman', 'عمان', 'Omani', 'عماني', 168),
('PK', 'Pakistan', 'باكستان', 'Pakistani', 'باكستاني', 169),
('PW', 'Palau', 'بالاو', 'Palauan', 'بالاوي', 170),
('PS', 'Palestine', 'فلسطين', 'Palestinian', 'فلسطيني', 171),
('PA', 'Panama', 'بنما', 'Panamanian', 'بنمي', 172),
('PG', 'Papua New Guinea', 'بابوا غينيا الجديدة', 'Papua New Guinean', 'بابوي', 173),
('PY', 'Paraguay', 'باراغواي', 'Paraguayan', 'بارغاوي', 174),
('PE', 'Peru', 'بيرو', 'Peruvian', 'بيري', 175),
('PH', 'Philippines', 'الفليبين', 'Filipino', 'فلبيني', 176),
('PN', 'Pitcairn', 'بيتكيرن', 'Pitcairn Islander', 'بيتكيرني', 177),
('PL', 'Poland', 'بولونيا', 'Polish', 'بوليني', 178),
('PT', 'Portugal', 'البرتغال', 'Portuguese', 'برتغالي', 179),
('PR', 'Puerto Rico', 'بورتو ريكو', 'Puerto Rican', 'بورتي', 180),
('QA', 'Qatar', 'قطر', 'Qatari', 'قطري', 181),
('RE', 'Reunion Island', 'ريونيون', 'Reunionese', 'ريونيوني', 182),
('RO', 'Romania', 'رومانيا', 'Romanian', 'روماني', 183),
('RU', 'Russian', 'روسيا', 'Russian', 'روسي', 184),
('RW', 'Rwanda', 'رواندا', 'Rwandan', 'رواندا', 185),
('KN', 'Saint Kitts and Nevis', 'سانت كيتس ونيفس,', 'Kittitian/Nevisian', 'سانت كيتس ونيفس', 186),
('MF', 'Saint Martin (French part)', 'ساينت مارتن فرنسي', 'St. Martian(French)', 'ساينت مارتني فرنسي', 187),
('SX', 'Sint Maarten (Dutch part)', 'ساينت مارتن هولندي', 'St. Martian(Dutch)', 'ساينت مارتني هولندي', 188),
('LC', 'Saint Pierre and Miquelon', 'سان بيير وميكلون', 'St. Pierre and Miquelon', 'سان بيير وميكلوني', 189),
('VC', 'Saint Vincent and the Grenadines', 'سانت فنسنت وجزر غرينادين', 'Saint Vincent and the Grenadines', 'سانت فنسنت وجزر غرينادين', 190),
('WS', 'Samoa', 'ساموا', 'Samoan', 'ساموي', 191),
('SM', 'San Marino', 'سان مارينو', 'Sammarinese', 'ماريني', 192),
('ST', 'Sao Tome and Principe', 'ساو تومي وبرينسيبي', 'Sao Tomean', 'ساو تومي وبرينسيبي', 193),
('SA', 'Saudi Arabia', 'المملكة العربية السعودية', 'Saudi', 'سعودي', 194),
('SN', 'Senegal', 'السنغال', 'Senegalese', 'سنغالي', 195),
('RS', 'Serbia', 'صربيا', 'Serbian', 'صربي', 196),
('SC', 'Seychelles', 'سيشيل', 'Seychellois', 'سيشيلي', 197),
('SL', 'Sierra Leone', 'سيراليون', 'Sierra Leonean', 'سيراليوني', 198),
('SG', 'Singapore', 'سنغافورة', 'Singaporean', 'سنغافوري', 199),
('SK', 'Slovakia', 'سلوفاكيا', 'Slovak', 'سولفاكي', 200),
('SI', 'Slovenia', 'سلوفينيا', 'Slovenian', 'سولفيني', 201),
('SB', 'Solomon Islands', 'جزر سليمان', 'Solomon Island', 'جزر سليمان', 202),
('SO', 'Somalia', 'الصومال', 'Somali', 'صومالي', 203),
('ZA', 'South Africa', 'جنوب أفريقيا', 'South African', 'أفريقي', 204),
('GS', 'South Georgia and the South Sandwich', 'المنطقة القطبية الجنوبية', 'South Georgia and the South Sandwich', 'لمنطقة القطبية الجنوبية', 205),
('SS', 'South Sudan', 'السودان الجنوبي', 'South Sudanese', 'سوادني جنوبي', 206),
('ES', 'Spain', 'إسبانيا', 'Spanish', 'إسباني', 207),
('SH', 'Saint Helena', 'سانت هيلانة', 'St. Helenian', 'هيلاني', 208),
('SD', 'Sudan', 'السودان', 'Sudanese', 'سوداني', 209),
('SR', 'Suriname', 'سورينام', 'Surinamese', 'سورينامي', 210),
('SJ', 'Svalbard and Jan Mayen', 'سفالبارد ويان ماين', 'Svalbardian/Jan Mayenian', 'سفالبارد ويان ماين', 211),
('SZ', 'Swaziland', 'سوازيلند', 'Swazi', 'سوازيلندي', 212),
('SE', 'Sweden', 'السويد', 'Swedish', 'سويدي', 213),
('CH', 'Switzerland', 'سويسرا', 'Swiss', 'سويسري', 214),
('SY', 'Syria', 'سوريا', 'Syrian', 'سوري', 215),
('TW', 'Taiwan', 'تايوان', 'Taiwanese', 'تايواني', 216),
('TJ', 'Tajikistan', 'طاجيكستان', 'Tajikistani', 'طاجيكستاني', 217),
('TZ', 'Tanzania', 'تنزانيا', 'Tanzanian', 'تنزانيي', 218),
('TH', 'Thailand', 'تايلندا', 'Thai', 'تايلندي', 219),
('TL', 'Timor-Leste', 'تيمور الشرقية', 'Timor-Lestian', 'تيموري', 220),
('TG', 'Togo', 'توغو', 'Togolese', 'توغي', 221),
('TK', 'Tokelau', 'توكيلاو', 'Tokelaian', 'توكيلاوي', 222),
('TO', 'Tonga', 'تونغا', 'Tongan', 'تونغي', 223),
('TT', 'Trinidad and Tobago', 'ترينيداد وتوباغو', 'Trinidadian/Tobagonian', 'ترينيداد وتوباغو', 224),
('TN', 'Tunisia', 'تونس', 'Tunisian', 'تونسي', 225),
('TR', 'Turkey', 'تركيا', 'Turkish', 'تركي', 226),
('TM', 'Turkmenistan', 'تركمانستان', 'Turkmen', 'تركمانستاني', 227),
('TC', 'Turks and Caicos Islands', 'جزر توركس وكايكوس', 'Turks and Caicos Islands', 'جزر توركس وكايكوس', 228),
('TV', 'Tuvalu', 'توفالو', 'Tuvaluan', 'توفالي', 229),
('UG', 'Uganda', 'أوغندا', 'Ugandan', 'أوغندي', 230),
('UA', 'Ukraine', 'أوكرانيا', 'Ukrainian', 'أوكراني', 231),
('AE', 'United Arab Emirates', 'الإمارات العربية المتحدة', 'Emirati', 'إماراتي', 232),
('GB', 'United Kingdom', 'المملكة المتحدة', 'British', 'بريطاني', 233),
('US', 'United States', 'الولايات المتحدة', 'American', 'أمريكي', 234),
('UM', 'US Minor Outlying Islands', 'قائمة الولايات والمناطق الأمريكية', 'US Minor Outlying Islander', 'أمريكي', 235),
('UY', 'Uruguay', 'أورغواي', 'Uruguayan', 'أورغواي', 236),
('UZ', 'Uzbekistan', 'أوزباكستان', 'Uzbek', 'أوزباكستاني', 237),
('VU', 'Vanuatu', 'فانواتو', 'Vanuatuan', 'فانواتي', 238),
('VE', 'Venezuela', 'فنزويلا', 'Venezuelan', 'فنزويلي', 239),
('VN', 'Vietnam', 'فيتنام', 'Vietnamese', 'فيتنامي', 240),
('VI', 'Virgin Islands (U.S.)', 'الجزر العذراء الأمريكي', 'American Virgin Islander', 'أمريكي', 241),
('VA', 'Vatican City', 'فنزويلا', 'Vatican', 'فاتيكاني', 242),
('WF', 'Wallis and Futuna Islands', 'والس وفوتونا', 'Wallisian/Futunan', 'فوتوني', 243),
('EH', 'Western Sahara', 'الصحراء الغربية', 'Sahrawian', 'صحراوي', 244),
('YE', 'Yemen', 'اليمن', 'Yemeni', 'يمني', 245),
('ZM', 'Zambia', 'زامبيا', 'Zambian', 'زامبياني', 246),
('ZW', 'Zimbabwe', 'زمبابوي', 'Zimbabwean', 'زمبابوي', 247),
('', 'Displaced tribes', 'قبائل نازجة', 'Displaced tribes', 'قبائل نازجة', 248),
('', 'without', 'بدون', 'without', 'بدون', 249),
('', 'resident', 'مقيم', 'resident', 'مقيم', 250);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_ID` int(11) NOT NULL,
  `payment_date` date NOT NULL,
  `invoice_ID` int(11) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `payments_type` varchar(255) NOT NULL,
  `Details` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `payments_type`
--

CREATE TABLE `payments_type` (
  `ID` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_ID` int(11) NOT NULL,
  `stop` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `payments_type`
--

INSERT INTO `payments_type` (`ID`, `name`, `date`, `user_ID`, `stop`) VALUES
(3, 'كاش', '2023-01-15 19:57:14', 1, 1),
(4, 'تحويل بنكي', '2023-01-15 19:57:33', 1, 1),
(5, 'شيك بنكي', '2023-01-15 19:57:43', 1, 1),
(6, 'نقاط البيع', '2023-01-15 19:57:56', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `power`
--

CREATE TABLE `power` (
  `IDs` int(11) NOT NULL,
  `Field_value` varchar(255) DEFAULT NULL,
  `scor` int(11) DEFAULT NULL,
  `type` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `ID` int(11) NOT NULL,
  `name` varchar(255) DEFAULT '',
  `mobile` varchar(11) DEFAULT '0',
  `email` varchar(255) DEFAULT '0',
  `username` varchar(255) NOT NULL DEFAULT '',
  `password` varchar(255) NOT NULL DEFAULT '',
  `Branches` int(11) DEFAULT '0',
  `acount_type` int(11) DEFAULT '0',
  `image` varchar(255) DEFAULT NULL,
  `stop` int(11) DEFAULT '0',
  `Activation` int(11) NOT NULL,
  `cou` int(11) NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`ID`, `name`, `mobile`, `email`, `username`, `password`, `Branches`, `acount_type`, `image`, `stop`, `Activation`, `cou`) VALUES
(1, 'Administrator', '0551397179', 'aaaaa@ddsds.dsds', 'admin', 'admin', 1, 1, '', 0, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_button`
--

CREATE TABLE `user_button` (
  `username` int(25) NOT NULL,
  `ID` int(11) NOT NULL,
  `n1` varchar(255) NOT NULL,
  `n2` int(11) NOT NULL,
  `n3` int(11) NOT NULL,
  `n4` int(11) NOT NULL,
  `n5` int(11) NOT NULL,
  `n6` int(11) NOT NULL,
  `n7` int(11) NOT NULL,
  `n8` int(11) NOT NULL,
  `n9` int(11) NOT NULL,
  `n10` int(11) NOT NULL,
  `n11` int(11) NOT NULL,
  `n12` int(11) NOT NULL,
  `n13` int(11) NOT NULL,
  `n14` int(11) NOT NULL,
  `n15` int(11) NOT NULL,
  `n16` int(11) NOT NULL,
  `n17` int(11) NOT NULL,
  `n18` int(11) NOT NULL,
  `n19` int(11) NOT NULL,
  `n20` int(11) NOT NULL,
  `n21` int(11) NOT NULL,
  `n22` int(11) NOT NULL,
  `n23` int(11) NOT NULL,
  `n24` int(11) NOT NULL,
  `n25` int(11) NOT NULL,
  `n26` int(11) NOT NULL,
  `n27` int(11) NOT NULL,
  `n28` int(11) NOT NULL,
  `n29` int(11) NOT NULL,
  `n30` int(11) NOT NULL,
  `n31` int(11) NOT NULL,
  `n32` int(11) NOT NULL,
  `n33` int(11) NOT NULL,
  `n34` int(11) NOT NULL,
  `n35` int(11) NOT NULL,
  `n36` int(11) NOT NULL,
  `n37` int(11) NOT NULL,
  `n38` int(11) NOT NULL,
  `n39` int(11) NOT NULL,
  `n40` int(11) NOT NULL,
  `n41` int(11) NOT NULL,
  `n42` int(11) NOT NULL,
  `n43` int(11) NOT NULL,
  `n44` int(11) NOT NULL,
  `n45` int(11) NOT NULL,
  `n46` int(11) NOT NULL,
  `n47` int(11) NOT NULL,
  `n48` int(11) NOT NULL,
  `n49` int(11) NOT NULL,
  `n50` int(11) NOT NULL,
  `n51` int(11) NOT NULL,
  `n52` int(11) NOT NULL,
  `n53` int(11) NOT NULL,
  `n54` int(11) NOT NULL,
  `n55` int(11) NOT NULL,
  `n56` int(11) NOT NULL,
  `n57` int(11) NOT NULL,
  `n58` int(11) NOT NULL,
  `n59` int(11) NOT NULL,
  `n60` int(11) NOT NULL,
  `n61` int(11) NOT NULL,
  `n62` int(11) NOT NULL,
  `n63` int(11) NOT NULL,
  `n64` int(11) NOT NULL,
  `n65` int(11) NOT NULL,
  `n66` int(11) NOT NULL,
  `n67` int(11) NOT NULL,
  `n68` int(11) NOT NULL,
  `n69` int(11) NOT NULL,
  `n70` int(11) NOT NULL,
  `n71` int(11) NOT NULL,
  `n72` int(11) NOT NULL,
  `n73` int(11) NOT NULL,
  `n74` int(11) NOT NULL,
  `n75` int(11) NOT NULL,
  `n76` int(11) NOT NULL,
  `n77` int(11) NOT NULL,
  `n78` int(11) NOT NULL,
  `n79` int(11) NOT NULL,
  `n80` int(11) NOT NULL,
  `n81` int(11) NOT NULL,
  `n82` int(11) NOT NULL,
  `n83` int(11) NOT NULL,
  `n84` int(11) NOT NULL,
  `n85` int(11) NOT NULL,
  `n86` int(11) NOT NULL,
  `n87` int(11) NOT NULL,
  `n88` int(11) NOT NULL,
  `n89` int(11) NOT NULL,
  `n90` int(11) NOT NULL,
  `n91` int(11) NOT NULL,
  `n92` int(11) NOT NULL,
  `n93` int(11) NOT NULL,
  `n94` int(11) NOT NULL,
  `n95` int(11) NOT NULL,
  `n96` int(11) NOT NULL,
  `n97` int(11) NOT NULL,
  `n98` int(11) NOT NULL,
  `n99` int(11) NOT NULL,
  `n100` int(11) NOT NULL,
  `n101` int(11) NOT NULL,
  `n102` int(11) NOT NULL,
  `n103` int(11) NOT NULL,
  `n104` int(11) NOT NULL,
  `n105` int(11) NOT NULL,
  `n106` int(11) NOT NULL,
  `n107` int(11) NOT NULL,
  `n108` int(11) NOT NULL,
  `n109` int(11) NOT NULL,
  `n110` int(11) NOT NULL,
  `n111` int(11) NOT NULL,
  `n112` int(11) NOT NULL,
  `n113` int(11) NOT NULL,
  `n114` int(11) NOT NULL,
  `n115` int(11) NOT NULL,
  `n116` int(11) NOT NULL,
  `n117` int(11) NOT NULL,
  `n118` int(11) NOT NULL,
  `n119` int(11) NOT NULL,
  `n120` int(11) NOT NULL,
  `n121` int(11) NOT NULL,
  `n122` int(11) NOT NULL,
  `n123` int(11) NOT NULL,
  `n124` int(11) NOT NULL,
  `n125` int(11) NOT NULL,
  `n126` int(11) NOT NULL,
  `n127` int(11) NOT NULL,
  `n128` int(11) NOT NULL,
  `n129` int(11) NOT NULL,
  `n130` int(11) NOT NULL,
  `n131` int(11) NOT NULL,
  `n132` int(11) NOT NULL,
  `n133` int(11) NOT NULL,
  `n134` int(11) NOT NULL,
  `n135` int(11) NOT NULL,
  `n136` int(11) NOT NULL,
  `n137` int(11) NOT NULL,
  `n138` int(11) NOT NULL,
  `n139` int(11) NOT NULL,
  `n140` int(11) NOT NULL,
  `n141` int(11) NOT NULL,
  `n142` int(11) NOT NULL,
  `n143` int(11) NOT NULL,
  `n144` int(11) NOT NULL,
  `n145` int(11) NOT NULL,
  `n146` int(11) NOT NULL,
  `n147` int(11) NOT NULL,
  `n148` int(11) NOT NULL,
  `n149` int(11) NOT NULL,
  `n150` int(11) NOT NULL,
  `n151` int(11) NOT NULL,
  `n152` int(11) NOT NULL,
  `n153` int(11) NOT NULL,
  `n154` int(11) NOT NULL,
  `n155` int(11) NOT NULL,
  `n156` int(11) NOT NULL,
  `n157` int(11) NOT NULL,
  `n158` int(11) NOT NULL,
  `n159` int(11) NOT NULL,
  `n160` int(11) NOT NULL,
  `n200` int(11) NOT NULL,
  `n201` int(11) NOT NULL,
  `n202` int(11) NOT NULL,
  `n203` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user_button`
--

INSERT INTO `user_button` (`username`, `ID`, `n1`, `n2`, `n3`, `n4`, `n5`, `n6`, `n7`, `n8`, `n9`, `n10`, `n11`, `n12`, `n13`, `n14`, `n15`, `n16`, `n17`, `n18`, `n19`, `n20`, `n21`, `n22`, `n23`, `n24`, `n25`, `n26`, `n27`, `n28`, `n29`, `n30`, `n31`, `n32`, `n33`, `n34`, `n35`, `n36`, `n37`, `n38`, `n39`, `n40`, `n41`, `n42`, `n43`, `n44`, `n45`, `n46`, `n47`, `n48`, `n49`, `n50`, `n51`, `n52`, `n53`, `n54`, `n55`, `n56`, `n57`, `n58`, `n59`, `n60`, `n61`, `n62`, `n63`, `n64`, `n65`, `n66`, `n67`, `n68`, `n69`, `n70`, `n71`, `n72`, `n73`, `n74`, `n75`, `n76`, `n77`, `n78`, `n79`, `n80`, `n81`, `n82`, `n83`, `n84`, `n85`, `n86`, `n87`, `n88`, `n89`, `n90`, `n91`, `n92`, `n93`, `n94`, `n95`, `n96`, `n97`, `n98`, `n99`, `n100`, `n101`, `n102`, `n103`, `n104`, `n105`, `n106`, `n107`, `n108`, `n109`, `n110`, `n111`, `n112`, `n113`, `n114`, `n115`, `n116`, `n117`, `n118`, `n119`, `n120`, `n121`, `n122`, `n123`, `n124`, `n125`, `n126`, `n127`, `n128`, `n129`, `n130`, `n131`, `n132`, `n133`, `n134`, `n135`, `n136`, `n137`, `n138`, `n139`, `n140`, `n141`, `n142`, `n143`, `n144`, `n145`, `n146`, `n147`, `n148`, `n149`, `n150`, `n151`, `n152`, `n153`, `n154`, `n155`, `n156`, `n157`, `n158`, `n159`, `n160`, `n200`, `n201`, `n202`, `n203`) VALUES
(1, 2, '4', 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_login`
--

CREATE TABLE `user_login` (
  `ID` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user_login`
--

INSERT INTO `user_login` (`ID`, `username`, `date`, `time`) VALUES
(1617, 'admin', '0000-00-00', '11:54:40'),
(1616, 'admin', '2022-05-29', '11:53:16'),
(1632, 'admin', '2022-05-31', '05:22:39'),
(1733, 'admin', '2022-06-01', '02:27:31'),
(1805, 'Admin', '2022-06-03', '02:33:11'),
(1806, 'admin', '2022-06-06', '12:59:06'),
(1809, 'admin', '2022-06-07', '03:56:45'),
(1834, 'admin', '2022-06-11', '09:05:38'),
(1837, 'admin', '2022-06-14', '09:12:56'),
(1861, 'admin', '2022-06-16', '10:50:14'),
(1865, 'admin', '2022-06-19', '08:08:31'),
(1967, 'admin', '2022-06-20', '02:38:41'),
(2183, 'admin', '2022-06-22', '00:47:32'),
(2201, 'admin', '2022-06-25', '10:41:35'),
(2202, 'admin', '2022-07-04', '11:51:50'),
(2467, 'admin', '2022-07-05', '03:35:48'),
(2503, 'admin', '2022-07-08', '11:18:31'),
(2796, 'admin', '2022-07-10', '10:29:33'),
(2818, 'admin', '2022-07-14', '09:47:37'),
(2857, 'admin', '2022-07-19', '05:04:13'),
(2987, 'admin', '2022-07-20', '02:32:00'),
(3251, 'admin', '2022-07-21', '10:57:09'),
(3310, 'admin', '2022-07-31', '10:45:33'),
(3488, 'admin', '2022-08-01', '11:12:29'),
(3810, 'admin', '2022-08-02', '10:17:47'),
(3969, 'admin', '2022-08-03', '10:46:07'),
(3979, 'admin', '2022-08-04', '01:21:29'),
(4017, 'admin', '2022-08-05', '07:07:32'),
(4031, 'admin', '2022-08-10', '10:55:17'),
(4237, 'admin', '2022-08-11', '10:41:56'),
(4661, 'admin', '2022-08-12', '13:05:51'),
(4666, 'admin', '2022-08-13', '08:15:21'),
(4746, 'admin', '2022-08-14', '10:36:58'),
(4871, 'admin', '2022-08-15', '07:18:58'),
(4886, 'admin', '2022-08-17', '04:00:19'),
(4887, 'admin', '2023-01-01', '21:25:41'),
(4888, 'admin', '2023-01-07', '11:48:14'),
(4889, 'admin', '2023-01-09', '21:28:34'),
(4890, 'admin', '2023-01-11', '20:31:04'),
(4891, 'admin', '2023-01-12', '12:02:19'),
(4892, 'admin', '2023-01-14', '16:34:02'),
(4893, 'admin', '2023-01-15', '09:54:13'),
(4894, 'admin', '2023-01-16', '23:23:11'),
(5016, 'admin', '2023-01-17', '00:42:43'),
(3059, 'shmoo alseha', '2022-07-20', '10:03:54'),
(2804, 'SULTAN', '2022-07-10', '10:32:20'),
(1796, 'سلطان', '2022-06-01', '02:48:31'),
(1690, 'نجوى', '2022-05-31', '13:26:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attachment`
--
ALTER TABLE `attachment`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`Branches_ID`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `contract_attachments`
--
ALTER TABLE `contract_attachments`
  ADD PRIMARY KEY (`attachments_ID`);

--
-- Indexes for table `contract_notes`
--
ALTER TABLE `contract_notes`
  ADD PRIMARY KEY (`notes_ID`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_ID`);

--
-- Indexes for table `exchange_item`
--
ALTER TABLE `exchange_item`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `inbox`
--
ALTER TABLE `inbox`
  ADD PRIMARY KEY (`msg_ID`);

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`invoice_ID`);

--
-- Indexes for table `nationality`
--
ALTER TABLE `nationality`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_ID`);

--
-- Indexes for table `payments_type`
--
ALTER TABLE `payments_type`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `power`
--
ALTER TABLE `power`
  ADD PRIMARY KEY (`IDs`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`username`),
  ADD UNIQUE KEY `ID` (`ID`),
  ADD KEY `ID_2` (`ID`);

--
-- Indexes for table `user_button`
--
ALTER TABLE `user_button`
  ADD PRIMARY KEY (`username`),
  ADD KEY `ID` (`ID`);

--
-- Indexes for table `user_login`
--
ALTER TABLE `user_login`
  ADD PRIMARY KEY (`username`,`date`),
  ADD UNIQUE KEY `ID` (`ID`),
  ADD KEY `ID_2` (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attachment`
--
ALTER TABLE `attachment`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `Branches_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `contract_attachments`
--
ALTER TABLE `contract_attachments`
  MODIFY `attachments_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `contract_notes`
--
ALTER TABLE `contract_notes`
  MODIFY `notes_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customer_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=166;
--
-- AUTO_INCREMENT for table `exchange_item`
--
ALTER TABLE `exchange_item`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;
--
-- AUTO_INCREMENT for table `inbox`
--
ALTER TABLE `inbox`
  MODIFY `msg_ID` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `invoice`
--
ALTER TABLE `invoice`
  MODIFY `invoice_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;
--
-- AUTO_INCREMENT for table `nationality`
--
ALTER TABLE `nationality`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=251;
--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;
--
-- AUTO_INCREMENT for table `payments_type`
--
ALTER TABLE `payments_type`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `power`
--
ALTER TABLE `power`
  MODIFY `IDs` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=166;
--
-- AUTO_INCREMENT for table `user_button`
--
ALTER TABLE `user_button`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
--
-- AUTO_INCREMENT for table `user_login`
--
ALTER TABLE `user_login`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5076;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
