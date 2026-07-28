<?php

function addUser(
    PDO $pdo,
    string $firstName,
    string $lastName,
    string $email,
    string $password
): bool {
    $sql = <<<'SQL'
        INSERT INTO users (first_name, last_name, email, password, role)
        VALUES (:first_name, :last_name, :email, :password, :role)
        SQL;

    $query = $pdo->prepare($sql);

    return $query->execute([
        'first_name' => trim($firstName),
        'last_name' => trim($lastName),
        'email' => strtolower(trim($email)),
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'role' => 'subscriber',
    ]);
}

function emailExists(PDO $pdo, string $email): bool
{
    $query = $pdo->prepare('SELECT 1 FROM users WHERE email = :email LIMIT 1');
    $query->execute(['email' => strtolower(trim($email))]);

    return (bool) $query->fetchColumn();
}

function verifyUserLoginPassword(PDO $pdo, string $email, string $password): array|false
{
    $query = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $query->execute(['email' => strtolower(trim($email))]);
    $user = $query->fetch();

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }

    return false;
}
