
<?php

try {
    $pdo = new PDO(
        'sqlsrv:Server=localhost;Database=wazodb;TrustServerCertificate=true;Trusted_Connection=yes',
        null,
        null,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]
    );

    echo 'SQL Server connection successful!<br>';

    $result = $pdo->query('
        SELECT DB_NAME() AS DatabaseName,
               SYSTEM_USER AS LoginName
    ');

    print_r($result->fetch(PDO::FETCH_ASSOC));

} catch (PDOException $e) {
    echo 'Connection failed: '.$e->getMessage();
}
