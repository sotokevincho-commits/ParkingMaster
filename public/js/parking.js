document.addEventListener('DOMContentLoaded', () => {
  const actionForm = document.getElementById('dynamic-action-form');
  const dynamicMethod = document.getElementById('dynamic-method');
  const dynamicInputs = document.getElementById('dynamic-inputs');

  function submitDynamicForm(url, method, fields = {}) {
    actionForm.action = url;
    dynamicMethod.value = method;
    dynamicInputs.innerHTML = '';

    Object.entries(fields).forEach(([key, value]) => {
      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = key;
      input.value = value;
      dynamicInputs.appendChild(input);
    });

    actionForm.submit();
  }

  // 1. Confirmar Registro de Ingreso
  const entryForm = document.getElementById('entry-form');
  if (entryForm) {
    entryForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const placa = document.getElementById('plate-input').value.trim().toUpperCase();
      const tipo = document.getElementById('vehicle-type').value;
      const espacioSelect = document.getElementById('slot-select');
      const espacioTexto = espacioSelect.options[espacioSelect.selectedIndex]?.text || '';

      if (placa.length < 5 || !espacioSelect.value) {
        Swal.fire({
          icon: 'warning',
          title: 'Datos incompletos',
          text: 'Verifica que la placa sea válida y haya una celda disponible.',
          confirmButtonColor: '#3b82f6'
        });
        return;
      }

      const result = await Swal.fire({
        title: '¿Confirmar ingreso?',
        html: `
          <p>Placa: <strong>${placa}</strong></p>
          <p>Tipo: <strong>${tipo}</strong> | Celda: <strong>${espacioTexto}</strong></p>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Sí, registrar entrada',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#64748b'
      });

      if (result.isConfirmed) {
        entryForm.submit();
      }
    });
  }

  // 2. Liquidación de Salida y Método de Pago (Cobro por Minuto)
  document.querySelectorAll('.btn-checkout').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const { url, placa, tipo, espacio, ingreso, valorMinuto } = btn.dataset;
      const fechaIngreso = new Date(ingreso);
      const minutos = Math.max(1, Math.ceil((Date.now() - fechaIngreso.getTime()) / 60000));
      const tarifaMin = parseFloat(valorMinuto || 0);
      const total = minutos * tarifaMin;

      const { value: metodoPago } = await Swal.fire({
        title: 'Liquidación de Salida',
        html: `
          <div style="text-align:left; background:#0b1120; padding:12px; border-radius:8px; margin-bottom:12px;">
            <p><strong>Placa:</strong> ${placa} (${tipo})</p>
            <p><strong>Celda:</strong> ${espacio}</p>
            <p><strong>Tarifa:</strong> $${tarifaMin.toLocaleString('es-CO')} / min</p>
            <p><strong>Tiempo cobrado:</strong> ${minutos} minuto(s)</p>
            <hr style="border-color:#243252; margin:8px 0;">
            <p style="font-size:1.15rem; color:#10b981;"><strong>Total a Pagar: $${total.toLocaleString('es-CO')}</strong></p>
          </div>
          <label for="swal-metodo" style="display:block; text-align:left; margin-bottom:6px; font-size:0.85rem;">Método de Pago:</label>
          <select id="swal-metodo" class="swal2-select" style="width:100%; margin:0;">
            <option value="Efectivo">Efectivo</option>
            <option value="Tarjeta">Tarjeta</option>
            <option value="Transferencia">Transferencia / Nequi</option>
          </select>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Confirmar Pago y Salida',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#64748b',
        preConfirm: () => document.getElementById('swal-metodo').value
      });

      if (metodoPago) {
        submitDynamicForm(url, 'POST', { metodoPago });
      }
    });
  });

  // 3. Editar Datos del Vehículo
  document.querySelectorAll('.btn-edit-mov').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const { url, placa, marca, color } = btn.dataset;

      const { value: formValues } = await Swal.fire({
        title: 'Editar Vehículo',
        html: `
          <input id="swal-placa" class="swal2-input" placeholder="Placa" value="${placa}" style="text-transform:uppercase;">
          <input id="swal-marca" class="swal2-input" placeholder="Marca (opcional)" value="${marca}">
          <input id="swal-color" class="swal2-input" placeholder="Color (opcional)" value="${color}">
        `,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: 'Guardar Cambios',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#f59e0b',
        preConfirm: () => {
          const nuevaPlaca = document.getElementById('swal-placa').value.trim().toUpperCase();
          if (nuevaPlaca.length < 5) {
            Swal.showValidationMessage('Ingresa una placa válida (mínimo 5 caracteres)');
            return false;
          }
          return {
            placa: nuevaPlaca,
            marca: document.getElementById('swal-marca').value.trim(),
            color: document.getElementById('swal-color').value.trim()
          };
        }
      });

      if (formValues) {
        submitDynamicForm(url, 'PUT', formValues);
      }
    });
  });

  // 4. Anular Movimiento
  document.querySelectorAll('.btn-delete-mov').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const { url, placa, espacio } = btn.dataset;

      const result = await Swal.fire({
        title: '¿Anular registro?',
        text: `Se eliminará el ingreso de ${placa} y se liberará la celda ${espacio} sin generar cobro.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, anular',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b'
      });

      if (result.isConfirmed) {
        submitDynamicForm(url, 'DELETE');
      }
    });
  });

  // 5. Filtro rápido de placa en tabla
  const searchInput = document.getElementById('search-plate');
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      const term = searchInput.value.trim().toUpperCase();
      document.querySelectorAll('#vehicles-table tbody tr[data-placa]').forEach((row) => {
        row.style.display = row.dataset.placa.includes(term) ? '' : 'none';
      });
    });
  }

  // 6. Confirmar Cerrar Sesión
  const btnLogout = document.getElementById('btn-logout');
  if (btnLogout) {
    btnLogout.addEventListener('click', async () => {
      const result = await Swal.fire({
        title: '¿Cerrar sesión?',
        text: 'Saldrás del sistema Parking Master.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Salir',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b'
      });

      if (result.isConfirmed) {
        document.getElementById('logout-form').submit();
      }
    });
  }
});