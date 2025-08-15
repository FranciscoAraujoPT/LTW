-- Drop tables if they exist (in proper order to avoid FK issues)
DROP TABLE IF EXISTS service_categories;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS purchases;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS chats;
DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS users;

-- Create tables

CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  username TEXT NOT NULL DEFAULT '',
  email TEXT NOT NULL UNIQUE,
  password TEXT NOT NULL,
  avatar VARCHAR,
  is_admin INTEGER DEFAULT 0
);

CREATE TABLE services (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  title VARCHAR NOT NULL,
  published DATETIME DEFAULT CURRENT_TIMESTAMP,
  user_id INTEGER NOT NULL REFERENCES users(id),
  image VARCHAR,
  price DECIMAL(10, 2),
  introduction TEXT,
  fulltext TEXT
);

CREATE TABLE comments (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL REFERENCES users(id),
  service_id INTEGER NOT NULL REFERENCES services(id),
  text TEXT NOT NULL,
  published DATETIME DEFAULT CURRENT_TIMESTAMP,
  rating INTEGER DEFAULT 0 
);


CREATE TABLE chats (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  chat_id TEXT NOT NULL,
  user1_id INTEGER NOT NULL REFERENCES users(id),
  user2_id INTEGER NOT NULL REFERENCES users(id)
);

CREATE TABLE messages (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  chat_id TEXT NOT NULL,
  sender_id INTEGER NOT NULL REFERENCES users(id),
  receiver_id INTEGER NOT NULL REFERENCES users(id),
  content TEXT NOT NULL,
  sent_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE purchases (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL REFERENCES users(id),
  service_id INTEGER NOT NULL REFERENCES services(id),
  purchased_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  delivered BOOLEAN DEFAULT 0
);

CREATE TABLE categories (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL UNIQUE
);

CREATE TABLE service_categories (
  service_id INTEGER NOT NULL REFERENCES services(id) ON DELETE CASCADE,
  category_id INTEGER NOT NULL REFERENCES categories(id) ON DELETE CASCADE,
  PRIMARY KEY (service_id, category_id)
);

-- Insert users
INSERT INTO users (id, name, username, email, password, avatar, is_admin) VALUES
(1, 'Dominic Woods', 'dominic.woods', 'dominic@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user1/300/300', 1),
(2, 'Zachary Young', 'zachary.young', 'zachary@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user2/300/300', 0),
(3, 'Alicia Hamilton', 'alicia.hamilton', 'alicia@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user3/300/300', 0),
(4, 'Abril Cooley', 'abril.cooley', 'abril@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user4/300/300', 0),
(5, 'Mateo Cortez', 'mateo.cortez', 'mateo@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user5/300/300', 0),
(6, 'Isla Monroe', 'isla.monroe', 'isla@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user6/300/300', 0),
(7, 'Grayson Lynch', 'grayson.lynch', 'grayson@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user7/300/300', 0),
(8, 'Vivian Tate', 'vivian.tate', 'vivian@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user8/300/300', 0),
(9, 'Leonardo Barker', 'leonardo.barker', 'leonardo@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user9/300/300', 0),
(10, 'Eliana Stone', 'eliana.stone', 'eliana@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user10/300/300', 0),
(11, 'Sebastian Hale', 'sebastian.hale', 'sebastian@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user11/300/300', 0),
(12, 'Luna Parsons', 'luna.parsons', 'luna@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user12/300/300', 0),
(13, 'Adrian Reese', 'adrian.reese', 'adrian@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user13/300/300', 0),
(14, 'Nora Greer', 'nora.greer', 'nora@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user14/300/300', 0),
(15, 'Wyatt Chan', 'wyatt.chan', 'wyatt@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user15/300/300', 0),
(16, 'Aria Whitaker', 'aria.whitaker', 'aria@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user16/300/300', 0),
(17, 'Rowan Nash', 'rowan.nash', 'rowan@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user17/300/300', 0),
(18, 'Savannah Phelps', 'savannah.phelps', 'savannah@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user18/300/300', 0),
(19, 'Nathaniel McBride', 'nathaniel.mcbride', 'nathaniel@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user19/300/300', 0),
(20, 'Camila Sellers', 'camila.sellers', 'camila@gmail.com', '$2b$12$GSMcKc.Y4zbzY0m9DZp.TOEwEPbLsfq6OWUd/lM/BZyS5rBGwEXPq', 'https://picsum.photos/seed/user20/300/300', 0);

-- Insert services (no tags column in schema, removed tags from inserts)
INSERT INTO services (id, title, published, user_id, image, price, introduction, fulltext) VALUES
(1, 'Website Development', '2025-04-01 10:00:00', 1, 'https://images.pexels.com/photos/1181675/pexels-photo-1181675.jpeg', 1200.00, 'Building modern websites.', 'Detailed service description here.'),
(2, 'Graphic Design', '2025-04-02 11:30:00', 2, 'https://images.pexels.com/photos/4348404/pexels-photo-4348404.jpeg', 500.00, 'Creative design services.', 'Full design service details.'),
(3, 'SEO Optimization', '2025-04-03 09:00:00', 3, '../images/services/682ce5211d076_BG.jpg', 700.00, 'Improve search engine rankings.', 'SEO full service details.'),
(4, 'Mobile App Development', '2025-04-04 14:00:00', 4, 'https://images.pexels.com/photos/3861972/pexels-photo-3861972.jpeg', 1500.00, 'Cross-platform apps.', 'Complete app development service.'),
(5, 'Content Writing', '2025-04-05 15:30:00', 5, 'https://images.pexels.com/photos/261662/pexels-photo-261662.jpeg', 300.00, 'Professional content creation.', 'Blog posts, articles, and more.'),
(6, 'Digital Marketing', '2025-04-06 16:00:00', 6, 'https://images.pexels.com/photos/3184465/pexels-photo-3184465.jpeg', 900.00, 'Marketing strategies.', 'Social media, email marketing.'),
(7, 'Video Production', '2025-04-07 13:00:00', 7, 'https://images.pexels.com/photos/2834647/pexels-photo-2834647.jpeg', 2000.00, 'High quality videos.', 'Corporate and commercial videos.'),
(8, 'Photography', '2025-04-08 11:00:00', 8, 'https://images.pexels.com/photos/167832/pexels-photo-167832.jpeg', 800.00, 'Professional photography.', 'Events, portraits, products.'),
(9, 'Social Media Management', '2025-04-09 10:30:00', 9, 'https://images.pexels.com/photos/3184463/pexels-photo-3184463.jpeg', 600.00, 'Manage your social presence.', 'Content scheduling and engagement.'),
(10, 'UX/UI Design', '2025-04-10 12:00:00', 10, 'https://images.pexels.com/photos/3861969/pexels-photo-3861969.jpeg', 1100.00, 'User experience design.', 'App and website interfaces.'),
(11, 'IT Support', '2025-04-11 09:30:00', 11, 'https://images.pexels.com/photos/1181345/pexels-photo-1181345.jpeg', 400.00, 'Technical support.', 'Helpdesk and troubleshooting.'),
(12, 'Translation Services', '2025-04-12 14:30:00', 12, 'https://images.pexels.com/photos/4427793/pexels-photo-4427793.jpeg', 350.00, 'Professional translations.', 'Multiple languages supported.'),
(13, 'Accounting', '2025-04-13 15:00:00', 13, 'https://images.pexels.com/photos/4386366/pexels-photo-4386366.jpeg', 1000.00, 'Bookkeeping and accounting.', 'Financial reports and taxes.'),
(14, 'Legal Consulting', '2025-04-14 13:30:00', 14, 'https://images.pexels.com/photos/6077326/pexels-photo-6077326.jpeg', 1300.00, 'Legal advice and support.', 'Contracts, disputes, compliance.'),
(15, 'Fitness Training', '2025-04-15 16:30:00', 15, 'https://images.pexels.com/photos/414029/pexels-photo-414029.jpeg', 400.00, 'Personal training.', 'Workout plans and coaching.'),
(16, 'Cooking Classes', '2025-04-16 10:30:00', 16, 'https://images.pexels.com/photos/3184192/pexels-photo-3184192.jpeg', 250.00, 'Learn to cook.', 'Beginner to advanced levels.'),
(17, 'Home Cleaning', '2025-04-17 11:00:00', 17, 'https://images.pexels.com/photos/4239038/pexels-photo-4239038.jpeg', 150.00, 'Residential cleaning.', 'Deep cleaning and maintenance.'),
(18, 'Car Repair', '2025-04-18 12:30:00', 18, 'https://images.pexels.com/photos/3807305/pexels-photo-3807305.jpeg', 600.00, 'Auto repair services.', 'Maintenance and fixing.'),
(19, 'Photography Editing', '2025-04-19 14:00:00', 19, 'https://images.pexels.com/photos/10992930/pexels-photo-10992930.jpeg', 350.00, 'Photo retouching.', 'Professional editing and corrections.'),
(20, 'Event Planning', '2025-04-20 12:30:00', 20, 'https://images.pexels.com/photos/587741/pexels-photo-587741.jpeg', 1700.00, 'Plan your perfect event.', 'Weddings, corporate events, and parties.');

-- Insert comments (id autoincrements)
INSERT INTO comments (service_id, user_id, published, text, rating) VALUES
(1, 2, '2025-04-02 12:00:00', 'Awesome website service!', 5),
(1, 3, '2025-04-02 13:00:00', 'Very professional and quick.', 4),
(2, 1, '2025-04-03 15:00:00', 'Loved the designs!', 5),
(3, 4, '2025-04-04 16:30:00', 'My traffic increased a lot.', 3),
(4, 5, '2025-04-05 10:00:00', 'The app works perfectly.', 5),
(5, 6, '2025-04-06 11:15:00', 'Great writing style.', 4),
(6, 7, '2025-04-07 12:45:00', 'Effective marketing campaigns.', 5),
(7, 8, '2025-04-08 13:30:00', 'Video quality was amazing.', 4),
(8, 9, '2025-04-09 14:00:00', 'Professional photographer.', 5),
(9, 10, '2025-04-10 09:30:00', 'Managed my social accounts well.', 3),
(10, 11, '2025-04-11 10:45:00', 'UX design exceeded expectations.', 5),
(11, 12, '2025-04-12 12:00:00', 'Quick and helpful support.', 4),
(12, 13, '2025-04-13 13:15:00', 'Translated documents flawlessly.', 5),
(13, 14, '2025-04-14 14:30:00', 'Very reliable accountant.', 4),
(14, 15, '2025-04-15 15:45:00', 'Legal advice was spot on.', 3),
(15, 16, '2025-04-16 16:00:00', 'Motivating trainer!', 5),
(16, 17, '2025-04-17 17:15:00', 'Loved the cooking classes.', 4),
(17, 18, '2025-04-18 18:30:00', 'My home has never been cleaner.', 5),
(18, 19, '2025-04-19 19:45:00', 'Fixed my car quickly.', 4),
(19, 20, '2025-04-20 20:00:00', 'Editing was professional.', 5),
(20, 3, '2025-04-21 17:00:00', 'Stress-free event planning.', 4);

-- Insert categories
INSERT INTO categories (id, name) VALUES
(1, 'Web Development'),
(2, 'Graphic Design'),
(3, 'SEO'),
(4, 'Mobile Apps'),
(5, 'Content Writing'),
(6, 'Marketing'),
(7, 'Video Production'),
(8, 'Photography'),
(9, 'Social Media'),
(10, 'UX/UI Design'),
(11, 'IT Support'),
(12, 'Translation'),
(13, 'Accounting'),
(14, 'Legal'),
(15, 'Fitness'),
(16, 'Cooking'),
(17, 'Cleaning'),
(18, 'Automotive'),
(19, 'Photo Editing'),
(20, 'Event Planning');

-- Link services and categories
INSERT INTO service_categories (service_id, category_id) VALUES
(1, 1),
(1, 3),
(2, 2),
(2, 6),
(3, 3),
(3, 6),
(4, 4),
(4, 10),
(5, 5),
(5, 6),
(6, 6),
(6, 9),
(7, 7),
(7, 6),
(8, 8),
(8, 19),
(9, 9),
(9, 6),
(10, 10),
(10, 2),
(11, 11),
(12, 12),
(13, 13),
(14, 14),
(15, 15),
(16, 16),
(17, 17),
(18, 18),
(19, 19),
(20, 20);
