<?php
/**
 * API del Portal Homelab
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Manejar peticiones OPTIONS para CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Configuración
$dataDir = __DIR__ . '/../data/';
$uploadsDir = __DIR__ . '/../uploads/';
$sectionsFile = $dataDir . 'sections.json';
$appsFile = $dataDir . 'apps.json';
$themeFile = $dataDir . 'portal-theme.json';
$linksFile = $dataDir . 'links.json';

// Crear directorios si no existen
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}
if (!is_dir($uploadsDir)) {
    mkdir($uploadsDir, 0755, true);
}

// Funciones auxiliares
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function errorResponse($message, $statusCode = 400) {
    jsonResponse(['success' => false, 'error' => $message], $statusCode);
}

// Cargar datos
function loadSections() {
    global $sectionsFile;
    if (file_exists($sectionsFile)) {
        return json_decode(file_get_contents($sectionsFile), true) ?: [];
    }
    return [];
}

function loadApps() {
    global $appsFile;
    if (file_exists($appsFile)) {
        return json_decode(file_get_contents($appsFile), true) ?: [];
    }
    return [];
}

function loadLinks() {
    global $linksFile;
    if (file_exists($linksFile)) {
        return json_decode(file_get_contents($linksFile), true) ?: [];
    }
    return [];
}

function saveLinks($links) {
    global $linksFile;
    return file_put_contents($linksFile, json_encode($links, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function saveSections($sections) {
    global $sectionsFile;
    return file_put_contents($sectionsFile, json_encode($sections, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function saveApps($apps) {
    global $appsFile;
    return file_put_contents($appsFile, json_encode($apps, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Obtener datos
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);
// Soportar action desde GET, POST JSON, o POST form-data
$action = isset($_GET['action']) ? $_GET['action'] : ($input['action'] ?? ($_POST['action'] ?? null));

// Router
switch ($method) {
    case 'GET':
        handleGet($action);
        break;
    
    case 'POST':
        handlePost($action, $input);
        break;
    
    default:
        errorResponse('Método no permitido', 405);
}

/**
 * Manejar GET
 */
function handleGet($action) {
    switch ($action) {
        case 'getSections':
            $sections = loadSections();
            $apps = loadApps();
            $links = loadLinks();
            jsonResponse([
                'success' => true,
                'data' => [
                    'sections' => $sections,
                    'apps' => $apps,
                    'links' => $links
                ]
            ]);
            break;
        
        default:
            errorResponse('Acción no encontrada', 404);
    }
}

/**
 * Manejar POST
 */
function handlePost($action, $input) {
    switch ($action) {
        case 'addSection':
            addSection($input);
            break;
        
        case 'updateSection':
            updateSection($input);
            break;
        
        case 'deleteSection':
            deleteSection($input);
            break;
        
        case 'reorderSections':
            reorderSections($input);
            break;
        
        case 'addApp':
            addApp($input);
            break;
        
        case 'reorderApps':
            reorderApps($input);
            break;
        
        case 'updateApp':
            updateApp($input);
            break;
        
        case 'deleteApp':
            deleteApp($input);
            break;
        
        case 'saveTheme':
            saveTheme($input);
            break;

        case 'addLink':
            addLink($input);
            break;

        case 'updateLink':
            updateLink($input);
            break;

        case 'deleteLink':
            deleteLink($input);
            break;

        case 'reorderLinks':
            reorderLinks($input);
            break;

        case 'uploadFile':
            uploadFile();
            break;

        default:
            errorResponse('Acción no encontrada', 404);
    }
}

/**
 * Añadir sección
 */
function addSection($input) {
    if (!isset($input['name']) || empty(trim($input['name']))) {
        errorResponse('El nombre de la sección es obligatorio');
    }
    
    $sections = loadSections();
    
    $newSection = [
        'id' => time(),
        'name' => trim($input['name']),
        'icon' => $input['icon'] ?? '',
        'iconUrl' => $input['iconUrl'] ?? '',
        'color' => $input['color'] ?? '#6366f1',
        'order' => count($sections)
    ];
    
    $sections[] = $newSection;
    
    if (saveSections($sections)) {
        jsonResponse(['success' => true, 'data' => $newSection]);
    } else {
        errorResponse('Error al guardar la sección', 500);
    }
}

/**
 * Actualizar sección
 */
function updateSection($input) {
    if (!isset($input['id'])) {
        errorResponse('ID de sección no proporcionado');
    }
    
    $sections = loadSections();
    $found = false;
    
    foreach ($sections as &$section) {
        if ($section['id'] == $input['id']) {
            if (isset($input['name'])) $section['name'] = trim($input['name']);
            if (isset($input['icon'])) $section['icon'] = $input['icon'];
            if (isset($input['iconUrl'])) $section['iconUrl'] = $input['iconUrl'];
            if (isset($input['color'])) $section['color'] = $input['color'];
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        errorResponse('Sección no encontrada', 404);
    }
    
    if (saveSections($sections)) {
        jsonResponse(['success' => true]);
    } else {
        errorResponse('Error al actualizar la sección', 500);
    }
}

/**
 * Eliminar sección
 */
function deleteSection($input) {
    if (!isset($input['id'])) {
        errorResponse('ID de sección no proporcionado');
    }
    
    $sections = loadSections();
    $apps = loadApps();
    $id = $input['id'];
    
    // Eliminar sección
    $sections = array_values(array_filter($sections, function($s) use ($id) {
        return $s['id'] != $id;
    }));
    
    // Eliminar apps de esa sección
    $apps = array_values(array_filter($apps, function($a) use ($id) {
        return $a['sectionId'] != $id;
    }));
    
    if (saveSections($sections) && saveApps($apps)) {
        jsonResponse(['success' => true]);
    } else {
        errorResponse('Error al eliminar la sección', 500);
    }
}

/**
 * Reordenar secciones
 */
function reorderSections($input) {
    if (!isset($input['sections']) || !is_array($input['sections'])) {
        errorResponse('Array de secciones no proporcionado');
    }
    
    $sections = $input['sections'];
    
    // Asegurar que cada sección tenga un order correcto
    foreach ($sections as $index => &$section) {
        $section['order'] = $index;
    }
    
    if (saveSections($sections)) {
        jsonResponse(['success' => true]);
    } else {
        errorResponse('Error al reordenar secciones', 500);
    }
}

/**
 * Reordenar aplicaciones
 */
function reorderApps($input) {
    if (!isset($input['apps']) || !is_array($input['apps'])) {
        errorResponse('Array de aplicaciones no proporcionado');
    }
    
    $apps = $input['apps'];
    
    // Asegurar que cada app tenga un order correcto
    foreach ($apps as $index => &$app) {
        $app['order'] = $index;
    }
    
    if (saveApps($apps)) {
        jsonResponse(['success' => true]);
    } else {
        errorResponse('Error al reordenar aplicaciones', 500);
    }
}

/**
 * Añadir aplicación
 */
function addApp($input) {
    if (!isset($input['name']) || empty(trim($input['name']))) {
        errorResponse('El nombre de la aplicación es obligatorio');
    }
    
    if (!isset($input['url']) || empty(trim($input['url']))) {
        errorResponse('La URL es obligatoria');
    }
    
    if (!isset($input['sectionId'])) {
        errorResponse('Debe seleccionar una sección');
    }
    
    $apps = loadApps();
    
    $newApp = [
        'id' => time(),
        'sectionId' => intval($input['sectionId']),
        'name' => trim($input['name']),
        'url' => trim($input['url']),
        'description' => $input['description'] ?? '',
        'icon' => $input['icon'] ?? '',
        'iconUrl' => $input['iconUrl'] ?? '',
        'color' => $input['color'] ?? '#6366f1',
        'visible' => true,
        'order' => count($apps)
    ];
    
    $apps[] = $newApp;
    
    if (saveApps($apps)) {
        jsonResponse(['success' => true, 'data' => $newApp]);
    } else {
        errorResponse('Error al guardar la aplicación', 500);
    }
}

/**
 * Actualizar aplicación
 */
function updateApp($input) {
    if (!isset($input['id'])) {
        errorResponse('ID de aplicación no proporcionado');
    }
    
    $apps = loadApps();
    $found = false;
    
    foreach ($apps as &$app) {
        if ($app['id'] == $input['id']) {
            if (isset($input['name'])) $app['name'] = trim($input['name']);
            if (isset($input['url'])) $app['url'] = trim($input['url']);
            if (isset($input['description'])) $app['description'] = $input['description'];
            if (isset($input['icon'])) $app['icon'] = $input['icon'];
            if (isset($input['iconUrl'])) $app['iconUrl'] = $input['iconUrl'];
            if (isset($input['color'])) $app['color'] = $input['color'];
            if (isset($input['sectionId'])) $app['sectionId'] = intval($input['sectionId']);
            if (isset($input['visible'])) $app['visible'] = $input['visible'];
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        errorResponse('Aplicación no encontrada', 404);
    }
    
    if (saveApps($apps)) {
        jsonResponse(['success' => true]);
    } else {
        errorResponse('Error al actualizar la aplicación', 500);
    }
}

/**
 * Eliminar aplicación
 */
function deleteApp($input) {
    if (!isset($input['id'])) {
        errorResponse('ID de aplicación no proporcionado');
    }
    
    $apps = loadApps();
    $id = $input['id'];
    
    $apps = array_values(array_filter($apps, function($a) use ($id) {
        return $a['id'] != $id;
    }));
    
    if (saveApps($apps)) {
        jsonResponse(['success' => true]);
    } else {
        errorResponse('Error al eliminar la aplicación', 500);
    }
}

/**
 * Guardar tema
 */
function saveTheme($input) {
    global $themeFile;

    if (!isset($input['theme'])) {
        errorResponse('Datos del tema no proporcionados');
    }

    $theme = $input['theme'];

    if (file_put_contents($themeFile, json_encode($theme, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
        jsonResponse(['success' => true]);
    } else {
        errorResponse('Error al guardar el tema', 500);
    }
}

/**
 * Añadir link
 */
function addLink($input) {
    if (!isset($input['name']) || empty(trim($input['name']))) {
        errorResponse('El nombre del link es obligatorio');
    }

    if (!isset($input['url']) || empty(trim($input['url']))) {
        errorResponse('La URL es obligatoria');
    }

    $links = loadLinks();

    $newLink = [
        'id' => time(),
        'name' => trim($input['name']),
        'url' => trim($input['url']),
        'iconUrl' => $input['iconUrl'] ?? '',
        'order' => count($links)
    ];

    $links[] = $newLink;

    if (saveLinks($links)) {
        jsonResponse(['success' => true, 'data' => $newLink]);
    } else {
        errorResponse('Error al guardar el link', 500);
    }
}

/**
 * Actualizar link
 */
function updateLink($input) {
    if (!isset($input['id'])) {
        errorResponse('ID de link no proporcionado');
    }

    $links = loadLinks();
    $found = false;

    foreach ($links as &$link) {
        if ($link['id'] == $input['id']) {
            if (isset($input['name'])) $link['name'] = trim($input['name']);
            if (isset($input['url'])) $link['url'] = trim($input['url']);
            if (isset($input['iconUrl'])) $link['iconUrl'] = $input['iconUrl'];
            $found = true;
            break;
        }
    }

    if (!$found) {
        errorResponse('Link no encontrado', 404);
    }

    if (saveLinks($links)) {
        jsonResponse(['success' => true]);
    } else {
        errorResponse('Error al actualizar el link', 500);
    }
}

/**
 * Eliminar link
 */
function deleteLink($input) {
    if (!isset($input['id'])) {
        errorResponse('ID de link no proporcionado');
    }

    $links = loadLinks();
    $id = $input['id'];

    $links = array_values(array_filter($links, function($l) use ($id) {
        return $l['id'] != $id;
    }));

    if (saveLinks($links)) {
        jsonResponse(['success' => true]);
    } else {
        errorResponse('Error al eliminar el link', 500);
    }
}

/**
 * Reordenar links
 */
function reorderLinks($input) {
    if (!isset($input['links']) || !is_array($input['links'])) {
        errorResponse('Array de links no proporcionado');
    }

    $links = $input['links'];

    foreach ($links as $index => &$link) {
        $link['order'] = $index;
    }

    if (saveLinks($links)) {
        jsonResponse(['success' => true]);
    } else {
        errorResponse('Error al reordenar links', 500);
    }
}

/**
 * Subir archivo (logo o fondo)
 */
function uploadFile() {
    global $uploadsDir;

    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        errorResponse('No se ha subido ningún archivo o hubo un error');
    }

    $file = $_FILES['file'];
    $type = $_POST['type'] ?? 'logo'; // 'logo' o 'background'

    // Validar tipo de archivo según el uso
    $allowedLogo = ['image/png', 'image/svg+xml', 'image/x-icon', 'image/vnd.microsoft.icon'];
    $allowedBg = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];

    $mimeType = mime_content_type($file['tmp_name']);

    if ($type === 'logo') {
        if (!in_array($mimeType, $allowedLogo)) {
            errorResponse('Tipo de archivo no permitido para logo. Use PNG, SVG o ICO.');
        }
        $prefix = 'logo_';
    } else {
        if (!in_array($mimeType, $allowedBg)) {
            errorResponse('Tipo de archivo no permitido para fondo. Use JPG, PNG o WEBP.');
        }
        $prefix = 'bg_';
    }

    // Generar nombre único
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = $prefix . time() . '.' . strtolower($extension);
    $filepath = $uploadsDir . $filename;

    // Mover archivo
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        // Devolver URL relativa
        $url = 'uploads/' . $filename;
        jsonResponse(['success' => true, 'url' => $url, 'filename' => $filename]);
    } else {
        errorResponse('Error al guardar el archivo', 500);
    }
}
