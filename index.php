<?php
// Si la carpeta del proyecto se abre directamente (ej. http://localhost/acme/),
// se redirige a la carpeta pública donde está la aplicación.
header('Location: public/');
exit;
