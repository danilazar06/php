<?php session_start(); 
    require_once 'modelos/MUsuarios.php';
    $usuario = '';
    $pass = '';
    $msj = '';
    $demo_usuarios = [
        ['login' => 'admin', 'pass' => 'admin123'],
        ['login' => 'demo', 'pass' => 'demo123'],
    ];
    
    if($_SERVER['REQUEST_METHOD']==='POST'){
        $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
        $pass = isset($_POST['pass']) ? trim($_POST['pass']) : '';
        if($usuario==='' || $pass===''){
            $msj='Debes completar los campos.';
        }else{
            $m = new MUsuarios();
            $row = $m->validarLogin($usuario, $pass);
            if($row){
                $_SESSION['login']=$row['login'];
                header('Location: index.php');
                exit;
            }
            $encontrado = false;
            foreach ($demo_usuarios as $d) {
                if ($d['login'] === $usuario && $d['pass'] === $pass) {
                    $_SESSION['login'] = $d['login'];
                    header('Location: index.php');
                    exit;
                }
            }
            $msj='Datos incorrectos.';
        }
    }
?>
<!doctype html>
<html lang="en">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login di25</title>
        <link rel="stylesheet" href="librerias/bootstrap-5.3.8-dist/css/bootstrap.min.css">
        <script src="librerias/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
        <style>
            html, body { height: 100%; }
            .formulario { max-width: 330px; padding: 1rem; margin: auto !important; width: 100% !important;}
            .msj { color: red; }
            .demo-creds { font-size: 0.85rem; color: #6c757d; margin-top: 1rem; padding: 0.5rem; background: #e9ecef; border-radius: 4px; }
        </style>
    </head>
    <body class="d-flex align-items-center bg-body-tertiary">
        <form class="formulario" id="formularioLogin" method="post" action="login.php">
            <h1 class="h3 mb-3 fw-normal">Identificate...</h1>

            <div class="form-floating">
                <input type="text" class="form-control input-sm"
                    name="usuario" id="usuario" placeholder="Usuario" value="admin">
                <label for="usuario">Usuario</label>
            </div><br>
            <div class="form-floating">
                <input type="password" class="form-control input-sm"
                    name="pass" id="pass" placeholder="Password" value="admin123">
                <label for="pass">Contraseña</label>
            </div><br><br>

            <span id="msj" class="msj"><?php echo $msj; ?></span>
            <button class="btn btn-primary w-100 py-2" type="submit">Acceder</button>
            
            <div class="demo-creds">
                <strong>Credenciales de demo:</strong><br>
                👤 <code>admin</code> / 🔑 <code>admin123</code><br>
                👤 <code>demo</code> / 🔑 <code>demo123</code>
            </div>

        </form>


    </body>
</html>

