// FidelizaSucre - auth.js (version PHP)

// Redirigir si ya esta logueado
(function() {
  var token = localStorage.getItem('token');
  var tipo  = localStorage.getItem('tipo');
  if (token) {
    if (tipo === 'negocio') {
      window.location.href = '/panel-negocio.html';
    } else {
      window.location.href = '/panel-cliente.html';
    }
  }
})();

// LOGIN
var formLogin = document.getElementById('formLogin');
if (formLogin) {
  formLogin.addEventListener('submit', async function(e) {
    e.preventDefault();

    var email    = document.getElementById('email').value.trim();
    var password = document.getElementById('password').value;
    var tipo     = document.getElementById('tipo').value;
    var btnLogin = document.getElementById('btnLogin');
    var errorEl  = document.getElementById('loginError');

    if (!email || !password || !tipo) {
      if (errorEl) { errorEl.textContent = 'Completa todos los campos.'; errorEl.style.display = 'block'; }
      return;
    }

    if (btnLogin) { btnLogin.disabled = true; btnLogin.textContent = 'Ingresando...'; }
    if (errorEl)  { errorEl.style.display = 'none'; }

    try {
      var respuesta = await fetch('/api/auth/login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email: email, password: password, tipo: tipo })
      });

      var datos = await respuesta.json();

      if (datos.success) {
        localStorage.setItem('token',   datos.token);
        localStorage.setItem('usuario', JSON.stringify(datos.usuario));
        localStorage.setItem('tipo',    datos.tipo);

        if (datos.tipo === 'negocio') {
          window.location.href = '/panel-negocio.html';
        } else {
          window.location.href = '/panel-cliente.html';
        }
      } else {
        if (errorEl) { errorEl.textContent = datos.message || 'Error al iniciar sesion.'; errorEl.style.display = 'block'; }
        if (btnLogin) { btnLogin.disabled = false; btnLogin.textContent = 'Ingresar'; }
      }
    } catch (error) {
      if (errorEl) { errorEl.textContent = 'Error de conexion. Intenta de nuevo.'; errorEl.style.display = 'block'; }
      if (btnLogin) { btnLogin.disabled = false; btnLogin.textContent = 'Ingresar'; }
      console.error('Error login:', error);
    }
  });
}

// REGISTRO
var formRegistro = document.getElementById('formRegistro');
if (formRegistro) {
  // Pre-seleccionar tipo si viene en la URL
  var params = new URLSearchParams(window.location.search);
  var tipoParam = params.get('tipo') || sessionStorage.getItem('tipoRegistro') || 'cliente';
  var tipoSelect = document.getElementById('tipoRegistro');
  if (tipoSelect) {
    tipoSelect.value = tipoParam;
    actualizarCampos(tipoParam);
    tipoSelect.addEventListener('change', function() { actualizarCampos(this.value); });
  }

  formRegistro.addEventListener('submit', async function(e) {
    e.preventDefault();

    var tipo      = document.getElementById('tipoRegistro') ? document.getElementById('tipoRegistro').value : 'cliente';
    var email     = document.getElementById('email').value.trim();
    var password  = document.getElementById('password').value;
    var btnReg    = document.getElementById('btnRegistro');
    var errorEl   = document.getElementById('registroError');

    var body = { email: email, password: password };

    if (tipo === 'cliente') {
      body.nombre   = document.getElementById('nombre') ? document.getElementById('nombre').value.trim() : '';
      body.apellido = document.getElementById('apellido') ? document.getElementById('apellido').value.trim() : '';
      body.telefono = document.getElementById('telefono') ? document.getElementById('telefono').value.trim() : '';
    } else {
      body.nombre_negocio = document.getElementById('nombreNegocio') ? document.getElementById('nombreNegocio').value.trim() : '';
      body.tipo_negocio   = document.getElementById('tipoNegocio') ? document.getElementById('tipoNegocio').value.trim() : '';
      body.telefono       = document.getElementById('telefono') ? document.getElementById('telefono').value.trim() : '';
      body.direccion      = document.getElementById('direccion') ? document.getElementById('direccion').value.trim() : '';
      body.descripcion    = document.getElementById('descripcion') ? document.getElementById('descripcion').value.trim() : '';
    }

    if (btnReg) { btnReg.disabled = true; btnReg.textContent = 'Creando cuenta...'; }
    if (errorEl) { errorEl.style.display = 'none'; }

    var endpoint = tipo === 'cliente'
      ? '/api/auth/registro-cliente.php'
      : '/api/auth/registro-negocio.php';

    try {
      var respuesta = await fetch(endpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body)
      });

      var datos = await respuesta.json();

      if (datos.success) {
        localStorage.setItem('token',   datos.token);
        localStorage.setItem('usuario', JSON.stringify(datos.usuario));
        localStorage.setItem('tipo',    datos.tipo);

        if (datos.tipo === 'negocio') {
          window.location.href = '/panel-negocio.html';
        } else {
          window.location.href = '/panel-cliente.html';
        }
      } else {
        if (errorEl) { errorEl.textContent = datos.message || 'Error al crear la cuenta.'; errorEl.style.display = 'block'; }
        if (btnReg) { btnReg.disabled = false; btnReg.textContent = 'Crear cuenta gratis'; }
      }
    } catch (error) {
      if (errorEl) { errorEl.textContent = 'Error de conexion. Intenta de nuevo.'; errorEl.style.display = 'block'; }
      if (btnReg) { btnReg.disabled = false; btnReg.textContent = 'Crear cuenta gratis'; }
      console.error('Error registro:', error);
    }
  });
}

// Mostrar/ocultar campos segun tipo de registro
function actualizarCampos(tipo) {
  var camposCliente  = document.getElementById('camposCliente');
  var camposNegocio  = document.getElementById('camposNegocio');
  if (camposCliente) camposCliente.style.display = tipo === 'cliente'  ? 'block' : 'none';
  if (camposNegocio) camposNegocio.style.display = tipo === 'negocio'  ? 'block' : 'none';
}
