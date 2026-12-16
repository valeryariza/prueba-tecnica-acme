# Transportes ACME S.A. — Registro de vehículos

Prueba técnica desarrollada en **PHP nativo** (sin frameworks) con **MySQL**.

Autora: **Valery Michell Ariza Hernández**

Aplicación web para que Transportes ACME S.A. registre los vehículos de su operación diaria, sus conductores y sus
propietarios, consulte la información de cada vehículo con los datos de su conductor y de su propietario, y vea el
informe con placa, marca, nombre completo del conductor y nombre completo del propietario.

## Funcionalidades

- **Conductores y propietarios:** registrar, editar, buscar y eliminar. No deja eliminar a una persona que esté asignada a un vehículo.
- **Vehículos:** registrar, editar, buscar y eliminar, con su conductor y su propietario. El conductor y el propietario pueden ser la misma persona.
- **Consulta de vehículo:** ficha con todos los datos del vehículo, del conductor y del propietario.
- **Informe:** placa, marca, nombre completo del conductor y del propietario, con filtro, botón para imprimir y descarga en CSV (se abre en Excel).
- **Validación** de todos los campos en el servidor (PHP) y en la base de datos (llaves únicas, llaves foráneas y restricciones `CHECK`).
- **Seguridad:** PDO con sentencias preparadas, escape de HTML, token CSRF en los formularios y eliminación solo por POST con confirmación.
- **Diseño adaptable** a computador y celular.

## Entregables de la prueba

| Tarea | Dónde está |
|---|---|
| 1. Diseño escrito de la base de datos (tablas, campos, tipos, longitudes, índices, llaves y modelo entidad-relación) | `docs/Diseno_Base_de_Datos_ACME.pdf` y `docs/diagrama_entidad_relacion.png` |
| 2. Creación de las tablas en MySQL en la base de datos `acme` | `database/acme.sql` (datos de ejemplo opcionales en `database/datos_prueba.sql`) |
| 3. Aplicación en PHP con formularios e informes | carpetas `public/` y `src/` |

## Requisitos

- PHP 8.0 o superior con la extensión `pdo_mysql`
- MySQL 5.7 o superior, o MariaDB 10.4 o superior (por ejemplo, XAMPP)

## Instalación local con XAMPP

1. Copia la carpeta `acme` dentro de `C:\xampp\htdocs\`.
2. Abre el panel de XAMPP y enciende **Apache** y **MySQL**.
3. Entra a <http://localhost/phpmyadmin>, abre la pestaña **SQL**, pega el contenido de `database/acme.sql` y ejecútalo.
   Si quieres datos de ejemplo, ejecuta después `database/datos_prueba.sql`.
4. Abre <http://localhost/acme/> en el navegador.

La conexión por defecto es servidor `127.0.0.1`, usuario `root`, sin contraseña y base `acme`. Si tu MySQL usa otra
configuración, cámbiala en `src/config.php` o con las variables de entorno `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` y `DB_PASS`.

> También puedes crear la base por consola: `php database/instalar.php --con-datos-prueba`

### Sin XAMPP (servidor de PHP)

```bash
mysql -u root -p < database/acme.sql
php -S localhost:8000 -t public
```

Luego abre <http://localhost:8000>.

## Publicarla en Railway

El proyecto trae un `Dockerfile` listo. Al arrancar, el contenedor crea las tablas automáticamente si no existen.

1. Sube la carpeta a un repositorio de GitHub.
2. En Railway: **New Project → Deploy from GitHub repo** y escoge el repositorio.
3. En el mismo proyecto agrega una base de datos: **New → Database → MySQL**.
4. En el servicio de la aplicación, pestaña **Variables**, agrega:

   ```
   DB_HOST=${{MySQL.MYSQLHOST}}
   DB_PORT=${{MySQL.MYSQLPORT}}
   DB_USER=${{MySQL.MYSQLUSER}}
   DB_PASS=${{MySQL.MYSQLPASSWORD}}
   DB_NAME=acme
   CARGAR_DATOS_PRUEBA=1
   ```

   `CARGAR_DATOS_PRUEBA=1` es opcional: carga los datos de ejemplo.
5. En **Settings → Networking** pulsa **Generate Domain** para obtener el enlace público.

## Estructura del proyecto

```
acme/
├── index.php                  Redirige a public/
├── public/                    Páginas de la aplicación (raíz del sitio)
│   ├── index.php              Inicio con resumen
│   ├── vehiculos.php          Listado y búsqueda de vehículos
│   ├── vehiculo_form.php      Registrar / editar vehículo
│   ├── vehiculo_ver.php       Ficha del vehículo con conductor y propietario
│   ├── vehiculo_eliminar.php
│   ├── personas.php           Listado de conductores y propietarios
│   ├── persona_form.php       Registrar / editar persona
│   ├── persona_eliminar.php
│   ├── informe.php            Informe (pantalla, impresión y CSV)
│   └── assets/                CSS y JavaScript
├── src/
│   ├── bootstrap.php          Arranque: sesión, configuración y manejo de errores
│   ├── config.php             Datos de conexión
│   ├── Database.php           Conexión PDO
│   ├── Validador.php          Limpieza y validación de formularios
│   ├── helpers.php            Funciones de apoyo (escape, CSRF, mensajes)
│   ├── modelos/               Consultas SQL por tabla
│   └── vistas/                Encabezado, pie y página de error
├── database/
│   ├── acme.sql               Creación de la base, tablas, índices, vista y catálogos
│   ├── datos_prueba.sql       Datos de ejemplo (ficticios)
│   └── instalar.php           Instalador por consola
├── docs/                      Diseño de la base de datos (PDF) y diagrama E-R
├── docker/iniciar.sh          Script de arranque del contenedor
└── Dockerfile
```

## Modelo de datos (resumen)

- `personas`: conductores y propietarios en una sola tabla (tienen los mismos datos y una persona puede tener los dos roles).
- `vehiculos`: placa (única), color, marca, tipo (`PARTICULAR`/`PUBLICO`), `conductor_id` y `propietario_id` → `personas`.
- `marcas` y `ciudades`: catálogos para que los datos se escriban siempre igual.
- `vw_informe_vehiculos`: vista con el informe solicitado.

El detalle completo está en `docs/Diseno_Base_de_Datos_ACME.pdf`.
