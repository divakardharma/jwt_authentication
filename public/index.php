<?php
// Single entry point. Every request lands here (via .htaccess).
require_once __DIR__ . '/../app/helpers/AES.php';
require_once __DIR__ . '/../config/config.php';

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Router.php';

require_once __DIR__ . '/../app/helpers/Response.php';
require_once __DIR__ . '/../app/helpers/JWT.php';

require_once __DIR__ . '/../app/middleware/JsonMiddleware.php';
require_once __DIR__ . '/../app/middleware/AuthMiddleware.php';

require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Patient.php';

require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/PatientController.php';


JsonMiddleware::handle();

$conn = Database::connect();

$authController = new AuthController($conn);
$patientController = new PatientController($conn);

$router = new Router($conn);

// Public routes
$router->post('/api/register', [$authController, 'register']);
$router->post('/api/login', [$authController, 'login']);

// Protected routes 
$router->get('/api/patients', [$patientController, 'index'], true);
$router->get('/api/patients/{id}', [$patientController, 'show'], true);
$router->post('/api/patients', [$patientController, 'store'], true);
$router->put('/api/patients/{id}', [$patientController, 'update'], true);
$router->delete('/api/patients/{id}', [$patientController, 'destroy'], true);

$router->dispatch();