<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="">
<head>
    <meta charset="UTF-8">
    <meta name="color-scheme" content="dark light">
    <title>RhSuite - Ferramentas para RH</title>
    <meta name="description" content="Ferramentas para RH">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= csrf_meta(); ?>
    <link rel="icon" href="<?= base_url('favicon.ico') ?>"/>
    <?= \Mihatori\CodeigniterVite\Vite::tags()['css'] ?>
    <?= $this->renderSection('styles') ?>
    <script>
        let theme = localStorage.getItem('rhsuite_theme');
        if (theme === null) {
            theme = window?.matchMedia('(prefers-color-scheme: dark)')?.matches ? 'dark' : 'light';
        }
        document.querySelector('html').setAttribute('data-bs-theme', theme);
    </script>
</head>
<body class="login-page" style="background-image: url(<?= base_url('images/Fundo_SGO_11.png') ?>)">
<div id="app">
    <div class="nav-item mt-3 p-2 dropdown end-0 position-fixed bg-default bg-opacity-50 rounded-start">
        <a role="button" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
           data-bs-toggle="dropdown" aria-expanded="false" title="Modo claro/escuro">
            <i class="h6 mb-0 fa fa-sun display-light"></i>
            <i class="h6 mb-0 fa fa-moon display-dark"></i>
            <i class="h6 mb-0 fa fa-circle-half-stroke display-auto"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end text-small text-light shadow" style="">
            <li>
                <a class="dropdown-item d-flex justify-content-between" href="javascript:void(0)"
                   role="button" onclick="toggleDarkMode('light')">
                                <span class="pe-2">
                                    <i class="fa fa-sun"></i> Modo claro
                                </span>
                    <i class="fa fa-check text-success visible-light"></i>
                </a>
            </li>
            <li>
                <a class="dropdown-item d-flex justify-content-between" href="javascript:void(0)"
                   role="button" onclick="toggleDarkMode('dark')">
                                <span class="pe-2">
                                    <i class="fa fa-moon"></i> Modo escuro
                                </span>
                    <i class="fa fa-check text-success visible-dark"></i>
                </a>
            </li>
            <li>
                <a class="dropdown-item d-flex justify-content-between" href="javascript:void(0)"
                   role="button" onclick="toggleDarkMode()">
                                <span class="pe-2">
                                    <i class="fa fa-circle-half-stroke"></i> Modo automático
                                </span>
                    <i class="fa fa-check text-success visible-auto"></i>
                </a>
            </li>
        </ul>
    </div>
    <div class="container">
        <?= $this->renderSection('content') ?>
        <?= $this->include('layout/scrollspy') ?>
        <?= $this->renderSection('modal') ?>
        <div id="toast-container" class="toast-container position-fixed top-0 end-0 p-3">
        </div>
    </div>
    <div id="backdrop">
        <div class="text-center loading">
            <div class="spinner-border" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
    </div>
</div>
<div id="toolbarContainer"></div>
<?= \Mihatori\CodeigniterVite\Vite::tags()['js'] ?>
<?= $this->renderSection('scripts') ?>
</body>
</html>