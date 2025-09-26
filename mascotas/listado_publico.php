<?php
include '../db.php';

// Obtener parámetros de búsqueda
$busqueda = $_GET['busqueda'] ?? '';
$especie = $_GET['especie'] ?? '';

// Construir consulta con filtros
$where_conditions = [];
$params = [];

if (!empty($busqueda)) {
    $where_conditions[] = "(m.nombre LIKE ? OR m.raza LIKE ? OR COALESCE(u.nombre, m.nombre_dueño) LIKE ?)";
    $search_term = "%$busqueda%";
    $params = array_merge($params, [$search_term, $search_term, $search_term]);
}

if (!empty($especie)) {
    $where_conditions[] = "m.especie = ?";
    $params[] = $especie;
}

$where_sql = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Consulta principal
$sql = "SELECT m.*, u.nombre AS dueño, 
        COALESCE(u.nombre, m.nombre_dueño) AS nombre_dueño_final
        FROM mascotas m 
        LEFT JOIN usuarios u ON m.id_usuario = u.id 
        $where_sql
        ORDER BY m.id_mascota DESC";

$resultado = $conexion->prepare($sql);
if (!empty($params)) {
    $types = str_repeat('s', count($params));
    $resultado->bind_param($types, ...$params);
}
$resultado->execute();
$mascotas = $resultado->get_result();

// Obtener especies únicas para el filtro
$especies_data = ejecutarConsulta("SELECT DISTINCT especie FROM mascotas WHERE especie IS NOT NULL ORDER BY especie");
$especies = [];
while($row = $especies_data->fetch_assoc()) {
    $especies[] = $row['especie'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Mascotas - Animalia</title>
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
            padding: 30px;
            min-height: calc(100vh - 40px);
        }

        .header-section {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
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

        .search-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .mascotas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .mascota-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
            position: relative;
            overflow: hidden;
        }

        .mascota-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .mascota-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #4CAF50 0%, #81C784 100%);
        }

        .mascota-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .mascota-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #4CAF50;
            margin-right: 20px;
            transition: all 0.3s ease;
        }

        .mascota-avatar:hover {
            transform: scale(1.1);
        }

        .no-photo-mascota {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e0e0e0 0%, #bdbdbd 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 32px;
            margin-right: 20px;
            border: 4px solid #4CAF50;
        }

        .mascota-info h4 {
            color: #2c3e50;
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .mascota-dueño {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .mascota-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .mascota-detail {
            text-align: center;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 10px;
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

        .btn-primary {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }

        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .no-results i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #dee2e6;
        }

        .adopcion-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 8px;
        }

        .adopcion-si {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
            color: white;
            animation: pulse 2s infinite;
        }

        .adopcion-no {
            background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%);
            color: white;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header-section">
            <h1><i class="fas fa-paw"></i> Lista de Mascotas</h1>
            <p>Conoce todas las mascotas registradas en nuestro sistema</p>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="../index.php" class="btn btn-secondary me-3">
                    <i class="fas fa-home"></i> Inicio
                </a>
                <h3 class="d-inline-block"><i class="fas fa-list"></i> Todas las Mascotas</h3>
            </div>
            <a href="registro_publico.php" class="btn btn-success">
                <i class="fas fa-plus"></i> Registrar mi Mascota
            </a>
        </div>

        <!-- Sección de búsqueda -->
        <div class="search-section">
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <label for="busqueda" class="form-label">Buscar mascota</label>
                    <input type="text" class="form-control" id="busqueda" name="busqueda" 
                           value="<?= htmlspecialchars($busqueda) ?>" 
                           placeholder="Nombre, raza o dueño...">
                </div>
                <div class="col-md-4">
                    <label for="especie" class="form-label">Especie</label>
                    <select class="form-select" id="especie" name="especie">
                        <option value="">Todas las especies</option>
                        <?php foreach($especies as $esp): ?>
                            <option value="<?= htmlspecialchars($esp) ?>" 
                                    <?= $especie === $esp ? 'selected' : '' ?>>
                                <?= ucfirst(htmlspecialchars($esp)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Lista de mascotas -->
        <?php if ($mascotas->num_rows > 0): ?>
            <div class="mascotas-grid">
                <?php while($mascota = $mascotas->fetch_assoc()): 
                    // Determinar clase de especie para el badge
                    $especie_class = 'especie-otro';
                    if (strtolower($mascota['especie']) === 'perro') {
                        $especie_class = 'especie-perro';
                    } elseif (strtolower($mascota['especie']) === 'gato') {
                        $especie_class = 'especie-gato';
                    }
                ?>
                    <div class="mascota-card">
                        <div class="mascota-header">
                            <?php if (!empty($mascota['foto'])): ?>
                                <img src="fotos/<?= htmlspecialchars($mascota['foto']) ?>" 
                                     alt="Foto de <?= htmlspecialchars($mascota['nombre']) ?>" 
                                     class="mascota-avatar">
                            <?php else: ?>
                                <div class="no-photo-mascota">
                                    <i class="fas fa-paw"></i>
                                </div>
                            <?php endif; ?>
                            <div class="mascota-info">
                                <h4><?= htmlspecialchars($mascota['nombre']) ?></h4>
                                <p class="mascota-dueño">
                                    <i class="fas fa-user"></i> 
                                    <?= $mascota['nombre_dueño_final'] ? htmlspecialchars($mascota['nombre_dueño_final']) : 'Sin dueño' ?>
                                </p>
                                <div class="text-center">
                                    <span class="adopcion-badge <?= $mascota['en_adopcion'] === 'si' ? 'adopcion-si' : 'adopcion-no' ?>">
                                        <i class="fas fa-<?= $mascota['en_adopcion'] === 'si' ? 'heart' : 'home' ?>"></i>
                                        <?= $mascota['en_adopcion'] === 'si' ? 'En Adopción' : 'No Disponible' ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mascota-details">
                            <div class="mascota-detail">
                                <div class="mascota-detail-label">Especie</div>
                                <div class="mascota-detail-value">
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
                        
                        <div class="text-center">
                            <a href="editar_publico.php?id=<?= $mascota['id_mascota'] ?>" class="btn btn-primary me-2">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="eliminar_publico.php?id=<?= $mascota['id_mascota'] ?>" 
                               class="btn btn-danger" 
                               onclick="return confirm('¿Estás seguro de eliminar esta mascota?');">
                                <i class="fas fa-trash"></i> Eliminar
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-results">
                <i class="fas fa-paw"></i>
                <h4>No se encontraron mascotas</h4>
                <p>No hay mascotas que coincidan con tu búsqueda.</p>
                <a href="registro_publico.php" class="btn btn-success">
                    <i class="fas fa-plus"></i> Registrar Primera Mascota
                </a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
