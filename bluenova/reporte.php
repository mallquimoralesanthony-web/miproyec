<?php include "conexion.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Pedidos - BlueNova</title>
    <style>
        :root { --primary-color: #003366; --secondary-color: #0056b3; --accent-color: #00bcd4; --bg-light: #f8fafc; }
        body { font-family: 'Segoe UI', sans-serif; background-color: var(--bg-light); padding: 30px; margin: 0; }
        h2 { color: var(--primary-color); text-align: center; margin-bottom: 30px; }
        .table-responsive { max-width: 1000px; margin: 0 auto; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 15px; border-bottom: 1px solid #e2e8f0; }
        th { background-color: var(--primary-color); color: white; }
        tr:hover { background-color: #f1f5f9; }
        .back-link { display: block; text-align: center; margin-top: 30px; color: var(--secondary-color); text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<h2>📊 Reporte General de Pedidos y Sugerencias</h2>

<div class="table-responsive">
    <table>
        <tr>
            <th>Cliente</th>
            <th>DNI / RUC</th>
            <th>Pedido (Servicio)</th>
            <th>Sugerencia / Detalles</th>
            <th>Fecha</th>
        </tr>

        <?php
        $sql = "SELECT clientes.nombre, clientes.ruc_dni, servicios.nombre_servicio, pedidos.sugerencia, pedidos.fecha
                FROM pedidos
                JOIN clientes ON pedidos.id_cliente = clientes.id_cliente
                JOIN servicios ON pedidos.id_servicio = servicios.id_servicio
                ORDER BY pedidos.id_pedido DESC";

        $r = $conn->query($sql);

        while($row = $r->fetch_assoc()){
            echo "<tr>
                    <td>{$row['nombre']}</td>
                    <td><strong>{$row['ruc_dni']}</strong></td>
                    <td>{$row['nombre_servicio']}</td>
                    <td>" . nl2br(htmlspecialchars($row['sugerencia'])) . "</td>
                    <td>{$row['fecha']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

<a href="index.html" class="back-link">⬅️ Volver al Menú Principal</a>

</body>
</html>