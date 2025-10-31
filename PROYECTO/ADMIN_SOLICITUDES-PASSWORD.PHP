    <div class="grid">
        <?php 
        if ($res_all && mysqli_num_rows($res_all) > 0):
            while ($s = mysqli_fetch_assoc($res_all)):
        ?>
        <div class="card">
            <div class="header">
                <div>
                    <div class="name"><?php echo htmlspecialchars($s['nombre_usuario'] ?? ($s['nombre_completo'] ?? 'Usuario')); ?></div>
                    <div class="meta">
                        Tipo: <?php echo ucfirst($s['usuario_tipo'] ?? ($s['tipo_usuario'] ?? '')); ?> · Doc: <?php echo htmlspecialchars($s['cedula_usuario'] ?? ($s['documento_usuario'] ?? '')); ?>
                    </div>
                </div>
                <span class="badge <?php echo $s['estado']; ?>"><?php echo ucfirst($s['estado']); ?></span>
            </div>
            <div class="details">
                <div>📧 Correo: <?php echo htmlspecialchars($s['correo_usuario'] ?? ''); ?></div>
                <div>📅 Solicitado: <?php echo date('d/m/Y H:i', strtotime($s['fecha_solicitud'])); ?></div>
                <?php if (!empty($s['motivo_solicitud'] ?? $s['motivo'])): ?>
                    <div>📝 Motivo: <?php echo htmlspecialchars($s['motivo_solicitud'] ?? $s['motivo']); ?></div>
                <?php endif; ?>
                <?php if ($s['estado'] !== 'pendiente' && !empty($s['observaciones_admin'])): ?>
                    <div>🗒️ Obs. Secretaría: <?php echo htmlspecialchars($s['observaciones_admin']); ?></div>
                <?php endif; ?>
                <?php if ($s['estado'] === 'aprobada' && !empty($s['nueva_password'])): ?>
                    <div>🔑 Nueva contraseña: <code><?php echo htmlspecialchars($s['nueva_password']); ?></code></div>
                <?php endif; ?>
            </div>
            <?php if ($s['estado'] === 'pendiente'): ?>
            <div class="actions">
                <form method="POST" style="margin-bottom:10px;">
                    <input type="hidden" name="accion" value="aprobar">
                    <input type="hidden" name="solicitud_id" value="<?php echo $s['id']; ?>">
                    <label class="small">Nueva contraseña temporal</label>
                    <input class="input" type="text" name="nueva_password" placeholder="Ej: Abc12345" required>
                    <label class="small" style="margin-top:8px;">Observaciones (opcional)</label>
                    <textarea class="textarea" name="observaciones" placeholder="Notas para el usuario o registro interno..."></textarea>
                    <button class="btn approve" type="submit">✅ Aprobar</button>
                </form>
                <form method="POST">
                    <input type="hidden" name="accion" value="rechazar">
                    <input type="hidden" name="solicitud_id" value="<?php echo $s['id']; ?>">
                    <label class="small">Motivo del rechazo</label>
                    <textarea class="textarea" name="observaciones" placeholder="Explica el motivo del rechazo" required></textarea>
                    <button class="btn reject" type="submit">❌ Rechazar</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
        <?php 
            endwhile;
        else:
        ?>
        <div class="card">No hay solicitudes registradas.</div>
        <?php endif; ?>
    </div>
</div>