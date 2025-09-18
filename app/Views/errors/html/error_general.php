<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error - AutoFinance Pro</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-container {
            text-align: center;
            color: white;
            max-width: 600px;
            padding: 2rem;
        }
        .error-code {
            font-size: 6rem;
            font-weight: bold;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .error-title {
            font-size: 2rem;
            margin: 1rem 0;
        }
        .error-message {
            font-size: 1.2rem;
            margin: 2rem 0;
            opacity: 0.9;
        }
        .error-details {
            background: rgba(255,255,255,0.1);
            padding: 1rem;
            border-radius: 8px;
            margin: 2rem 0;
            font-family: monospace;
            font-size: 0.9rem;
            text-align: left;
        }
        .error-actions {
            margin-top: 2rem;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: rgba(255,255,255,0.2);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin: 0 10px;
            border: 2px solid rgba(255,255,255,0.3);
            transition: all 0.3s ease;
        }
        .btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }
        .btn-primary {
            background: #dc2626;
            border-color: #dc2626;
        }
        .btn-primary:hover {
            background: #b91c1c;
            border-color: #b91c1c;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1 class="error-code"><?php echo $statusCode ?? 'ERROR'; ?></h1>
        <h2 class="error-title"><?php echo $heading ?? 'Ha ocurrido un error'; ?></h2>
        <p class="error-message">
            <?php echo $message ?? 'Lo sentimos, ha ocurrido un error inesperado.'; ?>
        </p>

        <?php if (ENVIRONMENT === 'development' && isset($exception)): ?>
        <div class="error-details">
            <strong>Detalles del error (solo en desarrollo):</strong><br>
            <strong>Archivo:</strong> <?php echo $exception->getFile(); ?><br>
            <strong>Línea:</strong> <?php echo $exception->getLine(); ?><br>
            <strong>Mensaje:</strong> <?php echo $exception->getMessage(); ?>
        </div>
        <?php endif; ?>

        <div class="error-actions">
            <a href="/" class="btn">Ir al Inicio</a>
            <a href="javascript:history.back()" class="btn">Volver</a>
            <a href="/login" class="btn btn-primary">Iniciar Sesión</a>
        </div>
    </div>
</body>
</html>