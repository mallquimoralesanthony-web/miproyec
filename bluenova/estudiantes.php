<?php include "conexion.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Cliente - BlueNova</title>
    <style>
        :root { --primary-color: #003366; --secondary-color: #0056b3; --accent-color: #00bcd4; --bg-light: #f8fafc; --text-dark: #0f172a; }
        body { font-family: 'Segoe UI', sans-serif; background-color: var(--bg-light); color: var(--text-dark); margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 40px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 4px solid var(--accent-color); }
        h2 { color: var(--primary-color); text-align: center; margin-bottom: 25px; }
        input { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { background-color: var(--primary-color); color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; font-weight: bold; cursor: pointer; }
        button:hover { background-color: var(--secondary-color); }
        .alert { background-color: #d4edda; color: #155724; padding: 12px; border-radius: 6px; text-align: center; margin-top: 15px; font-weight: bold; }
        .back-link { display: block; text-align: center; margin-top: 20px; color: var(--secondary-color); text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>👤 Registrar Cliente (Identificación)</h2>

    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre Completo / Razón Social" required>
        <input type="text" name="ruc_dni" placeholder="DNI o RUC" maxlength="11" required>
        <button>Guardar Cliente</button>
    </form>

    <?php
    if($_POST){
        $nombre = $conn->real_escape_string($_POST['nombre']);
        $ruc_dni = $conn->real_escape_string($_POST['ruc_dni']);
        
        $conn->query("INSERT INTO clientes(nombre, ruc_dni) VALUES ('$nombre', '$ruc_dni')");
        echo "<div class='alert'>✅ Cliente registrado correctamente</div>";
    }
    ?>
    <a href="index.html" class="back-link">⬅️ Volver al Menú Principal</a>
</div>

</body>
</html>