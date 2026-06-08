# 👗 Emilse Modas

**Tienda online de ropa femenina talles grandes - Sitio estático optimizado para SEO**

> Talles reales para mujeres auténticas. Moda plus size con estilo.

![Version](https://img.shields.io/badge/version-2.0-E63683)
![Status](https://img.shields.io/badge/status-en%20desarrollo-011E48)

---

## 📁 Estructura del Proyecto

```
emilsemodas/
├── assets/
│   ├── icons/          # Iconos SVG (instagram, facebook, whatsapp)
│   ├── img/            # Imágenes de productos organizadas por carpeta
│   └── js/
│       ├── main.js     # Lógica principal (menú, newsletter, notificaciones)
│       ├── cart.js     # Sistema de carrito con localStorage
│       └── shop.js     # Filtros, ordenamiento y paginación
├── database/
│   └── products.json   # Catálogo de productos (+80 items)
├── public/
│   └── images/users/   # Avatares de usuarios
├── styles/
│   ├── main.css        # Estilos globales y componentes
│   ├── shop.css        # Estilos de la tienda
│   └── pages.css       # Estilos para páginas secundarias
├── views/
│   ├── index.html      # Página principal
│   ├── shop.html       # Catálogo de productos
│   ├── contacto.html   # Página de contacto + FAQ
│   ├── nosotros.html   # Historia y valores
│   ├── talles.html     # Guía de talles
│   ├── productCart.html# Carrito de compras
│   ├── productDetail.html # Detalle de producto
│   ├── robots.txt      # SEO - directivas para bots
│   ├── sitemap.xml     # SEO - mapa del sitio
│   └── users/          # Login, registro, perfil
├── package.json
└── README.md
```

---

## 🎨 Identidad de Marca

### Colores

| Color | Hex | Uso |
|-------|-----|-----|
| Rosa Principal | `#E63683` | Botones, acentos, CTA |
| Azul Marino | `#011E48` | Textos, fondos oscuros |
| Negro | `#161616` | Textos principales |
| Crema | `#EFDDCD` | Fondos suaves |
| Beige | `#E1CABA` | Destacados, tarjetas |
| Naranja Acento | `#FF5C05` | Ofertas, urgencia |

### Tipografía

- **Display/Logo**: Snell Roundhand (cursiva elegante)
- **Texto**: Darker Grotesque (Google Fonts)

---

## ✨ Características

### SEO Optimizado
- ✅ Meta tags completos (title, description, keywords)
- ✅ Open Graph para redes sociales
- ✅ Schema.org JSON-LD (Organization, Product, ClothingStore)
- ✅ URLs canónicas
- ✅ HTML semántico (header, main, nav, article, footer)
- ✅ Atributos alt en imágenes
- ✅ Lazy loading de imágenes
- ✅ robots.txt y sitemap.xml

### Funcionalidades
- 🛒 Carrito de compras con localStorage
- 📱 Diseño responsive (mobile-first)
- 🔍 Búsqueda de productos
- 📂 Filtros por categoría, precio, talle
- 📊 Ordenamiento (precio, nombre, relevancia)
- 📖 Paginación
- 💬 Botón flotante de WhatsApp
- 📧 Formulario de newsletter
- ❓ FAQ con acordeón

### Componentes
- Header con barra de búsqueda
- Navegación sticky con menú mobile
- Cards de producto con hover effects
- Grid de categorías
- Banner promocional
- Sección de testimonios
- Footer con 4 columnas

---

## 🚀 Desarrollo

### Requisitos
- Servidor local (ej: Live Server de VS Code)
- Navegador moderno con soporte ES6+

### Instalación

```bash
# Clonar repositorio
git clone [url-repositorio]
cd emilsemodas

# Instalar dependencias (opcional, solo para servidor)
npm install

# Iniciar servidor de desarrollo
npm start
```

### Scripts disponibles

```bash
npm start    # Inicia servidor Node.js
npm run dev  # Inicia con nodemon (hot reload)
```

---

## 📱 Contacto Real

- **WhatsApp**: +54 9 11 3727-7657
- **Email**: emilsemodas@gmail.com
- **Local**: Joaquín V. Gonzales 460, Lc. 40/42, Galería Santiago Apóstol, Flores, CABA
- **Instagram**: [@emilsemodas](https://instagram.com/emilsemodas)

---

## 📋 Tareas Pendientes

- [ ] Agregar página `shop.html` completa con filtros dinámicos
- [ ] Crear página `productDetail.html` individual
- [ ] Agregar página `productCart.html` con resumen
- [ ] Crear página `talles.html` con tabla de medidas
- [ ] Implementar páginas de usuario (login, registro, perfil)
- [ ] Agregar imágenes reales de productos
- [ ] Configurar dominio y hosting

---

## 📄 Licencia

© 2025 Emilse Modas. Todos los derechos reservados.

---

Hecho con 💗 para mujeres reales
