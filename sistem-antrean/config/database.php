<?php

class Database
{
    private string $host = '127.0.0.1';
    private string $dbName = 'sistem_absensi';
    private string $username = 'root';
    private string $password = '';
    private string $charset = 'utf8mb4';

    public function getConnection(): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $this->host,
            $this->dbName,
            $this->charset
        );

        return new PDO($dsn, $this->username, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
}
