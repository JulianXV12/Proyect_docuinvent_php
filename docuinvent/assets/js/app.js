// assets/js/app.js
document.addEventListener('DOMContentLoaded', () => {
  const registro = document.getElementById('formRegistro');
  if (registro) {
    registro.addEventListener('submit', (e) => {
      const pass = registro.querySelector("input[name='contraseña']").value;
      const conf = registro.querySelector("input[name='contraseña_confirm']").value;
      if (pass !== conf) {
        e.preventDefault();
        alert('Las contraseñas no coinciden.');
      }
    });
  }
});
