<?php
    class Vista{
        static public function render($rutaVista, $datos=array()){
            if (is_array($datos)) {
                extract($datos, EXTR_SKIP);
            }
            require($rutaVista);
        }
    }

?>