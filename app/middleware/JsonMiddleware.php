<?php
// Runs on every request.
// - Sets the response type to JSON
// - For POST/PUT/PATCH, reads and validates the JSON body
// - Puts the decoded body in $GLOBALS['requestBody'] for controllers to use

class JsonMiddleware {
    public static function handle() {
        header("Content-Type: application/json");

        $method = $_SERVER['REQUEST_METHOD'];

        if (in_array($method, ['POST', 'PUT', 'PATCH'])) {
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

            if (stripos($contentType, 'application/json') === false) {
                Response::send(400, false, "Content-Type must be application/json");
            }

            $rawBody = file_get_contents("php://input");

            if (trim($rawBody) === '') {
                Response::send(400, false, "Request body cannot be empty");
            }
            
            //json -> php associative array
            $decoded = json_decode($rawBody, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Response::send(400, false, "Invalid JSON payload");
            }

            $GLOBALS['requestBody'] = $decoded;
        }
    }
}