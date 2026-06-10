<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rotina do leão - Dashboard de Estudos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-main: #0b0a0d; 
            --bg-card: #131118; 
            --purple-primary: #7d07ac; 
            --purple-dark: #7b2cbf;
            --purple-light: #a5b4fc;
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

        /* Sidebar Fixa para evitar quebras de vazamento */
        .sidebar {
            background-color: var(--bg-card);
            border-right: 1px solid #23202e;
            height: 100vh;
            position: fixed;
            padding: 2rem 1rem;
            width: 260px;
            top: 0;
            left: 0;
            z-index: 1000;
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

        /* Main Content Area */
        .main-content {
            margin-left: 260px;
            padding: 2rem;
            min-height: 100vh;
        }

        .card-custom {
            background-color: var(--bg-card);
            border: 1px solid #23202e;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        /* Pomodoro Timer */
        .pomodoro-container {
            background: linear-gradient(135deg, #1e1b2e 0%, #131118 100%);
            border: 2px solid var(--purple-primary);
            text-align: center;
        }

        .timer-display {
            font-size: 3.5rem;
            font-weight: 700;
            letter-spacing: 2px;
            color: #ffffff;
            text-shadow: 0 0 10px rgba(99, 102, 241, 0.5);
        }

        .btn-purple {
            background-color: var(--purple-primary);
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: 0.2s;
        }

        .btn-purple:hover {
            background-color: var(--purple-dark);
            color: white;
        }

        /* To-Do List Customizations */
        .todo-item {
            background-color: var(--purple-muted);
            border-left: 4px solid var(--purple-primary);
            border-radius: 6px;
            padding: 0.8rem 1rem;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .form-check-input:checked {
            background-color: var(--purple-primary);
            border-color: var(--purple-primary);
        }

        /* Progress Bars */
        .progress {
            background-color: var(--purple-muted);
            height: 10px;
            border-radius: 5px;
        }

        .progress-bar {
            background-color: var(--purple-primary);
        }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="d-flex align-items-center mb-4 px-3">
                <i class="fa-solid fa-graduation-cap text-purple fs-3 me-2" style="color: var(--purple-primary);"></i>
                <span class="fs-4 fw-bold">Rotina<span style="color: var(--purple-primary);">Leão</span></span>
            </div>
            <hr style="color: #23202e;">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="#"><i class="fa-solid fa-chart-pie me-2"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('metas_controller'); ?>"><i class="fa-solid fa-bullseye me-2"></i> Metas</a>
                </li>
            </ul>
        </div>

        <!-- CONTEÚDO PRINCIPAL -->
        <div class="main-content">
            <div class="container-fluid p-0">
                
                <!-- CABEÇALHO -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-1">Bons estudos! <?php echo htmlspecialchars($this->session->userdata('user_name')); ?></h1>
                        <p class="text-muted small">Pronto para bater as metas de hoje?</p>
                        <div class="mt-3 p-3 rounded-4" style="background: linear-gradient(135deg, rgba(125,7,172,0.18), rgba(18,16,36,0.96)); border: 1px solid rgba(125,7,172,0.3);">
                            <span class="badge text-white mb-2" style="background-color: var(--purple-primary); font-size: 0.8rem;">Frase do Dia</span>
                            <p class="mb-0 fw-semibold" style="color: #f8fafc; font-size: 1rem; line-height: 1.5;">
                                "<?php echo htmlspecialchars($frase); ?>"
                            </p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-user text-white"></i>
                        </div>
                        <a href="<?php echo site_url('home_controller/logout'); ?>" class="text-white ms-1" style="text-decoration: none; font-weight: 500;">Logout</a>
                    </div>
                </div>

                <div class="row">
                    <!-- COLUNA ESQUERDA (POMODORO + METAS) -->
                    <div class="col-lg-5">
                        
                        <!-- POMODORO -->
                        <div class="card-custom pomodoro-container">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-black text-white px-2 py-1 small border border-secondary">MODO FOCO</span>
                                <i class="fa-solid fa-brain" style="color: var(--purple-light);"></i>
                            </div>
                            <div class="my-4">
                                <div class="timer-display mb-2" id="timer">25:00</div>
                                <p class="text-muted small" id="timer-status">Foco nos livros!</p>
                            </div>
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-purple px-4" id="btn-start"><i class="fa-solid fa-play me-1"></i> Iniciar</button>
                                <button class="btn btn-outline-light border-secondary text-white px-3" id="btn-reset"><i class="fa-solid fa-rotate-right"></i></button>
                            </div>
                        </div>

                        <!-- METAS DE HOJE (DINÂMICAS) -->
                        <div class="card-custom">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold m-0"><i class="fa-solid fa-bullseye me-2 text-purple" style="color: var(--purple-primary);"></i>Metas Recentes</h5>
                                <span class="badge bg-purple-muted text-purple-light border border-secondary">Top 2</span>
                            </div>
                            
                            <div class="meta-dinamica-container mb-3">
                                <?php if (!empty($recent_metas)): ?>
                                    <?php foreach ($recent_metas as $meta_recente): ?>
                                        <div class="mb-3 p-2 rounded" style="background-color: var(--purple-muted); border: 1px solid #23202e;">
                                            <div class="d-flex justify-content-between small mb-1">
                                                <span class="fw-medium text-white"><?= htmlspecialchars($meta_recente->title) ?></span>
                                                <span class="text-muted"><?= isset($meta_recente->tempo) ? (int)$meta_recente->tempo : 0 ?> min</span>
                                            </div>
                                            <div class="progress" style="height: 6px;">
                                                <!-- Barra simulada: preenche 100% se estiver concluída, caso contrário exibe 40% como padrão visual -->
                                                <div class="progress-bar" role="progressbar" style="width: <?= (isset($meta_recente->status) && $meta_recente->status == 'concluida') ? '100%' : '40%' ?>"></div>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mt-1">
                                                <small class="text-muted" style="font-size: 0.7rem;"><i class="fa-regular fa-calendar me-1"></i>Tipo: <?= ucfirst($meta_recente->tipo_meta) ?></small>
                                                <?php if(isset($meta_recente->status) && $meta_recente->status == 'concluida'): ?>
                                                    <span class="text-success" style="font-size: 0.75rem;"><i class="fa-solid fa-check-double me-1"></i>Feito</span>
                                                <?php else: ?>
                                                    <span class="text-warning" style="font-size: 0.75rem;"><i class="fa-solid fa-spinner fa-spin me-1"></i>Ativa</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-3 text-muted small">
                                        <p class="m-0">Nenhuma meta estipulada até o momento.</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <a href="<?php echo base_url('metas_controller'); ?>" class="btn btn-purple w-100 btn-sm py-2 text-decoration-none text-center d-block">
                                <i class="fa-solid fa-arrow-right me-1"></i> Gerenciar no Painel de Metas
                            </a>
                        </div>

                    </div>

                    <!-- COLUNA DIREITA (LISTA DE TAREFAS) -->
                    <div class="col-lg-7">
                        <div class="card-custom h-100">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold m-0"><i class="fa-solid fa-list-check me-2" style="color: var(--purple-primary);"></i>Lista de Tarefas</h5>
                                <span class="badge bg-purple-muted text-purple-light px-2 py-1 small"><?php echo count(array_filter($tasks, function($task) { return $task->status != 'concluida'; })); ?> pendentes</span>
                            </div>
                            
                            <?php 
                                echo form_open('home_controller/add');
                                echo "<div class='input-group mb-3'>";
                                echo form_input('task_name', set_value('task_name'), ['type' => 'text', 'class' => 'form-control bg-dark border-secondary text-white', 'placeholder' => 'Estudar Engenharia de Software...', 'required' => 'required']);
                                ?>
                                <select name="myselect" class="form-select">
                                    <option disabled selected <?php set_select('myselect', 'baixa') ?>>Prioridade</option>
                                    <option <?php echo set_select('myselect', 'alta'); ?> >Alta</option>
                                    <option <?php echo set_select('myselect', 'media'); ?> >Média</option>
                                    <option <?php echo set_select('myselect', 'baixa'); ?> >Baixa</option>
                                </select>
                                <?php
                                echo form_submit('add_task', 'Enviar', ['class' => 'btn btn-purple']);
                                echo "</div>";
                                echo form_close();
                            ?>

                           <div class="todo-list">
                            <?php if(!empty($tasks)): ?>
                                <?php foreach($tasks as $task): ?>
                                    <div class="todo-item" style="<?= $task->status == 'concluida' ? 'opacity: 0.5; border-left-color: #22c55e;' : '' ?>">
                                        <div class="form-check m-0 d-flex align-items-center">
                                            <input type="button" value="Concluir" class="btn btn-sm btn-success me-2" <?php echo $task->status == 'concluida' ? 'disabled' : '' ?> onclick="window.location.href='<?= site_url('home_controller/complete/' . $task->id); ?>'">
                                            <label class="form-check-label text-white <?= $task->status == 'concluida' ? 'text-decoration-line-through' : '' ?>" for="task_<?= $task->id; ?>">
                                                <?= htmlspecialchars($task->name); ?> 
                                            </label>
                                            <?php if($task->status == 'concluida'): ?>
                                                <a href="<?= site_url('home_controller/delete/' . $task->id); ?>" class="ms-3 text-danger" title="Excluir tarefa" onclick="return confirm('Tem certeza que deseja excluir esta tarefa?');">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                        <?php if(isset($task->priority)): ?>
                                            <?php 
                                                $badge_class = 'bg-secondary';
                                                if($task->priority == 'Alta') $badge_class = 'bg-danger';
                                                if($task->priority == 'Média') $badge_class = 'bg-warning';
                                            ?>
                                            <span class="badge <?= $badge_class; ?> bg-opacity-25 text-<?= str_replace('bg-', '', $badge_class); ?> small px-2 py-1" style="font-size: 0.75rem;">
                                                <?= $task->priority; ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-4 text-muted">
                                    <i class="fa-solid fa-star mb-2 d-block fs-4" style="color: var(--purple-light);"></i>
                                    <p class="small m-0">Nenhuma tarefa para hoje. To-do list limpa!</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let timer = document.getElementById('timer');
        let btnStart = document.getElementById('btn-start');
        let statusText = document.getElementById('timer-status');
        let isRunning = false;
        let interval;
        let timeLeft = 25 * 60; 

        function updateDisplay() {
            let minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;
            timer.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }

        btnStart.addEventListener('click', () => {
            if (isRunning) {
                clearInterval(interval);
                btnStart.innerHTML = '<i class="fa-solid fa-play me-1"></i> Iniciar';
                statusText.textContent = "Modo foco pausado.";
            } else {
                statusText.textContent = "Foco total nos estudos!";
                btnStart.innerHTML = '<i class="fa-solid fa-pause me-1"></i> Pausar';
                interval = setInterval(() => {
                    if (timeLeft > 0) {
                        timeLeft--;
                        updateDisplay();
                    } else {
                        clearInterval(interval);
                        statusText.textContent = "Hora de um descanso curto!";
                        alert("Pomodoro finalizado! Descanse 5 minutos.");
                    }
                }, 1000);
            }
            isRunning = !isRunning;
        });

        document.getElementById('btn-reset').addEventListener('click', () => {
            clearInterval(interval);
            isRunning = false;
            timeLeft = 25 * 60;
            updateDisplay();
            btnStart.innerHTML = '<i class="fa-solid fa-play me-1"></i> Iniciar';
            statusText.textContent = "Foco nos livros!";
        });
    </script>
</body>
</html>