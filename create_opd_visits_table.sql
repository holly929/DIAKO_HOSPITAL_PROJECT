-- Create OPD Visits table
CREATE TABLE `opd_visits` (
  `opd_id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `visit_date` date NOT NULL,
  `complaint` longtext COLLATE utf8_unicode_ci NOT NULL,
  `diagnosis` longtext COLLATE utf8_unicode_ci NOT NULL,
  `treatment` longtext COLLATE utf8_unicode_ci NOT NULL,
  `prescription` longtext COLLATE utf8_unicode_ci NOT NULL,
  `next_appointment` date DEFAULT NULL,
  `status` longtext COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`opd_id`),
  FOREIGN KEY (`patient_id`) REFERENCES `patient` (`patient_id`),
  FOREIGN KEY (`doctor_id`) REFERENCES `doctor` (`doctor_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;