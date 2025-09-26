<?php
include '../db.php';

// Crear carpeta 'fotos' si no existe
if (!is_dir('fotos')) {
    mkdir('fotos', 0777, true);
}

$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $especie = $_POST['especie'] ?? '';
    $raza = $_POST['raza'] ?? '';
    $edad = $_POST['edad'] ?? '';
    $sexo = $_POST['sexo'] ?? '';
    $nombre_dueño = $_POST['nombre_dueño'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $email = $_POST['email'] ?? '';
    $en_adopcion = $_POST['en_adopcion'] ?? 'no';

    // Validar datos requeridos
    if (empty($nombre) || empty($especie) || empty($nombre_dueño)) {
        $mensaje = 'Por favor, completa todos los campos obligatorios.';
        $tipo_mensaje = 'error';
    } else {
        // Manejar la subida de la foto
        $foto = null;
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['foto']['tmp_name'];
            $nombre_foto = uniqid() . "_" . basename($_FILES['foto']['name']);
            $ruta_destino = "fotos/" . $nombre_foto;

            // Validar que sea una imagen
            $tipo_archivo = $_FILES['foto']['type'];
            $tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            
            if (in_array($tipo_archivo, $tipos_permitidos)) {
                if (move_uploaded_file($tmp_name, $ruta_destino)) {
                    $foto = $nombre_foto;
                } else {
                    $mensaje = 'Error al subir la imagen.';
                    $tipo_mensaje = 'error';
                }
            } else {
                $mensaje = 'Tipo de archivo no permitido. Solo se permiten imágenes (JPG, PNG, GIF, WEBP).';
                $tipo_mensaje = 'error';
            }
        }

        if ($tipo_mensaje !== 'error') {
            // Escapar datos para prevenir SQL injection
            $nombre = $conexion->real_escape_string($nombre);
            $especie = $conexion->real_escape_string($especie);
            $raza = $conexion->real_escape_string($raza);
            $edad = $conexion->real_escape_string($edad);
            $sexo = $conexion->real_escape_string($sexo);
            $nombre_dueño = $conexion->real_escape_string($nombre_dueño);
            $telefono = $conexion->real_escape_string($telefono);
            $email = $conexion->real_escape_string($email);
            $foto = $conexion->real_escape_string($foto);

            // Insertar mascota (sin usuario asociado para registro público)
            $sql = "INSERT INTO mascotas (id_usuario, nombre, especie, raza, edad, sexo, foto, nombre_dueño, telefono, email, en_adopcion) 
                    VALUES (NULL, '$nombre', '$especie', '$raza', '$edad', '$sexo', '$foto', '$nombre_dueño', '$telefono', '$email', '$en_adopcion')";

            if ($conexion->query($sql)) {
                $mensaje = '¡Mascota registrada exitosamente! Aparecerá en la página principal.';
                $tipo_mensaje = 'success';
                // Limpiar formulario
                $_POST = array();
            } else {
                $mensaje = 'Error al registrar la mascota: ' . $conexion->error;
                $tipo_mensaje = 'error';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Mascota - Animalia</title>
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

        .form-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .form-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            border-left: 4px solid #4CAF50;
        }

        .form-section h3 {
            color: #4CAF50;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            border: none;
            border-radius: 25px;
            padding: 15px 40px;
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

        .required {
            color: #dc3545;
        }

        .photo-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #4CAF50;
            margin: 15px auto;
            display: block;
        }

        .no-photo-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e0e0e0 0%, #bdbdbd 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 48px;
            margin: 15px auto;
            border: 4px solid #4CAF50;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header-section">
            <h1><i class="fas fa-paw"></i> Registrar mi Mascota</h1>
            <p>Completa el formulario para que tu mascota aparezca en nuestra página principal</p>
        </div>

        <div class="form-container">
            <?php if ($mensaje): ?>
                <div class="alert alert-<?= $tipo_mensaje === 'success' ? 'success' : 'danger' ?>">
                    <i class="fas fa-<?= $tipo_mensaje === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                    <?= htmlspecialchars($mensaje) ?>
                </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <!-- Información de la Mascota -->
                <div class="form-section">
                    <h3><i class="fas fa-paw"></i> Información de la Mascota</h3>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">Nombre de la mascota <span class="required">*</span></label>
                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                   value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="especie" class="form-label">Especie <span class="required">*</span></label>
                            <select class="form-select" id="especie" name="especie" required>
                                <option value="">Seleccionar especie...</option>
                                <option value="perro" <?= ($_POST['especie'] ?? '') === 'perro' ? 'selected' : '' ?>>Perro</option>
                                <option value="gato" <?= ($_POST['especie'] ?? '') === 'gato' ? 'selected' : '' ?>>Gato</option>
                                <option value="ave" <?= ($_POST['especie'] ?? '') === 'ave' ? 'selected' : '' ?>>Ave</option>
                                <option value="conejo" <?= ($_POST['especie'] ?? '') === 'conejo' ? 'selected' : '' ?>>Conejo</option>
                                <option value="tortuga" <?= ($_POST['especie'] ?? '') === 'tortuga' ? 'selected' : '' ?>>Tortuga</option>
                                <option value="otro" <?= ($_POST['especie'] ?? '') === 'otro' ? 'selected' : '' ?>>Otro</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="raza" class="form-label">Raza</label>
                            <input type="text" class="form-control" id="raza" name="raza" 
                                   value="<?= htmlspecialchars($_POST['raza'] ?? '') ?>" 
                                   placeholder="Ej: Labrador, Persa, Canario...">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="edad" class="form-label">Edad (años)</label>
                            <input type="number" class="form-control" id="edad" name="edad" 
                                   value="<?= htmlspecialchars($_POST['edad'] ?? '') ?>" 
                                   min="0" max="30">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="sexo" class="form-label">Sexo</label>
                            <select class="form-select" id="sexo" name="sexo">
                                <option value="">Seleccionar...</option>
                                <option value="M" <?= ($_POST['sexo'] ?? '') === 'M' ? 'selected' : '' ?>>Macho</option>
                                <option value="F" <?= ($_POST['sexo'] ?? '') === 'F' ? 'selected' : '' ?>>Hembra</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="en_adopcion" class="form-label">¿Está en adopción?</label>
                            <select class="form-select" id="en_adopcion" name="en_adopcion" required>
                                <option value="no" <?= ($_POST['en_adopcion'] ?? 'no') === 'no' ? 'selected' : '' ?>>No</option>
                                <option value="si" <?= ($_POST['en_adopcion'] ?? '') === 'si' ? 'selected' : '' ?>>Sí</option>
                            </select>
                            <div class="form-text">Indica si la mascota está disponible para adopción</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto de la mascota</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*" 
                               onchange="previewImage(this)">
                        <div class="form-text">Formatos permitidos: JPG, PNG, GIF, WEBP (máximo 5MB)</div>
                        <div id="photoPreview"></div>
                    </div>
                </div>

                <!-- Información del Dueño -->
                <div class="form-section">
                    <h3><i class="fas fa-user"></i> Información del Dueño</h3>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre_dueño" class="form-label">Nombre completo <span class="required">*</span></label>
                            <input type="text" class="form-control" id="nombre_dueño" name="nombre_dueño" 
                                   value="<?= htmlspecialchars($_POST['nombre_dueño'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="telefono" name="telefono" 
                                   value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>" 
                                   placeholder="Ej: 3001234567">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                                   placeholder="ejemplo@correo.com">
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary me-3">
                        <i class="fas fa-save"></i> Registrar Mascota
                    </button>
                    <a href="../index.php" class="btn btn-secondary">
                        <i class="fas fa-home"></i> Volver al Inicio
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewImage(input) {
            const preview = document.getElementById('photoPreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" class="photo-preview" alt="Vista previa">';
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.innerHTML = '<div class="no-photo-preview"><i class="fas fa-paw"></i></div>';
            }
        }

        // Mostrar vista previa inicial
        document.addEventListener('DOMContentLoaded', function() {
            const preview = document.getElementById('photoPreview');
            preview.innerHTML = '<div class="no-photo-preview"><i class="fas fa-paw"></i></div>';
        });
    </script>
</body>
</html>
