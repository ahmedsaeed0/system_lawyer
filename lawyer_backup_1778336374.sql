

CREATE TABLE `attachment` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `msg_ID` int NOT NULL DEFAULT '0',
  `Attachment` varchar(255) NOT NULL,
  `extension` varchar(255) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;




CREATE TABLE `branches` (
  `Branches_ID` int NOT NULL AUTO_INCREMENT,
  `Branches_name` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_ID` int NOT NULL,
  `stop` int NOT NULL,
  PRIMARY KEY (`Branches_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;

INSERT INTO branches VALUES("1","الادارة الرئيسية","2022-05-12 10:38:46","1","1");



CREATE TABLE `category` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_ID` int NOT NULL,
  `stop` int NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;

INSERT INTO category VALUES("1","مدعي","2022-07-05 08:21:33","1","1");
INSERT INTO category VALUES("2","مدعى عليه","2022-07-05 08:22:25","1","1");



CREATE TABLE `col_table` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `col1` int NOT NULL DEFAULT '1',
  `col2` int NOT NULL DEFAULT '1',
  `col3` int NOT NULL DEFAULT '1',
  `col4` int NOT NULL DEFAULT '1',
  `col5` int NOT NULL DEFAULT '1',
  `col6` int NOT NULL DEFAULT '1',
  `col7` int NOT NULL DEFAULT '1',
  `col8` int NOT NULL DEFAULT '1',
  `col9` int NOT NULL DEFAULT '1',
  `col10` int NOT NULL DEFAULT '1',
  `col11` int NOT NULL DEFAULT '1',
  `col12` int NOT NULL DEFAULT '1',
  `col13` int NOT NULL DEFAULT '1',
  `col14` int NOT NULL DEFAULT '1',
  `col15` int NOT NULL DEFAULT '1',
  `col16` int NOT NULL DEFAULT '1',
  `col17` int NOT NULL DEFAULT '1',
  `col18` int NOT NULL DEFAULT '1',
  `col19` int NOT NULL DEFAULT '1',
  `col20` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;

INSERT INTO col_table VALUES("1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1","1");



CREATE TABLE `contract_attachments` (
  `attachments_ID` int NOT NULL AUTO_INCREMENT,
  `attachments_date` date NOT NULL,
  `invoice_ID` int NOT NULL,
  `attachments_title` varchar(255) NOT NULL,
  `attachments_file` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_ID` int NOT NULL,
  PRIMARY KEY (`attachments_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3;




CREATE TABLE `contract_notes` (
  `notes_ID` int NOT NULL AUTO_INCREMENT,
  `notes_date` date NOT NULL,
  `invoice_ID` int NOT NULL,
  `notes_title` text NOT NULL,
  `notes_file` varchar(255) NOT NULL,
  `show_client` int NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_ID` int NOT NULL,
  PRIMARY KEY (`notes_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3;




CREATE TABLE `customer` (
  `customer_ID` int NOT NULL AUTO_INCREMENT,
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
  `user_ID` int NOT NULL,
  `weight` varchar(255) NOT NULL,
  `height` varchar(255) NOT NULL,
  `Branches` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`customer_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=166 DEFAULT CHARSET=utf8mb3;




CREATE TABLE `exchange_item` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_ID` int NOT NULL,
  `stop` int NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3;

INSERT INTO exchange_item VALUES("1","ضيافة","2023-01-16 22:55:33","1","1");
INSERT INTO exchange_item VALUES("2","رواتب","2023-01-16 22:55:43","1","1");



CREATE TABLE `expenses` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `exchange_date` date NOT NULL,
  `exchange_amount` varchar(255) NOT NULL,
  `exchange_item` varchar(255) NOT NULL,
  `exchange_notes` text NOT NULL,
  `exchange_type` varchar(255) NOT NULL,
  `attachments_file` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_ID` int NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=89 DEFAULT CHARSET=utf8mb3;




CREATE TABLE `inbox` (
  `msg_ID` int NOT NULL AUTO_INCREMENT,
  `Sender` int DEFAULT '0',
  `Recepion` int DEFAULT '0',
  `address` varchar(255) DEFAULT NULL,
  `message` longtext,
  `date` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `msg_read` int DEFAULT '0',
  `time` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `msg_delete` int DEFAULT '0',
  `send_delete` int DEFAULT '0',
  `Attachment` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`msg_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;




CREATE TABLE `invoice` (
  `invoice_ID` int NOT NULL AUTO_INCREMENT,
  `customer_ID` int NOT NULL,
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
  `promissory_note` int NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_ID` int NOT NULL,
  `Approval` int NOT NULL,
  `Discount` int NOT NULL,
  `com` int NOT NULL,
  PRIMARY KEY (`invoice_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=80 DEFAULT CHARSET=utf8mb3;




CREATE TABLE `mainapp_city` (
  `id` int NOT NULL AUTO_INCREMENT,
  `zone_id` int NOT NULL DEFAULT '1',
  `designation` varchar(255) NOT NULL,
  `pub_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NULL DEFAULT NULL,
  `user_id` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;




CREATE TABLE `mainapp_country` (
  `id` int NOT NULL AUTO_INCREMENT,
  `designation` varchar(255) NOT NULL,
  `pub_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_id` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;




CREATE TABLE `mainapp_zone` (
  `id` int NOT NULL AUTO_INCREMENT,
  `country_id` int NOT NULL DEFAULT '1',
  `designation` varchar(255) NOT NULL,
  `pub_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` timestamp NULL DEFAULT NULL,
  `user_id` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;




CREATE TABLE `nationality` (
  `code` varchar(255) NOT NULL,
  `Country_ar` varchar(255) NOT NULL,
  `Country_en` varchar(255) NOT NULL,
  `Nationality_en` varchar(255) NOT NULL,
  `Nationality_ar` varchar(255) NOT NULL,
  `ID` int NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=251 DEFAULT CHARSET=utf8mb3;

INSERT INTO nationality VALUES("AF","Afghanistan","أفغانستان","Afghan","أفغانستاني","1");
INSERT INTO nationality VALUES("AL","Albania","ألبانيا","Albanian","ألباني","2");
INSERT INTO nationality VALUES("AX","Aland Islands","جزر آلاند","Aland Islander","آلاندي","3");
INSERT INTO nationality VALUES("DZ","Algeria","الجزائر","Algerian","جزائري","4");
INSERT INTO nationality VALUES("AS","American Samoa","ساموا-الأمريكي","American Samoan","أمريكي سامواني","5");
INSERT INTO nationality VALUES("AD","Andorra","أندورا","Andorran","أندوري","6");
INSERT INTO nationality VALUES("AO","Angola","أنغولا","Angolan","أنقولي","7");
INSERT INTO nationality VALUES("AI","Anguilla","أنغويلا","Anguillan","أنغويلي","8");
INSERT INTO nationality VALUES("AQ","Antarctica","أنتاركتيكا","Antarctican","أنتاركتيكي","9");
INSERT INTO nationality VALUES("AG","Antigua and Barbuda","أنتيغوا وبربودا","Antiguan","بربودي","10");
INSERT INTO nationality VALUES("AR","Argentina","الأرجنتين","Argentinian","أرجنتيني","11");
INSERT INTO nationality VALUES("AM","Armenia","أرمينيا","Armenian","أرميني","12");
INSERT INTO nationality VALUES("AW","Aruba","أروبه","Aruban","أوروبهيني","13");
INSERT INTO nationality VALUES("AU","Australia","أستراليا","Australian","أسترالي","14");
INSERT INTO nationality VALUES("AT","Austria","النمسا","Austrian","نمساوي","15");
INSERT INTO nationality VALUES("AZ","Azerbaijan","أذربيجان","Azerbaijani","أذربيجاني","16");
INSERT INTO nationality VALUES("BS","Bahamas","الباهاماس","Bahamian","باهاميسي","17");
INSERT INTO nationality VALUES("BH","Bahrain","البحرين","Bahraini","بحريني","18");
INSERT INTO nationality VALUES("BD","Bangladesh","بنغلاديش","Bangladeshi","بنغلاديشي","19");
INSERT INTO nationality VALUES("BB","Barbados","بربادوس","Barbadian","بربادوسي","20");
INSERT INTO nationality VALUES("BY","Belarus","روسيا البيضاء","Belarusian","روسي","21");
INSERT INTO nationality VALUES("BE","Belgium","بلجيكا","Belgian","بلجيكي","22");
INSERT INTO nationality VALUES("BZ","Belize","بيليز","Belizean","بيليزي","23");
INSERT INTO nationality VALUES("BJ","Benin","بنين","Beninese","بنيني","24");
INSERT INTO nationality VALUES("BL","Saint Barthelemy","سان بارتيلمي","Saint Barthelmian","سان بارتيلمي","25");
INSERT INTO nationality VALUES("BM","Bermuda","جزر برمودا","Bermudan","برمودي","26");
INSERT INTO nationality VALUES("BT","Bhutan","بوتان","Bhutanese","بوتاني","27");
INSERT INTO nationality VALUES("BO","Bolivia","بوليفيا","Bolivian","بوليفي","28");
INSERT INTO nationality VALUES("BA","Bosnia and Herzegovina","البوسنة و الهرسك","Bosnian / Herzegovinian","بوسني/هرسكي","29");
INSERT INTO nationality VALUES("BW","Botswana","بوتسوانا","Botswanan","بوتسواني","30");
INSERT INTO nationality VALUES("BV","Bouvet Island","جزيرة بوفيه","Bouvetian","بوفيهي","31");
INSERT INTO nationality VALUES("BR","Brazil","البرازيل","Brazilian","برازيلي","32");
INSERT INTO nationality VALUES("IO","British Indian Ocean Territory","إقليم المحيط الهندي البريطاني","British Indian Ocean Territory","إقليم المحيط الهندي البريطاني","33");
INSERT INTO nationality VALUES("BN","Brunei Darussalam","بروني","Bruneian","بروني","34");
INSERT INTO nationality VALUES("BG","Bulgaria","بلغاريا","Bulgarian","بلغاري","35");
INSERT INTO nationality VALUES("BF","Burkina Faso","بوركينا فاسو","Burkinabe","بوركيني","36");
INSERT INTO nationality VALUES("BI","Burundi","بوروندي","Burundian","بورونيدي","37");
INSERT INTO nationality VALUES("KH","Cambodia","كمبوديا","Cambodian","كمبودي","38");
INSERT INTO nationality VALUES("CM","Cameroon","كاميرون","Cameroonian","كاميروني","39");
INSERT INTO nationality VALUES("CA","Canada","كندا","Canadian","كندي","40");
INSERT INTO nationality VALUES("CV","Cape Verde","الرأس الأخضر","Cape Verdean","الرأس الأخضر","41");
INSERT INTO nationality VALUES("KY","Cayman Islands","جزر كايمان","Caymanian","كايماني","42");
INSERT INTO nationality VALUES("CF","Central African Republic","جمهورية أفريقيا الوسطى","Central African","أفريقي","43");
INSERT INTO nationality VALUES("TD","Chad","تشاد","Chadian","تشادي","44");
INSERT INTO nationality VALUES("CL","Chile","شيلي","Chilean","شيلي","45");
INSERT INTO nationality VALUES("CN","China","الصين","Chinese","صيني","46");
INSERT INTO nationality VALUES("CX","Christmas Island","جزيرة عيد الميلاد","Christmas Islander","جزيرة عيد الميلاد","47");
INSERT INTO nationality VALUES("CC","Cocos (Keeling) Islands","جزر كوكوس","Cocos Islander","جزر كوكوس","48");
INSERT INTO nationality VALUES("CO","Colombia","كولومبيا","Colombian","كولومبي","49");
INSERT INTO nationality VALUES("KM","Comoros","جزر القمر","Comorian","جزر القمر","50");
INSERT INTO nationality VALUES("CG","Congo","الكونغو","Congolese","كونغي","51");
INSERT INTO nationality VALUES("CK","Cook Islands","جزر كوك","Cook Islander","جزر كوك","52");
INSERT INTO nationality VALUES("CR","Costa Rica","كوستاريكا","Costa Rican","كوستاريكي","53");
INSERT INTO nationality VALUES("HR","Croatia","كرواتيا","Croatian","كوراتي","54");
INSERT INTO nationality VALUES("CU","Cuba","كوبا","Cuban","كوبي","55");
INSERT INTO nationality VALUES("CY","Cyprus","قبرص","Cypriot","قبرصي","56");
INSERT INTO nationality VALUES("CW","Curaçao","كوراساو","Curacian","كوراساوي","57");
INSERT INTO nationality VALUES("CZ","Czech Republic","الجمهورية التشيكية","Czech","تشيكي","58");
INSERT INTO nationality VALUES("DK","Denmark","الدانمارك","Danish","دنماركي","59");
INSERT INTO nationality VALUES("DJ","Djibouti","جيبوتي","Djiboutian","جيبوتي","60");
INSERT INTO nationality VALUES("DM","Dominica","دومينيكا","Dominican","دومينيكي","61");
INSERT INTO nationality VALUES("DO","Dominican Republic","الجمهورية الدومينيكية","Dominican","دومينيكي","62");
INSERT INTO nationality VALUES("EC","Ecuador","إكوادور","Ecuadorian","إكوادوري","63");
INSERT INTO nationality VALUES("EG","Egypt","مصر","Egyptian","مصري","64");
INSERT INTO nationality VALUES("SV","El Salvador","إلسلفادور","Salvadoran","سلفادوري","65");
INSERT INTO nationality VALUES("GQ","Equatorial Guinea","غينيا الاستوائي","Equatorial Guinean","غيني","66");
INSERT INTO nationality VALUES("ER","Eritrea","إريتريا","Eritrean","إريتيري","67");
INSERT INTO nationality VALUES("EE","Estonia","استونيا","Estonian","استوني","68");
INSERT INTO nationality VALUES("ET","Ethiopia","أثيوبيا","Ethiopian","أثيوبي","69");
INSERT INTO nationality VALUES("FK","Falkland Islands (Malvinas)","جزر فوكلاند","Falkland Islander","فوكلاندي","70");
INSERT INTO nationality VALUES("FO","Faroe Islands","جزر فارو","Faroese","جزر فارو","71");
INSERT INTO nationality VALUES("FJ","Fiji","فيجي","Fijian","فيجي","72");
INSERT INTO nationality VALUES("FI","Finland","فنلندا","Finnish","فنلندي","73");
INSERT INTO nationality VALUES("FR","France","فرنسا","French","فرنسي","74");
INSERT INTO nationality VALUES("GF","French Guiana","غويانا الفرنسية","French Guianese","غويانا الفرنسية","75");
INSERT INTO nationality VALUES("PF","French Polynesia","بولينيزيا الفرنسية","French Polynesian","بولينيزيي","76");
INSERT INTO nationality VALUES("TF","French Southern and Antarctic Lands","أراض فرنسية جنوبية وأنتارتيكية","French","أراض فرنسية جنوبية وأنتارتيكية","77");
INSERT INTO nationality VALUES("GA","Gabon","الغابون","Gabonese","غابوني","78");
INSERT INTO nationality VALUES("GM","Gambia","غامبيا","Gambian","غامبي","79");
INSERT INTO nationality VALUES("GE","Georgia","جيورجيا","Georgian","جيورجي","80");
INSERT INTO nationality VALUES("DE","Germany","ألمانيا","German","ألماني","81");
INSERT INTO nationality VALUES("GH","Ghana","غانا","Ghanaian","غاني","82");
INSERT INTO nationality VALUES("GI","Gibraltar","جبل طارق","Gibraltar","جبل طارق","83");
INSERT INTO nationality VALUES("GG","Guernsey","غيرنزي","Guernsian","غيرنزي","84");
INSERT INTO nationality VALUES("GR","Greece","اليونان","Greek","يوناني","85");
INSERT INTO nationality VALUES("GL","Greenland","جرينلاند","Greenlandic","جرينلاندي","86");
INSERT INTO nationality VALUES("GD","Grenada","غرينادا","Grenadian","غرينادي","87");
INSERT INTO nationality VALUES("GP","Guadeloupe","جزر جوادلوب","Guadeloupe","جزر جوادلوب","88");
INSERT INTO nationality VALUES("GU","Guam","جوام","Guamanian","جوامي","89");
INSERT INTO nationality VALUES("GT","Guatemala","غواتيمال","Guatemalan","غواتيمالي","90");
INSERT INTO nationality VALUES("GN","Guinea","غينيا","Guinean","غيني","91");
INSERT INTO nationality VALUES("GW","Guinea-Bissau","غينيا-بيساو","Guinea-Bissauan","غيني","92");
INSERT INTO nationality VALUES("GY","Guyana","غيانا","Guyanese","غياني","93");
INSERT INTO nationality VALUES("HT","Haiti","هايتي","Haitian","هايتي","94");
INSERT INTO nationality VALUES("HM","Heard and Mc Donald Islands","جزيرة هيرد وجزر ماكدونالد","Heard and Mc Donald Islanders","جزيرة هيرد وجزر ماكدونالد","95");
INSERT INTO nationality VALUES("HN","Honduras","هندوراس","Honduran","هندوراسي","96");
INSERT INTO nationality VALUES("HK","Hong Kong","هونغ كونغ","Hongkongese","هونغ كونغي","97");
INSERT INTO nationality VALUES("HU","Hungary","المجر","Hungarian","مجري","98");
INSERT INTO nationality VALUES("IS","Iceland","آيسلندا","Icelandic","آيسلندي","99");
INSERT INTO nationality VALUES("IN","India","الهند","Indian","هندي","100");
INSERT INTO nationality VALUES("IM","Isle of Man","جزيرة مان","Manx","ماني","101");
INSERT INTO nationality VALUES("ID","Indonesia","أندونيسيا","Indonesian","أندونيسيي","102");
INSERT INTO nationality VALUES("IR","Iran","إيران","Iranian","إيراني","103");
INSERT INTO nationality VALUES("IQ","Iraq","العراق","Iraqi","عراقي","104");
INSERT INTO nationality VALUES("IE","Ireland","إيرلندا","Irish","إيرلندي","105");
INSERT INTO nationality VALUES("IL","Israel","إسرائيل","Israeli","إسرائيلي","106");
INSERT INTO nationality VALUES("IT","Italy","إيطاليا","Italian","إيطالي","107");
INSERT INTO nationality VALUES("CI","Ivory Coast","ساحل العاج","Ivory Coastian","ساحل العاج","108");
INSERT INTO nationality VALUES("JE","Jersey","جيرزي","Jersian","جيرزي","109");
INSERT INTO nationality VALUES("JM","Jamaica","جمايكا","Jamaican","جمايكي","110");
INSERT INTO nationality VALUES("JP","Japan","اليابان","Japanese","ياباني","111");
INSERT INTO nationality VALUES("JO","Jordan","الأردن","Jordanian","أردني","112");
INSERT INTO nationality VALUES("KZ","Kazakhstan","كازاخستان","Kazakh","كازاخستاني","113");
INSERT INTO nationality VALUES("KE","Kenya","كينيا","Kenyan","كيني","114");
INSERT INTO nationality VALUES("KI","Kiribati","كيريباتي","I-Kiribati","كيريباتي","115");
INSERT INTO nationality VALUES("KP","Korea(North Korea)","كوريا الشمالية","North Korean","كوري","116");
INSERT INTO nationality VALUES("KR","Korea(South Korea)","كوريا الجنوبية","South Korean","كوري","117");
INSERT INTO nationality VALUES("XK","Kosovo","كوسوفو","Kosovar","كوسيفي","118");
INSERT INTO nationality VALUES("KW","Kuwait","الكويت","Kuwaiti","كويتي","119");
INSERT INTO nationality VALUES("KG","Kyrgyzstan","قيرغيزستان","Kyrgyzstani","قيرغيزستاني","120");
INSERT INTO nationality VALUES("LA","Lao PDR","لاوس","Laotian","لاوسي","121");
INSERT INTO nationality VALUES("LV","Latvia","لاتفيا","Latvian","لاتيفي","122");
INSERT INTO nationality VALUES("LB","Lebanon","لبنان","Lebanese","لبناني","123");
INSERT INTO nationality VALUES("LS","Lesotho","ليسوتو","Basotho","ليوسيتي","124");
INSERT INTO nationality VALUES("LR","Liberia","ليبيريا","Liberian","ليبيري","125");
INSERT INTO nationality VALUES("LY","Libya","ليبيا","Libyan","ليبي","126");
INSERT INTO nationality VALUES("LI","Liechtenstein","ليختنشتين","Liechtenstein","ليختنشتيني","127");
INSERT INTO nationality VALUES("LT","Lithuania","لتوانيا","Lithuanian","لتوانيي","128");
INSERT INTO nationality VALUES("LU","Luxembourg","لوكسمبورغ","Luxembourger","لوكسمبورغي","129");
INSERT INTO nationality VALUES("LK","Sri Lanka","سريلانكا","Sri Lankian","سريلانكي","130");
INSERT INTO nationality VALUES("MO","Macau","ماكاو","Macanese","ماكاوي","131");
INSERT INTO nationality VALUES("MK","Macedonia","مقدونيا","Macedonian","مقدوني","132");
INSERT INTO nationality VALUES("MG","Madagascar","مدغشقر","Malagasy","مدغشقري","133");
INSERT INTO nationality VALUES("MW","Malawi","مالاوي","Malawian","مالاوي","134");
INSERT INTO nationality VALUES("MY","Malaysia","ماليزيا","Malaysian","ماليزي","135");
INSERT INTO nationality VALUES("MV","Maldives","المالديف","Maldivian","مالديفي","136");
INSERT INTO nationality VALUES("ML","Mali","مالي","Malian","مالي","137");
INSERT INTO nationality VALUES("MT","Malta","مالطا","Maltese","مالطي","138");
INSERT INTO nationality VALUES("MH","Marshall Islands","جزر مارشال","Marshallese","مارشالي","139");
INSERT INTO nationality VALUES("MQ","Martinique","مارتينيك","Martiniquais","مارتينيكي","140");
INSERT INTO nationality VALUES("MR","Mauritania","موريتانيا","Mauritanian","موريتانيي","141");
INSERT INTO nationality VALUES("MU","Mauritius","موريشيوس","Mauritian","موريشيوسي","142");
INSERT INTO nationality VALUES("YT","Mayotte","مايوت","Mahoran","مايوتي","143");
INSERT INTO nationality VALUES("MX","Mexico","المكسيك","Mexican","مكسيكي","144");
INSERT INTO nationality VALUES("FM","Micronesia","مايكرونيزيا","Micronesian","مايكرونيزيي","145");
INSERT INTO nationality VALUES("MD","Moldova","مولدافيا","Moldovan","مولديفي","146");
INSERT INTO nationality VALUES("MC","Monaco","موناكو","Monacan","مونيكي","147");
INSERT INTO nationality VALUES("MN","Mongolia","منغوليا","Mongolian","منغولي","148");
INSERT INTO nationality VALUES("ME","Montenegro","الجبل الأسود","Montenegrin","الجبل الأسود","149");
INSERT INTO nationality VALUES("MS","Montserrat","مونتسيرات","Montserratian","مونتسيراتي","150");
INSERT INTO nationality VALUES("MA","Morocco","المغرب","Moroccan","مغربي","151");
INSERT INTO nationality VALUES("MZ","Mozambique","موزمبيق","Mozambican","موزمبيقي","152");
INSERT INTO nationality VALUES("MM","Myanmar","ميانمار","Myanmarian","ميانماري","153");
INSERT INTO nationality VALUES("NA","Namibia","ناميبيا","Namibian","ناميبي","154");
INSERT INTO nationality VALUES("NR","Nauru","نورو","Nauruan","نوري","155");
INSERT INTO nationality VALUES("NP","Nepal","نيبال","Nepalese","نيبالي","156");
INSERT INTO nationality VALUES("NL","Netherlands","هولندا","Dutch","هولندي","157");
INSERT INTO nationality VALUES("AN","Netherlands Antilles","جزر الأنتيل الهولندي","Dutch Antilier","هولندي","158");
INSERT INTO nationality VALUES("NC","New Caledonia","كاليدونيا الجديدة","New Caledonian","كاليدوني","159");
INSERT INTO nationality VALUES("NZ","New Zealand","نيوزيلندا","New Zealander","نيوزيلندي","160");
INSERT INTO nationality VALUES("NI","Nicaragua","نيكاراجوا","Nicaraguan","نيكاراجوي","161");
INSERT INTO nationality VALUES("NE","Niger","النيجر","Nigerien","نيجيري","162");
INSERT INTO nationality VALUES("NG","Nigeria","نيجيريا","Nigerian","نيجيري","163");
INSERT INTO nationality VALUES("NU","Niue","ني","Niuean","ني","164");
INSERT INTO nationality VALUES("NF","Norfolk Island","جزيرة نورفولك","Norfolk Islander","نورفوليكي","165");
INSERT INTO nationality VALUES("MP","Northern Mariana Islands","جزر ماريانا الشمالية","Northern Marianan","ماريني","166");
INSERT INTO nationality VALUES("NO","Norway","النرويج","Norwegian","نرويجي","167");
INSERT INTO nationality VALUES("OM","Oman","عمان","Omani","عماني","168");
INSERT INTO nationality VALUES("PK","Pakistan","باكستان","Pakistani","باكستاني","169");
INSERT INTO nationality VALUES("PW","Palau","بالاو","Palauan","بالاوي","170");
INSERT INTO nationality VALUES("PS","Palestine","فلسطين","Palestinian","فلسطيني","171");
INSERT INTO nationality VALUES("PA","Panama","بنما","Panamanian","بنمي","172");
INSERT INTO nationality VALUES("PG","Papua New Guinea","بابوا غينيا الجديدة","Papua New Guinean","بابوي","173");
INSERT INTO nationality VALUES("PY","Paraguay","باراغواي","Paraguayan","بارغاوي","174");
INSERT INTO nationality VALUES("PE","Peru","بيرو","Peruvian","بيري","175");
INSERT INTO nationality VALUES("PH","Philippines","الفليبين","Filipino","فلبيني","176");
INSERT INTO nationality VALUES("PN","Pitcairn","بيتكيرن","Pitcairn Islander","بيتكيرني","177");
INSERT INTO nationality VALUES("PL","Poland","بولونيا","Polish","بوليني","178");
INSERT INTO nationality VALUES("PT","Portugal","البرتغال","Portuguese","برتغالي","179");
INSERT INTO nationality VALUES("PR","Puerto Rico","بورتو ريكو","Puerto Rican","بورتي","180");
INSERT INTO nationality VALUES("QA","Qatar","قطر","Qatari","قطري","181");
INSERT INTO nationality VALUES("RE","Reunion Island","ريونيون","Reunionese","ريونيوني","182");
INSERT INTO nationality VALUES("RO","Romania","رومانيا","Romanian","روماني","183");
INSERT INTO nationality VALUES("RU","Russian","روسيا","Russian","روسي","184");
INSERT INTO nationality VALUES("RW","Rwanda","رواندا","Rwandan","رواندا","185");
INSERT INTO nationality VALUES("KN","Saint Kitts and Nevis","سانت كيتس ونيفس,","Kittitian/Nevisian","سانت كيتس ونيفس","186");
INSERT INTO nationality VALUES("MF","Saint Martin (French part)","ساينت مارتن فرنسي","St. Martian(French)","ساينت مارتني فرنسي","187");
INSERT INTO nationality VALUES("SX","Sint Maarten (Dutch part)","ساينت مارتن هولندي","St. Martian(Dutch)","ساينت مارتني هولندي","188");
INSERT INTO nationality VALUES("LC","Saint Pierre and Miquelon","سان بيير وميكلون","St. Pierre and Miquelon","سان بيير وميكلوني","189");
INSERT INTO nationality VALUES("VC","Saint Vincent and the Grenadines","سانت فنسنت وجزر غرينادين","Saint Vincent and the Grenadines","سانت فنسنت وجزر غرينادين","190");
INSERT INTO nationality VALUES("WS","Samoa","ساموا","Samoan","ساموي","191");
INSERT INTO nationality VALUES("SM","San Marino","سان مارينو","Sammarinese","ماريني","192");
INSERT INTO nationality VALUES("ST","Sao Tome and Principe","ساو تومي وبرينسيبي","Sao Tomean","ساو تومي وبرينسيبي","193");
INSERT INTO nationality VALUES("SA","Saudi Arabia","المملكة العربية السعودية","Saudi","سعودي","194");
INSERT INTO nationality VALUES("SN","Senegal","السنغال","Senegalese","سنغالي","195");
INSERT INTO nationality VALUES("RS","Serbia","صربيا","Serbian","صربي","196");
INSERT INTO nationality VALUES("SC","Seychelles","سيشيل","Seychellois","سيشيلي","197");
INSERT INTO nationality VALUES("SL","Sierra Leone","سيراليون","Sierra Leonean","سيراليوني","198");
INSERT INTO nationality VALUES("SG","Singapore","سنغافورة","Singaporean","سنغافوري","199");
INSERT INTO nationality VALUES("SK","Slovakia","سلوفاكيا","Slovak","سولفاكي","200");
INSERT INTO nationality VALUES("SI","Slovenia","سلوفينيا","Slovenian","سولفيني","201");
INSERT INTO nationality VALUES("SB","Solomon Islands","جزر سليمان","Solomon Island","جزر سليمان","202");
INSERT INTO nationality VALUES("SO","Somalia","الصومال","Somali","صومالي","203");
INSERT INTO nationality VALUES("ZA","South Africa","جنوب أفريقيا","South African","أفريقي","204");
INSERT INTO nationality VALUES("GS","South Georgia and the South Sandwich","المنطقة القطبية الجنوبية","South Georgia and the South Sandwich","لمنطقة القطبية الجنوبية","205");
INSERT INTO nationality VALUES("SS","South Sudan","السودان الجنوبي","South Sudanese","سوادني جنوبي","206");
INSERT INTO nationality VALUES("ES","Spain","إسبانيا","Spanish","إسباني","207");
INSERT INTO nationality VALUES("SH","Saint Helena","سانت هيلانة","St. Helenian","هيلاني","208");
INSERT INTO nationality VALUES("SD","Sudan","السودان","Sudanese","سوداني","209");
INSERT INTO nationality VALUES("SR","Suriname","سورينام","Surinamese","سورينامي","210");
INSERT INTO nationality VALUES("SJ","Svalbard and Jan Mayen","سفالبارد ويان ماين","Svalbardian/Jan Mayenian","سفالبارد ويان ماين","211");
INSERT INTO nationality VALUES("SZ","Swaziland","سوازيلند","Swazi","سوازيلندي","212");
INSERT INTO nationality VALUES("SE","Sweden","السويد","Swedish","سويدي","213");
INSERT INTO nationality VALUES("CH","Switzerland","سويسرا","Swiss","سويسري","214");
INSERT INTO nationality VALUES("SY","Syria","سوريا","Syrian","سوري","215");
INSERT INTO nationality VALUES("TW","Taiwan","تايوان","Taiwanese","تايواني","216");
INSERT INTO nationality VALUES("TJ","Tajikistan","طاجيكستان","Tajikistani","طاجيكستاني","217");
INSERT INTO nationality VALUES("TZ","Tanzania","تنزانيا","Tanzanian","تنزانيي","218");
INSERT INTO nationality VALUES("TH","Thailand","تايلندا","Thai","تايلندي","219");
INSERT INTO nationality VALUES("TL","Timor-Leste","تيمور الشرقية","Timor-Lestian","تيموري","220");
INSERT INTO nationality VALUES("TG","Togo","توغو","Togolese","توغي","221");
INSERT INTO nationality VALUES("TK","Tokelau","توكيلاو","Tokelaian","توكيلاوي","222");
INSERT INTO nationality VALUES("TO","Tonga","تونغا","Tongan","تونغي","223");
INSERT INTO nationality VALUES("TT","Trinidad and Tobago","ترينيداد وتوباغو","Trinidadian/Tobagonian","ترينيداد وتوباغو","224");
INSERT INTO nationality VALUES("TN","Tunisia","تونس","Tunisian","تونسي","225");
INSERT INTO nationality VALUES("TR","Turkey","تركيا","Turkish","تركي","226");
INSERT INTO nationality VALUES("TM","Turkmenistan","تركمانستان","Turkmen","تركمانستاني","227");
INSERT INTO nationality VALUES("TC","Turks and Caicos Islands","جزر توركس وكايكوس","Turks and Caicos Islands","جزر توركس وكايكوس","228");
INSERT INTO nationality VALUES("TV","Tuvalu","توفالو","Tuvaluan","توفالي","229");
INSERT INTO nationality VALUES("UG","Uganda","أوغندا","Ugandan","أوغندي","230");
INSERT INTO nationality VALUES("UA","Ukraine","أوكرانيا","Ukrainian","أوكراني","231");
INSERT INTO nationality VALUES("AE","United Arab Emirates","الإمارات العربية المتحدة","Emirati","إماراتي","232");
INSERT INTO nationality VALUES("GB","United Kingdom","المملكة المتحدة","British","بريطاني","233");
INSERT INTO nationality VALUES("US","United States","الولايات المتحدة","American","أمريكي","234");
INSERT INTO nationality VALUES("UM","US Minor Outlying Islands","قائمة الولايات والمناطق الأمريكية","US Minor Outlying Islander","أمريكي","235");
INSERT INTO nationality VALUES("UY","Uruguay","أورغواي","Uruguayan","أورغواي","236");
INSERT INTO nationality VALUES("UZ","Uzbekistan","أوزباكستان","Uzbek","أوزباكستاني","237");
INSERT INTO nationality VALUES("VU","Vanuatu","فانواتو","Vanuatuan","فانواتي","238");
INSERT INTO nationality VALUES("VE","Venezuela","فنزويلا","Venezuelan","فنزويلي","239");
INSERT INTO nationality VALUES("VN","Vietnam","فيتنام","Vietnamese","فيتنامي","240");
INSERT INTO nationality VALUES("VI","Virgin Islands (U.S.)","الجزر العذراء الأمريكي","American Virgin Islander","أمريكي","241");
INSERT INTO nationality VALUES("VA","Vatican City","فنزويلا","Vatican","فاتيكاني","242");
INSERT INTO nationality VALUES("WF","Wallis and Futuna Islands","والس وفوتونا","Wallisian/Futunan","فوتوني","243");
INSERT INTO nationality VALUES("EH","Western Sahara","الصحراء الغربية","Sahrawian","صحراوي","244");
INSERT INTO nationality VALUES("YE","Yemen","اليمن","Yemeni","يمني","245");
INSERT INTO nationality VALUES("ZM","Zambia","زامبيا","Zambian","زامبياني","246");
INSERT INTO nationality VALUES("ZW","Zimbabwe","زمبابوي","Zimbabwean","زمبابوي","247");
INSERT INTO nationality VALUES("","Displaced tribes","قبائل نازجة","Displaced tribes","قبائل نازجة","248");
INSERT INTO nationality VALUES("","without","بدون","without","بدون","249");
INSERT INTO nationality VALUES("","resident","مقيم","resident","مقيم","250");



CREATE TABLE `payments` (
  `payment_ID` int NOT NULL AUTO_INCREMENT,
  `payment_date` date NOT NULL,
  `invoice_ID` int NOT NULL,
  `amount` varchar(255) NOT NULL,
  `payments_type` varchar(255) NOT NULL,
  `Details` text NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_ID` int NOT NULL,
  PRIMARY KEY (`payment_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb3;




CREATE TABLE `payments_type` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `user_ID` int NOT NULL,
  `stop` int NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3;

INSERT INTO payments_type VALUES("3","كاش","2023-01-15 21:57:14","1","1");
INSERT INTO payments_type VALUES("4","تحويل بنكي","2023-01-15 21:57:33","1","1");
INSERT INTO payments_type VALUES("5","شيك بنكي","2023-01-15 21:57:43","1","1");
INSERT INTO payments_type VALUES("6","نقاط البيع","2023-01-15 21:57:56","1","1");



CREATE TABLE `power` (
  `IDs` int NOT NULL AUTO_INCREMENT,
  `Field_value` varchar(255) DEFAULT NULL,
  `scor` int DEFAULT NULL,
  `type` int DEFAULT NULL,
  PRIMARY KEY (`IDs`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;




CREATE TABLE `user` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT '',
  `mobile` varchar(11) DEFAULT '0',
  `email` varchar(255) DEFAULT '0',
  `username` varchar(255) NOT NULL DEFAULT '',
  `password` varchar(255) NOT NULL DEFAULT '',
  `Branches` int DEFAULT '0',
  `acount_type` int DEFAULT '0',
  `image` varchar(255) DEFAULT NULL,
  `stop` int DEFAULT '0',
  `Activation` int NOT NULL,
  `cou` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`username`),
  UNIQUE KEY `ID` (`ID`),
  KEY `ID_2` (`ID`)
) ENGINE=MyISAM AUTO_INCREMENT=166 DEFAULT CHARSET=utf8mb3;

INSERT INTO user VALUES("1","admin","0551397179","aaaaa@ddsds.dsds","admin","admin","1","1","","0","1","0");



CREATE TABLE `user_area` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `user_ID` int NOT NULL,
  `area_ID` int NOT NULL,
  PRIMARY KEY (`ID`),
  KEY `user_ID` (`user_ID`),
  KEY `area_ID` (`area_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;

INSERT INTO user_area VALUES("1","1","1");



CREATE TABLE `user_button` (
  `username` int NOT NULL,
  `ID` int NOT NULL AUTO_INCREMENT,
  `n1` varchar(255) NOT NULL,
  `n2` int NOT NULL,
  `n3` int NOT NULL,
  `n4` int NOT NULL,
  `n5` int NOT NULL,
  `n6` int NOT NULL,
  `n7` int NOT NULL,
  `n8` int NOT NULL,
  `n9` int NOT NULL,
  `n10` int NOT NULL,
  `n11` int NOT NULL,
  `n12` int NOT NULL,
  `n13` int NOT NULL,
  `n14` int NOT NULL,
  `n15` int NOT NULL,
  `n16` int NOT NULL,
  `n17` int NOT NULL,
  `n18` int NOT NULL,
  `n19` int NOT NULL,
  `n20` int NOT NULL,
  `n21` int NOT NULL,
  `n22` int NOT NULL,
  `n23` int NOT NULL,
  `n24` int NOT NULL,
  `n25` int NOT NULL,
  `n26` int NOT NULL,
  `n27` int NOT NULL,
  `n28` int NOT NULL,
  `n29` int NOT NULL,
  `n30` int NOT NULL,
  `n31` int NOT NULL,
  `n32` int NOT NULL,
  `n33` int NOT NULL,
  `n34` int NOT NULL,
  `n35` int NOT NULL,
  `n36` int NOT NULL,
  `n37` int NOT NULL,
  `n38` int NOT NULL,
  `n39` int NOT NULL,
  `n40` int NOT NULL,
  `n41` int NOT NULL,
  `n42` int NOT NULL,
  `n43` int NOT NULL,
  `n44` int NOT NULL,
  `n45` int NOT NULL,
  `n46` int NOT NULL,
  `n47` int NOT NULL,
  `n48` int NOT NULL,
  `n49` int NOT NULL,
  `n50` int NOT NULL,
  `n51` int NOT NULL,
  `n52` int NOT NULL,
  `n53` int NOT NULL,
  `n54` int NOT NULL,
  `n55` int NOT NULL,
  `n56` int NOT NULL,
  `n57` int NOT NULL,
  `n58` int NOT NULL,
  `n59` int NOT NULL,
  `n60` int NOT NULL,
  `n61` int NOT NULL,
  `n62` int NOT NULL,
  `n63` int NOT NULL,
  `n64` int NOT NULL,
  `n65` int NOT NULL,
  `n66` int NOT NULL,
  `n67` int NOT NULL,
  `n68` int NOT NULL,
  `n69` int NOT NULL,
  `n70` int NOT NULL,
  `n71` int NOT NULL,
  `n72` int NOT NULL,
  `n73` int NOT NULL,
  `n74` int NOT NULL,
  `n75` int NOT NULL,
  `n76` int NOT NULL,
  `n77` int NOT NULL,
  `n78` int NOT NULL,
  `n79` int NOT NULL,
  `n80` int NOT NULL,
  `n81` int NOT NULL,
  `n82` int NOT NULL,
  `n83` int NOT NULL,
  `n84` int NOT NULL,
  `n85` int NOT NULL,
  `n86` int NOT NULL,
  `n87` int NOT NULL,
  `n88` int NOT NULL,
  `n89` int NOT NULL,
  `n90` int NOT NULL,
  `n91` int NOT NULL,
  `n92` int NOT NULL,
  `n93` int NOT NULL,
  `n94` int NOT NULL,
  `n95` int NOT NULL,
  `n96` int NOT NULL,
  `n97` int NOT NULL,
  `n98` int NOT NULL,
  `n99` int NOT NULL,
  `n100` int NOT NULL,
  `n101` int NOT NULL,
  `n102` int NOT NULL,
  `n103` int NOT NULL,
  `n104` int NOT NULL,
  `n105` int NOT NULL,
  `n106` int NOT NULL,
  `n107` int NOT NULL,
  `n108` int NOT NULL,
  `n109` int NOT NULL,
  `n110` int NOT NULL,
  `n111` int NOT NULL,
  `n112` int NOT NULL,
  `n113` int NOT NULL,
  `n114` int NOT NULL,
  `n115` int NOT NULL,
  `n116` int NOT NULL,
  `n117` int NOT NULL,
  `n118` int NOT NULL,
  `n119` int NOT NULL,
  `n120` int NOT NULL,
  `n121` int NOT NULL,
  `n122` int NOT NULL,
  `n123` int NOT NULL,
  `n124` int NOT NULL,
  `n125` int NOT NULL,
  `n126` int NOT NULL,
  `n127` int NOT NULL,
  `n128` int NOT NULL,
  `n129` int NOT NULL,
  `n130` int NOT NULL,
  `n131` int NOT NULL,
  `n132` int NOT NULL,
  `n133` int NOT NULL,
  `n134` int NOT NULL,
  `n135` int NOT NULL,
  `n136` int NOT NULL,
  `n137` int NOT NULL,
  `n138` int NOT NULL,
  `n139` int NOT NULL,
  `n140` int NOT NULL,
  `n141` int NOT NULL,
  `n142` int NOT NULL,
  `n143` int NOT NULL,
  `n144` int NOT NULL,
  `n145` int NOT NULL,
  `n146` int NOT NULL,
  `n147` int NOT NULL,
  `n148` int NOT NULL,
  `n149` int NOT NULL,
  `n150` int NOT NULL,
  `n151` int NOT NULL,
  `n152` int NOT NULL,
  `n153` int NOT NULL,
  `n154` int NOT NULL,
  `n155` int NOT NULL,
  `n156` int NOT NULL,
  `n157` int NOT NULL,
  `n158` int NOT NULL,
  `n159` int NOT NULL,
  `n160` int NOT NULL,
  `n200` int NOT NULL,
  `n201` int NOT NULL,
  `n202` int NOT NULL,
  `n203` int NOT NULL,
  PRIMARY KEY (`username`),
  KEY `ID` (`ID`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb3;

INSERT INTO user_button VALUES("1","2","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","4","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0","0");



CREATE TABLE `user_login` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  PRIMARY KEY (`username`,`date`),
  UNIQUE KEY `ID` (`ID`),
  KEY `ID_2` (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=5122 DEFAULT CHARSET=utf8mb3;

INSERT INTO user_login VALUES("5091","0","2026-05-09","17:19:01");
INSERT INTO user_login VALUES("1617","admin","0000-00-00","11:54:40");
INSERT INTO user_login VALUES("1616","admin","2022-05-29","11:53:16");
INSERT INTO user_login VALUES("1632","admin","2022-05-31","05:22:39");
INSERT INTO user_login VALUES("1733","admin","2022-06-01","02:27:31");
INSERT INTO user_login VALUES("1805","Admin","2022-06-03","02:33:11");
INSERT INTO user_login VALUES("1806","admin","2022-06-06","12:59:06");
INSERT INTO user_login VALUES("1809","admin","2022-06-07","03:56:45");
INSERT INTO user_login VALUES("1834","admin","2022-06-11","09:05:38");
INSERT INTO user_login VALUES("1837","admin","2022-06-14","09:12:56");
INSERT INTO user_login VALUES("1861","admin","2022-06-16","10:50:14");
INSERT INTO user_login VALUES("1865","admin","2022-06-19","08:08:31");
INSERT INTO user_login VALUES("1967","admin","2022-06-20","02:38:41");
INSERT INTO user_login VALUES("2183","admin","2022-06-22","00:47:32");
INSERT INTO user_login VALUES("2201","admin","2022-06-25","10:41:35");
INSERT INTO user_login VALUES("2202","admin","2022-07-04","11:51:50");
INSERT INTO user_login VALUES("2467","admin","2022-07-05","03:35:48");
INSERT INTO user_login VALUES("2503","admin","2022-07-08","11:18:31");
INSERT INTO user_login VALUES("2796","admin","2022-07-10","10:29:33");
INSERT INTO user_login VALUES("2818","admin","2022-07-14","09:47:37");
INSERT INTO user_login VALUES("2857","admin","2022-07-19","05:04:13");
INSERT INTO user_login VALUES("2987","admin","2022-07-20","02:32:00");
INSERT INTO user_login VALUES("3251","admin","2022-07-21","10:57:09");
INSERT INTO user_login VALUES("3310","admin","2022-07-31","10:45:33");
INSERT INTO user_login VALUES("3488","admin","2022-08-01","11:12:29");
INSERT INTO user_login VALUES("3810","admin","2022-08-02","10:17:47");
INSERT INTO user_login VALUES("3969","admin","2022-08-03","10:46:07");
INSERT INTO user_login VALUES("3979","admin","2022-08-04","01:21:29");
INSERT INTO user_login VALUES("4017","admin","2022-08-05","07:07:32");
INSERT INTO user_login VALUES("4031","admin","2022-08-10","10:55:17");
INSERT INTO user_login VALUES("4237","admin","2022-08-11","10:41:56");
INSERT INTO user_login VALUES("4661","admin","2022-08-12","13:05:51");
INSERT INTO user_login VALUES("4666","admin","2022-08-13","08:15:21");
INSERT INTO user_login VALUES("4746","admin","2022-08-14","10:36:58");
INSERT INTO user_login VALUES("4871","admin","2022-08-15","07:18:58");
INSERT INTO user_login VALUES("4886","admin","2022-08-17","04:00:19");
INSERT INTO user_login VALUES("4887","admin","2023-01-01","21:25:41");
INSERT INTO user_login VALUES("4888","admin","2023-01-07","11:48:14");
INSERT INTO user_login VALUES("4889","admin","2023-01-09","21:28:34");
INSERT INTO user_login VALUES("4890","admin","2023-01-11","20:31:04");
INSERT INTO user_login VALUES("4891","admin","2023-01-12","12:02:19");
INSERT INTO user_login VALUES("4892","admin","2023-01-14","16:34:02");
INSERT INTO user_login VALUES("4893","admin","2023-01-15","09:54:13");
INSERT INTO user_login VALUES("4894","admin","2023-01-16","23:23:11");
INSERT INTO user_login VALUES("5016","admin","2023-01-17","00:42:43");
INSERT INTO user_login VALUES("5076","admin","2026-05-09","17:19:32");
INSERT INTO user_login VALUES("3059","shmoo alseha","2022-07-20","10:03:54");
INSERT INTO user_login VALUES("2804","SULTAN","2022-07-10","10:32:20");
INSERT INTO user_login VALUES("1796","سلطان","2022-06-01","02:48:31");
INSERT INTO user_login VALUES("1690","نجوى","2022-05-31","13:26:00");

