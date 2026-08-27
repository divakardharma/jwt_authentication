<?php
class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }


//---------------------------------------Check Email Already exisits----------------------------------------------------------------
    public function findByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user; // null if not found
    }

//---------------------------------------Find User By ID--------------------------------
    public function findById($id) { 
        $stmt = $this->conn->prepare(
            "SELECT id, email FROM users WHERE id = ?"
        ); 

        $stmt->bind_param("i", $id); 
        $stmt->execute(); 

        $result = $stmt->get_result(); 
        $user = $result->fetch_assoc(); 

        $stmt->close(); 

        return $user; 
    }

//-------------------------------------------Create User-------------------------------------------------------------------------------------
    public function create($name, $email, $hashedPassword) {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $name, $email, $hashedPassword);
        $success = $stmt->execute();
        $newId = $stmt->insert_id;
        $stmt->close();
        return $success ? $newId : false;
    }
}