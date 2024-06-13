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
<body>
<div id="app">
    <section id="container-fluid">
        <?= $this->include('layout/navbar') ?>
        <?= $this->include('layout/sidebar') ?>
        <section id="main-content">
            <section class="wrapper">
                <div data-simplebar class="content-body">
                    <?= $this->renderSection('content') ?>
                    <div id="toast-container" class="toast-container position-fixed top-0 mt-4 mt-md-5 end-0 p-3">
                    </div>
                    <?= $this->include('layout/scrollspy') ?>
            </section>
        </section>
        <?= $this->include('layout/modal_login') ?>
        <?= $this->renderSection('modal') ?>
    </section>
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