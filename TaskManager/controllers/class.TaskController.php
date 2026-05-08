<?php
Class TaskController {
    private TaskDAO $taskDAO;

    public function __construct(TaskDAO $taskDAO) { 
        $this->taskDAO = $taskDAO;
    }

    public function getId($id) { 
        /*$dados =*/ return $this->taskDAO->getId($id);
        // echo json_encode($dados);
    }

    public function getAll() {
        /*$dados = */ return $this->taskDAO->getAll();
        // echo json_encode($dados);
    }

    public function insert($n, $d, $s, $p) { 
        /*$dados = */ return $this->taskDAO->insert($n, $d, $s, $p);
        // echo json_encode($dados);
    }

    public function update($id, $n, $d, $s, $p) {
        /*$dados = */ return $this->taskDAO->update($id, $n, $d, $s, $p);
        // echo json_encode($dados);
    }

    public function delete($id) {
        /*$dados = */ return $this->taskDAO->delete($id);
        // echo json_encode($dados);
    }
}

?>