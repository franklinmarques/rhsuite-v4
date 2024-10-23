<nav class="header navbar fixed-top navbar-expand bg-dark-subtle clearfix bd-navbar">
    <div class="container-fluid">
            <span class="navbar-brand">
                <img src="<?= base_url(session('logomarca') ?? '') ?>" title="<?= session('nome_empresa') ?>"
                     alt="<?= session('nome_empresa') ?>">
            </span>

        <div class="collapse navbar-collapse bg-default" id="navbarNav">
            <ul class="navbar-nav w-100 align-items-center">
                <li class="nav-item mx-3">
                    <button id="btn_sidebar" data-toggle="dropdown"
                            class="sidebar-toggle-box btn btn-sm btn-light rounded-circle" title="Mostrar/ocultar menu">
                        <i class="fa fa-bars"></i></button>
                </li>
                <li class="nav-item mx-1 dropdown">
                    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
                       data-bs-toggle="dropdown" aria-expanded="false" title="<?= session('nome') ?? 'Usuário' ?>">
                        <!--                        <img src="-->
                        <?php //= 'https://github.com/mdo.png'//base_url('images/' . session('foto'))                           ?><!--"-->
                        <!--                             alt="" width="32" height="32" class="rounded-circle me-2">-->
                        <img src="<?= base_url(session('foto') ?? '') ?>" width="32" height="32"
                             class="rounded-circle me-2" alt="">
                        <span class="text-truncate"><?= session('nome') ?? 'Usuário' ?></span>
                    </a>
                    <ul class="dropdown-menu text-small text-light shadow" style="">
                        <li><a class="dropdown-item" href="<?= url_to('meu_perfil') ?>"><i
                                        class="fa fa-circle-user"></i> Meu perfil</a></li>
                        <li><a class="dropdown-item" href="javascript:void" role="button" data-bs-toggle="modal"
                               data-bs-target="#modal_contato"><i class="fa fa-envelope"></i> Fale conosco</a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="<?= url_to('logout') ?>"><i class="fa fa-power-off"></i>
                                Desconectar</a></li>
                    </ul>
                </li>
                <li class="nav-item ms-auto me-3 dropdown float-end">
                    <a role="button" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
                       data-bs-toggle="dropdown" aria-expanded="false" title="Modo claro/escuro">
                        <i class="h4 mb-0 fa fa-sun display-light"></i>
                        <i class="h4 mb-0 fa fa-moon display-dark"></i>
                        <i class="h4 mb-0 fa fa-circle-half-stroke display-auto"></i>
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
                </li>
            </ul>
        </div>
    </div>
</nav>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_contato" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header justify-content-center">
                <img src="<?= base_url('assets/img/logorhsuite.jpg') ?>" alt="Logo">
            </div>
            <div class="modal-body">
                <p>Para contatar o administrador da plataforma, por gentileza enviar e-mail para <a
                            href="mailto:<?= env('app.mail.contact') ?>"><?= env('app.mail.contact') ?></a>.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Ok</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
