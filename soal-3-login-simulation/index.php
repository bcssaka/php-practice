<?php

$users = [
    ['username' => 'saka', 'password' => password_hash('12345', PASSWORD_DEFAULT)],
    ['username' => 'admin', 'password' => password_hash('admin123', PASSWORD_DEFAULT)]
];

function login($username, $password, $users) {
    foreach ($users as $user) {
        if ($user['username'] === $username && password_verify($password, $user['password'])) {
            return true;
        }
    }

    return false;
}

$response = login('saka', '12345', $users);

if ($response) {
    echo 'Logged in.';
} else {
    echo 'Credential not found';
}
