-- =====================================================================
--  Datos de prueba (opcional) - Transportes ACME S.A.
--  Ejecutar DESPUÉS de acme.sql. Todos los datos son ficticios.
--  Es seguro ejecutarlo varias veces (INSERT IGNORE).
-- =====================================================================

USE acme;

INSERT IGNORE INTO personas
  (cedula, primer_nombre, segundo_nombre, apellidos, direccion, telefono, ciudad_id)
VALUES
  ('1043876521', 'Carlos', 'Andrés', 'Mendoza Pérez', 'Calle 72 # 45-18', '3014567890',
     (SELECT id FROM ciudades WHERE nombre = 'Barranquilla' AND departamento = 'Atlántico')),
  ('32789456', 'Luz', 'Marina', 'Gómez Rodríguez', 'Carrera 21 # 30-05', '3157894561',
     (SELECT id FROM ciudades WHERE nombre = 'Soledad' AND departamento = 'Atlántico')),
  ('1129563874', 'Jorge', NULL, 'Ramírez Castro', 'Avenida Circunvalar # 110-40', '3205551234',
     (SELECT id FROM ciudades WHERE nombre = 'Barranquilla' AND departamento = 'Atlántico')),
  ('80456123', 'Martha', 'Lucía', 'Herrera Díaz', 'Calle 100 # 15-20 Apto 502', '3108889900',
     (SELECT id FROM ciudades WHERE nombre = 'Bogotá D.C.' AND departamento = 'Bogotá D.C.')),
  ('1001234567', 'Andrés', 'Felipe', 'Torres Villa', 'Carrera 43A # 1 Sur-50', '3006781234',
     (SELECT id FROM ciudades WHERE nombre = 'Medellín' AND departamento = 'Antioquia')),
  ('22654789', 'Rosa', 'Elena', 'Charris Pertuz', 'Transversal 44 # 98-12', '3043219876',
     (SELECT id FROM ciudades WHERE nombre = 'Malambo' AND departamento = 'Atlántico'));

INSERT IGNORE INTO vehiculos
  (placa, color, marca_id, tipo, conductor_id, propietario_id)
VALUES
  ('KLM452', 'Blanco', (SELECT id FROM marcas WHERE nombre = 'Chevrolet'), 'PUBLICO',
     (SELECT id FROM personas WHERE cedula = '1043876521'),
     (SELECT id FROM personas WHERE cedula = '32789456')),
  ('WPN318', 'Gris Plata', (SELECT id FROM marcas WHERE nombre = 'Renault'), 'PARTICULAR',
     (SELECT id FROM personas WHERE cedula = '80456123'),
     (SELECT id FROM personas WHERE cedula = '80456123')),
  ('TGH209', 'Amarillo', (SELECT id FROM marcas WHERE nombre = 'Hyundai'), 'PUBLICO',
     (SELECT id FROM personas WHERE cedula = '1129563874'),
     (SELECT id FROM personas WHERE cedula = '32789456')),
  ('SXR77F', 'Negro', (SELECT id FROM marcas WHERE nombre = 'Yamaha'), 'PARTICULAR',
     (SELECT id FROM personas WHERE cedula = '1001234567'),
     (SELECT id FROM personas WHERE cedula = '1001234567')),
  ('UFA631', 'Rojo', (SELECT id FROM marcas WHERE nombre = 'Mazda'), 'PARTICULAR',
     (SELECT id FROM personas WHERE cedula = '22654789'),
     (SELECT id FROM personas WHERE cedula = '1043876521'));
