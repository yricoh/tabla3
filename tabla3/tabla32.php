<!doctype html>
<html lang="es" data-bs-theme="light">

<head>
    <title>Listado de Registros | Tabla Dinámica</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS v5.3.8 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />

    <style>
        :root {
            --accent-petroleo: #189AB4;
            --accent-petroleo-hover: #12798E;
            --accent-petroleo-suave: #E6F6F9;
            --gray-950: #0F1115;
            --gray-900: #181B20;
            --gray-800: #262B33;
            --gray-700: #3A414D;
            --gray-300: #CBD2D9;
            --gray-200: #E4E7EB;
            --gray-100: #F4F6F8;
            --gray-50: #F9FAFB;
        }

        body {
            background-color: var(--gray-100);
            color: var(--gray-900);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Barra superior oscura con acento cian petróleo */
        .navbar-custom {
            background-color: var(--gray-950);
            border-bottom: 2px solid var(--accent-petroleo);
            box-shadow: 0 4px 16px rgba(15, 17, 21, 0.14);
        }

        .navbar-custom .nav-link {
            color: var(--gray-200);
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: var(--accent-petroleo);
        }

        /* Tarjeta contenedora en tonos grises */
        .tabla-panel {
            background-color: var(--gray-50);
            border: 1px solid var(--gray-300);
            border-radius: 16px;
            box-shadow: 0 14px 34px rgba(15, 17, 21, 0.08);
            overflow: hidden;
        }

        .tabla-panel-header {
            background-color: var(--gray-800);
            color: #FFFFFF;
            padding: 1rem 1.5rem;
            border-bottom: 2px solid var(--accent-petroleo);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .badge-acento {
            background-color: var(--accent-petroleo-suave);
            color: var(--accent-petroleo-hover);
            border: 1px solid rgba(24, 154, 180, 0.45);
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 0.03em;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
        }

        /* Cabecera de tabla negra con títulos en blanco */
        .tabla-elegante thead th {
            background-color: #0B0D10 !important;
            color: #FFFFFF !important;
            border-color: var(--gray-700) !important;
            font-weight: 600;
            letter-spacing: 0.02em;
            padding: 0.85rem 0.95rem;
            white-space: nowrap;
        }

        .tabla-elegante tbody td {
            border-color: var(--gray-300) !important;
            background-color: #FFFFFF;
            color: var(--gray-900);
            padding: 0.75rem 0.95rem;
            vertical-align: middle;
        }

        .tabla-elegante tbody tr:hover td {
            background-color: var(--accent-petroleo-suave);
        }

        /* Botón principal con acento cian petróleo */
        .btn-acento {
            background-color: var(--accent-petroleo);
            color: #FFFFFF;
            border: 1.5px solid var(--accent-petroleo);
            font-weight: 600;
            padding: 0.6rem 1.35rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(24, 154, 180, 0.24);
            transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }

        .btn-acento:hover,
        .btn-acento:focus {
            background-color: var(--accent-petroleo-hover);
            color: #FFFFFF;
            border-color: var(--accent-petroleo-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(24, 154, 180, 0.30);
        }

        .btn-gris-oscuro {
            background-color: var(--gray-700);
            color: #FFFFFF;
            border: 1.5px solid var(--gray-800);
            font-weight: 600;
            border-radius: 10px;
            transition: background-color 0.2s ease;
        }

        .btn-gris-oscuro:hover {
            background-color: var(--gray-900);
            color: #FFFFFF;
        }

        /* Modal elegante encima de la pantalla */
        .modal-backdrop.show {
            backdrop-filter: blur(5px);
            background-color: rgba(15, 17, 21, 0.55);
        }

        .modal-elegante .modal-content {
            border: 1px solid var(--gray-200);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(15, 17, 21, 0.28);
        }

        .modal-elegante .modal-header {
            background-color: #0B0D10;
            color: #FFFFFF;
            border-bottom: 2px solid var(--accent-petroleo);
            padding: 1rem 1.25rem;
        }

        .modal-elegante .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        .modal-elegante .form-control:focus {
            border-color: var(--accent-petroleo);
            box-shadow: 0 0 0 0.22rem rgba(24, 154, 180, 0.22);
        }
    </style>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand navbar-dark navbar-custom px-3">
            <div class="nav navbar-nav align-items-center gap-2">
                <a class="nav-item nav-link active d-inline-flex align-items-center" href="#" aria-current="page" title="Gestión">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-hammer" viewBox="0 0 16 16">
                        <path
                            d="M9.972 2.508a.5.5 0 0 0-.16-.556l-.178-.129a5 5 0 0 0-2.076-.783C6.215.862 4.504 1.229 2.84 3.133H1.786a.5.5 0 0 0-.354.147L.146 4.567a.5.5 0 0 0 0 .706l2.571 2.579a.5.5 0 0 0 .708 0l1.286-1.29a.5.5 0 0 0 .146-.353V5.57l8.387 8.873A.5.5 0 0 0 14 14.5l1.5-1.5a.5.5 0 0 0 .017-.689l-9.129-8.63c.747-.456 1.772-.839 3.112-.839a.5.5 0 0 0 .472-.334" />
                    </svg>
                    <span class="visually-hidden">(current)</span>
                </a>
                <a class="nav-item nav-link" href="tabla3.html">Home</a>
            </div>
        </nav>
    </header>

    <main class="flex-grow-1">
        <?php
        $conexion = mysqli_connect("localhost", "root", "", "bdtabla") or die("Problema de conexión");
        mysqli_set_charset($conexion, "utf8mb4");

        $registros = mysqli_query($conexion, "SELECT nombre, apellido, telefono, correo, direccion FROM registro")
            or die("Problema en el select: " . mysqli_error($conexion));

        $consultaTotal = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM registro")
            or die("Problema en el contador: " . mysqli_error($conexion));
        $filaTotal = mysqli_fetch_assoc($consultaTotal);
        $totalRegistros = (int) ($filaTotal['total'] ?? 0);
        ?>

        <div class="container my-5 py-2">
            <div class="tabla-panel">
                <div class="tabla-panel-header">
                    <span class="fw-semibold">Registros Guardados</span>
                    <span class="badge-acento">TOTAL REGISTROS: <?php echo $totalRegistros; ?></span>
                </div>

                <div class="p-3 p-md-4">
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered tabla-elegante align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Nombre</th>
                                    <th scope="col">Apellido</th>
                                    <th scope="col">Teléfono</th>
                                    <th scope="col">Correo</th>
                                    <th scope="col">Dirección</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $hayFilas = false;
                                while ($reg = mysqli_fetch_assoc($registros)) {
                                    $hayFilas = true;
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars((string) $reg['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars((string) $reg['apellido'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars((string) $reg['telefono'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars((string) $reg['correo'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars((string) $reg['direccion'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    </tr>
                                <?php
                                }
                                if (!$hayFilas) {
                                ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-secondary py-4">No hay registros almacenados todavía.</td>
                                    </tr>
                                <?php
                                }
                                mysqli_close($conexion);
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <a href="tabla3.html" class="btn btn-gris-oscuro px-3 py-2">Volver al alta</a>

                        <!-- Modal trigger button -->
                        <button
                            type="button"
                            class="btn btn-acento d-inline-flex align-items-center"
                            data-bs-toggle="modal"
                            data-bs-target="#modalId">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-trash-fill" viewBox="0 0 16 16">
                                <path
                                    d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0" />
                            </svg>
                            &nbsp;Eliminar Registro
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal Body -->
            <div
                class="modal fade modal-elegante"
                id="modalId"
                tabindex="-1"
                data-bs-backdrop="static"
                data-bs-keyboard="false"
                role="dialog"
                aria-labelledby="modalTitleId"
                aria-hidden="true">
                <div
                    class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-sm"
                    role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-semibold" id="modalTitleId">
                                Eliminar registro
                            </h5>
                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form action="eliminar.php" method="post">
                            <div class="modal-body p-4">
                                <div class="mb-0">
                                    <label for="correoEliminar" class="form-label fw-semibold">Ingrese correo</label>
                                    <input
                                        type="email"
                                        class="form-control"
                                        name="correo"
                                        id="correoEliminar"
                                        aria-describedby="helpId"
                                        placeholder="ejemplo@correo.com"
                                        required />
                                </div>
                            </div>
                            <div class="modal-footer bg-light px-4 py-3">
                                <button
                                    type="button"
                                    class="btn btn-gris-oscuro px-3"
                                    data-bs-dismiss="modal">
                                    Cerrar
                                </button>
                                <button type="submit" class="btn btn-acento px-4">Eliminar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <!-- place footer here -->
    </footer>

    <!-- Bootstrap JavaScript Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>