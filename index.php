<?php
/**
 * EMILSE MODAS - Punto de entrada
 * Sirve el index.html principal con rutas corregidas para PHP
 */

// Servir views/index.html
$indexFile = __DIR__ . '/views/index.html';

if (file_exists($indexFile)) {
    // Leer el contenido
    $html = file_get_contents($indexFile);
    
    // ========== CORREGIR RUTAS DE RECURSOS ==========
    // Assets (imágenes, iconos, videos)
    $html = str_replace('../assets/', 'assets/', $html);
    
    // Styles (CSS)
    $html = str_replace('../styles/', 'styles/', $html);
    
    // Database -> API (para productos.json, users.json)
    $html = str_replace('../database/', 'api/', $html);
    $html = str_replace('database/', 'api/', $html);
    
    // ========== CORREGIR ENLACES HTML ==========
    // Página principal
    $html = preg_replace('/href=["\']index\.html["\']/', 'href="/"', $html);
    
    // Páginas principales (con y sin query strings)
    $html = preg_replace('/href=["\']shop\.html(\?[^"\']*)?["\']/', 'href="views/shop.html$1"', $html);
    $html = preg_replace('/href=["\']nosotros\.html["\']/', 'href="views/nosotros.html"', $html);
    $html = preg_replace('/href=["\']contacto\.html["\']/', 'href="views/contacto.html"', $html);
    $html = preg_replace('/href=["\']talles\.html["\']/', 'href="views/talles.html"', $html);
    $html = preg_replace('/href=["\']referencias\.html["\']/', 'href="views/referencias.html"', $html);
    $html = preg_replace('/href=["\']mayoristas\.html["\']/', 'href="views/mayoristas.html"', $html);
    $html = preg_replace('/href=["\']productDetail\.html(\?[^"\']*)?["\']/', 'href="views/productDetail.html$1"', $html);
    $html = preg_replace('/href=["\']productCart\.html["\']/', 'href="views/productCart.html"', $html);
    
    // Usuarios (login, register, etc.)
    $html = preg_replace('/href=["\']users\//', 'href="views/users/', $html);
    
    // ========== CORREGIR FORMULARIOS ==========
    $html = preg_replace('/action=["\']shop\.html["\']/', 'action="views/shop.html"', $html);
    
    // ========== HEADERS ==========
    header('Content-Type: text/html; charset=UTF-8');
    
    // Prevenir caché durante desarrollo (comentar en producción)
    // header('Cache-Control: no-cache, no-store, must-revalidate');
    // header('Pragma: no-cache');
    // header('Expires: 0');
    
    echo $html;
} else {
    // Si no existe el archivo, redirigir
    http_response_code(404);
    header('Location: views/index.html');
    exit;
}


