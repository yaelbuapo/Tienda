<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Producto - Inventario</title>
    <!-- Fuente Inter recomendada por el diseño original -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        /* ==========================================================================
           Estilos Base y Contenedores
           ========================================================================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            text-decoration: none;
        }

        body {
            background-color: #EDEEE9;
            color: #303030;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 768px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem 2rem;
            background-color: #D8DBCE;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        @media (min-width: 768px) {
            .container {
                flex-direction: row;
                justify-content: space-around;
            }
        }

        .cta-form {
            margin-bottom: 2rem;
            text-align: center;
        }

        @media (min-width: 768px) {
            .cta-form {
                margin-bottom: 0;
                margin-right: 2rem;
                text-align: left;
            }
        }

        .cta-form h2 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: #333;
        }

        .cta-form p {
            font-size: 1rem;
            max-width: 24ch;
            color: #555;
            margin-bottom: 1rem;
        }

        .btn-volver {
            display: inline-block;
            margin-top: 15px;
            color: #303030;
            text-decoration: underline;
            font-weight: 600;
        }

        /* ==========================================================================
           Estilos del Formulario y Floating Labels (Adaptados del SCSS a CSS Puro)
           ========================================================================== */
        .form {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .form-group {
            /* Contenedor relativo para mantener la etiqueta sobre el input */
            position: relative;
            margin-bottom: 0.5rem;
            width: 100%;
        }

        .form__input {
            width: clamp(250px, 50vw, 420px);
            height: 3rem;
            padding: 0 1.25rem;
            border: 1px solid #303030;
            border-radius: 4px;
            font-size: 1rem;
            background-color: white;
            transition: all 250ms;
        }

        @media (min-width: 768px) {
            .form__input {
                width: clamp(250px, 35vw, 420px);
            }
        }

        .form__input:focus {
            outline: none;
            border-top-color: rgba(0,0,0,0.1);
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.3);
        }

        /* Transformación principal de la etiqueta cuando hay focus o tiene texto */
        .form__input:focus + .form__label, 
        .form__input:not(:placeholder-shown) + .form__label {
            transform: translateY(-2.8rem) scale(0.85);
            color: #303030;
            font-weight: 600;
            background-color: #D8DBCE; /* Para tapar la línea del input si es necesario */
            padding: 0 5px;
        }

        /* Ocultar el placeholder visualmente pero mantenerlo en el DOM para CSS */
        .form__input::placeholder {
            display: none;
            color: transparent;
            -webkit-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        .form__input:not(:placeholder-shown) {
            border-top-color: rgba(0, 0, 0, 0.5);
        }

        .form__label {
            font-size: 1rem;
            color: #909090;
            position: absolute;
            top: 0;
            left: 0;
            display: block;
            /* Ubicación inicial de la etiqueta (dentro del input) */
            transform: translate(1.25rem, 0.8rem);
            transform-origin: 0 0;
            transition: all 300ms ease-in-out;
            pointer-events: none; /* Crucial: permite dar clic a través de la etiqueta */
            -webkit-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        /* Botón de Enviar (Añadido para el CRUD) */
        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            margin-top: 1rem;
            transition: background-color 0.3s;
        }

        .btn-submit:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="cta-form">
            <h2>Registrar Producto</h2>
            <p>Ingresa los detalles del nuevo artículo para el catálogo de E-commerce.</p>
            <a href="<?= base_url('producto') ?>" class="btn-volver">← Volver al inventario</a>
        </div>
        
        <!-- Formulario apuntando a la ruta 'store' de tu controlador en CodeIgniter 4 -->
        <form action="<?= base_url('producto/store') ?>" method="post" class="form">
            
            <div class="form-group">
                <input type="text" placeholder="Nombre del Producto" name="nombre" class="form__input" id="nombre" required />
                <label for="nombre" class="form__label">Nombre del Producto</label>
            </div>

            <div class="form-group">
                <input type="text" placeholder="Código (Ej. LAP-001)" name="codigo" class="form__input" id="codigo" required />
                <label for="codigo" class="form__label">Código (Ej. LAP-001)</label>
            </div>

            <div class="form-group">
                <input type="text" placeholder="Categoría" name="categoria" class="form__input" id="categoria" required />
                <label for="categoria" class="form__label">Categoría</label>
            </div>

            <div class="form-group">
                <input type="number" step="0.01" placeholder="Precio ($)" name="precio" class="form__input" id="precio" required />
                <label for="precio" class="form__label">Precio ($)</label>
            </div>

            <button type="submit" class="btn-submit">Guardar Producto</button>
            
        </form>

    </div>

</body>
</html>