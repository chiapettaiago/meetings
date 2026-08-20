<?php 
    date_default_timezone_set('America/Sao_Paulo');

    error_reporting(E_ALL);
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');

    define('BASE_URL', '/notes');
    define('BASE_PATH', __DIR__);
    define('PUBLIC_PATH', BASE_PATH . '/public');

    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    $route = preg_replace('#^' . preg_quote(BASE_URL, '#') . '#', '', $uri);
    $route = '/' . trim($route, '/');

    //var_dump($_SERVER['REQUEST_URI']);
    //var_dump($route);
    //var_dump($uri);

    switch ($route) {
        case '/':
            require PUBLIC_PATH . '/index.php';
            break;

        case '/sobre':
            require PUBLIC_PATH . '/sobre.php';
            break;

        case (bool) preg_match('#^/reuniao/(\d+)$#', $route, $matches):
            $meetingId = (int) $matches[1];
            require PUBLIC_PATH . '/meeting.php';
            break;
        case '/add_meeting':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $TITLE = trim($_POST['title'] ?? '');
                $DESCRIPTION = trim($_POST['description'] ?? '');
                $DATE = trim($_POST['date'] ?? '');

                require __DIR__ . '/controllers/add_meeting.php';
            } else {
                http_response_code(405);
                echo 'Método não permitido';
            }
            break;

        case '/add_note':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $meetingId = filter_input(INPUT_POST, 'meeting_id', FILTER_VALIDATE_INT);
                $NOTE_TITLE = trim($_POST['title'] ?? '');
                $NOTE_CONTENT = trim($_POST['content'] ?? '');

                require __DIR__ . '/controllers/add_note.php';
            } else {
                http_response_code(405);
                echo 'Método não permitido';
            }
            break;

        default:
            http_response_code(404);
            echo 'Página não encontrada';
            break;
    }

?>
