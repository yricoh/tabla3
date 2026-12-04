<?php
$mensajeModal = isset($mensajeModal) ? (string) $mensajeModal : 'Usuario Registrado';
$urlRetorno   = isset($urlRetorno) ? (string) $urlRetorno : 'tabla3.html';
$tituloModal  = isset($tituloModal) ? (string) $tituloModal : 'Registro completado';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($tituloModal, ENT_QUOTES, 'UTF-8'); ?></title>
    <style>
        :root {
            --accent-petroleo: #189AB4;
            --accent-petroleo-hover: #12798E;
            --accent-petroleo-suave: #E6F6F9;
            --gray-950: #0F1115;
            --gray-800: #262B33;
            --gray-600: #4B5563;
            --gray-200: #E4E7EB;
            --gray-100: #F4F6F8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: var(--gray-100);
            color: var(--gray-950);
        }

        .rhy-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            background-color: rgba(15, 17, 21, 0.56);
            backdrop-filter: blur(6px);
        }

        .rhy-modal-box {
            width: 100%;
            max-width: 430px;
            background-color: #FFFFFF;
            border-radius: 20px;
            padding: 2.1rem 1.85rem 1.85rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--gray-200);
            box-shadow: 0 26px 64px rgba(15, 17, 21, 0.30);
            animation: rhyModalZoom 0.22s ease-out;
        }

        .rhy-modal-box::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--gray-950) 0%, var(--accent-petroleo) 100%);
        }

        @keyframes rhyModalZoom {
            from {
                opacity: 0;
                transform: translateY(14px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .rhy-modal-etiqueta {
            display: inline-block;
            background-color: var(--accent-petroleo-suave);
            color: var(--accent-petroleo-hover);
            border: 1px solid rgba(24, 154, 180, 0.35);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            margin-bottom: 0.95rem;
        }

        .rhy-modal-check {
            width: 60px;
            height: 60px;
            margin: 0 auto 1rem;
            border-radius: 50%;
            background-color: var(--accent-petroleo-suave);
            border: 2px solid rgba(24, 154, 180, 0.35);
            color: var(--accent-petroleo-hover);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.7rem;
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(24, 154, 180, 0.16);
        }

        .rhy-modal-titulo {
            margin: 0 0 0.45rem;
            font-size: 1.32rem;
            font-weight: 700;
            color: var(--gray-950);
        }

        .rhy-modal-mensaje {
            margin: 0 0 1.65rem;
            font-size: 0.98rem;
            color: var(--gray-600);
            line-height: 1.5;
        }

        .rhy-modal-accion {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            background-color: var(--accent-petroleo);
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.96rem;
            padding: 0.68rem 2.2rem;
            border-radius: 999px;
            box-shadow: 0 6px 16px rgba(24, 154, 180, 0.28);
            transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }

        .rhy-modal-accion:hover {
            background-color: var(--accent-petroleo-hover);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(24, 154, 180, 0.35);
        }
    </style>
</head>
<body>
    <div class="rhy-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="rhyModalTitulo">
        <div class="rhy-modal-box">
            <span class="rhy-modal-etiqueta">Confirmación</span>
            <div class="rhy-modal-check" aria-hidden="true">✓</div>
            <h1 class="rhy-modal-titulo" id="rhyModalTitulo"><?php echo htmlspecialchars($tituloModal, ENT_QUOTES, 'UTF-8'); ?></h1>
            <p class="rhy-modal-mensaje"><?php echo htmlspecialchars($mensajeModal, ENT_QUOTES, 'UTF-8'); ?></p>
            <a href="<?php echo htmlspecialchars($urlRetorno, ENT_QUOTES, 'UTF-8'); ?>" class="rhy-modal-accion">Aceptar</a>
        </div>
    </div>
</body>
</html>