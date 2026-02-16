<?php
if(!isset($paginacion) || !is_array($paginacion)){
    return;
}

$total = (int)($paginacion['total'] ?? 0);
$pagina = (int)($paginacion['pagina'] ?? 1);
$items_pagina = (int)($paginacion['items_pagina'] ?? 10);
$total_paginas = (int)($paginacion['total_paginas'] ?? 1);

if($total <= 0 || $total_paginas <= 1){
    return;
}
?>
<nav class="mt-3">
    <div class="d-flex flex-column gap-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="text-muted small">
                Resultados: <strong><?php echo $total; ?></strong> 
                (mostrando <?php echo ($pagina - 1) * $items_pagina + 1; ?> - 
                <?php echo min($pagina * $items_pagina, $total); ?>)
            </div>
            
            <div class="d-flex align-items-center gap-2">
                <label for="itemsPorPagina" class="small me-1">Items por página:</label>
                <select id="itemsPorPagina" class="form-select form-select-sm" style="max-width: 80px;" onchange="cambiarItemsPorPagina(this.value)">
                    <option value="5" <?php echo $items_pagina === 5 ? 'selected' : ''; ?>>5</option>
                    <option value="10" <?php echo $items_pagina === 10 ? 'selected' : ''; ?>>10</option>
                    <option value="25" <?php echo $items_pagina === 25 ? 'selected' : ''; ?>>25</option>
                    <option value="50" <?php echo $items_pagina === 50 ? 'selected' : ''; ?>>50</option>
                </select>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-center align-items-center gap-1">
            <button class="btn btn-sm btn-outline-secondary" onclick="irAPagina(1)" <?php echo $pagina === 1 ? 'disabled' : ''; ?>>
                Primera
            </button>
            
            <button class="btn btn-sm btn-outline-secondary" onclick="irAPagina(<?php echo max(1, $pagina - 1); ?>)" <?php echo $pagina === 1 ? 'disabled' : ''; ?>>
                Anterior
            </button>

            <div class="d-flex align-items-center gap-1">
                <label for="irAPagina" class="small">Ir a:</label>
                <select id="irAPagina" class="form-select form-select-sm" style="max-width: 70px;" onchange="irAPagina(parseInt(this.value))">
                    <?php for($i = 1; $i <= $total_paginas; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo $i === $pagina ? 'selected' : ''; ?>>
                            <?php echo $i; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <button class="btn btn-sm btn-outline-secondary" onclick="irAPagina(<?php echo min($total_paginas, $pagina + 1); ?>)" <?php echo $pagina === $total_paginas ? 'disabled' : ''; ?>>
                Siguiente
            </button>
            
            <button class="btn btn-sm btn-outline-secondary" onclick="irAPagina(<?php echo $total_paginas; ?>)" <?php echo $pagina === $total_paginas ? 'disabled' : ''; ?>>
                Última
            </button>
        </div>

        <div class="text-center small text-muted">
            Página <strong><?php echo $pagina; ?></strong> de <strong><?php echo $total_paginas; ?></strong>
        </div>
    </div>
</nav>
