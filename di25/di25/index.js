var paginaActual = 1;
var itemsPorPagina = 10;

window.irAPagina = function(pagina){
    console.log('irAPagina llamada con pagina:', pagina);
    paginaActual = pagina;
    var input = document.getElementById('texto');
    var texto = input ? (input.value || '') : '';
    
    var params = new URLSearchParams({
        controlador: 'Usuarios',
        metodo: 'buscar',
        texto: texto,
        pagina: pagina,
        items_pagina: itemsPorPagina
    });
    
    var contenedor = document.getElementById('capaContenido');
    if(contenedor){
        contenedor.style.position = 'relative';
        var overlay = contenedor.querySelector('.loading-overlay');
        if(!overlay){
            overlay = document.createElement('div');
            overlay.className = 'loading-overlay';
            overlay.innerHTML = '<div class="spinner-border"><span class="visually-hidden">Cargando...</span></div>';
            contenedor.appendChild(overlay);
        }
        overlay.style.display = 'flex';
    }
    
    fetch('CFrontal.php?' + params.toString(), {method: 'GET'})
        .then(function(res){ return res.text(); })
        .then(function(html){
            var capa = document.getElementById('capaContenido');
            if(capa){
                capa.innerHTML = html;
            }
        })
        .catch(function(err){
            console.error('Error al cargar página:', err);
            alert('Error al cargar la página');
        })
        .finally(function(){
            var contenedor = document.getElementById('capaContenido');
            if(contenedor){
                var overlay = contenedor.querySelector('.loading-overlay');
                if(overlay){
                    overlay.style.display = 'none';
                }
            }
        });
};

window.cambiarItemsPorPagina = function(items){
    console.log('cambiarItemsPorPagina llamada con items:', items);
    itemsPorPagina = parseInt(items);
    paginaActual = 1;
    window.irAPagina(1);
};

function obtenerVista(controlador, metodo, destino){
    var parametros = "controlador=" + controlador + "&metodo=" + metodo;
    showLoading(destino);
    fetch("CFrontal.php?" + parametros, {method: "GET"})
        .then(function(res){
            if(res.ok){
                return res.text();
            }
        })
        .then(function(vista){
            document.getElementById(destino).innerHTML = vista;
        })
        .catch(function(err){
            document.getElementById(destino).innerHTML = 'Se ha producido un error, vuelva a intertarlo';
        })
        .finally(function(){
            hideLoading(destino);
        });
}

function buscarUsuarios(e){
    if(e) e.preventDefault();
    var input = document.getElementById('texto');
    var q = input ? (input.value || '') : '';
    var params = new URLSearchParams({controlador:'Usuarios', metodo:'buscar', texto:q});
    showLoading('capaContenido');
    fetch('CFrontal.php?' + params.toString(), {method: 'GET'})
        .then(function(res){ return res.text(); })
        .then(function(html){
            var capa = document.getElementById('capaContenido');
            if(capa){
                capa.innerHTML = html;
            }
        })
        .catch(function(){
            showToast('Error al buscar', 'danger');
        })
        .finally(function(){
            hideLoading('capaContenido');
        });
    return false;
}

document.addEventListener('submit', function(e){
    if(e.target && e.target.id === 'formBuscarUsuarios'){
        buscarUsuarios(e);
    }
});

var modalUsuario;

function abrirModalUsuario(){
    var form = document.getElementById('formUsuario');
    if(!form) return;
    form.reset();
    
    var idFld = document.getElementById('idUsuario');
    if(idFld) idFld.value = '';
    
    var titulo = document.getElementById('tituloModalUsuario');
    if(titulo) titulo.innerText = 'Nuevo usuario';
    
    var modalEl = document.getElementById('modalUsuario');
    if(!modalEl) return;
    
    modalUsuario = new bootstrap.Modal(modalEl);
    modalUsuario.show();
}

function editarUsuario(id){
    var params = new URLSearchParams({controlador:'Usuarios', metodo:'obtener', idUsuario:id});
    showLoading('capaContenido');
    
    fetch('CFrontal.php?' + params.toString(), {method: 'GET'})
        .then(function(r){ return r.json(); })
        .then(function(j){
            if(!j.ok){
                alert('No se pudo obtener el usuario');
                return;
            }
            
            var u = j.data || {};
            
            document.getElementById('idUsuario').value = u.idUsuario || '';
            document.getElementById('nombre').value = u.nombre || '';
            document.getElementById('apellido1').value = u.apellido1 || '';
            document.getElementById('apellido2').value = u.apellido2 || '';
            document.getElementById('mail').value = u.mail || '';
            document.getElementById('movil').value = u.movil || '';
            document.getElementById('login').value = u.login || '';
            document.getElementById('sexo').value = u.sexo || '';
            document.getElementById('activo').value = u.activo || 'S';
            document.getElementById('pass').value = '';
            
            var titulo = document.getElementById('tituloModalUsuario');
            if(titulo) titulo.innerText = 'Editar usuario';
            
            var modalEl = document.getElementById('modalUsuario');
            if(!modalEl) return;
            
            modalUsuario = new bootstrap.Modal(modalEl);
            modalUsuario.show();
        })
        .catch(function(){
            showToast('Error obteniendo usuario', 'danger');
        })
        .finally(function(){
            hideLoading('capaContenido');
        });
}

function guardarUsuario(){
    var form = document.getElementById('formUsuario');
    if(!form) return;
    
    var fd = new FormData(form);
    var id = fd.get('idUsuario');
    var metodo = (id && id!=='') ? 'actualizar' : 'crear';
    fd.append('controlador','Usuarios');
    fd.append('metodo', metodo);
    
    limpiarValidacion(form);
    var errores = validarFormularioUsuario();
    if(errores.length > 0){
        showToast('Revisa los campos marcados', 'danger');
        return;
    }
    
    var botones = document.querySelectorAll('#modalUsuario .btn-primary');
    for(var i=0; i<botones.length; i++){
        botones[i].disabled = true;
    }
    
    fetch('CFrontal.php', {method: 'POST', body: fd})
        .then(function(r){ return r.json(); })
        .then(function(j){
            if(!j.ok){
                if((j.msj||'').toLowerCase().includes('login ya existe')){
                    marcarInvalido('login', j.msj);
                }else if((j.msj||'').toLowerCase().includes('login es obligatorio')){
                    marcarInvalido('login', j.msj);
                }
                showToast(j.msj || 'Error al guardar', 'danger');
                return;
            }
            
            if(modalUsuario){
                modalUsuario.hide();
            }
            buscarUsuarios();
            showToast('Usuario guardado correctamente', 'success');
        })
        .catch(function(){
            showToast('Error al guardar', 'danger');
        })
        .finally(function(){
            for(var i=0; i<botones.length; i++){
                botones[i].disabled = false;
            }
        });
}

function borrarUsuario(id){
    if(!confirm('¿Seguro que quieres borrar este usuario?')) return;
    
    var fd = new FormData();
    fd.append('controlador','Usuarios');
    fd.append('metodo','borrar');
    fd.append('idUsuario', id);
    
    fetch('CFrontal.php', {method: 'POST', body: fd})
        .then(function(r){ return r.json(); })
        .then(function(j){
            if(!j.ok){
                showToast(j.msj || 'No se pudo borrar', 'danger');
                return;
            }
            buscarUsuarios();
            showToast('Usuario eliminado', 'success');
        })
        .catch(function(){
            showToast('Error al borrar', 'danger');
        });
}

function showLoading(destino_id){
    var contenedor = document.getElementById(destino_id);
    if(!contenedor) return;
    
    contenedor.style.position = 'relative';
    var overlay = contenedor.querySelector('.loading-overlay');
    
    if(!overlay){
        overlay = document.createElement('div');
        overlay.className = 'loading-overlay';
        overlay.innerHTML = '<div class="spinner-border"><span class="visually-hidden">Cargando...</span></div>';
        contenedor.appendChild(overlay);
    }
    overlay.style.display = 'flex';
}

function hideLoading(destino_id){
    var contenedor = document.getElementById(destino_id);
    if(!contenedor) return;
    
    var overlay = contenedor.querySelector('.loading-overlay');
    if(overlay){
        overlay.style.display = 'none';
    }
}

function showToast(mensaje, tipo){
    if(!tipo) tipo = 'primary';
    
    var stack = document.getElementById('toastStack');
    if(!stack) return;
    
    var id = 't_' + Date.now();
    var titulo = tipo==='success' ? 'Éxito' : tipo==='danger' ? 'Error' : 'Aviso';
    
    var toastEl = document.createElement('div');
    toastEl.className = 'toast text-bg-' + (tipo==='danger'?'danger': tipo==='success'?'success':'primary');
    toastEl.id = id;
    toastEl.setAttribute('role','alert');
    toastEl.innerHTML = '<div class="d-flex"><div class="toast-body"><strong>'+titulo+':</strong> '+mensaje+'</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>';
    
    stack.appendChild(toastEl);
    
    var t = new bootstrap.Toast(toastEl, {delay: 2500});
    t.show();
    
    toastEl.addEventListener('hidden.bs.toast', function(){
        toastEl.remove();
    });
}

function limpiarValidacion(form){
    var invalidos = form.querySelectorAll('.is-invalid');
    for(var i=0; i<invalidos.length; i++){
        invalidos[i].classList.remove('is-invalid');
    }
    
    var feedbacks = form.querySelectorAll('.invalid-feedback');
    for(var i=0; i<feedbacks.length; i++){
        feedbacks[i].textContent = '';
    }
}

function marcarInvalido(id, mensaje){
    var elemento = document.getElementById(id);
    var error = document.getElementById('err-' + id);
    
    if(elemento){
        elemento.classList.add('is-invalid');
    }
    if(error){
        error.textContent = mensaje || 'Campo no válido';
    }
    if(elemento){
        elemento.focus();
    }
}

function validarFormularioUsuario(){
    var errores = [];
    
    var nombre = document.getElementById('nombre');
    var login = document.getElementById('login');
    var mail = document.getElementById('mail');
    var movil = document.getElementById('movil');
    
    if(!nombre.value.trim()){
        marcarInvalido('nombre', 'El nombre es obligatorio');
        errores.push('nombre');
    }
    
    if(!login.value.trim()){
        marcarInvalido('login', 'El login es obligatorio');
        errores.push('login');
    }
    
    if(mail.value && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(mail.value)){
        marcarInvalido('mail', 'Formato de email inválido');
        errores.push('mail');
    }
    
    if(movil.value && !/^\+?\d{7,15}$/.test(movil.value.replace(/\s|-/g, ''))){
        marcarInvalido('movil', 'Introduce un móvil válido');
        errores.push('movil');
    }
    
    return errores;
}
