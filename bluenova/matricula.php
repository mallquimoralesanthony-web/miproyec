<?php include "conexion.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Pedido - BlueNova</title>
    <style>
        :root { --primary-color: #003366; --secondary-color: #0056b3; --accent-color: #00bcd4; --bg-light: #f8fafc; --text-dark: #0f172a; }
        body { font-family: 'Segoe UI', sans-serif; background-color: var(--bg-light); color: var(--text-dark); margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 40px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 4px solid var(--primary-color); }
        h2 { color: var(--primary-color); text-align: center; margin-bottom: 25px; }
        select, input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        button { background-color: var(--primary-color); color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; font-weight: bold; cursor: pointer; }
        button:hover { background-color: var(--secondary-color); }
        .alert { background-color: #d4edda; color: #155724; padding: 12px; border-radius: 6px; text-align: center; margin-top: 15px; font-weight: bold; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: var(--secondary-color); text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>🛒 Registrar Nuevo Pedido</h2>

    <form method="POST">
        <label>Selecciona el Cliente:</label>
        <select name="cliente" required>
            <?php
            $cl = $conn->query("SELECT * FROM clientes");
            while($row = $cl->fetch_assoc()){
                echo "<option value='{$row['id_cliente']}'>{$row['nombre']} (DNI: {$row['ruc_dni']})</option>";
            }
            ?>
        </select>

        <label>Selecciona el Servicio (Pedido):</label>
        <select name="servicio" required>
            <?php
            $ser = $conn->query("SELECT * FROM servicios");
            while($row = $ser->fetch_assoc()){
                echo "<option value='{$row['id_servicio']}'>{$row['nombre_servicio']}</option>";
            }
            ?>
        </select>

        <label>Sugerencias o Detalles del Pedido:</label>
        <textarea name="sugerencia" rows="4" placeholder="Escribe aquí los detalles del proyecto o tus sugerencias..." required></textarea>

        <label>Fecha de Solicitud:</label>
        <input type="date" name="fecha" value="<?php echo date('Y-m-d'); ?>" required>

        <button>Generar Pedido</button>
    </form>

    <?php
    if($_POST){
        $cliente = intval($_POST['cliente']);
        $servicio = intval($_POST['servicio']);
        $sugerencia = $conn->real_escape_string($_POST['sugerencia']);
        $fecha = $_POST['fecha'];

        $conn->query("INSERT INTO pedidos(id_cliente, id_servicio, sugerencia, fecha) 
                      VALUES ($cliente, $servicio, '$sugerencia', '$fecha')");

        echo "<div class='alert'>✅ Pedido y Sugerencia registrados correctamente</div>";
    }
    ?>
    <a href="index.html" class="back-link">⬅️ Volver al Menú Principal</a>
</div>

</body>
</html>