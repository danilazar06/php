<?php
require_once __DIR__.'/Modelo.php';

class MUsuarios extends Modelo {

    private function contarTotal(string $texto = ""): int {
        $conn = $this->dao->getConexion();
        if ($texto !== "") {
            $sql = "SELECT COUNT(*) as cnt FROM usuarios WHERE nombre LIKE ?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) { return 0; }
            $like = '%'.$texto.'%';
            $stmt->bind_param('s', $like);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res && ($row = $res->fetch_assoc())) {
                return (int)$row['cnt'];
            }
            return 0;
        } else {
            $sql = "SELECT COUNT(*) as cnt FROM usuarios";
            $res = $conn->query($sql);
            if ($res && ($row = $res->fetch_assoc())) {
                return (int)$row['cnt'];
            }
            return 0;
        }
    }

    public function listarConPaginacion(int $pagina = 1, int $items_pagina = 10, string $texto = ""): array {
        $pagina = max(1, $pagina);
        $items_pagina = max(1, $items_pagina);
        
        $texto = trim($texto);
        $total = $this->contarTotal($texto);
        $total_paginas = ceil($total / $items_pagina);
        $pagina = min($pagina, $total_paginas) ?: 1;
        $offset = ($pagina - 1) * $items_pagina;
        $conn = $this->dao->getConexion();
        $datos = [];
        if ($texto !== "") {
            $sql = "SELECT idUsuario, nombre, apellido1, apellido2, login, mail, activo
                    FROM usuarios
                    WHERE nombre LIKE ?
                    ORDER BY idUsuario
                    LIMIT ?, ?";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $like = '%'.$texto.'%';
                $stmt->bind_param('sii', $like, $offset, $items_pagina);
                $stmt->execute();
                $res = $stmt->get_result();
                while ($res && ($row = $res->fetch_assoc())) {
                    $datos[] = $row;
                }
            }
        } else {
            $sql = "SELECT idUsuario, nombre, apellido1, apellido2, login, mail, activo
                    FROM usuarios
                    ORDER BY idUsuario
                    LIMIT ?, ?";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param('ii', $offset, $items_pagina);
                $stmt->execute();
                $res = $stmt->get_result();
                while ($res && ($row = $res->fetch_assoc())) {
                    $datos[] = $row;
                }
            }
        }
        
        return [
            'datos' => $datos,
            'paginacion' => [
                'total' => $total,
                'pagina' => $pagina,
                'items_pagina' => $items_pagina,
                'total_paginas' => $total_paginas,
                'offset' => $offset
            ],
            'filtro' => ['texto' => $texto]
        ];
    }
    
    public function listar(int $limit = 50, int $offset = 0): array {
        $limit = max(1, $limit);
        $offset = max(0, $offset);
        $sql = "SELECT idUsuario, nombre, apellido1, apellido2, login, mail, activo
                FROM usuarios
                ORDER BY idUsuario
                LIMIT $offset, $limit";
        return $this->dao->consultar($sql);
    }

    public function validarLogin(string $login, string $passPlano): ?array {
        $conn = $this->dao->getConexion();
        $stmt = $conn->prepare("SELECT idUsuario, login FROM usuarios WHERE login=? AND pass=? AND activo='S' LIMIT 1");
        if (!$stmt) { return null; }
        $hash = md5($passPlano);
        $stmt->bind_param('ss', $login, $hash);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows === 1) {
            return $res->fetch_assoc();
        }
        return null;
    }

    public function buscarUsuarios(string $texto, int $limit = 50, int $offset = 0): array {
        $limit = max(1, (int)$limit);
        $offset = max(0, (int)$offset);
        $conn = $this->dao->getConexion();
        $sql = "SELECT idUsuario, nombre, apellido1, apellido2, login, mail, activo
                FROM usuarios
                WHERE nombre LIKE ?
                ORDER BY idUsuario
                LIMIT $offset, $limit";
        $stmt = $conn->prepare($sql);
        if(!$stmt){ return []; }
        $like = '%'.$texto.'%';
        $stmt->bind_param('s', $like);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while($res && ($row = $res->fetch_assoc())){
            $rows[] = $row;
        }
        return $rows;
    }

    public function obtenerPorId(int $id): ?array {
        $conn = $this->dao->getConexion();
        $stmt = $conn->prepare("SELECT idUsuario, nombre, apellido1, apellido2, sexo, fechaAlta, mail, movil, login, activo FROM usuarios WHERE idUsuario=? LIMIT 1");
        if(!$stmt){ return null; }
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        if($res && $res->num_rows===1){
            return $res->fetch_assoc();
        }
        return null;
    }

    public function existeLogin(string $login, ?int $excludeId = null): bool {
        $conn = $this->dao->getConexion();
        if ($excludeId){
            $stmt = $conn->prepare("SELECT 1 FROM usuarios WHERE login=? AND idUsuario<>? LIMIT 1");
            $stmt->bind_param('si', $login, $excludeId);
        }else{
            $stmt = $conn->prepare("SELECT 1 FROM usuarios WHERE login=? LIMIT 1");
            $stmt->bind_param('s', $login);
        }
        $stmt->execute();
        $res = $stmt->get_result();
        return ($res && $res->num_rows>0);
    }

    public function crear(array $d): array {
        $conn = $this->dao->getConexion();
        $nombre    = $d['nombre']    ?? '';
        $apellido1 = $d['apellido1'] ?? '';
        $apellido2 = $d['apellido2'] ?? '';
        $sexo      = $d['sexo']      ?? '';
        $mail      = $d['mail']      ?? '';
        $movil     = $d['movil']     ?? '';
        $login     = $d['login']     ?? '';
        $passPlano = $d['pass']      ?? '';
        $activo    = $d['activo']    ?? 'S';

        if ($login==='') return ['ok'=>false,'msj'=>'El login es obligatorio'];
        if ($passPlano==='') return ['ok'=>false,'msj'=>'La contraseña es obligatoria'];
        if ($this->existeLogin($login)) return ['ok'=>false,'msj'=>'El login ya existe'];

        $hash = md5($passPlano);
        $sql = "INSERT INTO usuarios (nombre, apellido1, apellido2, sexo, fechaAlta, mail, movil, login, pass, activo)
                VALUES (?, ?, ?, ?, CURDATE(), ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if(!$stmt){ return ['ok'=>false,'msj'=>'Error preparando la consulta']; }
        $stmt->bind_param('sssssssss', $nombre, $apellido1, $apellido2, $sexo, $mail, $movil, $login, $hash, $activo);
        $ok = $stmt->execute();
        if(!$ok){ return ['ok'=>false,'msj'=>'Error al insertar']; }
        return ['ok'=>true,'id'=>$conn->insert_id];
    }

    public function actualizar(int $id, array $d): array {
        $conn = $this->dao->getConexion();
        $nombre    = $d['nombre']    ?? '';
        $apellido1 = $d['apellido1'] ?? '';
        $apellido2 = $d['apellido2'] ?? '';
        $sexo      = $d['sexo']      ?? '';
        $mail      = $d['mail']      ?? '';
        $movil     = $d['movil']     ?? '';
        $login     = $d['login']     ?? '';
        $passPlano = $d['pass']      ?? '';
        $activo    = $d['activo']    ?? 'S';

        if ($login==='') return ['ok'=>false,'msj'=>'El login es obligatorio'];
        if ($this->existeLogin($login, $id)) return ['ok'=>false,'msj'=>'El login ya existe'];

        if ($passPlano!==''){
            $hash = md5($passPlano);
            $sql = "UPDATE usuarios SET nombre=?, apellido1=?, apellido2=?, sexo=?, mail=?, movil=?, login=?, pass=?, activo=? WHERE idUsuario=?";
            $stmt = $conn->prepare($sql);
            if(!$stmt){ return ['ok'=>false,'msj'=>'Error preparando la consulta']; }
            $stmt->bind_param('sssssssssi', $nombre, $apellido1, $apellido2, $sexo, $mail, $movil, $login, $hash, $activo, $id);
        }else{
            $sql = "UPDATE usuarios SET nombre=?, apellido1=?, apellido2=?, sexo=?, mail=?, movil=?, login=?, activo=? WHERE idUsuario=?";
            $stmt = $conn->prepare($sql);
            if(!$stmt){ return ['ok'=>false,'msj'=>'Error preparando la consulta']; }
            $stmt->bind_param('ssssssssi', $nombre, $apellido1, $apellido2, $sexo, $mail, $movil, $login, $activo, $id);
        }
        $ok = $stmt->execute();
        if(!$ok){ return ['ok'=>false,'msj'=>'Error al actualizar']; }
        return ['ok'=>true];
    }

    public function borrar(int $id): array {
        $conn = $this->dao->getConexion();
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE idUsuario=?");
        if(!$stmt){ return ['ok'=>false,'msj'=>'Error preparando la consulta']; }
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        if(!$ok || $conn->affected_rows<1){ return ['ok'=>false,'msj'=>'No se pudo borrar']; }
        return ['ok'=>true];
    }
}

?>
