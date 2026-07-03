<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo E-commerce - Inventario</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }

        h1 {
            color: #333;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
        }

        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn-crear {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
        }
        
        .btn-crear:hover {
            background-color: #45a049;
        }

        .btn-eliminar {
            color: #d9534f;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-eliminar:hover {
            text-decoration: underline;
        }

        form {
            margin-bottom: 0;
        }

        #searchTerm {
            padding: 8px;
            width: 250px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        #datos {
            border: 1px solid #ccc;
            padding: 10px;
            font-size: 1em;
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            background-color: white;
        }

        #datos tr:nth-child(even) {
            background: #f2f2f2;
        }

        #datos td, #datos th {
            padding: 12px;
            border: 1px solid #ddd;
        }

        #datos th {
            background-color: #4CAF50;
            color: white;
            text-transform: uppercase;
        }

        #datos tr.noSearch {
            background: White;
            font-size: 0.8em;
        }

        #datos tr.noSearch td {
            padding-top: 10px;
            text-align: right;
            font-weight: bold;
        }

        .hide {
            display: none;
        }

        .red {
            color: Red;
        }

        #datos tr:hover:not(.noSearch) {
            background-color: #e0e0e0;
        }
    </style>
</head>
<body>

    <h1>Gestión de Inventario - E-commerce</h1>

    <div class="header-actions">
        <form>
            Buscar producto: <input id="searchTerm" type="text" onkeyup="doSearch()" placeholder="Ej. Laptop, LAP-001..." />
        </form>
        <a href="<?= base_url('producto/create') ?>" class="btn-crear">+ Registrar Producto</a>
    </div>

    <table id="datos">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Código</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($productos) && is_array($productos)): ?>
                <?php foreach($productos as $prod): ?>
                <tr>
                    <td><?= esc($prod['id']) ?></td>
                    <td><?= esc($prod['nombre']) ?></td>
                    <td><?= esc($prod['codigo']) ?></td>
                    <td><?= esc($prod['categoria']) ?></td>
                    <td>$<?= number_format($prod['precio'], 2) ?></td>
                    <td>
                        <a href="<?= base_url('producto/delete/' . $prod['id']) ?>" class="btn-eliminar" onclick="return confirm('¿Estás seguro de eliminar el producto <?= esc($prod['nombre']) ?>?');">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr class="noSearch">
                    <td colspan="6" style="text-align: center;">No hay productos registrados en el inventario.</td>
                </tr>
            <?php endif; ?>

            <!-- Fila para mostrar resultados de la búsqueda JS -->
            <tr class='noSearch hide' id="filaResultados">
                <td colspan="6"></td>
            </tr>
        </tbody>
    </table>

    <script>
        function doSearch() {
            const tableReg = document.getElementById('datos');
            const searchText = document.getElementById('searchTerm').value.toLowerCase();
            let total = 0;

            // Recorremos todas las filas con contenido de la tabla (empezando en 1 para saltar el thead)
            // Se usa tbody tr para evitar procesar los headers si la estructura cambia
            const filas = tableReg.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let i = 0; i < filas.length; i++) {
                // Si el tr tiene la clase "noSearch" (fila vacía o de resultados), la ignoramos en la búsqueda
                if (filas[i].classList.contains("noSearch")) {
                    continue;
                }

                let found = false;
                // Excluimos la última columna de acciones (por eso length - 1)
                const cellsOfRow = filas[i].getElementsByTagName('td');
                
                // Recorremos todas las celdas de la fila actual (menos la de "Eliminar")
                for (let j = 0; j < cellsOfRow.length - 1 && !found; j++) {
                    const compareWith = cellsOfRow[j].innerHTML.toLowerCase();
                    // Buscamos el texto en el contenido de la celda
                    if (searchText.length === 0 || compareWith.indexOf(searchText) > -1) {
                        found = true;
                        total++;
                    }
                }

                if (found) {
                    filas[i].style.display = '';
                } else {
                    // si no ha encontrado ninguna coincidencia, esconde la fila de la tabla
                    filas[i].style.display = 'none';
                }
            }

            // mostramos las coincidencias
            const filaResultados = document.getElementById('filaResultados');
            const tdResultados = filaResultados.querySelector("td");
            
            filaResultados.classList.remove("hide", "red");

            if (searchText === "") {
                filaResultados.classList.add("hide");
            } else if (total) {
                tdResultados.innerHTML = "Se ha encontrado " + total + " producto" + ((total > 1) ? "s" : "");
            } else {
                filaResultados.classList.add("red");
                tdResultados.innerHTML = "No se han encontrado productos que coincidan con la búsqueda.";
            }
        }
    </script>

</body>
</html>