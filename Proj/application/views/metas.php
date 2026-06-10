<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rotina do Leão - Minhas Metas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-main: #0b0a0d;
            --bg-card: #131118;
            --purple-primary: #7d07ac;
            --purple-dark: #5a057d;
            --purple-light: #c77dff;
            --purple-muted: #252230;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-main);
            overflow-x: hidden;
        }

        .sidebar {
            background-color: var(--bg-card);
            border-right: 1px solid #23202e;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 2rem 1rem;
            width: 260px;
        }

        .nav-link {
            color: var(--text-muted);
            padding: 0.8rem 1rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
        }

        .nav-link:hover, .nav-link.active {
            background-color: var(--purple-muted);
            color: var(--purple-light);
        }

        /* CORREÇÃO: main-content agora usa width calculado, sem depender de flex row */
        .main-content {
            margin-left: 260px;
            padding: 2rem;
            width: calc(100% - 260px);
            box-sizing: border-box;
        }

        .card-custom {
            background-color: var(--bg-card);
            border: 1px solid #23202e;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .btn-purple {
            background-color: var(--purple-primary);
            color: white;
            border: none;
            transition: 0.2s;
        }

        .btn-purple:hover {
            background-color: var(--purple-dark);
            color: white;
        }

        .progress {
            background-color: var(--purple-muted);
            height: 12px;
            border-radius: 6px;
        }

        .progress-bar {
            background-color: var(--purple-primary);
            background-image: linear-gradient(45deg, rgba(255,255,255,.15) 25%, transparent 25%, transparent 50%, rgba(255,255,255,.15) 50%, rgba(255,255,255,.15) 75%, transparent 75%, transparent);
            background-size: 1rem 1rem;
            transition: width .6s ease;
        }

        .form-control-dark {
            background-color: #1c1a24;
            border: 1px solid #322e40;
            color: white;
        }
        .form-control-dark:focus {
            background-color: #1c1a24;
            border-color: var(--purple-primary);
            color: white;
            box-shadow: 0 0 0 0.25rem rgba(125, 7, 172, 0.25);
        }
        .modal-content-custom {
            background-color: var(--bg-card);
            border: 1px solid #322e40;
            color: white;
        }
    </style>
</head>
<body>

    <!-- CORREÇÃO: removido container-fluid > row g-0 do wrapper externo.
         Sidebar é position:fixed, não precisa de flex row com main-content. -->
    <div class="sidebar">
        <div class="d-flex align-items-center mb-4 px-3">
            <i class="fa-solid fa-graduation-cap text-purple fs-3 me-2" style="color: var(--purple-primary);"></i>
            <span class="fs-4 fw-bold">Rotina<span style="color: var(--purple-primary);">Leão</span></span>
        </div>
        <hr style="color: #23202e;">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('home_controller') ?>"><i class="fa-solid fa-chart-pie me-2"></i> Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="#"><i class="fa-solid fa-bullseye me-2"></i> Metas</a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Planejamento de Metas</h1>
                <p class="text-muted small">Gerencie seus objetivos de estudo diários e semanais.</p>
            </div>
        </div>

        <div class="row g-3">
            
            <div class="col-md-6">
                <div class="card-custom h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold m-0 text-white">
                            <i class="fa-solid fa-calendar-day me-2" style="color: var(--purple-light);"></i>Metas Diárias
                        </h4>
                        <button class="btn btn-purple btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalNovaMeta" onclick="setMetaTipo('diaria')">
                            <i class="fa-solid fa-plus me-1"></i> Nova
                        </button>
                    </div>

                    <div class="meta-list">
                        <?php if (!empty($metas_diarias)): ?>
                            <?php foreach ($metas_diarias as $meta): ?>
                                <div class="mb-4 p-3 rounded" style="background-color: #191622; border: 1px solid #252230; opacity: <?= (isset($meta->status) && $meta->status == 'concluida') ? '0.6' : '1' ?>;">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="fw-bold m-0 <?= (isset($meta->status) && $meta->status == 'concluida') ? 'text-decoration-line-through' : '' ?>">
                                                <?= htmlspecialchars($meta->title) ?>
                                            </h6>
                                            <small class="text-muted"><i class="fa-regular fa-clock me-1"></i>Tempo planejado: <?= isset($meta->tempo) ? (int)$meta->tempo : (int)$meta->tempo ?> minutos</small>
                                        </div>
                                        <span class="badge bg-purple-muted text-purple-light border border-secondary">Diária</span>
                                    </div>
                                    <div class="d-flex gap-2 mt-3 align-items-center">
                                        <?php if (isset($meta->status) && $meta->status == 'concluida'): ?>
                                            <a href="<?php echo base_url('metas_controller/deleteMeta/' . $meta->id); ?>" class="text-danger ms-2" title="Excluir meta" onclick="return confirm('Tem certeza que deseja excluir esta meta?');">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="<?php echo base_url('metas_controller/concluirMeta/' . $meta->id); ?>" class="btn btn-success btn-sm"><i class="fa-solid fa-check me-1"></i>Concluído</a>
                                            <button class="btn btn-purple btn-sm"><i class="fa-solid fa-bolt me-1"></i>Modo Foco</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-muted text-center py-3">Nenhuma meta diária cadastrada.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card-custom h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold m-0 text-white">
                            <i class="fa-solid fa-calendar-weeks me-2" style="color: var(--purple-light);"></i>Metas Semanais
                        </h4>
                        <button class="btn btn-purple btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalNovaMeta" onclick="setMetaTipo('semanal')">
                            <i class="fa-solid fa-plus me-1"></i> Nova
                        </button>
                    </div>

                    <div class="meta-list">
                        <?php if (!empty($metas_semanal)): ?>
                            <?php foreach ($metas_semanal as $meta): ?>
                                <div class="mb-4 p-3 rounded" style="background-color: #191622; border: 1px solid #252230; opacity: <?= (isset($meta->status) && $meta->status == 'concluida') ? '0.6' : '1' ?>;">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="fw-bold m-0 <?= (isset($meta->status) && $meta->status == 'concluida') ? 'text-decoration-line-through' : '' ?>">
                                                <?= htmlspecialchars($meta->title) ?>
                                            </h6>
                                            <small class="text-muted"><i class="fa-regular fa-clock me-1"></i>Tempo planejado: <?= (int)$meta->tempo ?> minutos</small>
                                        </div>
                                        <span class="badge bg-dark text-white border border-secondary">Semanal</span>
                                    </div>
                                    <div class="d-flex gap-2 mt-3 align-items-center">
                                        <?php if (isset($meta->status) && $meta->status == 'concluida'): ?>
                                            <a href="<?php echo base_url('metas_controller/deleteMeta/' . $meta->id); ?>" class="text-danger ms-2" title="Excluir meta" onclick="return confirm('Tem certeza que deseja excluir esta meta?');">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="<?php echo base_url('metas_controller/concluirMeta/' . $meta->id); ?>" class="btn btn-success btn-sm"><i class="fa-solid fa-check me-1"></i>Concluído</a>
                                            <button class="btn btn-purple btn-sm"><i class="fa-solid fa-bolt me-1"></i>Modo Foco</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-muted text-center py-3">Nenhuma meta semanal cadastrada.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <div class="modal fade" id="modalNovaMeta" tabindex="-1" aria-labelledby="modalTitulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-custom">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title fw-bold" id="modalTitulo">Estipular Nova Objetivo</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="<?= base_url('metas_controller/createMeta') ?>" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="meta_type" id="meta_type" value="diaria">
                        <div class="mb-3">
                            <label class="form-label small text-muted">O que você vai estudar?</label>
                            <input type="text" name="title" class="form-control form-control-dark" placeholder="Ex: Revisar queries SQL complexas" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Tempo Estimado Dedicado (em Minutos)</label>
                            <input type="number" name="duration_minutes" class="form-control form-control-dark" placeholder="Ex: 60" min="5" required>
                            <div class="form-text text-muted small">Insira o tempo bruto em minutos. Facilita o controle do seu Pomodoro.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Prazo estimado</label>
                            <input type="date" name="deadline" class="form-control form-control-dark" required>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-outline-light btn-sm border-secondary text-white" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-purple btn-sm px-3">Salvar Meta</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function setMetaTipo(tipo) {
            document.getElementById('meta_type').value = tipo;
            const tituloModal = document.getElementById('modalTitulo');
            
            if(tipo === 'diaria') {
                tituloModal.innerHTML = '<i class="fa-solid fa-calendar-day me-2 text-purple" style="color: var(--purple-light);"></i> Adicionar Meta Diária';
            } else {
                tituloModal.innerHTML = '<i class="fa-solid fa-calendar-weeks me-2 text-purple" style="color: var(--purple-light);"></i> Adicionar Meta Semanal';
            }
        }
    </script>
</body>
</html>