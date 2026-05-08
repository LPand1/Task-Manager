<?php
Class Database {
    private static ?PDO $connection = null;

    private string $host = 'localhost';
    private string $db = 'task_manager';
    private string $user = 'root';
    private string $password = '';
    private string $charset = 'utf8mb4';

    public static function getConnection() : PDO {
        if (self::$connection === null) {
            $database = new self();
            self::$connection = $database->connect();
        }
        
        return self::$connection;
    }

    private function connect() : PDO {
        $dsn = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
        
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            return new PDO($dsn, $this->user, $this->password, $options);
        } catch (PDOException $e) {
            throw new RuntimeException('Erro ao conectar ao database: ' . $e->getMessage());
        }
    }
}

?>