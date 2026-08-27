<?php
class Patient {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }
//--------------------------------------------------Get All --------------------------------------------------------------------------
public function getAllPatients($userId) {
    $stmt = $this->conn->prepare("SELECT * FROM patients WHERE user_id = ? ORDER BY id DESC" );
    $stmt->bind_param("i", $userId);
    $stmt->execute();

    $result = $stmt->get_result();

    $patients = [];

   while ($row = $result->fetch_assoc()) {

    $row['name'] = AES::decrypt($row['name'], $_ENV['AES_KEY'] );

    $row['age'] = AES::decrypt($row['age'],$_ENV['AES_KEY']);

    $row['gender'] = AES::decrypt( $row['gender'],$_ENV['AES_KEY'] );

    $row['phone'] = AES::decrypt( $row['phone'], $_ENV['AES_KEY']);

    $row['address'] = AES::decrypt($row['address'],$_ENV['AES_KEY']);

    $patients[] = $row;
}

    $stmt->close();

    return $patients;
}


//------------------------------------------------Get by ID -----------------------------------------------------------------------
public function getPatientById($id, $userId) {

    $stmt = $this->conn->prepare("SELECT * FROM patients WHERE id = ? AND user_id = ?");

    $stmt->bind_param("ii", $id, $userId);
    $stmt->execute();

    $result = $stmt->get_result();
    $patient = $result->fetch_assoc();

    $stmt->close();

    if (!$patient) {
        return null;
    }

    $key = $_ENV['AES_KEY'];

    $patient['name'] = AES::decrypt($patient['name'], $key);
    $patient['age'] = AES::decrypt($patient['age'], $key);
    $patient['gender'] = AES::decrypt($patient['gender'], $key);
    $patient['phone'] = AES::decrypt($patient['phone'], $key);
    $patient['address'] = AES::decrypt($patient['address'], $key);

    return $patient;
}

//------------------------------------------------Create patient -------------------------------------------------------------
public function createPatient($data, $userId) {

    $key = $_ENV['AES_KEY'];

    $name = AES::encrypt($data['name'], $key);
    $age = AES::encrypt($data['age'], $key);
    $gender = AES::encrypt($data['gender'], $key);
    $phone = AES::encrypt($data['phone'], $key);
    $address = AES::encrypt($data['address'] ?? '', $key);

    $stmt = $this->conn->prepare(
        "INSERT INTO patients
        (user_id, name, age, gender, phone, address)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "isssss",
        $userId,
        $name,
        $age,
        $gender,
        $phone,
        $address
    );

    $success = $stmt->execute();
    $newId = $stmt->insert_id;

    $stmt->close();

    return $success ? $newId : false;
}
//---------------------------------------------Update Patient ----------------------------------------------------------------------
public function updatePatient($id, $data, $userId) {

    $key = $_ENV['AES_KEY'];

    $name = AES::encrypt($data['name'], $key);
    $age = AES::encrypt($data['age'], $key);
    $gender = AES::encrypt($data['gender'], $key);
    $phone = AES::encrypt($data['phone'], $key);
    $address = AES::encrypt($data['address'] ?? '', $key);

    $stmt = $this->conn->prepare(
        "UPDATE patients
         SET name = ?, age = ?, gender = ?, phone = ?, address = ?
         WHERE id = ? AND user_id = ?"
    );

    $stmt->bind_param(
        "sssssii",
        $name,
        $age,
        $gender,
        $phone,
        $address,
        $id,
        $userId
    );

    $stmt->execute();

    $affected = $stmt->affected_rows;

    $stmt->close();

    return $affected;
}
//-----------------------------------------------------------Delete patient---------------------------------------------------------

public function deletePatient($id, $userId) {

    $stmt = $this->conn->prepare(
        "DELETE FROM patients
         WHERE id = ? AND user_id = ?"
    );

    $stmt->bind_param("ii", $id, $userId);

    $stmt->execute();

    $affected = $stmt->affected_rows;

    $stmt->close();

    return $affected;
}
}