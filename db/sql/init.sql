CREATE DATABASE test_db;
CREATE TABLE test_db.users (id INT AUTO_INCREMENT NOT NULL PRIMARY KEY, name VARCHAR(50) NOT NULL);
INSERT INTO test_db.users (id, name) VALUES (1, 'test01');
INSERT INTO test_db.users (id, name) VALUES (2, 'test02');
INSERT INTO test_db.users (id, name) VALUES (3, 'test03');
INSERT INTO test_db.users (id, name) VALUES (4, 'test04');