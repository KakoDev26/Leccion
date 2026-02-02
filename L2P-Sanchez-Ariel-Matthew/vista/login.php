<?php include __DIR__ . '/layout/header.php'; ?>

<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <div class="card-body p-5">
            <h2 class="fw-bold text-center">Bienvenido</h2>
            <p class="text-muted">Inicia sesión en tu cuenta</p>
            <form action="index.php?accion=procesarLogin" method="post">
                <div class="mb-4">
                    <label for="usuario" class="form-label">Usuario</label>
                    <input type="text" class="form-control form-control-lg" name="usuario" placeholder="Ingresa tu usuario"
                        required>
                </div>

                <div class="mb-4">
                    <label for="clave" class="form-label">Contraseña</label>
                    <input type="password" class="form-control form-control-lg" name="clave" placeholder="Ingresa tu contraseña" required>
                </div>

                <button type="submit" class="btn btn-primary">Ingresar</button>
                <br><br>
        </div>
    </div>
    </form>
</div>
<?php include __DIR__ . '/layout/footer.php'; ?>