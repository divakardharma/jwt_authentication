<?php
class PatientController {
    private $model;

    public function __construct($db) {
        $this->model = new Patient($db);
    }


    private function currentUserId() {
    return $GLOBALS['authUser']['user_id'];
}
    // ---------------------------------            GET /api/patients           --------------------------------------------------

     public function index() {
    $patients = $this->model->getAllPatients($this->currentUserId());

    Response::send(200, true, "Patients fetched successfully", $patients);
}

    // ---------------------------------            GET /api/patients by      --------------------------------------------------
 public function show($id) {
    $patient = $this->model->getPatientById(
        $id,
        $this->currentUserId()
    );

    if (!$patient) {
        Response::send(404, false, "Patient not found");
    }

    Response::send(200, true, "Patient fetched successfully", $patient);
}

    //-----------------------------------            POST /api/patients         -------------------------------------------------
public function store() {
    $data = $GLOBALS['requestBody'] ?? [];

    $error = $this->validate($data);

    if ($error) {
        Response::send(400, false, $error);
    }

    $newId = $this->model->createPatient(
        $data,
        $this->currentUserId()
    );

    if (!$newId) {
        Response::send(500, false, "Could not create patient");
    }

    Response::send(
        201,
        true,
        "Patient created successfully",
        ["id" => $newId]
    );
}
    //--------------------------------------        PUT /api/patients/{id}        -----------------------------------------

public function update($id) {
    $userId = $this->currentUserId();

    $existing = $this->model->getPatientById($id, $userId);

    if (!$existing) {
        Response::send(404, false, "Patient not found");
    }

    $data = $GLOBALS['requestBody'] ?? [];

    $error = $this->validate($data);

    if ($error) {
        Response::send(400, false, $error);
    }

    $this->model->updatePatient($id, $data, $userId);

    Response::send(200, true, "Patient updated successfully");
}

    // -------------------------------------     DELETE /api/patients/{id}        ------------------------------------------------------

public function destroy($id) {
    $userId = $this->currentUserId();

    $existing = $this->model->getPatientById($id, $userId);

    if (!$existing) {
        Response::send(404, false, "Patient not found");
    }

    $this->model->deletePatient($id, $userId);

    Response::send(200, true, "Patient deleted successfully");
}

private function validate($data) {
    if (
        empty($data['name']) ||
        empty($data['age']) ||
        empty($data['gender']) ||
        empty($data['phone'])
    ) {
        return "Name, age, gender and phone are required";
    }

    return null;
}

}


