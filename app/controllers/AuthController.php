<?php
class AuthController {
    private $userModel;

    public function __construct($db) {
        $this->userModel = new User($db);
    }

    //------------------------------------------ POST /api/register----------------------------------------------------------

    public function register() {
        $data = $GLOBALS['requestBody'] ?? [];

        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            Response::send(400, false, "Name, email and password are required");
        }

        $existing = $this->userModel->findByEmail($data['email']);
        if ($existing) {
            Response::send(400, false, "Email already registered");
        }

        // Never store plain text passwords
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

        $newId = $this->userModel->create($data['name'], $data['email'], $hashedPassword);

        if (!$newId) {
            Response::send(500, false, "Could not register user");
        }

        Response::send(201, true, "User registered successfully", ["id" => $newId]);
    }


    // ----------------------------------------POST /api/login--------------------------------------------------------------------

    public function login() {
        $data = $GLOBALS['requestBody'] ?? [];

        if (empty($data['email']) || empty($data['password'])) {
            Response::send(400, false, "Email and password are required");
        }

        $user = $this->userModel->findByEmail($data['email']);

        if (!$user || !password_verify($data['password'], $user['password'])) {
            Response::send(401, false, "Invalid email or password");
        }
        
        // session_start();
        // $_SESSION['user_id'] = $user['id'];

        $payload = [
            "user_id" => $user['id'],
            "email" => $user['email'],
            "iat" => time(),
            "exp" => time() + (int) $_ENV['JWT_EXPIRY']
        ];

        $token = JWT::generate($payload, $_ENV['JWT_SECRET']);

        Response::send(200, true, "Login successful", [
            "token" => $token,
            "expires_in" => (int) $_ENV['JWT_EXPIRY']
        ]);
    }
}