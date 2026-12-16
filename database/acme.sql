-- =====================================================================
--  Prueba técnica - Transportes ACME S.A.
--  Script de creación de la base de datos "acme"
--  Motor: MySQL 8 / MariaDB 10.4 o superior (InnoDB, utf8mb4)
--  Autora: Valery Michell Ariza Hernández
-- =====================================================================
--  Se puede ejecutar completo desde phpMyAdmin (pestaña SQL), MySQL
--  Workbench o la consola:  mysql -u root -p < database/acme.sql
--  Es seguro ejecutarlo varias veces (no borra datos).
-- =====================================================================

CREATE DATABASE IF NOT EXISTS acme
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE acme;

-- ---------------------------------------------------------------------
--  Catálogo de ciudades (normaliza la ciudad de residencia de personas)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS ciudades (
  id            SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador de la ciudad',
  nombre        VARCHAR(60)       NOT NULL COMMENT 'Nombre de la ciudad o municipio',
  departamento  VARCHAR(60)       NOT NULL COMMENT 'Departamento al que pertenece',
  PRIMARY KEY (id),
  UNIQUE KEY uq_ciudades_nombre_departamento (nombre, departamento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Catálogo de ciudades de Colombia';

-- ---------------------------------------------------------------------
--  Catálogo de marcas de vehículos
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS marcas (
  id      SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador de la marca',
  nombre  VARCHAR(40)       NOT NULL COMMENT 'Nombre comercial de la marca',
  PRIMARY KEY (id),
  UNIQUE KEY uq_marcas_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Catálogo de marcas de vehículos';

-- ---------------------------------------------------------------------
--  Personas: conductores y propietarios.
--  Ambos roles comparten exactamente los mismos datos, por eso se
--  guardan en una sola tabla. Una misma persona puede ser conductora
--  de un vehículo y propietaria de otro (o del mismo) sin duplicarse.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS personas (
  id              INT UNSIGNED      NOT NULL AUTO_INCREMENT COMMENT 'Identificador interno',
  cedula          VARCHAR(10)       NOT NULL COMMENT 'Número de cédula (solo dígitos)',
  primer_nombre   VARCHAR(30)       NOT NULL COMMENT 'Primer nombre',
  segundo_nombre  VARCHAR(30)           NULL COMMENT 'Segundo nombre (opcional)',
  apellidos       VARCHAR(60)       NOT NULL COMMENT 'Apellidos',
  direccion       VARCHAR(100)      NOT NULL COMMENT 'Dirección de residencia',
  telefono        VARCHAR(10)       NOT NULL COMMENT 'Teléfono de contacto (10 dígitos)',
  ciudad_id       SMALLINT UNSIGNED NOT NULL COMMENT 'Ciudad de residencia',
  creado_en       DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Fecha de registro',
  actualizado_en  DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Última modificación',
  PRIMARY KEY (id),
  UNIQUE KEY uq_personas_cedula (cedula),
  KEY idx_personas_apellidos (apellidos, primer_nombre),
  KEY idx_personas_ciudad (ciudad_id),
  CONSTRAINT fk_personas_ciudad
    FOREIGN KEY (ciudad_id) REFERENCES ciudades (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_personas_cedula   CHECK (cedula REGEXP '^[0-9]{5,10}$'),
  CONSTRAINT chk_personas_telefono CHECK (telefono REGEXP '^[0-9]{10}$')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Conductores y propietarios de vehículos';

-- ---------------------------------------------------------------------
--  Vehículos
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS vehiculos (
  id              INT UNSIGNED                  NOT NULL AUTO_INCREMENT COMMENT 'Identificador interno',
  placa           CHAR(6)                       NOT NULL COMMENT 'Placa: ABC123 (carro) o ABC12D (moto)',
  color           VARCHAR(30)                   NOT NULL COMMENT 'Color del vehículo',
  marca_id        SMALLINT UNSIGNED             NOT NULL COMMENT 'Marca del vehículo',
  tipo            ENUM('PARTICULAR','PUBLICO')  NOT NULL COMMENT 'Tipo de servicio',
  conductor_id    INT UNSIGNED                  NOT NULL COMMENT 'Persona asignada como conductor',
  propietario_id  INT UNSIGNED                  NOT NULL COMMENT 'Persona propietaria del vehículo',
  creado_en       DATETIME                      NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Fecha de registro',
  actualizado_en  DATETIME                      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Última modificación',
  PRIMARY KEY (id),
  UNIQUE KEY uq_vehiculos_placa (placa),
  KEY idx_vehiculos_marca (marca_id),
  KEY idx_vehiculos_conductor (conductor_id),
  KEY idx_vehiculos_propietario (propietario_id),
  CONSTRAINT fk_vehiculos_marca
    FOREIGN KEY (marca_id) REFERENCES marcas (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_vehiculos_conductor
    FOREIGN KEY (conductor_id) REFERENCES personas (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_vehiculos_propietario
    FOREIGN KEY (propietario_id) REFERENCES personas (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_vehiculos_placa CHECK (placa REGEXP '^[A-Z]{3}([0-9]{3}|[0-9]{2}[A-Z])$')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Vehículos utilizados en la operación diaria';

-- ---------------------------------------------------------------------
--  Vista del informe solicitado por la empresa
--  (placa, marca, nombre completo del conductor y del propietario)
-- ---------------------------------------------------------------------
CREATE OR REPLACE VIEW vw_informe_vehiculos AS
SELECT
  v.placa,
  m.nombre AS marca,
  CONCAT_WS(' ', c.primer_nombre, c.segundo_nombre, c.apellidos) AS conductor,
  CONCAT_WS(' ', p.primer_nombre, p.segundo_nombre, p.apellidos) AS propietario
FROM vehiculos v
  INNER JOIN marcas   m ON m.id = v.marca_id
  INNER JOIN personas c ON c.id = v.conductor_id
  INNER JOIN personas p ON p.id = v.propietario_id;

-- ---------------------------------------------------------------------
--  Datos de los catálogos
-- ---------------------------------------------------------------------
INSERT IGNORE INTO ciudades (nombre, departamento) VALUES
  ('Leticia', 'Amazonas'),
  ('Medellín', 'Antioquia'),
  ('Bello', 'Antioquia'),
  ('Envigado', 'Antioquia'),
  ('Itagüí', 'Antioquia'),
  ('Rionegro', 'Antioquia'),
  ('Arauca', 'Arauca'),
  ('San Andrés', 'San Andrés y Providencia'),
  ('Barranquilla', 'Atlántico'),
  ('Soledad', 'Atlántico'),
  ('Malambo', 'Atlántico'),
  ('Puerto Colombia', 'Atlántico'),
  ('Sabanalarga', 'Atlántico'),
  ('Cartagena', 'Bolívar'),
  ('Magangué', 'Bolívar'),
  ('Tunja', 'Boyacá'),
  ('Manizales', 'Caldas'),
  ('Florencia', 'Caquetá'),
  ('Yopal', 'Casanare'),
  ('Popayán', 'Cauca'),
  ('Valledupar', 'Cesar'),
  ('Quibdó', 'Chocó'),
  ('Montería', 'Córdoba'),
  ('Bogotá D.C.', 'Bogotá D.C.'),
  ('Soacha', 'Cundinamarca'),
  ('Zipaquirá', 'Cundinamarca'),
  ('Fusagasugá', 'Cundinamarca'),
  ('Inírida', 'Guainía'),
  ('San José del Guaviare', 'Guaviare'),
  ('Neiva', 'Huila'),
  ('Riohacha', 'La Guajira'),
  ('Santa Marta', 'Magdalena'),
  ('Ciénaga', 'Magdalena'),
  ('Villavicencio', 'Meta'),
  ('Pasto', 'Nariño'),
  ('Ipiales', 'Nariño'),
  ('Cúcuta', 'Norte de Santander'),
  ('Mocoa', 'Putumayo'),
  ('Armenia', 'Quindío'),
  ('Pereira', 'Risaralda'),
  ('Dosquebradas', 'Risaralda'),
  ('Bucaramanga', 'Santander'),
  ('Floridablanca', 'Santander'),
  ('Barrancabermeja', 'Santander'),
  ('Sincelejo', 'Sucre'),
  ('Ibagué', 'Tolima'),
  ('Cali', 'Valle del Cauca'),
  ('Palmira', 'Valle del Cauca'),
  ('Buenaventura', 'Valle del Cauca'),
  ('Tuluá', 'Valle del Cauca'),
  ('Mitú', 'Vaupés'),
  ('Puerto Carreño', 'Vichada');

INSERT IGNORE INTO marcas (nombre) VALUES
  ('AKT'), ('Audi'), ('Auteco'), ('Bajaj'), ('BMW'), ('BYD'), ('Chery'),
  ('Chevrolet'), ('Citroën'), ('DFSK'), ('Dodge'), ('Fiat'), ('Ford'),
  ('Foton'), ('Great Wall'), ('Hero'), ('Hino'), ('Honda'), ('Hyundai'),
  ('International'), ('Isuzu'), ('JAC'), ('Jeep'), ('Kenworth'), ('Kia'),
  ('KTM'), ('Mazda'), ('Mercedes-Benz'), ('Mitsubishi'), ('Nissan'),
  ('Peugeot'), ('Renault'), ('Scania'), ('Subaru'), ('Suzuki'), ('Tesla'),
  ('Toyota'), ('TVS'), ('Victory'), ('Volkswagen'), ('Volvo'), ('Yamaha'),
  ('Otra');
