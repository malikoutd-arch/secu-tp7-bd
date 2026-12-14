/* Exo 4: create the database */
CREATE DATABASE db_persons;

/* Exo 5: list the databases */
SHOW DATABASES;

/* Exo 6: select the database and create the table */
USE db_persons;
CREATE TABLE person (id INT PRIMARY KEY,
                     nom VARCHAR(20),
                     prenom VARCHAR(20),
                     points FLOAT);

/* Exo 7: list the tables */
SHOW TABLES;
USE mysql;
SHOW TABLES;
USE db_persons;

/* Exo 8: read the content of a table */
SELECT * FROM information_schema.PARTITIONS;
SELECT table_catalog, table_name, avg_row_length FROM information_schema.PARTITIONS LIMIT 5;
SELECT table_name FROM information_schema.PARTITIONS LIMIT 5;

/* Exo 9: show the structure of a table */
DESCRIBE person;
DESCRIBE information_schema.PARTITIONS;

/* Exo 10: CRUD */
INSERT INTO person VALUES(1, "JOHN", "DOE", 15);
INSERT INTO person VALUES(2, "BOB", "CARLTON", 9);
SELECT * FROM person;
SELECT NOM, PRENOM FROM person;
DELETE FROM person WHERE id = 2;
UPDATE person SET points=18 WHERE id=1;
SELECT * FROM person;
