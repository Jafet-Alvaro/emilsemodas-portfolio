# 🚀 Guía de Deploy - Emilse Modas

## Dominio: www.emilsemodas.com

---

## 📋 Pre-requisitos

- [ ] Acceso al panel de hosting (cPanel, Plesk, etc.)
- [ ] Credenciales FTP o acceso al Administrador de Archivos
- [ ] El dominio ya está configurado y apuntando al hosting

---

## 🗑️ Paso 1: Limpiar WordPress

**⚠️ IMPORTANTE: Hacer backup antes de eliminar**

1. Acceder al **cPanel** de tu hosting
2. Ir a **Administrador de Archivos** → carpeta `public_html`
3. **Hacer backup** de la base de datos MySQL (si querés guardarla):
   - cPanel → phpMyAdmin → Exportar base de datos
4. **Eliminar TODOS los archivos** de `public_html` (el contenido de WordPress)
   - Seleccionar todo → Eliminar
   - Incluye: wp-admin, wp-content, wp-includes, wp-config.php, etc.

---

## 📁 Paso 2: Subir archivos nuevos

### Opción A: FTP (Recomendado para archivos grandes)

1. Usar un cliente FTP como **FileZilla**
2. Conectar con credenciales FTP del hosting
3. Navegar a `public_html`
4. Subir **TODOS** los archivos y carpetas del proyecto:

```
📂 public_html/
├── 📂 api/
│   ├── auth/
│   │   ├── forgot-password.php
│   │   ├── login.php
│   │   ├── register.php
│   │   ├── reset-password.php
│   │   └── verify.php
│   ├── config.php
│   └── products.php
├── 📂 assets/
│   ├── icons/
│   ├── img/
│   └── js/
├── 📂 database/
│   ├── products.json
│   └── users.json
├── 📂 public/
│   └── images/
├── 📂 styles/
├── 📂 views/
├── .htaccess
└── index.php
```

### Opción B: Administrador de Archivos (para menos archivos)

1. Comprimir el proyecto en un `.zip`
2. Subir el `.zip` a `public_html`
3. Extraer el archivo

---

## ⚙️ Paso 3: Configurar permisos

Desde el Administrador de Archivos o por SSH/FTP:

```bash
# Carpeta database - necesita permisos de escritura
chmod 755 database/
chmod 644 database/*.json

# Si hay problemas de escritura, usar:
chmod 775 database/
chmod 664 database/*.json
```

**En cPanel:**
1. Click derecho en carpeta `database` → Permisos
2. Establecer: **755** (o 775 si hay problemas)

---

## 🔒 Paso 4: Verificar seguridad

El archivo `.htaccess` ya está configurado para:
- ✅ Forzar HTTPS
- ✅ Redirigir a www.emilsemodas.com
- ✅ Proteger archivos .json de acceso directo
- ✅ Proteger carpeta database
- ✅ Cache de imágenes y archivos estáticos
- ✅ Compresión GZIP

---

## 📧 Paso 5: Configurar email (Opcional pero recomendado)

Para que funcione el sistema de recuperación de contraseña:

1. Editar `api/config.php`
2. Configurar las credenciales SMTP:

```php
define('SMTP_HOST', 'mail.emilsemodas.com'); // O smtp.gmail.com
define('SMTP_PORT', 587);
define('SMTP_USER', 'tu_email@emilsemodas.com');
define('SMTP_PASS', 'tu_contraseña');
define('SMTP_FROM', 'Emilse Modas <noreply@emilsemodas.com>');
```

**Nota:** Si usás Gmail, necesitás una "Contraseña de aplicación" (no la contraseña normal).

---

## ✅ Paso 6: Verificar que todo funciona

Probar estas URLs:

1. **Página principal:** https://www.emilsemodas.com
2. **Catálogo:** https://www.emilsemodas.com/views/shop.html
3. **Login:** https://www.emilsemodas.com/views/users/login.html
4. **API de productos:** https://www.emilsemodas.com/api/products.php

---

## 🚫 NO subir estas carpetas/archivos

Estos archivos son solo para desarrollo y NO deben subirse:

- `node_modules/` (si existiera)
- `scripts/` (scripts de desarrollo)
- `package.json` (no necesario en producción)
- `.git/` (si usás Git)
- `README.md` (opcional)
- `DEPLOY.md` (este archivo)
- `dummy` (archivo de prueba)

---

## 🔧 Troubleshooting

### Error 500 (Internal Server Error)
- Verificar que `.htaccess` sea compatible con el servidor
- Revisar logs de error en cPanel → Registro de errores

### Los productos no cargan
- Verificar que `api/products.php` sea accesible
- Comprobar permisos de `database/products.json`

### Las imágenes no se ven
- Verificar que la carpeta `assets/img/` se subió completa
- Los nombres de archivo son case-sensitive en Linux

### El login no funciona
- Verificar permisos de escritura en `database/users.json`
- Revisar la consola del navegador (F12) para errores

---

## 📊 Archivos totales a subir

- **Imágenes:** ~1900 archivos (carpeta assets/img)
- **PHP:** 7 archivos
- **HTML:** 12 archivos
- **JS:** 6 archivos
- **CSS:** 7 archivos
- **JSON:** 2 archivos

**Peso aproximado:** ~200-500 MB (dependiendo de las imágenes)

---

## 🎉 ¡Listo!

Una vez completados todos los pasos, tu sitio debería estar funcionando en:

**https://www.emilsemodas.com**

---

*Última actualización: Diciembre 2024*







