<?php
// Runs only on protected routes.
// Reads "Authorization: Bearer <token>", validates it, blocks if invalid.

class AuthMiddleware {
    public static function handle($db) {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';

        if (stripos($authHeader, 'Bearer ') !== 0) {
            Response::send(401, false, "Authorization token is required");
        }

        $token = trim(substr($authHeader, 7)); // remove "Bearer " prefix

        $userData = JWT::verify($token, $_ENV['JWT_SECRET']);

        if (!$userData) {
            Response::send(401, false, "Invalid or expired token");
        }

        // session_start();

        // if (!isset($_SESSION['user_id'])) {
        //     Response::send(401, false, "Login session not found");
        // }

        // if ($userData['user_id'] != $_SESSION['user_id']) {
        //     Response::send(401, false, "Invalid token");
        // }
 
    
// -------------------------------------------- Get current user from database-----------------------------------------------------
       

        $userModel = new User($db);

        $currentUser = $userModel->findById( $userData['user_id']);

        if (!$currentUser) {
            Response::send(
                401,
                false,
                "User not found"
            );
        }


      
//--------------------------------------------Compare JWT payload with current DB user----------------------------------------------
        

        if (
            $userData['user_id'] != $currentUser['id'] ||
            $userData['email'] !== $currentUser['email']
        ) {
            Response::send(
                401,
                false,
                "Token payload does not match current user"
            );
        }

        $GLOBALS['authUser'] = $userData; 

    }
}