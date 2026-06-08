# 🔐 Panel de Administración - Emilse Modas

## Descripción
Panel de administración para gestionar lista de precios con grilla tipo Excel.

## 📁 Estructura de Archivos

```
/admin/
├── config.php           # Configuración (DB, credenciales)
├── login.php            # Página de login
├── logout.php           # Cerrar sesión
├── precios.php          # Grilla principal
├── .htaccess            # Protección de directorio
└── api/
    ├── products_list.php    # GET - Listar productos
    ├── product_update.php   # POST - Actualizar celda
    ├── product_create.php   # POST - Crear producto
    ├── product_delete.php   # POST - Eliminar producto
    └── bulk_update.php      # POST - Actualización masiva

/includes/
├── db.php               # Conexión PDO a MySQL
├── auth.php             # Autenticación y sesiones
├── security.php         # CSRF, rate limiting, validación
└── .htaccess            # Bloquear acceso directo

/sql/
└── migration.sql        # Script de creación de tablas
```

## 🚀 Instalación

### 1. Crear Base de Datos

Ejecutar el script SQL en phpMyAdmin o MySQL CLI:

```bash
mysql -u root -p < sql/migration.sql
```

O copiar el contenido de `sql/migration.sql` y ejecutarlo en phpMyAdmin.

### 2. Configurar Credenciales

Editar `/admin/config.php`:

```php
'database' => [
    'host' => 'localhost',
    'port' => 3306,
    'name' => 'emilsemodas',
    'user' => 'TU_USUARIO_DB',
    'pass' => 'TU_PASSWORD_DB',
],
```

### 3. Cambiar Contraseña Admin

⚠️ **IMPORTANTE**: Cambiar la contraseña por defecto antes de usar en producción.

Generar nuevo hash:
```bash
php -r "echo password_hash('TU_NUEVA_CONTRASEÑA', PASSWORD_BCRYPT);"
```

Copiar el hash generado y pegarlo en `/admin/config.php`:
```php
'admin' => [
    'username' => 'admin',
    'password_hash' => 'PEGAR_HASH_AQUI',
],
```

## 🔑 Credenciales por Defecto

- **Usuario**: `admin`
- **Contraseña**: `EmilseAdmin2024!`

⚠️ **CAMBIAR INMEDIATAMENTE EN PRODUCCIÓN**

## 📋 Uso del Panel

### Acceso
1. Ir a `/admin/login.php`
2. Ingresar credenciales
3. Serás redirigido a `/admin/precios.php`

### Funcionalidades

| Función | Descripción |
|---------|-------------|
| **Edición de celdas** | Click en cualquier celda para editar |
| **Autoguardado** | Cambios se guardan automáticamente (500ms debounce) |
| **Navegación** | Flechas, Tab, Enter para moverse |
| **Pegado masivo** | Ctrl+V desde Excel/Sheets |
| **Búsqueda** | Buscar por SKU, artículo, categoría, etc. |
| **Ordenamiento** | Click en cabecera de columna |
| **Nueva fila** | Botón "Nueva fila" |
| **Duplicar** | Ícono de copiar en cada fila |
| **Eliminar** | Ícono de papelera (con confirmación) |
| **Exportar** | Descargar CSV |

### Atajos de Teclado

| Tecla | Acción |
|-------|--------|
| `Tab` | Mover a celda derecha |
| `Shift+Tab` | Mover a celda izquierda |
| `Enter` | Confirmar y mover abajo |
| `Escape` | Cancelar edición |
| `Flechas` | Navegar entre celdas |
| `Ctrl+V` | Pegar desde portapapeles |

## 🔒 Seguridad Implementada

- ✅ Sesiones seguras (httponly, secure, samesite)
- ✅ Regeneración de session_id al login
- ✅ CSRF token en todas las operaciones
- ✅ Rate limiting en login (5 intentos, 15 min bloqueo)
- ✅ Password hashing con bcrypt
- ✅ Prepared statements (PDO)
- ✅ Whitelist de campos editables
- ✅ Validación de precios (≥ 0)
- ✅ Sanitización de salida HTML
- ✅ Headers de seguridad via .htaccess

## 📊 Columnas de la Grilla

| # | Campo | Tipo | Descripción |
|---|-------|------|-------------|
| 1 | `sku` | string | Código único (requerido) |
| 2 | `categoria` | string | Categoría del producto |
| 3 | `articulo` | string | Nombre del artículo |
| 4 | `tela` | string | Tipo de tela |
| 5 | `talles` | string | Ej: "6-8-10-12-14-16" |
| 6-11 | `mayor_6` ... `mayor_16` | decimal | Precios por mayor |
| 12-17 | `curva_6` ... `curva_16` | decimal | Precios curva |
| 18 | `colores` | string | Colores separados por coma |

## 🔧 Solución de Problemas

### Error de conexión a BD
1. Verificar credenciales en `admin/config.php`
2. Verificar que MySQL esté corriendo
3. Verificar que la BD exista

### Login no funciona
1. Verificar que el hash de contraseña sea correcto
2. Verificar que las tablas estén creadas
3. Revisar logs de PHP

### Cambios no se guardan
1. Verificar conexión a BD
2. Verificar token CSRF (recargar página)
3. Revisar consola del navegador (F12)

### Rate limit bloqueó mi IP
Esperar 15 minutos o limpiar la tabla `login_attempts`:
```sql
DELETE FROM login_attempts WHERE ip_address = 'TU_IP';
```

## 📝 Auditoría

Todos los cambios se registran en `product_changes`:
```sql
SELECT * FROM product_changes ORDER BY created_at DESC LIMIT 100;
```

## 🆘 Soporte

Para problemas técnicos, revisar:
1. Logs de PHP (error_log)
2. Consola del navegador (F12 > Console)
3. Red del navegador (F12 > Network)

---

**Versión**: 1.0.0  
**Última actualización**: Enero 2026
