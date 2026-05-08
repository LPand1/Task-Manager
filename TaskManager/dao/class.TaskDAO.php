<?php
Class TaskDAO {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    private function mapTask(array $data) : Task {
        $task = new Task();

        $task->setId($data['id']);
        $task->setName($data['name']);
        $task->setDescription($data['description']);
        $task->setStatus($data['status']);
        $task->setPriority($data['priority']);
        $task->setCreatedAt($data['created_at'] ?? null);

        return $task;
    }

    public function getId($id) { 
        $sql = $this->pdo->prepare("SELECT * FROM tasks WHERE id=:id");
        $sql->execute([':id' => $id]);
        $data = $sql->fetch(PDO::FETCH_ASSOC);
        
        if (!$data) return null;
        
        return $this->mapTask($data);
    }

    public function getAll() { 
        $sql = $this->pdo->prepare("SELECT * FROM tasks");
        $sql->execute();
        $data = $sql->fetchAll(PDO::FETCH_ASSOC);
        
        $tasks = [];
        
        foreach($data as $row) {
            $tasks[] = $this->mapTask($row);
        }

        return $tasks;
    }

    public function insert($n, $d, $s, $p) {
        $sql = $this->pdo->prepare("INSERT INTO tasks (name, description, status, priority)
                                    VALUES (:name, :description, :status, :priority)");
        $sql->execute([
            ':name' => $n,
            ':description' => $d,
            ':status' => $s,
            ':priority' => $p,
        ]);

        $id = $this->pdo->lastInsertId();

        return $this->getId($id);
    }
    
    public function update($id, $n, $d, $s, $p) {
        $sql = $this->pdo->prepare("UPDATE tasks SET name=:name, description=:description, status=:status, 
                                    priority=:priority WHERE id=:id");
        $sql->execute([
            ':id' => $id,
            ':name' => $n,
            ':description' => $d,
            ':status' => $s,
            ':priority' => $p,
        ]);

        return [
            'success' => true,
        ];
    }

    public function delete($id) { 
        $sql = $this->pdo->prepare("DELETE FROM tasks WHERE id=:id");
        $sql->execute([':id' => $id]);

        return [
            'success' => true,   
        ];
    }
}

?>