DROP TABLE IF EXISTS presence;
DROP TABLE IF EXISTS siences;
DROP TABLE IF EXISTS pref_groupe_mat;
DROP TABLE IF EXISTS pref_groupe;
DROP TABLE IF EXISTS pref_mat;
DROP TABLE IF EXISTS matiere;
DROP TABLE IF EXISTS etudiant;
DROP TABLE IF EXISTS prefeceur;
DROP TABLE IF EXISTS user;
DROP TABLE IF EXISTS groupe;
create table groupe (
    id_group INT AUTO_INCREMENT,
    nom   VARCHAR(50) NOT NULL,
    anne VARCHAR(20) NOT NULL,
    PRIMARY KEY (id_group)
);
create table user(
    id VARCHAR(20)  NOT NULL ,
    passeword VARCHAR(255) NOT NULL,
    rol VARCHAR(25) NOT NULL ,
    PRIMARY KEY (id)
);
CREATE TABLE prefeceur(
    id_p  VARCHAR(20)  NOT NULL ,
    nom VARCHAR(20)  NOT NULL ,
    PRIMARY KEY(id_p),
    FOREIGN KEY(id_p) REFERENCES  user(id)
);

CREATE TABLE etudiant(
    id_e VARCHAR(20)  NOT NULL ,
    nom VARCHAR(20)  NOT NULL ,
    id_group INT DEFAULT NULL,
    PRIMARY KEY(id_e),
    FOREIGN KEY(id_e) REFERENCES  user(id) ,
    FOREIGN KEY(id_group) REFERENCES  groupe(id_group)
);
CREATE TABLE matiere(
    nomMat VARCHAR(20)  NOT NULL,
    PRIMARY key(nomMat)
);
CREATE TABLE pref_groupe_mat(
    id_profseur VARCHAR(20)  NOT NULL ,
    nomMat VARCHAR(20)  NOT NULL ,
    id_g INT  NOT NULL ,
    PRIMARY KEY (id_profseur,id_g,nomMAT),
    FOREIGN KEY(nomMat) REFERENCES  matiere(nomMat),
    FOREIGN KEY(id_profseur) REFERENCES  user(id),
    FOREIGN KEY(id_g) REFERENCES  groupe(id_group)
);

CREATE table siences(
    id_s INT AUTO_INCREMENT ,
    id_group INT(1)  ,
    id_profseur VARCHAR(20) NOT NULL ,
    matiere VARCHAR(20) NOT NULL ,
    code VARCHAR(6) NOT NULL ,
    dat DATE Not Null ,  
    PRIMARY KEY (id_S),
    FOREIGN KEY(id_profseur) REFERENCES  user(id),
    FOREIGN KEY(matiere) REFERENCES  matiere(nomMat),
    FOREIGN KEY(id_group) REFERENCES  groupe(id_group)
);
CREATE TABLE presence (
   id_s INT NOT NULL ,
   id_e VARCHAR(20)  NOT NULL ,
   pre  VARCHAR(1)  ,
   PRIMARY KEY(id_s,id_e),
   FOREIGN KEY(id_e) REFERENCES  user(id),
   FOREIGN KEY(id_s) REFERENCES  siences(id_s)
);
INSERT INTO groupe(nom,anne)  VALUES("2GLSI1",2);
INSERT INTO groupe(nom,anne)  VALUES("2GLSI2",2);
INSERT INTO groupe(nom,anne)  VALUES("2GLSI3",2);
INSERT INTO groupe(nom,anne)  VALUES("2GLSI4",2);
INSERT INTO  user values('12401369',"123456","e");
INSERT INTO  user values('12345678',"123456","p");
INSERT INTO  etudiant values('12401369',"raslen",1);
INSERT INTO   matiere VALUES('base de donner');
INSERT INTO  prefeceur values('12345678',"mona");
INSERT INTO  pref_groupe_mat VALUES('12345678','base de donner',1);
INSERT INTO  pref_groupe_mat VALUES('12345678','base de donner',2);



