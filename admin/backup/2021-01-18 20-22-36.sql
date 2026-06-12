CREATE TABLE `student` (
  `stu_num` char(10) NOT NULL,
  `stu_password` varchar(20) NOT NULL,
  `stu_lname` varchar(30) NOT NULL,
  `stu_fname` varchar(30) NOT NULL,
  `stu_init` varchar(2) DEFAULT NULL,
  `stu_program` varchar(34) NOT NULL,
  `stu_gwa` float(4,3) NOT NULL,
  PRIMARY KEY (`stu_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;;


CREATE TABLE `course` (
  `crs_num` varchar(20) NOT NULL,
  `crs_title` varchar(100) NOT NULL,
  `crs_units` int(11) NOT NULL,
  PRIMARY KEY (`crs_num`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;;
INSERT INTO COURSE VALUES('Arts 1','Critical Perspectives in the Arts','3');;
INSERT INTO COURSE VALUES('CMSC 161','Interactive Computer Graphics','3');;
INSERT INTO COURSE VALUES('CMSC 162','Artificial Intelligence','3');;
INSERT INTO COURSE VALUES('CMSC 191','Special Topics','3');;
INSERT INTO COURSE VALUES('CMSC 198','Practicum','3');;
INSERT INTO COURSE VALUES('Comm 10','Critical Perspectives in Communication','3');;
INSERT INTO COURSE VALUES('Ethics 1','Ethics and Moral Reasoning in Everyday Life','3');;
INSERT INTO COURSE VALUES('Geol 11','Principles of Geology','3');;
INSERT INTO COURSE VALUES('Hist 1','History of the Philippines','3');;
INSERT INTO COURSE VALUES('Hist 3','History of Philippine Ethnic Minorities','3');;
INSERT INTO COURSE VALUES('Math 10','Mathematics, Culture, and Society','3');;
INSERT INTO COURSE VALUES('Math 101','Elementary Statistics','3');;
INSERT INTO COURSE VALUES('Math 113','Differential Equations','3');;
INSERT INTO COURSE VALUES('Math 120','Algebraic Structures I','3');;
INSERT INTO COURSE VALUES('Math 121','Algebraic Structures II','3');;
INSERT INTO COURSE VALUES('Math 122','Linear Algebra and Matrix Theory','3');;
INSERT INTO COURSE VALUES('Math 123','Elementary Theory of Numbers','3');;
INSERT INTO COURSE VALUES('Math 124','Applied Algebra and Combinatorics','3');;
INSERT INTO COURSE VALUES('Math 130','Mathematical Analysis','3');;
INSERT INTO COURSE VALUES('Math 132','Real Analysis','3');;
INSERT INTO COURSE VALUES('Math 133','Applied Algebra and Combinatorics','3');;
INSERT INTO COURSE VALUES('Math 134','Complex Analysis','3');;
INSERT INTO COURSE VALUES('Math 136','Introduction to Numerical Analysis','3');;
INSERT INTO COURSE VALUES('Math 137','Applied Analysis','3');;
INSERT INTO COURSE VALUES('Math 140','Topological Structures','3');;
INSERT INTO COURSE VALUES('Math 150','Modern Geometry','3');;
INSERT INTO COURSE VALUES('Math 160','Probability Theory','3');;
INSERT INTO COURSE VALUES('Math 163','Mathematical Statistics','3');;
INSERT INTO COURSE VALUES('Math 165','Applied Statistics','3');;
INSERT INTO COURSE VALUES('Math 170','Foundations of Mathematics','3');;
INSERT INTO COURSE VALUES('Math 181','Mathematical Methods of Operations Research','3');;
INSERT INTO COURSE VALUES('Math 182','Introduction to Computer Programming','3');;
INSERT INTO COURSE VALUES('Math 190','Issues in Mathematics Education','3');;
INSERT INTO COURSE VALUES('Math 197','Selected Topics in Mathematics','3');;
INSERT INTO COURSE VALUES('Math 198','Seminar','2');;
INSERT INTO COURSE VALUES('Math 199','Research in Mathematics','3');;
INSERT INTO COURSE VALUES('Math 200','Undergraduate Thesis','3');;
INSERT INTO COURSE VALUES('Math 29','Basic Concepts of Mathematics','3');;
INSERT INTO COURSE VALUES('Math 53','Elementary Analysis I','5');;
INSERT INTO COURSE VALUES('Math 54','Elementary Analysis II','5');;
INSERT INTO COURSE VALUES('Math 55','Elementary Analysis III','3');;
INSERT INTO COURSE VALUES('MS 11','Reading Media','3');;
INSERT INTO COURSE VALUES('NSTP 1','NSTP 1','3');;
INSERT INTO COURSE VALUES('NSTP 2','NSTP 2','3');;
INSERT INTO COURSE VALUES('PE 1','Foundations of Physical Fitness','2');;
INSERT INTO COURSE VALUES('PE 2','Physical education activities (beginners)','2');;
INSERT INTO COURSE VALUES('PE 3','Physical education activities (advanced)','2');;
INSERT INTO COURSE VALUES('PE 4','Physical education exclusively for Varsity athletes','2');;
INSERT INTO COURSE VALUES('PhilArts 1','Philippine Arts and Culture','3');;
INSERT INTO COURSE VALUES('Philo 27','Philosophizing on Being Human','3');;
INSERT INTO COURSE VALUES('Physics 101','Fundamental Physics I','4');;
INSERT INTO COURSE VALUES('Physics 101.1','Fundamental Physics I Laboratory','1');;
INSERT INTO COURSE VALUES('Physics 102','Fundamental Physics II','4');;
INSERT INTO COURSE VALUES('Physics 102.1','Fundamental Physics II Laboratory','1');;
INSERT INTO COURSE VALUES('Physics 103','Fundamental Physics III','4');;
INSERT INTO COURSE VALUES('Physics 103.1','Fundamental Physics III Laboratory','1');;
INSERT INTO COURSE VALUES('PI 100','The Life & Works of Rizal','3');;
INSERT INTO COURSE VALUES('SAS 1','Self and Society','3');;
INSERT INTO COURSE VALUES('Science 10','Probing the Physical World','3');;
INSERT INTO COURSE VALUES('Science 11','Living Systems: Concepts and Dynamics','3');;
INSERT INTO COURSE VALUES('Soc Sci 30','Notions of Justice','3');;
INSERT INTO COURSE VALUES('STS 1','Science, Technology and Society','3');;
INSERT INTO COURSE VALUES('Wika 1','Wika, Kultura at Lipunan','3');;


CREATE TABLE `course_required` (
  `crs_required_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `crs_num` varchar(20) NOT NULL,
  `crs_type` varchar(30) NOT NULL,
  PRIMARY KEY (`crs_required_id`),
  KEY `crs_required_crs_num` (`crs_num`),
  CONSTRAINT `crs_required_crs_num` FOREIGN KEY (`crs_num`) REFERENCES `course` (`crs_num`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4;;
INSERT INTO COURSE_REQUIRED VALUES('1','PE 1','PE');;
INSERT INTO COURSE_REQUIRED VALUES('2','PE 2','PE');;
INSERT INTO COURSE_REQUIRED VALUES('3','PE 3','PE');;
INSERT INTO COURSE_REQUIRED VALUES('4','PE 4','PE');;
INSERT INTO COURSE_REQUIRED VALUES('5','NSTP 1','NSTP');;
INSERT INTO COURSE_REQUIRED VALUES('6','NSTP 2','NSTP');;
INSERT INTO COURSE_REQUIRED VALUES('7','Science 10','NSM GE');;
INSERT INTO COURSE_REQUIRED VALUES('8','Science 11','NSM GE');;
INSERT INTO COURSE_REQUIRED VALUES('9','STS 1','NSM GE');;
INSERT INTO COURSE_REQUIRED VALUES('10','Arts 1','AH GE');;
INSERT INTO COURSE_REQUIRED VALUES('11','Comm 10','AH GE');;
INSERT INTO COURSE_REQUIRED VALUES('12','Wika 1','AH GE');;
INSERT INTO COURSE_REQUIRED VALUES('13','Ethics 1','SSP GE');;
INSERT INTO COURSE_REQUIRED VALUES('14','Hist 1','SSP GE');;
INSERT INTO COURSE_REQUIRED VALUES('15','SAS 1','SSP GE');;
INSERT INTO COURSE_REQUIRED VALUES('16','Math 10','Elective NSM GE');;
INSERT INTO COURSE_REQUIRED VALUES('17','Hist 3','Elective SSP GE');;
INSERT INTO COURSE_REQUIRED VALUES('18','Philo 27','Elective SSP GE');;
INSERT INTO COURSE_REQUIRED VALUES('19','Soc Sci 30','Elective SSP GE');;
INSERT INTO COURSE_REQUIRED VALUES('20','PhilArts 1','Elective AH GE');;
INSERT INTO COURSE_REQUIRED VALUES('21','MS 11','Elective AH GE');;
INSERT INTO COURSE_REQUIRED VALUES('22','PI 100','Legislated Course');;


CREATE TABLE `program_elective` (
  `prgrm_elective_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `crs_num` varchar(20) NOT NULL,
  `crs_type` varchar(30) NOT NULL,
  PRIMARY KEY (`prgrm_elective_id`),
  KEY `prgrm_elective_crs_num` (`crs_num`),
  CONSTRAINT `prgrm_elective_crs_num` FOREIGN KEY (`crs_num`) REFERENCES `course` (`crs_num`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4;;
INSERT INTO PROGRAM_ELECTIVE VALUES('1','Math 123','Math Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('2','Math 124','Math Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('3','Math 133','Math Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('4','Math 137','Math Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('5','Math 150','Math Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('6','Math 160','Math Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('7','Math 165','Math Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('8','Math 170','Math Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('9','Math 181','Math Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('10','Math 190','Math Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('11','Math 197','Math Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('12','CMSC 161','CMSC Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('13','CMSC 162','CMSC Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('14','CMSC 191','CMSC Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('15','CMSC 198','CMSC Elective');;
INSERT INTO PROGRAM_ELECTIVE VALUES('16','Geol 11','Free Elective');;


CREATE TABLE `program_required` (
  `prgrm_required_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `crs_num` varchar(20) NOT NULL,
  `crs_type` varchar(30) NOT NULL,
  PRIMARY KEY (`prgrm_required_id`),
  KEY `prgrm_required_crs_num` (`crs_num`),
  CONSTRAINT `prgrm_required_crs_num` FOREIGN KEY (`crs_num`) REFERENCES `course` (`crs_num`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4;;
INSERT INTO PROGRAM_REQUIRED VALUES('1','Math 53','Core Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('2','Math 101','Major Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('3','Math 54','Core Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('4','Math 29','Core Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('5','Math 55','Core Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('6','Math 182','Major Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('7','Physics 101','Physical Science Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('8','Physics 101.1','Physical Science Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('9','Math 113','Major Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('10','Math 120','Major Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('11','Math 130','Major Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('12','Physics 102','Physical Science Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('13','Physics 102.1','Physical Science Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('14','Math 121','Major Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('15','Math 122','Major Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('16','Physics 103','Physical Science Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('17','Physics 103.1','Physical Science Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('18','Math 140','Major Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('19','Math 136','Major Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('20','Math 163','Major Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('21','Math 198','Major Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('22','Math 132','Major Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('23','Math 134','Major Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('24','Math 199','Major Course');;
INSERT INTO PROGRAM_REQUIRED VALUES('25','Math 200','Major Course');;


CREATE TABLE `course_taken` (
  `crs_taken_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `stu_num` varchar(10) NOT NULL,
  `crs_num` varchar(20) NOT NULL,
  `crs_taken_grade` float(3,2) NOT NULL,
  `crs_taken_status` varchar(30) NOT NULL,
  PRIMARY KEY (`crs_taken_id`),
  KEY `crs_taken_stu_num` (`stu_num`),
  KEY `crs_taken_crs_num` (`crs_num`),
  CONSTRAINT `crs_taken_crs_num` FOREIGN KEY (`crs_num`) REFERENCES `course` (`crs_num`) ON DELETE CASCADE,
  CONSTRAINT `crs_taken_stu_num` FOREIGN KEY (`stu_num`) REFERENCES `student` (`stu_num`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;;


CREATE TABLE `recycle_bin` (
  `bin_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `deleted_date` date DEFAULT NULL,
  `deleted_with_id` int(11) DEFAULT NULL,
  `table_name` varchar(20) NOT NULL,
  `table_primarykey` varchar(20) NOT NULL,
  `table_values` text NOT NULL,
  PRIMARY KEY (`bin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;;


