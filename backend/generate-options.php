<?php
header('Content-Type: application/json');

// 1. Carga del autoloader
$root = dirname(__DIR__);
require_once $root . '/vendor/autoload.php';

use Webauthn\PublicKeyCredentialRpEntity;
use Webauthn\PublicKeyCredentialUserEntity;
use Webauthn\PublicKeyCredentialCreationOptions;
use Webauthn\PublicKeyCredentialParameters;

try {
    // 2. Entidad del Servidor (RP)
    // En v5.2, el constructor es (name, id, logo)
    $rp = new PublicKeyCredentialRpEntity("SPAAUTES Registro", "localhost", null);

    // 3. Datos del Usuario
    $input = json_decode(file_get_contents('php://input'), true);
    $email = $input['email'] ?? 'admin@spaautes.org';

    $userId = random_bytes(16);
    $user = new PublicKeyCredentialUserEntity($email, $userId, $email);

    // 4. Algoritmos (ES256 es el -7 para Touch ID)
    $pubKeyCredParams = [
        new PublicKeyCredentialParameters('public-key', -7),
        new PublicKeyCredentialParameters('public-key', -257),
    ];

    $challenge = random_bytes(32);

    // 5. Crear el objeto de opciones (Dejamos el criteria en null para que macOS decida)
    $options = new PublicKeyCredentialCreationOptions(
        $rp,
        $user,
        $challenge,
        $pubKeyCredParams,
        null
    );

    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['webauthn_challenge'] = bin2hex($challenge);

    /**
     * EXTRACCIÓN MANUAL SIN GETTERS (v5.2)
     * Accedemos a las propiedades que el navegador necesita para el Touch ID.
     */
    $responseData = [
        'rp' => [
            'name' => "SPAAUTES Registro", // Hardcoded para evitar el error de getName()
            'id'   => "localhost",
        ],
        'user' => [
            'id'          => base64_encode($userId),
            'name'        => $email,
            'displayName' => $email,
        ],
        'challenge' => base64_encode($challenge),
        'pubKeyCredParams' => [
            ['type' => 'public-key', 'alg' => -7],
            ['type' => 'public-key', 'alg' => -257]
        ],
        'timeout' => 60000,
        'attestation' => 'none'
    ];

    echo json_encode($responseData);

} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode([
        "error" => "Error en v5.2: " . $e->getMessage(),
        "line" => $e->getLine(),
        "hint" => "Hemos simplificado la extracción para evitar métodos inexistentes."
    ]);
}