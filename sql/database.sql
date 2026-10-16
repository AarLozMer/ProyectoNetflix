DELIMITER //


DROP TABLE IF EXISTS users_peliculas; //
DROP TABLE IF EXISTS users; //
DROP TABLE IF EXISTS peliculas; //


//
CREATE TABLE users (
  id int AUTO_INCREMENT PRIMARY KEY,
  name varchar(255),
  address varchar(255),
  phone varchar(16),
  birthdate date,
  password varchar(255),
  email varchar(255) UNIQUE
);
//
CREATE TABLE peliculas (
  uuid varchar(32) PRIMARY KEY,
  nombre varchar(255),
  length int,
  synopsis longtext,
  type varchar(10)
);
//
CREATE TABLE users_peliculas(
    id_usuario int references users(id) ON DELETE CASCADE ,
    uuid_pelicula varchar(32) references peliculas(uuid) ON DELETE CASCADE,
    CONSTRAINT pk_users_peliculas PRIMARY KEY (id_usuario, uuid_pelicula)
);

//

INSERT INTO users(name, address, phone, birthdate, password, email)
VALUES ('Carlos Martinez', 'Av. Reina Sofia',
        '+34567890123',STR_TO_DATE('26/05/2022', '%d/%c/%Y'),
        '12345678', 'carlos@email.com');

//
