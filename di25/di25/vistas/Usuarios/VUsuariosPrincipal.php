<?php
$texto = isset($texto) ? $texto : '';
$usuarios = isset($usuarios) ? $usuarios : [];
$paginacion = isset($paginacion) ? $paginacion : [];
$filtro = isset($filtro) ? $filtro : ['texto' => ''];
if(isset($filtro['texto'])){
    $texto = $filtro['texto'];
}
?>
<div class="p-3">
    <div class="card">
        <div class="card-header py-3">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                <div>
                    <h4 class="m-0">Usuarios</h4>
                    <small class="text-muted">Gestión de cuentas y permisos básicos</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-success" onclick="abrirModalUsuario()">
                        Añadir
                    </button>
                    <form id="formBuscarUsuarios" onsubmit="return buscarUsuarios(event)">
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" name="texto" id="texto" placeholder="Buscar por nombre" value="<?php echo htmlspecialchars($texto); ?>" />
                            <button class="btn btn-primary" type="submit">Buscar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Login</th>
                            <th>Email</th>
                            <th class="text-center">Activo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if(!empty($usuarios)): ?>
                        <?php foreach($usuarios as $u): ?>
                            <tr>
                                <td class="text-muted">#<?php echo htmlspecialchars($u['idUsuario']); ?></td>
                                <td>
                                    <div>
                                        <div class="fw-semibold"><?php echo htmlspecialchars($u['nombre'] ?: $u['login']); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars(trim(($u['apellido1']??'').' '.($u['apellido2']??''))); ?></small>
                                    </div>
                                </td>
                                <td><code><?php echo htmlspecialchars($u['login']); ?></code></td>
                                <td><?php echo htmlspecialchars($u['mail']); ?></td>
                                <td class="text-center">
                                    <?php $act = ($u['activo'] ?? 'S'); ?>
                                    <span class="badge <?php echo $act==='S'?'bg-success':'bg-danger'; ?>"><?php echo $act==='S'?'Sí':'No'; ?></span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" onclick="editarUsuario(<?php echo (int)$u['idUsuario']; ?>)">Editar</button>
                                        <button class="btn btn-outline-danger" onclick="borrarUsuario(<?php echo (int)$u['idUsuario']; ?>)">Borrar</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div>No hay usuarios para mostrar</div>
                                <small class="text-muted">Añade un nuevo usuario o ajusta la búsqueda</small>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if(!empty($paginacion) && isset($paginacion['total']) && $paginacion['total'] > 0): ?>
        <?php require 'vistas/Componentes/VPaginacion.php'; ?>
    <?php endif; ?>

    <div class="modal fade" id="modalUsuario" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModalUsuario">Nuevo usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formUsuario">
                        <input type="hidden" id="idUsuario" name="idUsuario" />
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nombre</label>
                                <input class="form-control" id="nombre" name="nombre" required />
                                <div class="invalid-feedback" id="err-nombre"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Login</label>
                                <input class="form-control" id="login" name="login" required />
                                <div class="invalid-feedback" id="err-login"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Apellido 1</label>
                                <input class="form-control" id="apellido1" name="apellido1" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Apellido 2</label>
                                <input class="form-control" id="apellido2" name="apellido2" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="mail" name="mail" />
                                <div class="invalid-feedback" id="err-mail"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Móvil</label>
                                <input class="form-control" id="movil" name="movil" />
                                <div class="invalid-feedback" id="err-movil"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Sexo</label>
                                <select class="form-select" id="sexo" name="sexo">
                                    <option value="">-</option>
                                    <option value="H">H</option>
                                    <option value="M">M</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Activo</label>
                                <select class="form-select" id="activo" name="activo">
                                    <option value="S">S</option>
                                    <option value="N">N</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="pass" name="pass" />
                                <small class="text-muted">Déjala vacía para no cambiarla</small>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="guardarUsuario()">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>
