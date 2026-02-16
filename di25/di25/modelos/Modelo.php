<?php
require_once __DIR__.'/DAO.php';

class Modelo {
    protected $dao;

    public function __construct() {
        $this->dao = new DAO();
    }
}

?>
