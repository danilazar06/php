<?php 
require_once 'controladores/Controlador.php';
require_once 'vistas/Vista.php';
require_once 'modelos/MUsuarios.php';

class CUsuarios extends Controlador{
    
    public function getVistaUsuariosPrincipal($datos=array()){
        $modelo = new MUsuarios();
        $pagina = isset($datos['pagina']) ? (int)$datos['pagina'] : 1;
        $items_pagina = isset($datos['items_pagina']) ? (int)$datos['items_pagina'] : 10;
        $texto = isset($datos['texto']) ? trim($datos['texto']) : '';
        
        $resultado = $modelo->listarConPaginacion($pagina, $items_pagina, $texto);
        
        Vista::render('vistas/Usuarios/VUsuariosPrincipal.php', [
            'usuarios' => $resultado['datos'],
            'paginacion' => $resultado['paginacion'],
            'filtro' => $resultado['filtro']
        ]);
    }

    public function buscar($datos=array()){
        $texto = isset($datos['texto']) ? trim($datos['texto']) : '';
        $pagina = isset($datos['pagina']) ? (int)$datos['pagina'] : 1;
        $items_pagina = isset($datos['items_pagina']) ? (int)$datos['items_pagina'] : 10;
        
        $modelo = new MUsuarios();
        $resultado = $modelo->listarConPaginacion($pagina, $items_pagina, $texto);
        
        Vista::render('vistas/Usuarios/VUsuariosPrincipal.php', [
            'usuarios' => $resultado['datos'],
            'paginacion' => $resultado['paginacion'],
            'filtro' => $resultado['filtro']
        ]);
    }

    public function crear($datos=array()){
        $modelo = new MUsuarios();
        $resultado = $modelo->crear($datos);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($resultado);
        exit;
    }

    public function actualizar($datos=array()){
        $modelo = new MUsuarios();
        $id = isset($datos['idUsuario']) ? (int)$datos['idUsuario'] : 0;
        $resultado = $modelo->actualizar($id, $datos);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($resultado);
        exit;
    }

    public function borrar($datos=array()){
        $modelo = new MUsuarios();
        $id = isset($datos['idUsuario']) ? (int)$datos['idUsuario'] : 0;
        $resultado = $modelo->borrar($id);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($resultado);
        exit;
    }

    public function obtener($datos=array()){
        $modelo = new MUsuarios();
        $id = isset($datos['idUsuario']) ? (int)$datos['idUsuario'] : 0;
        $fila = $modelo->obtenerPorId($id);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok'=> $fila!==null, 'data'=>$fila]);
        exit;
    }
}
?>
