
<?php

function verifyFirebaseUser(string $idToken): array
{
    $apiKey = '$apiKey = 'AIzaSyA3wiIVsa70uH0Jc9ptiIDDrbxLHAmB3NY';';

    $url = 'https://identitytoolkit.googleapis.com/v1/accounts:lookup?key='
        . urlencode($apiKey);

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json'
        ],
        CURLOPT_POSTFIELDS => json_encode([
            'idToken' => $idToken
        ]),
        CURLOPT_TIMEOUT => 20,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = json_decode($response ?: '', true);

    if ($status !== 200 || empty($data['users'][0])) {
        throw new RuntimeException(
            'Firebase verification failed'
        );
    }

    $user = $data['users'][0];

    if (!empty($user['disabled']) || empty($user['localId'])) {
        throw new RuntimeException('Invalid account');
    }

    return $user;
}

