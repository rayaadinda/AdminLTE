<?php 
require_once 'config.php';


header('Content-Type: application/json');


if ($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_GET['id'])) {
    try {
        $stmt = $conn->prepare("SELECT * FROM data_pasien ORDER BY created_at DESC");
        $stmt->execute();
        $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $mappedPatients = array_map(function($patient) {
            return [
                'id' => $patient['id'],
                'first_name' => $patient['nama_depan'],
                'last_name' => $patient['nama_belakang'],
                'gender' => $patient['gender'],
                'birth_date' => $patient['birth_date'],
                'phone_number' => $patient['phone_number'],
                'address' => $patient['address'],
                'created_at' => $patient['created_at']
            ];
        }, $patients);
        
        echo json_encode(['success' => true, 'data' => $mappedPatients]);
        exit;
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    try {
        $stmt = $conn->prepare("SELECT * FROM data_pasien WHERE id = :id");
        $stmt->bindParam(':id', $_GET['id']);
        $stmt->execute();
        $patient = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($patient) {
            $mappedPatient = [
                'id' => $patient['id'],
                'first_name' => $patient['nama_depan'],
                'last_name' => $patient['nama_belakang'], 
                'nama_depan' => $patient['nama_depan'],
                'nama_belakang' => $patient['nama_belakang'],
                'gender' => $patient['gender'],
                'birth_date' => $patient['birth_date'],
                'phone_number' => $patient['phone_number'],
                'address' => $patient['address'],
                'created_at' => $patient['created_at']
            ];
            
            echo json_encode(['success' => true, 'data' => $mappedPatient]);
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => 'Patient not found']);
            exit;
        }
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $conn->prepare("INSERT INTO data_pasien (nama_depan, nama_belakang, gender, birth_date, phone_number, address) 
                                VALUES (:nama_depan, :nama_belakang, :gender, :birth_date, :phone_number, :address)");
        
        $nama_depan = $data['first_name'] ?? null;
        $nama_belakang = $data['last_name'] ?? null;
        $gender = $data['gender'] ?? null;
        $birth_date = $data['birth_date'] ?? null;
        $phone_number = $data['phone_number'] ?? null;
        $address = $data['address'] ?? null;
        
        $stmt->bindParam(':nama_depan', $nama_depan);
        $stmt->bindParam(':nama_belakang', $nama_belakang);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':birth_date', $birth_date);
        $stmt->bindParam(':phone_number', $phone_number);
        $stmt->bindParam(':address', $address);
        
        $stmt->execute();
        $patientId = $conn->lastInsertId();
        
        echo json_encode(['success' => true, 'message' => 'Patient created successfully', 'id' => $patientId]);
        exit;
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'PUT' && isset($_GET['id'])) {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $conn->prepare("UPDATE data_pasien SET 
                                nama_depan = :nama_depan, 
                                nama_belakang = :nama_belakang, 
                                gender = :gender, 
                                birth_date = :birth_date, 
                                phone_number = :phone_number, 
                                address = :address 
                                WHERE id = :id");
        
        $nama_depan = $data['first_name'] ?? $data['nama_depan'] ?? null;
        $nama_belakang = $data['last_name'] ?? $data['nama_belakang'] ?? null;
        $gender = $data['gender'] ?? null;
        $birth_date = $data['birth_date'] ?? null;
        $phone_number = $data['phone_number'] ?? null;
        $address = $data['address'] ?? null;
        
        $stmt->bindParam(':nama_depan', $nama_depan);
        $stmt->bindParam(':nama_belakang', $nama_belakang);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':birth_date', $birth_date);
        $stmt->bindParam(':phone_number', $phone_number);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':id', $_GET['id']);
        
        $stmt->execute();
        
        echo json_encode(['success' => true, 'message' => 'Patient updated successfully']);
        exit;
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_GET['id'])) {
    try {
        $stmt = $conn->prepare("DELETE FROM data_pasien WHERE id = :id");
        $stmt->bindParam(':id', $_GET['id']);
        $stmt->execute();
        
        echo json_encode(['success' => true, 'message' => 'Patient deleted successfully']);
        exit;
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid request method or parameters']);
?>
