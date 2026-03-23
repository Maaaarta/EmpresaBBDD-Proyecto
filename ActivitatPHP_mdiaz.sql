CREATE DATABASE IF NOT EXISTS ActividadPHP;
USE ActividadPHP;

CREATE TABLE Usuaris (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    correu VARCHAR(100) NOT NULL,
    telefon VARCHAR(20),
    data_alta DATE,
    rol VARCHAR(50)
);

CREATE TABLE Projectes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    usuari_id INT,
    descripcio TEXT,
    data_inici DATE,
    data_fi DATE,
    FOREIGN KEY (usuari_id) REFERENCES Usuaris(id)
);

CREATE TABLE TipusTasques (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    descripcio VARCHAR(200)
);

CREATE TABLE Tasques (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titol VARCHAR(100) NOT NULL,
    projecte_id INT,
    tipus_id INT,
    descripcio TEXT,
    data_creacio DATE,
    estat VARCHAR(50),
    FOREIGN KEY (projecte_id) REFERENCES Projectes(id),
    FOREIGN KEY (tipus_id) REFERENCES TipusTasques(id)
);

CREATE TABLE RegistreHorari (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tasca_id INT,
    usuari_id INT,
    hores INT,
    data_registre DATE,
    comentari TEXT,
    FOREIGN KEY (tasca_id) REFERENCES Tasques(id),
    FOREIGN KEY (usuari_id) REFERENCES Usuaris(id)
);

INSERT INTO Usuaris (nom, correu, telefon, data_alta, rol) VALUES
('David', 'david@email.com', '600111222', '2023-01-10', 'Administrador'),
('Diana', 'diana@email.com', '600333444', '2023-02-15', 'Usuari'),
('Marc', 'marc@email.com', '600555666', '2023-03-20', 'Tècnic'),
('Laura', 'laura@email.com', '600777888', '2023-04-05', 'Project Manager');

INSERT INTO Projectes (nom, usuari_id, descripcio, data_inici, data_fi) VALUES
('Implantacions de nous membres al equip', 1, 'Integració de nous treballadors i configuració d\'equips', '2023-05-01', '2023-06-15'),
('Update de la web de Empresa', 2, 'Actualització del disseny i funcionalitats de la web corporativa', '2023-06-01', '2023-08-30'),
('Migració de base de dades', 3, 'Trasllat de dades a un nou servidor optimitzat', '2023-07-10', '2023-09-01'),
('Creació d\'app interna', 4, 'Aplicació per gestió interna de tasques', '2023-08-01', '2023-12-01');

INSERT INTO TipusTasques (nom, descripcio) VALUES
('Urgent', 'Requereix atenció immediata'),
('Normal', 'Prioritat estàndard'),
('Baixa Prioritat', 'Es pot fer quan hi hagi temps'),
('Planificada', 'Tasques previstes amb antelació');

INSERT INTO Tasques (titol, projecte_id, tipus_id, descripcio, data_creacio, estat) VALUES
('Arreglar login de la web', 1, 1, 'Error en autenticació d\'usuaris', '2023-05-03', 'En procés'),
('Arreglar els ordinadors', 2, 2, 'Revisió de hardware i software', '2023-06-10', 'Completada'),
('Optimitzar consultes SQL', 3, 4, 'Millorar rendiment de consultes lentes', '2023-07-15', 'Pendent'),
('Dissenyar interfície de l\'app', 4, 3, 'Creació del prototip', '2023-08-05', 'En procés');

INSERT INTO RegistreHorari (tasca_id, usuari_id, hores, data_registre, comentari) VALUES
(1, 1, 5, '2023-05-04', 'Investigació del problema'),
(2, 2, 2, '2023-06-12', 'Reparació ràpida'),
(3, 3, 4, '2023-07-18', 'Optimització inicial'),
(4, 4, 6, '2023-08-10', 'Primera versió del disseny');
