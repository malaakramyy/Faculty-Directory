USE faculty_directory;

-- Default administrator:  username = admin   password = Admin@123
INSERT INTO admins (username, password_hash, email) VALUES
('admin', '$2y$10$yvu3qt9D0KIq8BCaYrHatOkC4G58tKeLUtuhkVMJg8ymJu.Xm2qgK', 'admin@directory.test');

INSERT INTO universities (name, city, website) VALUES
('Egyptian Chinese University', 'Cairo', 'https://ecu.edu.eg'),
('Cairo University', 'Giza', 'https://cu.edu.eg'),
('Ain Shams University', 'Cairo', 'https://asu.edu.eg');

INSERT INTO departments (university_id, name) VALUES
(1, 'Computer Science'),
(1, 'Information Systems'),
(2, 'Computer Science'),
(2, 'Electrical Engineering'),
(3, 'Information Systems'),
(3, 'Mathematics');

INSERT INTO faculty_members (department_id, first_name, last_name, academic_title, email, phone, office, biography) VALUES
(1, 'Heba',    'Hamdy',   'Associate Professor', 'heba.hamdy@ecu.test',   '+20 100 000 0001', 'B-201', 'Teaches software engineering and requirements analysis.'),
(1, 'Mariam',  'Nasr',    'Teaching Assistant',  'mariam.nasr@ecu.test',  '+20 100 000 0002', 'B-105', 'Assists in software engineering and databases labs.'),
(1, 'Kholod',  'Elhmamsy','Teaching Assistant',  'kholod.e@ecu.test',     '+20 100 000 0003', 'B-106', 'Assists in programming and web development courses.'),
(2, 'Samir',   'Fouad',   'Professor',           'samir.fouad@ecu.test',  '+20 100 000 0004', 'C-310', 'Researches information systems and data management.'),
(3, 'Laila',   'Mansour', 'Professor',           'laila.mansour@cu.test', '+20 100 000 0005', 'A-12',  'Works on machine learning and data mining.'),
(3, 'Karim',   'Adel',    'Lecturer',            'karim.adel@cu.test',    '+20 100 000 0006', 'A-14',  'Teaches algorithms and web development.'),
(4, 'Nadia',   'Hosny',   'Associate Professor', 'nadia.hosny@cu.test',   '+20 100 000 0007', 'E-402', 'Researches embedded systems and signal processing.'),
(5, 'Ahmed',   'Saad',    'Lecturer',            'ahmed.saad@asu.test',   '+20 100 000 0008', 'D-210', 'Teaches databases and information security.'),
(5, 'Mona',    'Ibrahim', 'Professor',           'mona.ibrahim@asu.test', '+20 100 000 0009', 'D-212', 'Researches software engineering and project management.'),
(6, 'Tamer',   'Zaki',    'Professor',           'tamer.zaki@asu.test',   '+20 100 000 0010', 'M-101', 'Works on numerical analysis and discrete mathematics.');

INSERT INTO courses (department_id, course_code, course_name) VALUES
(1, 'CSC3201', 'Software Engineering'),
(1, 'CSC2101', 'Database Systems'),
(1, 'CSC2205', 'Web Development'),
(2, 'ISY3101', 'Management Information Systems'),
(3, 'CS301',   'Machine Learning'),
(3, 'CS210',   'Algorithms'),
(4, 'EE220',   'Digital Signal Processing'),
(5, 'IS240',   'Information Security'),
(5, 'IS310',   'Software Project Management'),
(6, 'MA150',   'Discrete Mathematics');

INSERT INTO expertise_areas (name) VALUES
('Software Engineering'), ('Databases'), ('Machine Learning'), ('Web Development'),
('Information Security'), ('Embedded Systems'), ('Numerical Analysis');

INSERT INTO professional_interests (name) VALUES
('Teaching Methods'), ('Open Source'), ('Data Visualization'), ('Cloud Computing'), ('Research Publishing');

INSERT INTO faculty_course (faculty_id, course_id) VALUES
(1,1),(2,2),(3,3),(4,4),(5,5),(6,6),(6,3),(7,7),(8,8),(8,2),(9,9),(9,1),(10,10);

INSERT INTO faculty_expertise (faculty_id, expertise_id) VALUES
(1,1),(2,2),(3,4),(4,2),(5,3),(6,4),(7,6),(8,5),(8,2),(9,1),(10,7);

INSERT INTO faculty_interest (faculty_id, interest_id) VALUES
(1,1),(1,5),(2,1),(3,2),(4,3),(5,3),(5,5),(6,2),(7,4),(8,4),(9,5),(10,5);
