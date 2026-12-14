<?php

$currentController = isset($_GET['controller']) ? (string) $_GET['controller'] : 'member';
$navItems = [
    'member' => 'Miembros',
    'class' => 'Clases',
    'payment' => 'Pagos',
    'service' => 'Servicios',
    'locker' => 'Casilleros',
    'routine' => 'Rutinas',
    'diet' => 'Dietas',
    'access' => 'Accesos',
    'product' => 'Productos',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Gimnasio</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <!-- CLIENTE: Esta es la interfaz que el usuario ve en su navegador -->
    <header class="header">
        <div class="container">
            <a href="/index.php?controller=member&action=index" class="logo">🏋️ Gimnasio MVC</a>
            <nav class="nav" aria-label="Navegación principal">
                <?php foreach ($navItems as $slug => $label): ?>
                    <a href="/index.php?controller=<?php echo htmlspecialchars((string) $slug, ENT_QUOTES, 'UTF-8'); ?>&action=index"
                       class="nav-link"<?php if ($currentController === $slug) { echo ' aria-current="page"'; } ?>>
                        <?php echo htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>

    <main class="main container">
        <!-- Mensajes de éxito/error del SERVIDOR al CLIENTE -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success" role="status">
                <?php
                $successMessages = [
                    'created' => 'Registro creado exitosamente',
                    'updated' => 'Registro actualizado exitosamente',
                    'deleted' => 'Registro eliminado exitosamente',
                    'checked_in' => 'Entrada registrada exitosamente',
                    'checked_out' => 'Salida registrada exitosamente',
                    'sold' => 'Venta registrada exitosamente',
                    'assigned' => 'Asignación realizada exitosamente',
                    'released' => 'Casillero liberado exitosamente',
                ];
                $successKey = (string) $_GET['success'];
                $successText = $successMessages[$successKey] ?? 'Operación exitosa';
                echo htmlspecialchars((string) $successText, ENT_QUOTES, 'UTF-8');
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error" role="alert">
                <?php
                $errorMessages = [
                    'not_found' => 'Registro no encontrado',
                    'delete_failed' => 'Error al eliminar el registro',
                    'insufficient_stock' => 'Stock insuficiente para completar la operación',
                    'invalid_request' => 'Solicitud inválida',
                    'already_inside' => 'El miembro ya tiene una entrada activa',
                ];
                $errorKey = (string) $_GET['error'];
                $errorText = $errorMessages[$errorKey] ?? 'Ha ocurrido un error';
                echo htmlspecialchars((string) $errorText, ENT_QUOTES, 'UTF-8');
                ?>
            </div>
        <?php endif; ?>
