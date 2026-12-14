<?php

$clientIp = $_SERVER['REMOTE_ADDR'] ?? 'Desconocida';
$serverNodeIp = $_SERVER['SERVER_ADDR'] ?? gethostbyname((string) gethostname());
?>
    </main>

    <footer class="footer">
        <div class="container">
            <p>Sistema de Gestión de Gimnasio - Arquitectura Cliente-Servidor con MVC</p>
            <p><small>CLIENTE: Navegador Web | SERVIDOR: PHP + PostgreSQL</small></p>
            <div class="node-info-bar" aria-label="Estado de nodos Cliente-Servidor">
                <span><strong>IP Cliente:</strong> <?php echo htmlspecialchars((string) $clientIp, ENT_QUOTES, 'UTF-8'); ?></span>
                <span class="node-separator" aria-hidden="true">|</span>
                <span><strong>IP Nodo Servidor:</strong> <?php echo htmlspecialchars((string) $serverNodeIp, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
        </div>
    </footer>

    <script src="/assets/js/main.js" defer></script>
</body>
</html>
