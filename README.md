# UrbanPaws

Aplicación web para la gestión de servicios de cuidado de mascotas.

## Descripción

UrbanPaws es una plataforma MVC (Modelo-Vista-Controlador) desarrollada en PHP que permite a los usuarios gestionar servicios relacionados con sus mascotas, incluyendo:

- Registro y gestión de usuarios con diferentes perfiles (cliente, administrador, paseador)
- Gestión de mascotas y dueños
- Sistema de cofre digital y pagos
- Facturación y reportes
- Ubicación geográfica
- PQRSF (Peticiones, Quejas, Reclamos, Sugerencias y Felicitaciones)

## Estructura del Proyecto

```
├── controllers/     # Controladores de la aplicación
├── css/            # Hojas de estilo
├── db/             # Scripts de base de datos
├── img/            # Imágenes del proyecto
├── js/             # Archivos JavaScript
├── models/         # Modelos y conexión a base de datos
└── views/          # Vistas de la aplicación
```

## Requisitos Previos

- PHP 7.4 o superior
- MySQL 5.7 o superior / MariaDB
- Servidor web (Apache, Nginx)

## Instalación

1. Clona este repositorio
2. Configura tu servidor web para apuntar al directorio del proyecto
3. Importa la base de datos:
   ```bash
   mysql -u usuario -p < db/urbanpaws.sql
   ```
   Para agregar la página de administración de razas a una instalación existente:
   ```bash
   mysql -u usuario -p UrbanPaws < db/migrations/20261214_separate_razas_page.sql
   ```
4. Configura las credenciales de la base de datos en `models/conexion.php` y `models/config.php`
5. Accede a la aplicación desde tu navegador

## Tecnologías Utilizadas

- **Backend:** PHP
- **Base de Datos:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Frameworks/Librerías:**
  - Bootstrap 5.3.3
  - Bootstrap Icons
  - jQuery 3.7.1
  - DataTables
  - Font Awesome
  - Google Fonts (Poppins, Nunito)

## Módulos Principales

### Usuarios (`c/ musu*`)
- Registro y autenticación
- Gestión de perfiles
- Administración de usuarios

### Mascotas (`c/ mmas*`)
- Registro de mascotas
- Asociación con dueños
- Historial médico

### Pagos y Cofre (`c/ mcof*`)
- Gestión de cofre digital
- Procesamiento de pagos
- Validación de transacciones

### Facturación (`c/ mfac*`)
- Generación de facturas
- Listado y consulta
- Reportes

## Configuración

Edita los archivos de configuración en la carpeta `models/`:

- `conexion.php`: Parámetros de conexión a la base de datos
- `config.php`: Configuraciones generales de la aplicación

### Variables de entorno

Crea manualmente un archivo `.env` en la raíz del proyecto. El archivo `.env` no se versiona y cada integrante debe ajustar sus valores según su entorno.

```env
APP_URL=http://localhost/UrbanPaws
GOOGLE_MAPS_API_KEY=tu_clave
SMTP_HOST=
SMTP_PORT=587
SMTP_USER=
SMTP_PASS=
SMTP_FROM=
SMTP_FROM_NAME=UrbanPaws
SMTP_ENCRYPTION=tls
# SERV_MAIL_DISABLED=1
```

- `APP_URL`: URL base de la instalación. En Linux suele ser `http://localhost/UrbanPaws`; en Windows con XAMPP en el puerto 8080, `http://localhost:8080/UrbanPaws`.
- `GOOGLE_MAPS_API_KEY`: clave de Google Maps.
- `SMTP_*`: credenciales del servidor de correo para el módulo Servicios. Si aún no están configuradas, deja los campos vacíos o define `SERV_MAIL_DISABLED=1` para pruebas locales.

### Google Maps

El módulo Servicios usa Google Maps para crear rutas con trayecto A→B→A.

1. Entra a [Google Cloud Console](https://console.cloud.google.com/) y crea un proyecto.
2. Activa la facturación del proyecto. Sin facturación, Maps puede cargar parcialmente, pero **Places API (New), Routes API y Geocoding API responden 403** con “You must enable Billing” o “Permission denied on the service”.
3. En **APIs y servicios → Biblioteca**, habilita:
   - Maps JavaScript API
   - Places API (New)
   - Routes API
   - Geocoding API
4. En **Credenciales**, crea una clave de API.
5. Restringe la clave:
   - **Referentes HTTP:** `http://localhost/UrbanPaws/*`, `http://localhost:8080/UrbanPaws/*`, `http://127.0.0.1/UrbanPaws/*`, `http://127.0.0.1:8080/UrbanPaws/*` y el dominio de producción.
   - **Restricciones de API:** Maps JavaScript API, Places API (New), Routes API y Geocoding API.

Ajusta los referentes al puerto real de tu XAMPP (por ejemplo, `80` en Linux o `8080` en Windows).
6. Configura una alerta de presupuesto.
7. Guarda la clave en `.env`:

```env
GOOGLE_MAPS_API_KEY=tu_clave
```

Se usan **Places API (New)** y **Routes API** porque las versiones Legacy ya no se pueden habilitar en proyectos nuevos. **Geocoding API** se usa para obtener la dirección cuando el usuario marca A o B con clic en el mapa. Para los marcadores se usa `DEMO_MAP_ID`; en producción se puede reemplazar por un Map ID propio.

La clave de Maps se usa en el navegador. No la subas al repositorio y mantenla restringida por referente y por APIs.

Si el autocompletado devuelve `403 Permission denied`:
- Activa la **facturación** del proyecto. Es la causa del mensaje “You must enable Billing”.
- Si **Geocoding funciona pero Places y Routes fallan**, la facturación y los referentes están bien: falta habilitar/autorizar **Places API (New)** y **Routes API**.
- Confirma que **Places API (New)** esté habilitada y marcada en **Restricciones de API** de la clave. No sirve la “Places API” Legacy.
- Confirma que **Routes API** esté habilitada y marcada en **Restricciones de API**. No sirve “Directions API” Legacy.
- Confirma que el referente incluya el puerto real de tu instalación.
- Habilita **Geocoding API** para obtener la dirección al marcar A o B con clic en el mapa. Si falta, el punto se marca igual, pero solo se muestran coordenadas.

### Correo y expiración de solicitudes

Las notificaciones de Servicios usan PHPMailer y las variables SMTP de `.env`:

```env
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=correo@ejemplo.com
SMTP_PASS=clave_de_aplicacion
SMTP_FROM=correo@ejemplo.com
SMTP_FROM_NAME=UrbanPaws
SMTP_ENCRYPTION=tls
```

Las solicitudes de paseo expiran 30 minutos después de crearse. La revisión se hace al abrir las páginas de servicios y también con el cron:

```bash
* * * * * /opt/lampp/bin/php /opt/lampp/htdocs/UrbanPaws/cron/procesar_expiraciones.php
```

Para pruebas locales sin enviar correos, define `SERV_MAIL_DISABLED=1`.

## Rutas de Navegación

La aplicación utiliza parámetros GET para navegación:

| pg | Vista | Descripción |
|----|-------|-------------|
| 1  | vusucli | Usuario Cliente |
| 2  | vusuadmin | Usuario Administrador |
| 3  | vusupas | Usuario Paseador |
| 4  | vusupef | Perfil de Usuario |
| 5  | vusulisusu | Lista de Usuarios |
| 6  | vusuval | Validación de Usuario |
| 7  | vusudatper | Datos Personales |
| 8  | vusuubi | Ubicación |
| 9  | vmasmas | Gestión de Mascotas |
| 10 | vmasdue | Dueños de Mascotas |

## Licencia

Este proyecto es de uso privado.

## Contacto

Para más información, contacta al equipo de desarrollo.
