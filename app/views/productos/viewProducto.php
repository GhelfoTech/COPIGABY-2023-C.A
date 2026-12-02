<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CopiGaby — Gestión de Productos</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Pacifico&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/dist.css">
  <link rel="stylesheet" href="assets/css/theme.css">
  <link rel="stylesheet" href="assets/css/responsive.css?v=2">
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body class="font-['Nunito'] bg-[#f0f2f7] text-[#1f2937] min-h-screen flex">

  <?php include 'app/views/layouts/viewMenuLateral.php'; ?>

  <div class="ml-[260px] flex-1 flex flex-col min-h-screen">
    <header class="h-16 bg-white border-b-2 border-orange flex items-center justify-between px-8 sticky top-0 z-50 shadow-[0_2px_12px_rgba(0,0,0,0.06)]">
      <h2 class="text-navy-dark font-extrabold text-xl uppercase tracking-tighter">Gestión de Productos</h2>
      <div class="flex items-center">
        <?php include 'app/views/layouts/viewUsuarioHeader.php'; ?>
      </div>
    </header>

    <main class="p-8 flex-1 animate-fade-up">
      <div class="flex justify-between items-center mb-8">
        <div>
          <h1 class="text-2xl font-[900] text-gray-800">Inventario de Productos</h1>
          <p class="text-gray-500 text-sm font-semibold">Control de existencias e insumos</p>
        </div>
        <button id="btnOpenModal" class="flex items-center gap-2 bg-gradient-to-r from-orange to-orange-dk text-navy-dark font-black px-6 py-3 rounded-xl shadow-lg hover:-translate-y-1 transition-all">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
          AÑADIR PRODUCTO
        </button>
      </div>

      <div class="bg-white rounded-custom shadow-sm overflow-hidden border border-gray-100">
        <table id="tablaProductos" data-datatable="true" data-datatable-config="productos" class="w-full text-left">
          <thead class="bg-navy-dark text-white text-[0.7rem] uppercase tracking-widest">
            <tr>
              <th class="px-6 py-4">Producto</th>
              <th class="px-6 py-4">Categoría </th>
              <th class="px-6 py-4">Stock (Act/Min)</th>
              <th class="px-6 py-4">Precio</th>
              <th class="px-6 py-4">Estado</th>
              <th class="px-6 py-4 text-center">Consultar</th>
            </tr>
          </thead>
          <tbody class="text-gray-700 font-semibold text-sm divide-y"></tbody>
        </table>
      </div>
    </main>
  </div>

  <div id="modalProduct" class="fixed inset-0 z-[150] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
      <div class="fixed inset-0 bg-navy-dark/60 backdrop-blur-sm" id="overlay"></div>
      <div class="relative bg-white shadow-xl rounded-custom w-full max-w-2xl animate-fade-up overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50/50 flex justify-between items-center">
          <h3 class="text-xl font-black text-navy-dark tracking-tight">Nuevo Producto / Insumo</h3>
          <button class="closeModal"><svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
        <form id="formProductoRegister" action="?url=producto&type=register" method="POST" class="p-6">
          <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
               <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Nombre del Producto <span class="text-red-500">*</span></label>
                <input type="text" name="nombre_producto" required class="w-full px-4 py-2 bg-gray-50 border rounded-lg focus:border-orange outline-none font-bold text-sm" placeholder="Papel Bond ">
            </div>
            <div>
               <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Categoría <span class="text-red-500">*</span></label>
               <div class="flex gap-2">
                 <div class="relative min-w-0 flex-1">
                   <input type="search" id="buscarCategoriaProducto" aria-label="Buscar categoría por nombre" placeholder="Escriba el nombre de la categoría" class="w-full px-3 py-2 bg-gray-50 border rounded-lg outline-none text-sm focus:border-orange">
                 </div>
                 <button type="button" data-js-action="openQuickCategoryModal" data-js-args='["selectCategoriaProducto"]' aria-label="Añadir categoría" title="Añadir categoría" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-orange text-xl font-black text-navy-dark hover:bg-orange-dk">+</button>
               </div>
               <select name="codigo_categoria" id="selectCategoriaProducto" data-categoria-select required class="hidden">
                <option value="">Seleccione una categoría</option>
                <?php foreach($categorias as $c): ?>
                  <option value="<?= $c['codigo_categoria'] ?>"><?= $c['nombre_categoria'] ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
               <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">% Ganancia <span class="text-red-500">*</span></label>
                <input type="number" step="1" min="0" name="porcentaje_ganancia" id="new_porcentaje" required class="w-full px-4 py-2 bg-gray-50 border rounded-lg focus:border-orange outline-none font-bold text-sm" placeholder="25">
            </div>
            <div class="col-span-2">
              <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Costo Unitario ($) <span class="text-[0.65rem] font-bold text-gray-400 normal-case"> Se carga desde compra</span></label>
              <input type="number" step="0.01" min="0" name="costo" id="new_costo" readonly class="w-full px-4 py-2 bg-gray-100 border rounded-lg text-navy-dark font-bold cursor-not-allowed" value="0.00">
            </div>
            <div class="col-span-2">
              <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Precio calculado</label>
              <div id="new_precio_preview" class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-lg text-navy-dark font-black">$0.00</div>
            </div>
            <div class="col-span-2">
              <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Descripción / Notas</label>
               <textarea name="descripcion" rows="2" maxlength="50" class="w-full px-4 py-2 bg-gray-50 border rounded-lg outline-none font-bold text-sm" placeholder="Resma de 500 hojas, 75 g/m²"></textarea>
            </div>
            <div>
              <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Stock Actual</label>
              <input type="number" name="stock_actual" id="new_stock_actual" value="0" step="1" readonly class="w-full px-4 py-2 bg-gray-100 border border-gray-200 rounded-lg text-navy-dark font-bold cursor-not-allowed">
              <span class="text-[0.65rem] font-bold text-gray-400">Solo se modifica desde Compras</span>
            </div>
            <div>
              <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Stock Mínimo</label>
              <input type="number" name="stock_minimo" value="5" step="1" class="w-full px-4 py-2 bg-gray-50 border rounded-lg outline-none font-bold">
            </div>
          </div>
          <div class="flex justify-end gap-3 mt-8">
            <button type="button" class="px-6 py-2 text-sm font-bold text-gray-500 hover:bg-gray-100 rounded-lg closeModal">Cancelar</button>
            <button type="submit" class="px-8 py-2 text-sm font-black bg-navy-dark text-white rounded-lg hover:bg-navy shadow-lg transition-all uppercase tracking-wide">Guardar Producto</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div id="modalEditProduct" class="fixed inset-0 z-[150] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
      <div class="fixed inset-0 bg-navy-dark/60 backdrop-blur-sm" data-js-action="closeEditModal"></div>
      <div class="relative bg-white shadow-xl rounded-custom w-full max-w-2xl animate-fade-up overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50/50 flex justify-between items-center">
          <h3 class="text-xl font-black text-navy-dark">Editar Producto</h3>
          <button data-js-action="closeEditModal"><svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
        <form action="?url=producto&type=update" method="POST" class="p-6">
          <input type="hidden" name="idproducto" id="edit_id">
          <div class="grid grid-cols-2 gap-4">
             <div class="col-span-2">
               <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Nombre del Producto <span class="text-red-500">*</span></label>
                <input type="text" name="nombre_producto" id="edit_nombre" required class="w-full px-4 py-2 bg-gray-50 border rounded-lg focus:border-orange outline-none font-bold text-sm" placeholder="Papel Bond A4">
            </div>
            <div>
               <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Categoría <span class="text-red-500">*</span></label>
               <div class="flex gap-2">
                 <select name="codigo_categoria" id="edit_categoria" data-categoria-select required class="min-w-0 w-full px-4 py-2 bg-gray-50 border rounded-lg outline-none font-bold">
                  <?php foreach($categorias as $c): ?>
                    <option value="<?= $c['codigo_categoria'] ?>"><?= $c['nombre_categoria'] ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="button" data-js-action="openQuickCategoryModal" data-js-args='["edit_categoria"]' aria-label="Añadir categoría" title="Añadir categoría" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-orange text-xl font-black text-navy-dark hover:bg-orange-dk">+</button>
               </div>
            </div>
            <div>
               <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">% Ganancia <span class="text-red-500">*</span></label>
                <input type="number" step="1" min="0" name="porcentaje_ganancia" id="edit_porcentaje" required class="w-full px-4 py-2 bg-gray-50 border rounded-lg focus:border-orange outline-none font-bold text-sm" placeholder="25">
            </div>
            <div class="col-span-2">
              <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Costo Unitario ($) </label>
              <input type="number" step="0.01" min="0" name="costo" id="edit_costo" readonly class="w-full px-4 py-2 bg-gray-100 border rounded-lg text-navy-dark font-bold cursor-not-allowed" value="0.00">
            </div>
            <div class="col-span-2">
              <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Precio calculado</label>
              <div id="edit_precio_preview" class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-lg text-navy-dark font-black">$0.00</div>
            </div>
            <div class="col-span-2">
              <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Descripción</label>
               <textarea name="descripcion" id="edit_descripcion" rows="2" maxlength="50" class="w-full px-4 py-2 bg-gray-50 border rounded-lg outline-none font-bold text-sm" placeholder="Resma de 500 hojas, 75 g/m²"></textarea>
            </div>
            <div>
              <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Stock Actual</label>
              <input type="number" name="stock_actual" id="edit_stock_actual" step="1" readonly class="w-full px-4 py-2 bg-gray-100 border border-gray-200 rounded-lg text-navy-dark font-bold cursor-not-allowed">
              <span class="text-[0.65rem] font-bold text-gray-400">Solo se modifica desde Compras</span>
            </div>
            <div>
              <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Stock Mínimo</label>
              <input type="number" name="stock_minimo" id="edit_stock_minimo" step="1" class="w-full px-4 py-2 bg-gray-50 border rounded-lg outline-none font-bold">
            </div>
            <div class="col-span-2 flex items-center gap-2 pt-4">
              <input type="checkbox" name="estado" id="edit_estado" class="w-4 h-4 accent-orange">
              <label class="text-sm font-bold text-navy-dark uppercase tracking-tight">Activo</label>
            </div>
          </div>
          <div class="flex justify-end gap-3 mt-8">
            <button type="button" data-js-action="closeEditModal" class="px-6 py-2 text-sm font-bold text-gray-500 hover:bg-gray-100 rounded-lg">Cancelar</button>
            <button type="submit" class="px-8 py-2 text-sm font-black bg-navy-dark text-white rounded-lg hover:bg-navy shadow-lg transition-all">Actualizar Producto </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Ver Detalle -->
  <div id="modalDetalle" class="fixed inset-0 z-[160] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
      <div class="fixed inset-0 bg-navy-dark/80 backdrop-blur-md" data-js-action="closeDetalleModal"></div>
      <div class="relative bg-white shadow-2xl rounded-custom w-full max-w-lg animate-fade-up overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50/50 flex justify-between items-center">
          <h3 class="text-xl font-black text-navy-dark">Detalle del Producto</h3>
          <button type="button" data-js-action="closeDetalleModal" class="text-gray-400 hover:text-navy-dark"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
        <div class="p-6 grid grid-cols-2 gap-4 text-sm">
          <div class="col-span-2"><p class="text-[0.65rem] font-black text-gray-400 uppercase mb-1">Producto</p><p id="det_nombre" class="font-black text-navy-dark uppercase">—</p></div>
          <div><p class="text-[0.65rem] font-black text-gray-400 uppercase mb-1">Código</p><p id="det_codigo" class="font-bold text-navy-dark">—</p></div>
          <div><p class="text-[0.65rem] font-black text-gray-400 uppercase mb-1">Estado</p><p id="det_estado" class="font-bold">—</p></div>
          <div><p class="text-[0.65rem] font-black text-gray-400 uppercase mb-1">Categoría</p><p id="det_categoria" class="font-semibold">—</p></div>
          <div><p class="text-[0.65rem] font-black text-gray-400 uppercase mb-1">Porcentaje Ganancia</p><p id="det_porcentaje" class="font-semibold text-orange-dk">—</p></div>
          <div><p class="text-[0.65rem] font-black text-gray-400 uppercase mb-1">Costo Compra</p><p id="det_costo_compra" class="font-bold text-navy-dark">—</p></div>
          <div><p class="text-[0.65rem] font-black text-gray-400 uppercase mb-1">Precio Venta</p><p id="det_precio" class="font-black text-navy-dark">—</p></div>
          <div><p class="text-[0.65rem] font-black text-gray-400 uppercase mb-1">Stock (Act / Mín)</p><p id="det_stock" class="font-bold">—</p></div>
          <div class="col-span-2"><p class="text-[0.65rem] font-black text-gray-400 uppercase mb-1">Descripción</p><p id="det_descripcion" class="font-semibold text-gray-600">—</p></div>
        </div>
        <div class="modal-footer bg-gray-50 px-6 py-4 flex justify-end gap-3 border-t">
          <button type="button" id="btnDetalleEliminar" class="px-5 py-2 text-sm font-black text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors">Eliminar</button>
          <button type="button" id="btnDetalleEditar" class="px-5 py-2 text-sm font-black text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">Modificar</button>
          <button type="button" data-js-action="closeDetalleModal" class="px-6 py-2 text-sm font-black bg-navy-dark text-white rounded-lg hover:bg-navy transition-all">Cerrar</button>
        </div>
      </div>
    </div>
  </div>

  <script src="assets/js/searchable-select.js?v=<?= filemtime(__DIR__ . '/../../../assets/js/searchable-select.js') ?>"></script>
  <?php include 'app/views/categorias/modalQuickCategory.php'; ?>
  <script src="assets/js/quick-category.js?v=<?= filemtime(__DIR__ . '/../../../assets/js/quick-category.js') ?>"></script>
  <script src="assets/js/modules/producto.js?v=<?= filemtime(__DIR__ . '/../../../assets/js/modules/producto.js') ?>"></script>
  <script src="assets/js/datatables-init.js?v=4"></script>
</body>
</html>