function validarFormulario() {
    let nombre = document.getElementById('nombre').value.trim();
    let apellido = document.getElementById('apellido').value.trim();
    let telefono = document.getElementById('telefono').value.trim();
    let correo = document.getElementById('correo').value.trim();
    
    let errores = [];
    
    // Validar nombre
    if (nombre === '') {
        errores.push('El nombre es obligatorio');
    } else if (nombre.length < 2) {
        errores.push('El nombre debe tener al menos 2 caracteres');
    } else if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(nombre)) {
        errores.push('El nombre solo puede contener letras');
    }
    
    // Validar apellido
    if (apellido === '') {
        errores.push('El apellido es obligatorio');
    } else if (apellido.length < 2) {
        errores.push('El apellido debe tener al menos 2 caracteres');
    } else if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(apellido)) {
        errores.push('El apellido solo puede contener letras');
    }
    
    // Validar teléfono
    if (telefono === '') {
        errores.push('El teléfono es obligatorio');
    } else if (!/^[0-9\-\(\)\/\+\s]+$/.test(telefono)) {
        errores.push('El teléfono no es válido');
    } else if (telefono.replace(/\D/g, '').length < 10) {
        errores.push('El teléfono debe tener al menos 10 dígitos');
    }
    
    // Validar correo
    if (correo === '') {
        errores.push('El correo es obligatorio');
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) {
        errores.push('El correo no es válido');
    }
    
    // Validar fecha de nacimiento si está presente
    let fechaNacimiento = document.getElementById('fecha_nacimiento').value;
    if (fechaNacimiento) {
        let fecha = new Date(fechaNacimiento);
        let hoy = new Date();
        if (fecha > hoy) {
            errores.push('La fecha de nacimiento no puede ser futura');
        }
    }
    
    // Validar código postal si está presente
    let codigoPostal = document.getElementById('codigo_postal').value.trim();
    if (codigoPostal && !/^[0-9]{4,5}$/.test(codigoPostal)) {
        errores.push('El código postal debe tener 4 o 5 dígitos');
    }
    
    if (errores.length > 0) {
        mostrarErrores(errores);
        return false;
    }
    
    return true;
}

function mostrarErrores(errores) {
    // Eliminar alerta existente si hay
    let alertaExistente = document.querySelector('.alert-error');
    if (alertaExistente) {
        alertaExistente.remove();
    }
    
    // Crear nueva alerta
    let divAlerta = document.createElement('div');
    divAlerta.className = 'alert alert-error';
    
    errores.forEach(error => {
        let p = document.createElement('p');
        p.textContent = error;
        divAlerta.appendChild(p);
    });
    
    // Insertar al principio del formulario
    let formulario = document.querySelector('form');
    formulario.insertBefore(divAlerta, formulario.firstChild);
    
    // Scroll hasta el mensaje de error
    divAlerta.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// Validación en tiempo real para campos específicos
document.addEventListener('DOMContentLoaded', function() {
    // Validar teléfono mientras se escribe
    let telefonoInput = document.getElementById('telefono');
    if (telefonoInput) {
        telefonoInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9\-\(\)\/\+\s]/g, '');
        });
    }
    
    // Validar nombre mientras se escribe
    let nombreInput = document.getElementById('nombre');
    if (nombreInput) {
        nombreInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
        });
    }
    
    // Validar apellido mientras se escribe
    let apellidoInput = document.getElementById('apellido');
    if (apellidoInput) {
        apellidoInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
        });
    }
});