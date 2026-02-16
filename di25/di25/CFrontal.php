<?php session_start();
    $getPost=array_merge($_GET, $_POST, $_FILES);
    $publicas = ['','login','logout'];
    if(isset($getPost['controlador'])){
        $ctrlLower = strtolower($getPost['controlador']);
        if(!in_array($ctrlLower, $publicas)){
            if(!isset($_SESSION['login']) || $_SESSION['login']==''){
                http_response_code(401);
                echo 'No autorizado';
                exit;
            }
        }
    }
    if(isset($getPost['controlador']) && $getPost['controlador']!=''){
        if(file_exists('controladores/C'.$getPost['controlador'].'.php')){
            if(isset($getPost['metodo']) && $getPost['metodo']!=''){
                $controlador='C'.$getPost['controlador'];
                $metodo=$getPost['metodo'];
                require_once 'controladores/'.$controlador . '.php';
                $objCont=new $controlador();
                if (method_exists($objCont, $metodo)) {
                    $objCont -> $metodo($getPost);
                }else{
                    echo 'Error CF-04';
                }
            }else{
                echo 'Error CF-03';
            }
        }else{
            echo 'Error CF-02';
        }
    }else{
        echo 'Error CF-01';
    }
?>