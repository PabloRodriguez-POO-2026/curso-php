<?php
session_start();

if (!isset($_SESSION['datos'])) {
    $_SESSION['datos'] = [];
}

if (isset($_GET['boton'])) {
    $_SESSION['datos'][] = [
        'nombre' => trim($_GET['nombre'] ?? ''),
        'edad'   => trim($_GET['edad'] ?? ''),
        'correo' => trim($_GET['correo'] ?? ''),
    ];
    header('Location: 10.php');
    exit;
}

if (isset($_GET['borrar'])) {
    session_unset();
    session_destroy();
    header('Location: 10.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Sesión</title>
    <style>
        :root {
            --bg: #f1f5f9;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --danger: #dc2626;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --radius: 12px;
            --shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08), 0 4px 10px -6px rgba(15, 23, 42, 0.05);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 16px;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }

        .container {
            max-width: 780px;
            margin: 0 auto;
        }

        h2,
        h3 {
            text-align: center;
            margin: 0 0 20px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        h3 {
            margin-top: 40px;
            font-size: 1.2rem;
            color: var(--text);
        }

        form {
            max-width: 440px;
            margin: 0 auto;
            padding: 28px;
            background-color: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        label {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text);
        }

        input {
            width: 100%;
            padding: 11px 14px;
            font-size: 0.95rem;
            color: var(--text);
            background-color: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }

        input::placeholder {
            color: #94a3b8;
        }

        input:focus {
            background-color: var(--card);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        button[type="submit"] {
            margin-top: 4px;
            padding: 12px 18px;
            font-size: 0.95rem;
            font-weight: 600;
            color: #ffffff;
            background-color: var(--primary);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.15s ease, transform 0.05s ease;
        }

        button[type="submit"]:hover {
            background-color: var(--primary-hover);
        }

        button[type="submit"]:active {
            transform: scale(0.99);
        }

        .table-wrapper {
            background-color: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 14px 18px;
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            background-color: #f8fafc;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 14px 18px;
            font-size: 0.95rem;
            border-bottom: 1px solid var(--border);
            background-color: var(--card);
        }

        tbody tr:hover td {
            background-color: #f8fafc;
        }

        tfoot td {
            padding: 14px 18px;
            text-align: center;
            border-bottom: none;
            background-color: #f8fafc;
        }

        .btn-delete {
            display: inline-block;
            padding: 9px 16px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--danger);
            background-color: var(--danger-bg);
            border: 1px solid var(--danger-border);
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .btn-delete:hover {
            color: #ffffff;
            background-color: var(--danger);
            border-color: var(--danger);
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Datos ingresados</h2>

        <form method="get">
            <div class="field">
                <label for="nombre">Nombre</label>
                <input id="nombre" type="text" name="nombre" placeholder="Ej. Ana García" required>
            </div>
            <div class="field">
                <label for="edad">Edad</label>
                <input id="edad" type="number" name="edad" min="0" max="130" placeholder="Ej. 25" required>
            </div>
            <div class="field">
                <label for="correo">Correo electrónico</label>
                <input id="correo" type="email" name="correo" placeholder="ana@ejemplo.com" required>
            </div>
            <button type="submit" name="boton">Enviar</button>
        </form>

        <?php if (!empty($_SESSION['datos'])): ?>
            <h3>Tabla de datos</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Edad</th>
                            <th>Correo electrónico</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['datos'] as $dato): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($dato['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($dato['edad'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($dato['correo'], ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3">
                                <a class="btn-delete" href="10.php?borrar=1">Borrar sesión</a>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>