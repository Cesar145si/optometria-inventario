optometria-inventario/
├── public/                  # Único directorio expuesto al servidor web
│   ├── index.php
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── img/
│   └── .htaccess
│
├── src/                     # Lógica de aplicación (fuera del webroot)
│   ├── Controllers/         # Manejo de peticiones HTTP
│   ├── Models/              # Interacción con base de datos
│   ├── Views/               # Plantillas HTML/PHP
│   └── Core/                # Router, DB connection, helpers base
│
├── config/                  # Configuración de entorno
│   ├── database.php
│   └── app.php
│
├── database/                # Scripts SQL
    ├── migrations/          # Creación y alteración de tablas
    └── seeds/               # Datos iniciales