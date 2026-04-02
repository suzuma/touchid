<?php
header('Content-Type: application/json');
if (session_status() === PHP_SESSION_NONE) session_start();

require_once 'db.php'; // Conexión a DB
$root = dirname(__DIR__);
require_once $root . '/vendor/autoload.php';

try {
    // 1. Validar Sesión y Challenge
    $storedChallenge = $_SESSION['webauthn_challenge'] ?? null;
    if (!$storedChallenge) throw new Exception("Sesión inválida.");

    // 2. Obtener datos del cliente y la credencial
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) throw new Exception("Datos no recibidos.");

    $credentialId = $input['id']; // El ID único que genera el Touch ID

    // En un flujo real, aquí extraeríamos el nombre/email del input
    // Para el ejemplo, usaremos datos de prueba o los que mandes del form
    $nombre = "Cliente SPAAUTES";
    $email  = "registro_" . time() . "@spaautes.org";

    // 3. INSERTAR EN LA BASE DE DATOS
    $sql = "INSERT INTO clientes (nombre, email, external_id, created_at) 
            VALUES (:nombre, :email, :ext_id, NOW())";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'nombre' => $nombre,
        'email'  => $email,
        'ext_id' => $credentialId // Guardamos el ID de la huella
    ]);

    // 4. Respuesta de éxito
    echo json_encode([
        "status" => "success",
        "message" => "Cliente guardado en la base de datos de Sonora",
        "db_id"   => $pdo->lastInsertId()
    ]);

    unset($_SESSION['webauthn_challenge']);

} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}