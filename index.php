<?php
// Incluir la conexión a la base de datos
include 'db.php';

// Obtener todas las mascotas para mostrar en la página principal
$mascotas_data = ejecutarConsulta("SELECT m.*, u.nombre AS dueño, 
    COALESCE(u.nombre, m.nombre_dueño) AS nombre_dueño_final
    FROM mascotas m 
    LEFT JOIN usuarios u ON m.id_usuario = u.id 
    ORDER BY m.id_mascota DESC");
$mascotas_array = [];
while($mascota = $mascotas_data->fetch_assoc()) {
    $mascotas_array[] = $mascota;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animalia - Sistema de Gestión de Mascotas y Veterinarias</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary-color: #4CAF50;
            --primary-dark: #45a049;
            --secondary-color: #2E7D32;
            --accent-color: #81C784;
            --text-dark: #2c3e50;
            --text-light: #6c757d;
            --bg-light: #f8f9fa;
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
            --shadow-hover: 0 15px 40px rgba(0,0,0,0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Header con Slider */
        .hero-section {
            position: relative;
            height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-slider {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }

        .slide.active {
            opacity: 1;
        }

        .slide-1 {
            background-image: linear-gradient(rgba(76, 175, 80, 0.7), rgba(69, 160, 73, 0.7)), url('https://images.unsplash.com/photo-1601758228041-f3b2795255f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
        }

        .slide-2 {
            background-image: linear-gradient(rgba(76, 175, 80, 0.7), rgba(69, 160, 73, 0.7)), url('https://images.unsplash.com/photo-1583337130417-3346a1be7dee?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
        }

        .slide-3 {
            background-image: linear-gradient(rgba(76, 175, 80, 0.7), rgba(69, 160, 73, 0.7)), url('https://images.unsplash.com/photo-1551601651-2a8555f1a136?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
            max-width: 800px;
            padding: 0 20px;
        }

        .hero-content h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease-out;
        }

        .hero-content p {
            font-size: 1.5rem;
            margin-bottom: 30px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 1s ease-out 0.4s both;
        }

        .btn-hero {
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary-hero {
            background: white;
            color: var(--primary-color);
            border-color: white;
        }

        .btn-primary-hero:hover {
            background: transparent;
            color: white;
            border-color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .btn-outline-hero {
            background: transparent;
            color: white;
            border-color: white;
        }

        .btn-outline-hero:hover {
            background: white;
            color: var(--primary-color);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .slider-dots {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 3;
            display: flex;
            gap: 10px;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .dot.active {
            background: white;
            transform: scale(1.2);
        }

        /* Contenido Principal */
        .main-content {
            background: white;
            position: relative;
            z-index: 10;
            margin-top: -50px;
            border-radius: 30px 30px 0 0;
            box-shadow: 0 -10px 30px rgba(0,0,0,0.1);
        }

        /* Estadísticas */
        .stats-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .stat-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            background: rgba(255,255,255,0.15);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .stat-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            color: #FFD700;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .stat-label {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        /* Secciones de Información */
        .info-section {
            padding: 80px 0;
            background: white;
        }

        /* Sección de Veterinarias - Ancho Completo */
        .veterinarias-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .veterinaria-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
        }

        .veterinaria-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .veterinaria-image {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .veterinaria-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .veterinaria-card:hover .veterinaria-photo {
            transform: scale(1.1);
        }

        .no-photo-large {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
        }

        .veterinaria-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .veterinaria-card:hover .veterinaria-overlay {
            opacity: 1;
        }

        .veterinaria-content {
            padding: 25px;
        }

        .veterinaria-content h4 {
            color: var(--text-dark);
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .veterinaria-details {
            margin-bottom: 20px;
        }

        .veterinaria-details p {
            color: var(--text-light);
            margin: 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.95rem;
        }

        .veterinaria-details i {
            color: var(--primary-color);
            width: 16px;
        }

        .veterinaria-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .veterinaria-actions .btn {
            flex: 1;
            min-width: 120px;
        }

        /* Sección de Planes - Ancho Completo */
        .planes-section {
            padding: 80px 0;
            background: white;
        }

        .planes-container-full {
            max-width: 100%;
        }

        .plan-category-full {
            margin-bottom: 50px;
        }

        .category-title-full {
            color: var(--primary-color);
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--primary-color);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .plans-grid-full {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
        }

        .plan-card-full {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 20px;
            padding: 30px;
            border-left: 6px solid var(--primary-color);
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .plan-card-full:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            border-left-color: var(--primary-dark);
        }

        .plan-header-full {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .plan-header-full h4 {
            color: var(--text-dark);
            margin: 0;
            font-weight: 600;
            font-size: 1.3rem;
        }

        .plan-type-badge {
            background: var(--primary-color);
            color: white;
            padding: 8px 15px;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .plan-content-full {
            flex: 1;
            margin-bottom: 20px;
        }

        .plan-description-full {
            color: var(--text-light);
            font-size: 1rem;
            margin-bottom: 20px;
            line-height: 1.6;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .plan-description-full i {
            color: var(--primary-color);
            margin-top: 3px;
            flex-shrink: 0;
        }

        .plan-prices-full {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .price-item-full {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .price-item-full i {
            color: var(--primary-color);
            font-size: 1.2rem;
            width: 20px;
        }

        .price-info {
            display: flex;
            flex-direction: column;
        }

        .price-label {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-bottom: 2px;
        }

        .price-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .plan-footer {
            margin-top: auto;
        }

        .plan-footer .btn {
            width: 100%;
        }

        /* Estilos para modales */
        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .modal-header {
            border-bottom: 1px solid #e9ecef;
            border-radius: 20px 20px 0 0;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
        }

        .modal-header .btn-close {
            filter: invert(1);
        }

        .modal-body img {
            border-radius: 15px;
            max-width: 100%;
            height: auto;
        }

        /* Estilos para detalles de planes */
        .plan-details-content {
            padding: 20px 0;
        }

        .plan-details-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }

        .plan-details-header h4 {
            color: var(--primary-color);
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .plan-details-prices {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .price-card {
            display: flex;
            align-items: center;
            gap: 15px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 20px;
            border-radius: 15px;
            border-left: 4px solid var(--primary-color);
        }

        .price-card i {
            color: var(--primary-color);
            font-size: 1.5rem;
        }

        .price-card .price-info {
            display: flex;
            flex-direction: column;
        }

        .price-card .price-label {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-bottom: 5px;
        }

        .price-card .price-value {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .plan-details-features h6 {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 15px;
        }

        .plan-details-features ul {
            list-style: none;
            padding: 0;
        }

        .plan-details-features li {
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .plan-details-features li:before {
            content: "✓";
            color: var(--primary-color);
            font-weight: bold;
            font-size: 1.1rem;
        }

        .plan-details-features li:last-child {
            border-bottom: none;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 15px;
        }

        .section-title p {
            font-size: 1.2rem;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
        }

        .info-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid #f0f0f0;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .info-card h3 {
            color: var(--primary-color);
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .info-card h3 i {
            font-size: 2rem;
        }

        /* Veterinarias */
        .veterinaria-item {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            border-left: 5px solid var(--primary-color);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .veterinaria-item:hover {
            transform: translateX(10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .veterinaria-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 15px;
        }

        .veterinaria-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-color);
        }

        .no-photo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .veterinaria-info h4 {
            color: var(--text-dark);
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .veterinaria-details {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .veterinaria-details p {
            color: var(--text-light);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .veterinaria-details i {
            color: var(--primary-color);
            width: 16px;
        }

        /* Planes */
        .planes-container {
            max-height: 600px;
            overflow-y: auto;
            padding-right: 10px;
        }

        .planes-container::-webkit-scrollbar {
            width: 8px;
        }

        .planes-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .planes-container::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 4px;
        }

        .planes-container::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        .plan-category {
            margin-bottom: 30px;
        }

        .category-title {
            color: var(--primary-color);
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .plans-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .plan-item-compact {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 25px;
            border-left: 5px solid var(--primary-color);
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .plan-item-compact:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .plan-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .plan-header h5 {
            color: var(--text-dark);
            margin: 0;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .plan-type {
            background: var(--primary-color);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .plan-content {
            margin-top: 15px;
        }

        .plan-description {
            color: var(--text-light);
            font-size: 0.95rem;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .plan-description i {
            color: var(--primary-color);
            margin-right: 8px;
        }

        .plan-prices {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .price-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            color: var(--text-dark);
            font-weight: 500;
        }

        .price-item i {
            color: var(--primary-color);
            width: 16px;
        }

        .more-plans {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            margin-top: 30px;
        }

        .more-plans p {
            color: var(--text-light);
            margin-bottom: 20px;
            font-size: 1rem;
        }

        .more-plans i {
            color: var(--primary-color);
            margin-right: 8px;
        }

        .btn-view-all {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-view-all:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(76, 175, 80, 0.3);
            color: white;
        }

        /* CTA Section */
        /* Sección de Mascotas */
        .mascotas-section {
            padding: 80px 0;
            background: var(--bg-light);
        }

        .mascotas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        @media (max-width: 768px) {
            .mascotas-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        @media (min-width: 1200px) {
            .mascotas-grid {
                grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
                gap: 30px;
            }
        }

        .mascota-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
            position: relative;
            overflow: hidden;
        }

        .mascota-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .mascota-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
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
            border: 4px solid var(--primary-color);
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
            border: 4px solid var(--primary-color);
        }

        .mascota-info h4 {
            color: var(--text-dark);
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .mascota-dueño {
            color: var(--text-light);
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
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .mascota-detail-value {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-dark);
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

        .mascota-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .btn-mascota {
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-ver-mascota {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
        }

        .btn-ver-mascota:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
            color: white;
        }

        .btn-gestionar {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            color: white;
        }

        .btn-gestionar:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
            color: white;
        }

        .cta-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .cta-section p {
            font-size: 1.2rem;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .btn-cta {
            background: white;
            color: var(--primary-color);
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            color: var(--primary-color);
        }

        /* Modal para imágenes */
        .modal {
            backdrop-filter: blur(5px);
        }

        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .modal-header {
            border-bottom: 1px solid #e9ecef;
            border-radius: 20px 20px 0 0;
        }

        .modal-body img {
            border-radius: 15px;
            max-width: 100%;
            height: auto;
        }

        /* Animaciones */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                transform: translateX(-100%);
            }
            to {
                transform: translateX(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-content p {
                font-size: 1.2rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn-hero {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }

            .plans-grid {
                grid-template-columns: 1fr;
            }

            .plans-grid-full {
                grid-template-columns: 1fr;
            }

            .plan-details-prices {
                grid-template-columns: 1fr;
            }

            .veterinaria-actions {
                flex-direction: column;
            }

            .veterinaria-actions .btn {
                min-width: auto;
            }

            .veterinaria-header {
                flex-direction: column;
                text-align: center;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .stat-number {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 576px) {
            .hero-content h1 {
                font-size: 2rem;
            }

            .hero-content p {
                font-size: 1rem;
            }

            .info-card {
                padding: 25px;
            }

            .stat-card {
                padding: 30px 20px;
            }
        }

        .mascota-counter {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 600;
            display: inline-block;
            margin-top: 15px;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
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
    <!-- Header con Slider -->
    <section class="hero-section">
        <div class="hero-slider">
            <div class="slide slide-1 active"></div>
            <div class="slide slide-2"></div>
            <div class="slide slide-3"></div>
        </div>
        
        <div class="hero-content" data-aos="fade-up">
            <h1><i class="fas fa-paw"></i> Animalia</h1>
            <p>Sistema de Gestión de Mascotas y Veterinarias</p>
            <div class="hero-buttons">
                <a href="#estadisticas" class="btn-hero btn-primary-hero">
                    <i class="fas fa-chart-bar"></i> Ver Estadísticas
                </a>
                <a href="login.php" class="btn-hero btn-outline-hero">
                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                </a>
            </div>
        </div>
        
        <div class="slider-dots">
            <span class="dot active" data-slide="0"></span>
            <span class="dot" data-slide="1"></span>
            <span class="dot" data-slide="2"></span>
        </div>
    </section>

    <!-- Contenido Principal -->
    <div class="main-content">
        <!-- Estadísticas -->
        <section id="estadisticas" class="stats-section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title" data-aos="fade-up">
                            <h2><i class="fas fa-chart-line"></i> Estadísticas del Sistema</h2>
                            <p>Conoce el estado actual de nuestra plataforma</p>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <?php
                    $usuarios_count = ejecutarConsulta("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
                    $planes_count = ejecutarConsulta("SELECT COUNT(*) as total FROM planes")->fetch_assoc()['total'];
                    $veterinarias_count = ejecutarConsulta("SELECT COUNT(*) as total FROM veterinarias")->fetch_assoc()['total'];
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-number"><?= $usuarios_count ?></div>
                            <div class="stat-label">Usuarios Registrados</div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                            <div class="stat-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <div class="stat-number"><?= $planes_count ?></div>
                            <div class="stat-label">Planes Disponibles</div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                            <div class="stat-icon">
                                <i class="fas fa-hospital"></i>
                            </div>
                            <div class="stat-number"><?= $veterinarias_count ?></div>
                            <div class="stat-label">Veterinarias Asociadas</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección de Veterinarias - Ancho Completo -->
        <section class="veterinarias-section">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title" data-aos="fade-up">
                            <h2><i class="fas fa-hospital"></i> Veterinarias Asociadas</h2>
                            <p>Encuentra la veterinaria más cercana a ti</p>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    <?php
                    $veterinarias_data = ejecutarConsulta("SELECT * FROM veterinarias ORDER BY id_veterinaria ASC");
                    while($veterinaria = $veterinarias_data->fetch_assoc()):
                    ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="veterinaria-card" data-aos="fade-up" data-aos-delay="<?= $veterinaria['id_veterinaria'] * 100 ?>">
                                <div class="veterinaria-image">
                                    <?php if($veterinaria['foto'] && file_exists($veterinaria['foto'])): ?>
                                        <img src="<?= $veterinaria['foto'] ?>" alt="<?= htmlspecialchars($veterinaria['nombre']) ?>" class="veterinaria-photo">
                                    <?php else: ?>
                                        <div class="no-photo-large">
                                            <i class="fas fa-user-md"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="veterinaria-overlay">
                                        <button class="btn btn-light btn-sm" onclick="showVeterinariaMap('<?= htmlspecialchars($veterinaria['nombre']) ?>', '<?= htmlspecialchars($veterinaria['direccion']) ?>')">
                                            <i class="fas fa-map-marker-alt"></i> Ver Mapa
                                        </button>
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#imageModal" data-image="<?= $veterinaria['foto'] ?>">
                                            <i class="fas fa-eye"></i> Ver Foto
                                        </button>
                                    </div>
                                </div>
                                <div class="veterinaria-content">
                                    <h4><?= htmlspecialchars($veterinaria['nombre']) ?></h4>
                                    <div class="veterinaria-details">
                                        <p><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($veterinaria['direccion']) ?></p>
                                        <p><i class="fas fa-phone"></i> <?= htmlspecialchars($veterinaria['telefono']) ?></p>
                                        <p><i class="fas fa-envelope"></i> <?= htmlspecialchars($veterinaria['correo']) ?></p>
                                    </div>
                                    <div class="veterinaria-actions">
                                        <button class="btn btn-outline-primary btn-sm" onclick="showVeterinariaMap('<?= htmlspecialchars($veterinaria['nombre']) ?>', '<?= htmlspecialchars($veterinaria['direccion']) ?>')">
                                            <i class="fas fa-map"></i> Ubicación
                                        </button>
                                        <a href="tel:<?= htmlspecialchars($veterinaria['telefono']) ?>" class="btn btn-success btn-sm">
                                            <i class="fas fa-phone"></i> Llamar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>

        <!-- Sección de Planes - Ancho Completo -->
        <section class="planes-section">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title" data-aos="fade-up">
                            <h2><i class="fas fa-clipboard-list"></i> Planes Disponibles</h2>
                            <p>Elige el plan perfecto para tu mascota</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="planes-container-full">
                            <?php
                            // Obtener total de planes
                            $total_planes = ejecutarConsulta("SELECT COUNT(*) as total FROM planes")->fetch_assoc()['total'];
                            
                            // Obtener planes organizados por tipo y precio
                            $planes_data = ejecutarConsulta("SELECT * FROM planes ORDER BY tipo_mascota ASC, precio_mensual ASC");
                            $planes_array = [];
                            while($plan = $planes_data->fetch_assoc()) {
                                $planes_array[] = $plan;
                            }
                            
                            // Agrupar por tipo de mascota
                            $planes_por_tipo = [];
                            foreach($planes_array as $plan) {
                                $planes_por_tipo[$plan['tipo_mascota']][] = $plan;
                            }
                            
                            // Mostrar planes organizados
                            foreach($planes_por_tipo as $tipo => $planes_tipo):
                            ?>
                                <div class="plan-category-full" data-aos="fade-up">
                                    <h3 class="category-title-full">
                                        <i class="fas fa-paw"></i> 
                                        Planes para <?= ucfirst($tipo) ?>s
                                    </h3>
                                    <div class="plans-grid-full">
                                        <?php foreach($planes_tipo as $plan): ?>
                                            <div class="plan-card-full">
                                                <div class="plan-header-full">
                                                    <h4><?= htmlspecialchars($plan['nombre_plan']) ?></h4>
                                                    <span class="plan-type-badge"><?= ucfirst($plan['tipo_mascota']) ?></span>
                                                </div>
                                                <div class="plan-content-full">
                                                    <p class="plan-description-full">
                                                        <i class="fas fa-file-alt"></i> 
                                                        <?= htmlspecialchars($plan['descripcion']) ?>
                                                    </p>
                                                    <div class="plan-prices-full">
                                                        <div class="price-item-full">
                                                            <i class="fas fa-calendar-day"></i>
                                                            <div class="price-info">
                                                                <span class="price-label">Mensual</span>
                                                                <span class="price-value">$<?= number_format($plan['precio_mensual'], 0, ',', '.') ?></span>
                                                            </div>
                                                        </div>
                                                        <div class="price-item-full">
                                                            <i class="fas fa-calendar"></i>
                                                            <div class="price-info">
                                                                <span class="price-label">Anual</span>
                                                                <span class="price-value">$<?= number_format($plan['precio_anual'], 0, ',', '.') ?></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="plan-footer">
                                                    <button class="btn btn-primary btn-sm" onclick="showPlanDetails('<?= htmlspecialchars($plan['nombre_plan']) ?>', '<?= htmlspecialchars($plan['descripcion']) ?>', <?= $plan['precio_mensual'] ?>, <?= $plan['precio_anual'] ?>)">
                                                        <i class="fas fa-info-circle"></i> Ver Detalles
                                                    </button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección de Mascotas -->
        <section class="mascotas-section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title" data-aos="fade-up">
                            <h2><i class="fas fa-paw"></i> Nuestras Mascotas</h2>
                            <p>Conoce todas las mascotas registradas en nuestro sistema</p>
                            <div class="mt-3">
                                <div class="mascota-counter">
                                    <i class="fas fa-paw"></i> 
                                    <?= count($mascotas_array) ?> mascota<?= count($mascotas_array) !== 1 ? 's' : '' ?> registrada<?= count($mascotas_array) !== 1 ? 's' : '' ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <?php if (!empty($mascotas_array)): ?>
                            <div class="mascotas-grid">
                                <?php foreach($mascotas_array as $mascota): 
                                    // Determinar clase de especie para el badge
                                    $especie_class = 'especie-otro';
                                    if (strtolower($mascota['especie']) === 'perro') {
                                        $especie_class = 'especie-perro';
                                    } elseif (strtolower($mascota['especie']) === 'gato') {
                                        $especie_class = 'especie-gato';
                                    }
                                ?>
                                    <div class="mascota-card" data-aos="fade-up" data-aos-delay="100">
                                        <div class="mascota-header">
                                            <?php if (!empty($mascota['foto'])): ?>
                                                <img src="mascotas/fotos/<?= htmlspecialchars($mascota['foto']) ?>" 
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
                                        
                                        <div class="mascota-actions">
                                            <a href="mascotas/editar_publico.php?id=<?= $mascota['id_mascota'] ?>" class="btn-mascota btn-ver-mascota">
                                                <i class="fas fa-edit"></i> Editar
                                            </a>
                                            <a href="mascotas/eliminar_publico.php?id=<?= $mascota['id_mascota'] ?>" 
                                               class="btn-mascota btn-gestionar" 
                                               onclick="return confirm('¿Estás seguro de eliminar esta mascota?');">
                                                <i class="fas fa-trash"></i> Eliminar
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="text-center mt-5" data-aos="fade-up">
                                <a href="mascotas/registro_publico.php" class="btn btn-success btn-lg me-3">
                                    <i class="fas fa-plus-circle"></i> Registrar mi Mascota
                                </a>
                                <a href="mascotas/listado_publico.php" class="btn btn-primary btn-lg">
                                    <i class="fas fa-cog"></i> Gestionar Mascotas
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5" data-aos="fade-up">
                                <div class="mb-4">
                                    <i class="fas fa-paw" style="font-size: 4rem; color: #ccc;"></i>
                                </div>
                                <h4>No hay mascotas registradas</h4>
                                <p class="text-muted">Aún no se han registrado mascotas en el sistema.</p>
                                <div class="mt-3">
                                    <a href="mascotas/registro_publico.php" class="btn btn-success me-3">
                                        <i class="fas fa-plus-circle"></i> Registrar mi Mascota
                                    </a>
                                    <a href="login.php" class="btn btn-primary">
                                        <i class="fas fa-sign-in-alt"></i> Iniciar Sesión para Gestionar
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <div class="container">
                <div class="row">
                    <div class="col-12" data-aos="fade-up">
                        <h2><i class="fas fa-cog"></i> ¿Necesitas Gestionar el Sistema?</h2>
                        <p>Accede al panel de administración para gestionar usuarios, mascotas, planes y veterinarias</p>
                        <a href="login.php" class="btn-cta">
                            <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Modal para imágenes de veterinarias -->
    <div class="modal fade" id="imageModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Imagen de la Veterinaria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Imagen de la veterinaria" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para mapa de veterinarias -->
    <div class="modal fade" id="mapModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mapModalTitle">Ubicación de la Veterinaria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="map" style="height: 500px; width: 100%;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="openInMaps">Abrir en Google Maps</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para detalles de planes -->
    <div class="modal fade" id="planDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="planDetailsTitle">Detalles del Plan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="plan-details-content">
                        <div class="plan-details-header">
                            <h4 id="planName"></h4>
                            <p id="planDescription" class="text-muted"></p>
                        </div>
                        <div class="plan-details-prices">
                            <div class="price-card">
                                <i class="fas fa-calendar-day"></i>
                                <div class="price-info">
                                    <span class="price-label">Precio Mensual</span>
                                    <span class="price-value" id="monthlyPrice"></span>
                                </div>
                            </div>
                            <div class="price-card">
                                <i class="fas fa-calendar"></i>
                                <div class="price-info">
                                    <span class="price-label">Precio Anual</span>
                                    <span class="price-value" id="yearlyPrice"></span>
                                </div>
                            </div>
                        </div>
                        <div class="plan-details-features">
                            <h6>Características del Plan:</h6>
                            <ul id="planFeatures">
                                <!-- Se llenará dinámicamente -->
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-success" onclick="contactForPlan()">
                        <i class="fas fa-phone"></i> Contactar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Google Maps API (Demo) -->
    <script>
        // Función de callback para Google Maps
        function initGoogleMaps() {
            console.log('Google Maps API cargada');
        }
    </script>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Inicializar AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Slider de imágenes
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');
        const totalSlides = slides.length;

        function showSlide(index) {
            // Ocultar todas las slides
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            
            // Mostrar slide actual
            slides[index].classList.add('active');
            dots[index].classList.add('active');
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }

        // Cambiar slide automáticamente cada 5 segundos
        setInterval(nextSlide, 5000);

        // Event listeners para los dots
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                showSlide(currentSlide);
            });
        });

        // Modal para imágenes de veterinarias
        const imageModal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');

        imageModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const imageSrc = button.getAttribute('data-image');
            modalImage.src = imageSrc || 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPk5vIGltYWdlbjwvdGV4dD48L3N2Zz4=';
        });

        // Smooth scroll para enlaces internos
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Variables globales para mapas
        let map;
        let currentVeterinaria = null;

        // Función para mostrar mapa de veterinaria
        function showVeterinariaMap(nombre, direccion) {
            currentVeterinaria = { nombre, direccion };
            document.getElementById('mapModalTitle').textContent = `Ubicación de ${nombre}`;
            
            // Mostrar modal
            const mapModal = new bootstrap.Modal(document.getElementById('mapModal'));
            mapModal.show();
            
            // Inicializar mapa después de que el modal se muestre
            setTimeout(() => {
                initMap(direccion);
            }, 500);
        }

        // Función para inicializar el mapa (versión demo)
        function initMap(direccion) {
            const mapContainer = document.getElementById('map');
            
            // Mostrar mensaje de demostración
            mapContainer.innerHTML = `
                <div style="
                    height: 100%;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                    color: #6c757d;
                    text-align: center;
                    padding: 40px;
                ">
                    <i class="fas fa-map-marker-alt" style="font-size: 4rem; color: #4CAF50; margin-bottom: 20px;"></i>
                    <h4 style="color: #4CAF50; margin-bottom: 15px;">${currentVeterinaria.nombre}</h4>
                    <p style="font-size: 1.1rem; margin-bottom: 20px;">${direccion}</p>
                    <div style="background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <p style="margin: 0; font-size: 0.9rem;">
                            <i class="fas fa-info-circle" style="color: #4CAF50; margin-right: 8px;"></i>
                            Para ver el mapa interactivo, se requiere una API key de Google Maps
                        </p>
                    </div>
                </div>
            `;

            // Configurar botón para abrir en Google Maps
            document.getElementById('openInMaps').onclick = () => {
                const url = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(direccion)}`;
                window.open(url, '_blank');
            };
        }

        // Función para mostrar detalles del plan
        function showPlanDetails(nombre, descripcion, precioMensual, precioAnual) {
            document.getElementById('planName').textContent = nombre;
            document.getElementById('planDescription').textContent = descripcion;
            document.getElementById('monthlyPrice').textContent = `$${precioMensual.toLocaleString()}`;
            document.getElementById('yearlyPrice').textContent = `$${precioAnual.toLocaleString()}`;
            
            // Generar características del plan basadas en la descripción
            const features = generatePlanFeatures(descripcion);
            const featuresList = document.getElementById('planFeatures');
            featuresList.innerHTML = '';
            features.forEach(feature => {
                const li = document.createElement('li');
                li.textContent = feature;
                featuresList.appendChild(li);
            });

            // Mostrar modal
            const planModal = new bootstrap.Modal(document.getElementById('planDetailsModal'));
            planModal.show();
        }

        // Función para generar características del plan
        function generatePlanFeatures(descripcion) {
            const features = [];
            const desc = descripcion.toLowerCase();
            
            if (desc.includes('comida')) features.push('Incluye alimentación');
            if (desc.includes('vacuna')) features.push('Aplicación de vacunas');
            if (desc.includes('chequeo')) features.push('Chequeos médicos regulares');
            if (desc.includes('emergencia')) features.push('Atención de emergencias 24/7');
            if (desc.includes('cirugía')) features.push('Servicios de cirugía');
            if (desc.includes('desparasitación')) features.push('Desparasitación');
            if (desc.includes('baño')) features.push('Servicios de baño y grooming');
            if (desc.includes('hotel')) features.push('Servicio de hotel para mascotas');
            
            // Características por defecto si no se encuentran específicas
            if (features.length === 0) {
                features.push('Atención veterinaria básica');
                features.push('Consultas médicas');
                features.push('Seguimiento de salud');
            }
            
            return features;
        }

        // Función para contactar sobre un plan
        function contactForPlan() {
            Swal.fire({
                title: '¿Necesitas más información?',
                text: 'Puedes contactarnos para obtener más detalles sobre este plan',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Llamar ahora',
                cancelButtonText: 'Enviar email',
                confirmButtonColor: '#4CAF50',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Simular llamada telefónica
                    Swal.fire({
                        title: 'Llamando...',
                        text: 'Redirigiendo a la aplicación de teléfono',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    // Simular envío de email
                    Swal.fire({
                        title: 'Email enviado',
                        text: 'Te contactaremos pronto con más información',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }

        // Mostrar notificación de bienvenida
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                Swal.fire({
                    title: '¡Bienvenido a Animalia!',
                    text: 'Sistema de gestión de mascotas y veterinarias',
                    icon: 'success',
                    confirmButtonText: 'Comenzar',
                    confirmButtonColor: '#4CAF50',
                    timer: 3000,
                    timerProgressBar: true
                });
            }, 1000);
        });
    </script>
</body>
</html>