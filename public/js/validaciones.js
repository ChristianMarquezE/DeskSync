'use strict';

document.addEventListener('DOMContentLoaded', () => {
  const inputRun = document.getElementById('run');
  const feedbackRun = document.getElementById('feedback-run');
  const formUsuario = document.getElementById('form-usuario');

  function validarRunChileno(runCompleto) {
    const limpio = runCompleto.trim().toUpperCase();
    if (!/^[0-9]{7,8}-[0-9K]$/.test(limpio)) {
      return false;
    }

    const [cuerpo, dvIngresado] = limpio.split('-');
    let suma = 0;
    let multiplo = 2;

    for (let i = cuerpo.length - 1; i >= 0; i--) {
      suma += parseInt(cuerpo.charAt(i), 10) * multiplo;
      multiplo = multiplo < 7 ? multiplo + 1 : 2;
    }

    const resto = 11 - (suma % 11);
    let dvCalculado = String(resto);
    if (resto === 11) dvCalculado = '0';
    if (resto === 10) dvCalculado = 'K';

    return dvIngresado === dvCalculado;
  }

  if (inputRun && !inputRun.readOnly && feedbackRun) {
    inputRun.addEventListener('input', () => {
      const valor = inputRun.value.trim();
      if (valor === '') {
        feedbackRun.textContent = '';
        feedbackRun.className = 'texto-ayuda';
        inputRun.setCustomValidity('');
        return;
      }

      if (validarRunChileno(valor)) {
        feedbackRun.textContent = 'RUN con formato y dígito verificador válido.';
        feedbackRun.className = 'texto-ayuda texto-valido';
        inputRun.setCustomValidity('');
      } else {
        feedbackRun.textContent = 'El RUN ingresado no es válido (dígito verificador incorrecto).';
        feedbackRun.className = 'texto-ayuda texto-invalido';
        inputRun.setCustomValidity('El RUN ingresado no es válido (dígito verificador incorrecto).');
      }
    });

    if (formUsuario) {
      formUsuario.addEventListener('submit', (evento) => {
        if (!validarRunChileno(inputRun.value)) {
          evento.preventDefault();
          inputRun.reportValidity();
        }
      });
    }
  }
});
