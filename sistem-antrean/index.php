<?php

session_start();

function appBasePath(): string
{
    static $basePath;

    if ($basePath !== null) {
        return $basePath;
    }

    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

    return $basePath === '/.' ? '' : $basePath;
}

function routeUrl(string $module = 'students', string $action = 'index', int $id = 0): string
{
    $basePath = appBasePath();
    $segments = [];

    if (!($module === 'students' && $action === 'index' && $id === 0)) {
        $segments[] = $module;
    }

    if ($action !== 'index') {
        $segments[] = $action;
    }

    if ($id > 0) {
        $segments[] = (string) $id;
    }

    $path = implode('/', $segments);

    if ($path === '') {
        return ($basePath !== '' ? $basePath : '') . '/';
    }

    return ($basePath !== '' ? $basePath : '') . '/' . $path;
}

function resolveRoute(): array
{
    $module = $_GET['module'] ?? null;
    $action = $_GET['action'] ?? null;
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    if ($module !== null || $action !== null || $id > 0) {
        return [
            'module' => $module ?? 'students',
            'action' => $action ?? 'index',
            'id' => $id,
        ];
    }

    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $basePath = appBasePath();

    if ($basePath !== '' && str_starts_with($requestPath, $basePath)) {
        $requestPath = substr($requestPath, strlen($basePath)) ?: '/';
    }

    $requestPath = trim($requestPath, '/');

    if ($requestPath === '' || $requestPath === 'index.php') {
        return ['module' => 'students', 'action' => 'index', 'id' => 0];
    }

    $segments = array_values(array_filter(explode('/', $requestPath), static fn ($segment) => $segment !== ''));

    if (!empty($segments) && $segments[0] === 'index.php') {
        array_shift($segments);
    }

    $module = $segments[0] ?? 'students';
    $action = $segments[1] ?? 'index';
    $id = isset($segments[2]) ? (int) $segments[2] : 0;

    return ['module' => $module, 'action' => $action, 'id' => $id];
}

// Allow the PHP built-in server to serve uploaded files directly.
if (PHP_SAPI === 'cli-server') {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $filePath = __DIR__ . $requestPath;

    if ($requestPath !== '/' && is_file($filePath)) {
        return false;
    }
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Student.php';
require_once __DIR__ . '/models/Attendance.php';
require_once __DIR__ . '/controllers/StudentController.php';
require_once __DIR__ . '/controllers/AttendanceController.php';

try {
    $database = new Database();
    $db = $database->getConnection();
} catch (PDOException $exception) {
    exit('Koneksi database gagal: ' . htmlspecialchars($exception->getMessage()));
}

$route = resolveRoute();
$module = $route['module'];
$action = $route['action'];
$id = $route['id'];

switch ($module) {
    case 'attendances':
        $controller = new AttendanceController($db);

        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'store':
                $controller->store();
                break;
            case 'checkout':
                $controller->checkOut($id);
                break;
            default:
                $controller->index();
                break;
        }
        break;

    case 'students':
    default:
        $controller = new StudentController($db);

        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'store':
                $controller->store();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'update':
                $controller->update($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
                break;
        }
        break;
}
