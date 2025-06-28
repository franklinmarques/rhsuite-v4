<?php

use Mihatori\CodeigniterVite\Vite;

?>
<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="">
<head>
    <meta charset="UTF-8">
    <meta name="color-scheme" content="dark light">
    <title>RhSuite | <?= service('menu')->getTitle() ?></title>
    <meta name="description" content="Ferramentas para RH">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= csrf_meta(); ?>
    <link rel="icon" href="<?= base_url('favicon.ico') ?>"/>
    <?= Vite::tags()['css'] ?>
    <?= $this->renderSection('styles') ?>
    <script>
        let theme = localStorage.getItem('rhsuite_theme');
        if (theme === null) {
            theme = window?.matchMedia('(prefers-color-scheme: dark)')?.matches ? 'dark' : 'light';
        }
        document.querySelector('html').setAttribute('data-bs-theme', theme);
    </script>
</head>
<body>
<div id="app">
    <section id="container-fluid">
        <?= $this->include('layout/navbar') ?>
        <?= $this->include('layout/sidebar') ?>
        <section id="main-content">
            <section class="wrapper">
                <div data-simplebar class="content-body">
                    <?= $this->renderSection('content') ?>
                    <?= $this->include('layout/scrollspy') ?>
                </div>
            </section>
            <div id="toast-container" class="toast-container position-fixed top-0 mt-4 mt-md-5 end-0 p-3"></div>
        </section>
        <?= $this->renderSection('modal') ?>
        <form id="form_csrf">
            <?= csrf_field() ?>
        </form>
    </section>
    <?= $this->include('layout/loading') ?>
</div>
<div id="toolbarContainer"></div>
<script>
    let sidebar = localStorage.getItem('rhsuite_sidebar');
    if (sidebar === null) {
        sidebar = document.getElementById('sidebar').classList.contains('hide-left-bar') ? 'hidden' : 'visible';
        localStorage.setItem('rhsuite_sidebar', sidebar);
    }
    if (sidebar === 'hidden') {
        document.getElementById('sidebar').classList.add('hide-left-bar');
        document.getElementById('main-content').classList.add('merge-left');
    }
    document.addEventListener('alpine:init', () => {
        Alpine.store('darkMode', {
            on: false, toggle() {
                this.on = !this.on
            }
        });
        Alpine.store('sidebar', {
            on: false, toggle() {
                this.on = !this.on
            }
        });
        Alpine.store('navbar', {
            init() {
                this.nome = '<?= session('nome') ?? 'Usuário' ?>';
                this.nomeEmpresa = '<?= session('nome_empresa') ?>';
                this.foto = '<?= base_url(session('foto')) ?? '' ?>';
                this.logomarca = '<?= base_url(session('logomarca')) ?>';
            }
        });
        Alpine.store('saveMethod', 'add');
    })
</script>
<?= Vite::tags()['js'] ?>
<?= $this->renderSection('scripts') ?>
</body>
</html>