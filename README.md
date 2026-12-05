# DeskSync — Sistema Web de Gestión Centralizada de Tickets de Soporte

Aplicación web de mesa de ayuda (*Help Desk*) desarrollada bajo arquitectura **Modelo-Vista-Controlador (MVC)** en **PHP 8** y **MySQL / MariaDB**, orientada a centralizar la recepción, derivación, trazabilidad y cierre de incidencias técnicas en pequeñas y medianas empresas (MYPE).

---

## 1. Requisitos del Entorno

Para ejecutar el proyecto en un entorno local se requiere:

* **Servidor Web:** Apache 2.4+ o Nginx (recomendado: **Laragon**, **XAMPP** o **WAMP**).
* **Intérprete PHP:** Versión **8.1 o superior** con la extensión **`pdo_mysql`** habilitada.
* **Motor de Base de Datos:** **MySQL 8.0+** o **MariaDB 10.6+**.
* **Navegador Web:** Chrome, Edge, Firefox o Brave actualizado.

---

## 2. Guía de Instalación y Puesta en Marcha

### Paso 1: Ubicar el proyecto en el servidor web
Copie o clone la carpeta raíz `desksync` dentro del directorio público de su servidor local:

* **Laragon:** `C:\laragon\www\desksync`
* **XAMPP:** `C:\xampp\htdocs\desksync`
* **WAMP:** `C:\wamp64\www\desksync`

### Paso 2: Iniciar los servicios
Abra el panel de control de su servidor local (por ejemplo, Laragon) e inicie los servicios de **Apache** y **MySQL / MariaDB**.

### Paso 3: Crear e importar la base de datos
1. Abra su gestor de base de datos (**DBeaver**, **HeidiSQL** o **phpMyAdmin**).
2. Conéctese al servidor local (por defecto: usuario `root`, sin contraseña, puerto `3306`).
3. Ejecute el script **`desksync_db.sql`** ubicado en la raíz del proyecto.
   * Este script crea automáticamente la base de datos `desksync_db` con codificación `utf8mb4_unicode_ci`, las 4 tablas normalizadas en **3FN** (`usuario`, `grupo_soporte`, `ticket`, `bitacora`) y un conjunto de datos de prueba listos para evaluar el sistema.

### Paso 4: Verificar credenciales de conexión (opcional)
Si su entorno local utiliza usuario `root` sin contraseña en `127.0.0.1`, **no requiere modificar nada**. Si su motor MySQL tiene contraseña o utiliza otro puerto, edite el archivo **`config/conexion.php`**:

```php
$host = '127.0.0.1'; // Si usa otro puerto, ej: '127.0.0.1:3307'
$db   = 'desksync_db';
$user = 'root';
$pass = '';          // Ingrese aquí su contraseña de MySQL si corresponde
```

### Paso 5: Acceder a la aplicación desde el navegador
Ingrese a la siguiente dirección en su navegador:

```text
http://localhost/desksync/index.php?ruta=login
```

*(Si utiliza Laragon con Virtual Hosts activos, también puede ingresar mediante `http://desksync.test/index.php?ruta=login`).*

> **Alternativa sin Apache (Servidor embebido de PHP):**  
> Con MySQL activo, abra una terminal en la carpeta `desksync/` y ejecute `php -S localhost:8000`. Luego abra `http://localhost:8000/index.php?ruta=login`.

---

## 3. Credenciales de Prueba por Perfil Operativo

El sistema implementa control de acceso basado en roles (**RBAC**). Puede iniciar sesión ingresando tanto el **RUN** como el **correo electrónico** del usuario. **Todas las cuentas precargadas comparten la contraseña `password`:**

| Perfil (Rol) | Nombre Completo | RUN | Correo de Acceso | Contraseña | Alcance y Permisos en el Sistema |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Encargado** | Carlos Mendoza Silva | `11111111-1` | `encargado@desksync.cl` | `password` | Supervisión total, bandeja general, asignación de técnicos, ajuste de prioridad, CRUD de usuarios/grupos y reportes KPI. |
| **Técnico** | Valentina Rojas Pérez | `22222222-2` | `vrojas@desksync.cl` | `password` | Bandeja filtrada con sus tickets asignados, cambio de estado con respaldo obligatorio en bitácora y observaciones técnicas. |
| **Técnico** | Diego Soto Muñoz | `33333333-3` | `dsoto@desksync.cl` | `password` | Bandeja filtrada con sus tickets asignados, diagnóstico y resolución de incidencias. |
| **Solicitante** | Ana Fuentes López | `44444444-4` | `afuentes@desksync.cl` | `password` | Creación de nuevos tickets, consulta de historial propio y revisión de trazabilidad cronológica. |
| **Solicitante** | Christian Escobar | `15678432-K` | `cescobar@desksync.cl` | `password` | Registro y seguimiento de solicitudes propias. |

---

## 4. Casos de Prueba Precargados para Evaluación

Al importar `desksync_db.sql` se cargan 3 tickets representativos del ciclo de vida completo (`Abierto`, `Pendiente` y `Resuelto`) para facilitar la revisión funcional:

1. **`TCK-2026-0001` (Estado: `Pendiente` | Prioridad: `Alta`):** Asignado a la técnico *Valentina Rojas Pérez*. Permite verificar la bitácora cronológica y el cambio de estado a `Resuelto` desde el perfil Técnico.
2. **`TCK-2026-0002` (Estado: `Abierto` | Prioridad: `Crítica`):** Sin técnico asignado. Ideal para ingresar como **Encargado** (`11111111-1`), abrir el detalle del caso y derivarlo a un especialista.
3. **`TCK-2026-0003` (Estado: `Resuelto` | Prioridad: `Media`):** Atendido por *Diego Soto Muñoz*. Ideal para ingresar como **Solicitante** (`44444444-4`) y verificar la línea de tiempo completa de solución en la bitácora.

---

## 5. Arquitectura del Proyecto

```text
desksync/
├── config/
│   └── conexion.php                  # Instancia única PDO hacia desksync_db (utf8mb4)
├── app/
│   ├── modelos/
│   │   ├── UsuarioModelo.php         # Autenticación, alta, edición y vigencia lógica
│   │   ├── GrupoModelo.php           # Gestión de áreas técnicas de soporte
│   │   ├── TicketModelo.php          # Ciclo de vida de tickets, correlativos y KPI
│   │   └── BitacoraModelo.php        # Registro cronológico inmutable de eventos
│   ├── controladores/
│   │   ├── AuthControlador.php       # Sesiones, tokens CSRF y middleware RBAC
│   │   ├── TicketControlador.php     # Registro, derivación, estados y control IDOR
│   │   ├── UsuarioControlador.php    # Mantenedor de cuentas y validación RUN Módulo 11
│   │   ├── GrupoControlador.php      # Mantenedor de grupos de soporte
│   │   └── ReporteControlador.php    # Filtros analíticos y consolidación de métricas
│   └── vistas/
│       ├── plantillas/               # Cabecera, navegación dinámica por rol y pie
│       ├── auth/login.php            # Inicio de sesión unificado por RUN o correo
│       ├── panel/inicio.php          # Panel de bienvenida según perfil operativo
│       ├── tickets/                  # Bandeja filtrable, creación y detalle con bitácora
│       └── admin/                    # Mantenedores de usuarios, grupos y reportes KPI
├── public/
│   ├── css/estilos.css               # Diseño responsivo conforme a WCAG 2.2 AA y @media print
│   └── js/validaciones.js            # Algoritmo RUN Módulo 11, fechas y confirmaciones
├── desksync_db.sql                   # Script DDL/DML completo (estructura 3FN + datos iniciales)
├── README.md                         # Documentación de instalación y puesta en marcha
└── index.php                         # Front Controller y configuración segura de cookies
```

---

## 6. Controles de Seguridad e Integridad Implementados

* **Prevención de Inyección SQL (OWASP A03):** Consultas preparadas mediante PDO con emulación desactivada (`PDO::ATTR_EMULATE_PREPARES => false`).
* **Protección de Credenciales (OWASP A02):** Contraseñas almacenadas exclusivamente mediante hash **Bcrypt** (`password_hash` / `password_verify`).
* **Mitigación CSRF:** Tokens criptográficos de 256 bits (`bin2hex(random_bytes(32))`) verificados en tiempo constante mediante `hash_equals()` en cada petición `POST`.
* **Control RBAC y Anti-IDOR (OWASP A01):** Verificación estricta de sesión, expiración por inactividad y validación de propiedad de cada ticket en servidor para impedir acceso horizontal no autorizado por URL.
* **Validación de RUN Chileno:** Verificación de formato y dígito verificador mediante algoritmo **Módulo 11** tanto en frontend (`validaciones.js`) como en backend (`UsuarioControlador.php`).

---

## 7. Solución de Problemas Frecuentes

* **Error `Error interno de conexión con el servicio de datos`:** Verifique que el servicio MySQL esté iniciado y que la base de datos `desksync_db` haya sido creada ejecutando `desksync_db.sql`. Revise usuario, contraseña y puerto en `config/conexion.php`.
* **Error `could not find driver`:** Habilite la extensión `extension=pdo_mysql` en su archivo `php.ini` y reinicie Apache.
* **Error `404 Not Found`:** Asegúrese de que la carpeta dentro de `www/` o `htdocs/` conserve exactamente el nombre `desksync` en minúsculas.