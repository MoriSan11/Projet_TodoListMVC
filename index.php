<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/config/db.php';
require_once __DIR__. '/Controller/afficherTache.php';
require_once __DIR__. '/Model/afficherTache.php';
require_once __DIR__ . '/config/csrf.php';


$controller = new TodoController($pdo);
$title=$_POST['title']?? '';
$etat=$_POST['etat']?? '';
$action=$_POST['action'] ?? '';

$csrf_token=$_POST['csrf_token'] ?? '';

$id=$_POST['id'] ?? '';

if($_SERVER['REQUEST_METHOD']=='POST'){
    if (!csrfIsValid($csrf_token)) {
        http_response_code(403);
        exit('Jeton CSRF invalide');
    }

    switch($action){
        case 'ajouter':
            $controller->ajouter($title,$etat);
            break;
    
        case 'modifier':
            $controller->modifier($id);
            break;

        case 'update':
            $controller->update($id,$title,$etat);
            break;
        
        case 'supprimer':
            $controller->supprimer($id);
            break;

        case 'formulaireAjouter':
            $controller->formulaireAjouter();
            break;
        
        default:
        exit('Action invalide');
    }
        
}
else{
    $controller->afficher();
}


?>