
<?php

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/firebase-auth.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

try {
    $data = json_decode(
        file_get_contents('php://input'), true
    );

    $idToken = $data['idToken'] ?? '';

    if (!is_string($idToken) || !$idToken) {
        throw new Exception('Token жоқ');
    }

    $user = verifyFirebaseUser($idToken);

    $uid = $user['localId'];
    $email = $user['email'] ?? null;
    $phone = $user['phoneNumber'] ?? null;
    $name = $user['displayName'] ?? 'Edu Web студенті';
    $verified = !empty($user['emailVerified']) ? 1 : 0;

    if (!$phone && !$verified) {
        throw new Exception('Аккаунт расталмаған');
    }

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE firebase_uid = ?"
    );

    $stmt->execute([$uid]);
    $localUser = $stmt->fetch();

    if (!$localUser) {

        $stmt = $pdo->prepare(
            "SELECT id FROM users
             WHERE email = ? OR phone = ?"
        );

        $stmt->execute([$email, $phone]);

        if ($stmt->fetch()) {
            http_response_code(409);

            echo json_encode([
                'success' => false,
                'message' => 'Бұл аккаунт бұрын тіркелген. Әкімшіге хабарласыңыз.'
            ]);

            exit;
        }

        $password = password_hash(
            bin2hex(random_bytes(32)),
            PASSWORD_DEFAULT
        );

        $stmt = $pdo->prepare(
            "INSERT INTO users
            (name, email, password, phone,
             firebase_uid, email_verified, role)
             VALUES (?, ?, ?, ?, ?, ?, 'user')"
        );

        $stmt->execute([
            $name,
            $email,
            $password,
            $phone,
            $uid,
            $verified
        ]);

        $id = $pdo->lastInsertId();

        $stmt = $pdo->prepare(
            "SELECT * FROM users WHERE id = ?"
        );

        $stmt->execute([$id]);
        $localUser = $stmt->fetch();
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = $localUser['id'];
    $_SESSION['user_name'] = $localUser['name'];
    $_SESSION['role'] = $localUser['role'];

    echo json_encode([
        'success' => true,
        'redirect' => $localUser['role'] === 'admin'
            ? 'admin.php'
            : 'courses.php'
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());
    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Авторизация сәтсіз өтті.'
    ]);
}
