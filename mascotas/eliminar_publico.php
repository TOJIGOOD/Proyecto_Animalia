<?php
include '../db.php';

$id = $_GET['id'] ?? 0;
$mensaje = '';
$tipo_mensaje = '';

// Obtener datos de la mascota
$mascota_data = ejecutarConsulta("SELECT * FROM mascotas WHERE id_mascota = $id");
$mascota = $mascota_data->fetch_assoc();

if (!$mascota) {
    header('Location: listado_publico.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    // Eliminar foto si existe
    if (!empty($mascota['foto']) && file_exists("fotos/" . $mascota['foto'])) {
        unlink("fotos/" . $mascota['foto']);
    }
    
    // Eliminar mascota de la base de datos
    $sql = "DELETE FROM mascotas WHERE id_mascota = $id";
    
    if ($conexion->query($sql)) {
        $mensaje = 'Mascota eliminada exitosamente.';
        $tipo_mensaje = 'success';
        
        // Redirigir después de 2 segundos
        echo '<script>setTimeout(function(){ window.location.href = "listado_publico.php"; }, 2000);</script>';
    } else {
        $mensaje = 'Error al eliminar la mascota: ' . $conexion->error;
        $tipo_mensaje = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Mascota - Animalia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin: 20px;
            padding: 40px;
            min-height: calc(100vh - 40px);
        }

        .header-section {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }

        .header-section h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .confirmation-container {
            max-width: 600px;
            margin: 0 auto;
        }

        .mascota-info {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            border-left: 4px solid #dc3545;
        }

        .mascota-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #dc3545;
            margin: 0 auto 20px;
            display: block;
        }

        .no-photo-mascota {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e0e0e0 0%, #bdbdbd 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 40px;
            margin: 0 auto 20px;
            border: 4px solid #dc3545;
        }

        .mascota-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }

        .mascota-detail {
            text-align: center;
            padding: 15px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .mascota-detail-label {
            font-size: 0.8rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .mascota-detail-value {
            font-size: 1rem;
            font-weight: 600;
            color: #2c3e50;
        }

        .mascota-especie {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .especie-perro {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
        }

        .especie-gato {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            color: white;
        }

        .especie-otro {
            background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            border-radius: 25px;
            padding: 15px 40px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            border: none;
            border-radius: 25px;
            padding: 15px 40px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
        }

        .alert {
            border-radius: 15px;
            border: none;
            padding: 20px;
            margin-bottom: 25px;
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .warning-box {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 2px solid #ffc107;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: center;
        }

        .warning-box i {
            font-size: 3rem;
            color: #ffc107;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header-section">
            <h1><i class="fas fa-trash"></i> Eliminar Mascota</h1>
            <p>Confirma la eliminación de la mascota</p>
        </div>

        <div class="confirmation-container">
            <?php if ($mensaje): ?>
                <div class="alert alert-<?= $tipo_mensaje === 'success' ? 'success' : 'danger' ?>">
                    <i class="fas fa-<?= $tipo_mensaje === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                    <?= htmlspecialchars($mensaje) ?>
                    <?php if ($tipo_mensaje === 'success'): ?>
                        <br><small>Redirigiendo automáticamente...</small>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (!$mensaje || $tipo_mensaje !== 'success'): ?>
                <div class="warning-box">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h4>¿Estás seguro de eliminar esta mascota?</h4>
                    <p>Esta acción no se puede deshacer. La mascota será eliminada permanentemente del sistema.</p>
                </div>

                <div class="mascota-info">
                    <h3 class="text-center mb-4">Información de la Mascota</h3>
                    
                    <?php if (!empty($mascota['foto'])): ?>
                        <img src="fotos/<?= htmlspecialchars($mascota['foto']) ?>" 
                             alt="Foto de <?= htmlspecialchars($mascota['nombre']) ?>" 
                             class="mascota-avatar">
                    <?php else: ?>
                        <div class="no-photo-mascota">
                            <i class="fas fa-paw"></i>
                        </div>
                    <?php endif; ?>
                    
                    <h4 class="text-center mb-3"><?= htmlspecialchars($mascota['nombre']) ?></h4>
                    <p class="text-center text-muted mb-4">
                        <i class="fas fa-user"></i> 
                        <?= $mascota['nombre_dueño'] ? htmlspecialchars($mascota['nombre_dueño']) : 'Sin dueño' ?>
                    </p>
                    
                    <div class="mascota-details">
                        <div class="mascota-detail">
                            <div class="mascota-detail-label">Especie</div>
                            <div class="mascota-detail-value">
                                <?php
                                $especie_class = 'especie-otro';
                                if (strtolower($mascota['especie']) === 'perro') {
                                    $especie_class = 'especie-perro';
                                } elseif (strtolower($mascota['especie']) === 'gato') {
                                    $especie_class = 'especie-gato';
                                }
                                ?>
                                <span class="mascota-especie <?= $especie_class ?>">
                                    <?= htmlspecialchars($mascota['especie']) ?>
                                </span>
                            </div>
                        </div>
                        <div class="mascota-detail">
                            <div class="mascota-detail-label">Edad</div>
                            <div class="mascota-detail-value"><?= $mascota['edad'] ?> años</div>
                        </div>
                        <div class="mascota-detail">
                            <div class="mascota-detail-label">Raza</div>
                            <div class="mascota-detail-value"><?= htmlspecialchars($mascota['raza']) ?: 'No especificada' ?></div>
                        </div>
                        <div class="mascota-detail">
                            <div class="mascota-detail-label">Sexo</div>
                            <div class="mascota-detail-value"><?= ucfirst($mascota['sexo']) ?></div>
                        </div>
                    </div>
                </div>

                <form method="post" class="text-center">
                    <button type="submit" name="confirmar" class="btn btn-danger me-3">
                        <i class="fas fa-trash"></i> Sí, Eliminar Mascota
                    </button>
                    <a href="listado_publico.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancelar
                    </a>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
