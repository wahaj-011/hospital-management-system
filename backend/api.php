<?php
ini_set('session.cookie_httponly',1);ini_set('session.use_only_cookies',1);ini_set('session.cookie_samesite','Lax');
if(session_status()===PHP_SESSION_NONE)session_start();
header("Access-Control-Allow-Origin: *");header("Access-Control-Allow-Methods: GET, POST, OPTIONS");header("Access-Control-Allow-Headers: Content-Type");header("Access-Control-Allow-Credentials: true");
if($_SERVER['REQUEST_METHOD']==='OPTIONS')exit(0);
require_once __DIR__.'/controllers/AuthController.php';
require_once __DIR__.'/controllers/PatientController.php';
require_once __DIR__.'/controllers/DoctorController.php';
require_once __DIR__.'/controllers/AppointmentController.php';
require_once __DIR__.'/utils/Response.php';
$module=$_GET['module']??'';$action=$_GET['action']??'';
try{switch($module){case'auth':$controller=new AuthController();if($action==='login')$controller->login();elseif($action==='signup')$controller->signup();elseif($action==='logout')$controller->logout();elseif($action==='check')$controller->checkAuth();else Response::error("Invalid action");break;case'patients':$controller=new PatientController();if($action==='getAll')$controller->getAll();elseif($action==='create')$controller->create();elseif($action==='update')$controller->update();elseif($action==='delete')$controller->delete();else Response::error("Invalid action");break;case'doctors':$controller=new DoctorController();if($action==='getAll')$controller->getAll();elseif($action==='create')$controller->create();elseif($action==='update')$controller->update();elseif($action==='delete')$controller->delete();else Response::error("Invalid action");break;case'appointments':$controller=new AppointmentController();if($action==='getAll')$controller->getAll();elseif($action==='create')$controller->create();elseif($action==='update')$controller->update();elseif($action==='delete')$controller->delete();else Response::error("Invalid action");break;default:Response::error("Invalid module");break;}}catch(Exception $e){Response::error("Server Error: ".$e->getMessage(),500);}
