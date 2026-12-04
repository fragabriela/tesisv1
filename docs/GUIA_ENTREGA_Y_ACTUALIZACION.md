# Guía de entrega, cambios y actualización

## 1. Objetivo de esta versión

Esta versión prepara el sistema de gestión de tesis para su entrega académica. Incluye la corrección de las asociaciones entre tutores y alumnos, un calendario de seguimiento de tesis, acceso diferenciado por rol, cambio de contraseña y la identidad visual de la Universidad Católica Campus Caacupé.

No se implementó la administración de múltiples coordinadores. Se mantiene como mejora futura.

## 2. Resumen de cambios

### 2.1 Asociación entre tutor y alumno

- Se corrigió la administración de asociaciones para que la selección de alumnos de un tutor no vincule accidentalmente al usuario tutor como alumno.
- La actualización de asociaciones se realiza dentro de una transacción de base de datos.
- Se agregó la pantalla **Mis alumnos** para el tutor.
- El tutor solamente consulta alumnos asociados mediante `tutor_alumno` o mediante una tesis asignada directamente con `tesis.tutor_id`.
- Desde la pantalla se muestran datos del alumno y sus tesis supervisadas.

Archivos principales:

- `app/Http/Controllers/Admin/UserManagementController.php`
- `app/Http/Controllers/MisAlumnosController.php`
- `resources/views/tutores/mis-alumnos.blade.php`

### 2.2 Calendario e historial académico

Se implementó el módulo **Seguimiento académico** con:

- Vista mensual y vista de lista.
- Registro persistente de eventos por tesis.
- Filtros por alumno, tutor y etapa.
- Fecha, estado y observaciones por evento.
- Consulta del detalle de cada evento.
- Creación, edición y eliminación por coordinador o administrador.
- Consulta de solo lectura para tutores y alumnos.

Etapas disponibles:

1. Presentación del tema de tesis.
2. Aprobación del tema de tesis.
3. Inicio del desarrollo de la tesis.
4. Seguimiento y revisión del tutor.
5. Aprobación de la tesis por el tutor.
6. Predefensa de tesis.
7. Correcciones finales.
8. Defensa final de tesis.
9. Finalización del proceso.

Estados disponibles:

- Pendiente.
- En proceso.
- Finalizada.

Acceso por rol:

| Rol | Alcance | Gestión de eventos |
| --- | --- | --- |
| Administrador | Todas las tesis | Crear, editar y eliminar |
| Coordinador | Todas las tesis | Crear, editar y eliminar |
| Tutor | Solamente sus tesis y alumnos | Solo lectura |
| Alumno | Solamente su propia tesis | Solo lectura |

Archivos principales:

- `app/Http/Controllers/SeguimientoTesisController.php`
- `app/Models/SeguimientoTesis.php`
- `resources/views/seguimientos/`
- `database/migrations/2026_12_03_000000_create_tesis_seguimientos_table.php`

### 2.3 Permisos nuevos

Se agregaron los permisos:

- `ver alumnos asignados`
- `ver seguimiento`

Las migraciones asignan los permisos a los roles existentes. No es necesario ejecutar un seeder para actualizar una base que ya contiene usuarios y roles.

Migraciones relacionadas:

- `2026_12_03_000001_add_tutor_students_permission.php`
- `2026_12_03_000002_add_thesis_tracking_permission.php`
- `2026_12_03_000003_grant_thesis_tracking_to_students.php`

### 2.4 Cambio de contraseña

Todos los usuarios autenticados pueden cambiar su propia contraseña desde **Configuración > Cambiar contraseña**.

La pantalla:

- Solicita la contraseña actual.
- Exige al menos 8 caracteres, letras y números.
- Solicita confirmación de la nueva contraseña.
- Permite mostrar u ocultar los campos.
- No permite modificar la contraseña de otro usuario.

Archivos principales:

- `app/Http/Controllers/PasswordController.php`
- `resources/views/perfil/password.blade.php`
- `tests/Feature/PasswordControllerTest.php`

### 2.5 Identidad visual institucional

- Se rediseñó completamente el inicio de sesión con los colores azul, celeste y blanco.
- Se incorporó el logo de la Universidad Católica Campus Caacupé.
- El diseño es adaptable a escritorio, tableta y celular.
- Se actualizó el nombre y logotipo del panel lateral y del precargador.

Activo utilizado por la aplicación:

- `public/img/catolica-caacupe.jpg`

Vista principal:

- `resources/views/auth/login.blade.php`

### 2.6 Preparación para entrega

- Se eliminó del menú la sección **Herramientas de desarrollo**.
- Se retiraron del menú el monitor de formularios y el diagnóstico de base de datos.
- Se mantuvieron los módulos académicos, reportes y administración.
- PHPUnit utiliza SQLite en memoria para evitar que `RefreshDatabase` borre la base local de desarrollo.
- Se corrigieron las pruebas existentes y se agregaron pruebas para el cambio de contraseña.

## 3. Actualización de una instalación existente

Estas instrucciones son para una computadora o servidor que ya tiene el proyecto instalado y datos que deben conservarse.

### 3.1 Requisitos

- PHP 8.1 o superior.
- Composer.
- MySQL.
- Extensiones PHP requeridas por Laravel.
- Git.
- Node.js solamente si se necesita recompilar recursos con Vite. Los cambios de esta entrega no requieren recompilación porque el estilo institucional está incluido en la vista.

### 3.2 Respaldar antes de actualizar

Realizar un respaldo de la base de datos antes de ejecutar migraciones.

Ejemplo:

```bash
mysqldump -u root -p tesisv1 > tesisv1_antes_actualizacion.sql
```

También se recomienda guardar una copia del archivo `.env` y de `storage/app`.

### 3.3 Descargar los cambios

Ubicarse en el proyecto:

```bash
cd C:\laragon\www\tesisv1
```

Comprobar que no existan cambios locales sin guardar:

```bash
git status
```

Descargar la versión nueva:

```bash
git pull
```

Si `git pull` informa conflictos, no ejecutar migraciones hasta resolverlos.

### 3.4 Instalar dependencias PHP

```bash
composer install --no-interaction --prefer-dist --optimize-autoloader
```

Para un servidor de producción puede utilizarse:

```bash
composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
```

No se agregaron paquetes Composer nuevos, pero ejecutar `composer install` mantiene la instalación sincronizada con `composer.lock`.

### 3.5 Verificar el entorno

Confirmar que `.env` conserve la conexión correcta:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://dominio-del-sistema

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tesisv1
DB_USERNAME=usuario
DB_PASSWORD=contraseña
```

No reemplazar un `.env` existente con `.env.example`.

### 3.6 Ejecutar migraciones

En desarrollo:

```bash
php artisan migrate
```

En producción:

```bash
php artisan migrate --force
```

Esto crea `tesis_seguimientos` y asigna los permisos nuevos a los roles existentes. Las migraciones no eliminan alumnos, tutores, tesis ni usuarios.

Verificar el resultado:

```bash
php artisan migrate:status
```

Las cuatro migraciones `2026_12_03_000000` a `2026_12_03_000003` deben aparecer como `Ran`.

### 3.7 Seeders: ¿hacen falta?

**No ejecutar seeders en una instalación existente o en producción.**

No son necesarios para esta actualización porque las migraciones crean y asignan los permisos requeridos. Ejecutar seeders podría agregar usuarios y datos de ejemplo.

Solo se utilizan seeders al crear una base nueva para desarrollo o demostración.

### 3.8 Limpiar cachés y permisos

```bash
php artisan permission:cache-reset
php artisan optimize:clear
php artisan view:cache
```

Opcionalmente, en un servidor con `.env` definitivo:

```bash
php artisan config:cache
```

No se recomienda ejecutar `route:cache` en esta versión porque el proyecto conserva rutas `Closure` de funcionalidades anteriores.

### 3.9 Enlace de almacenamiento

Si la instalación todavía no lo tiene:

```bash
php artisan storage:link
```

### 3.10 Permisos de carpetas en Linux

El usuario del servidor web debe poder escribir en:

- `storage/`
- `bootstrap/cache/`

Ejemplo orientativo:

```bash
chmod -R ug+rwX storage bootstrap/cache
```

La propiedad exacta depende del servidor y no debe cambiarse sin conocer el usuario que ejecuta PHP.

## 4. Instalación limpia para desarrollo o demostración

> Advertencia: `migrate:fresh` elimina todas las tablas y datos. Usarlo solamente en una base desechable.

```bash
php artisan migrate:fresh --seed
```

El `DatabaseSeeder` actual ejecuta `TesisSeeder` antes de crear las relaciones usuario-alumno y usuario-tutor. Para completar los datos demostrativos se deben ejecutar después:

```bash
php artisan db:seed --class=UserRelationshipsSeeder
php artisan db:seed --class=TesisSeeder
```

No ejecutar estos dos comandos repetidamente sobre una base con datos, porque `UserRelationshipsSeeder` crea usuarios de prueba.

Credenciales demostrativas definidas por `UserSeeder`:

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administrador | `admin@example.com` | `password` |
| Coordinador | `coordinador@example.com` | `password` |
| Tutor base | `tutor@example.com` | `password` |
| Alumno base | `alumno@example.com` | `password` |

Los usuarios adicionales creados por `UserRelationshipsSeeder` también utilizan `password`.

## 5. Pruebas

Ejecutar:

```bash
php artisan config:clear
vendor/bin/phpunit --testsuite Feature
```

En Windows también puede utilizarse:

```powershell
vendor\bin\phpunit --testsuite Feature
```

La configuración de PHPUnit utiliza SQLite en memoria, por lo que las pruebas no deben modificar la base MySQL configurada en `.env`.

Resultado esperado de esta entrega:

- 4 pruebas correctas.
- 13 aserciones correctas.

## 6. Verificación funcional posterior al despliegue

### Administrador o coordinador

1. Iniciar sesión.
2. Abrir **Seguimiento académico**.
3. Registrar una etapa con fecha, estado y observación.
4. Editar el evento.
5. Comprobar los filtros por alumno, tutor y etapa.

### Tutor

1. Iniciar sesión con un usuario asociado a un tutor.
2. Comprobar el acceso a **Mis alumnos**.
3. Confirmar que solamente aparezcan sus alumnos.
4. Abrir **Seguimiento académico**.
5. Confirmar que solamente vea eventos de sus tesis y que no aparezcan botones de creación, edición o eliminación.

### Alumno

1. Iniciar sesión con un usuario asociado a un alumno.
2. Abrir **Seguimiento académico**.
3. Confirmar que solamente vea su propio proceso.
4. Verificar que el calendario sea de solo lectura.

### Todos los roles

1. Abrir **Configuración > Cambiar contraseña**.
2. Probar una contraseña actual incorrecta.
3. Cambiar la contraseña con una combinación válida.
4. Cerrar sesión y volver a ingresar con la nueva contraseña.

### Identidad visual

1. Abrir `/login` en escritorio y celular.
2. Confirmar que se cargue `public/img/catolica-caacupe.jpg`.
3. Confirmar que el panel muestre **UC Caacupé** después de iniciar sesión.

## 7. Solución de problemas frecuentes

### El menú nuevo no aparece

```bash
php artisan permission:cache-reset
php artisan optimize:clear
```

Confirmar también que las migraciones de permisos figuren como ejecutadas.

### El calendario aparece vacío

- Confirmar que la tesis tenga `alumno_id` y `tutor_id` válidos.
- Confirmar que existan registros en `tesis_seguimientos`.
- Para un tutor, verificar que su usuario tenga un registro en `tutores.user_id`.
- Para un alumno, verificar que su usuario tenga un registro en `alumnos.user_id`.

### El login aparece sin estilos

```bash
php artisan view:clear
php artisan view:cache
```

Después realizar una recarga forzada del navegador con `Ctrl + F5`.

### El logo no aparece

Confirmar la existencia y permisos de lectura de:

```text
public/img/catolica-caacupe.jpg
```

## 8. Mejoras futuras recomendadas

- Validar formalmente con el profesor las nueve etapas del proceso.
- Permitir configurar etapas desde una tabla administrativa.
- Incorporar notificaciones por vencimientos y cambios de estado.
- Agregar exportación del historial individual.
- Implementar múltiples coordinadores únicamente cuando el alcance académico lo requiera.
- Retirar o proteger en una revisión futura las rutas históricas de depuración que todavía existen en `routes/web.php`, aunque ya no se muestran en el menú.
