<?php
Class Task implements JsonSerializable {
    private $id;
    private $name;
    private $description;
    private $status;
    private $priority;
    private $createdAt;

    public function setId($id) { $this->id = $id; }
    public function getId() { return $this->id; }
    public function setName($n) { $this->name = $n; }
    public function getName() { return $this->name; }
    public function setDescription($d) { $this->description = $d; }
    public function getDescription() { return $this->description; }
    public function setStatus($s) { $this->status = $s; }
    public function getStatus() { return $this->status; }
    public function setPriority($p) { $this->priority = $p; }
    public function getPriority() { return $this->priority; }
    public function setCreatedAt($ca) { $this->createdAt = $ca; }
    public function getCreatedAt() { return $this->createdAt; }

    public function jsonSerialize() { 
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'status' => $this->status,
            'priority' => $this->priority,
            'createdAt' => $this->createdAt
        ];
    }
}