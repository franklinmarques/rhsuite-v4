<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="fa fa-wrench"></i> <?= service('menu')->getTitle() ?? 'Página em manutenção' ?></span>
    </header>
    <div class="card-body">
        <div class="row justify-content-md-center align-items-center">
            <div class="col">
                <img src="<?= base_url('images/manutencao.jpg'); ?>" class="img-responsive" alt="">
            </div>
            <div class="col">
                <h1 class="mb-5">Página em manutenção</h1>
                <p style="font-size: 1.4rem; margin-bottom: 4rem;">
                    Este módulo se encontra desabilitado.<br/>
                    Para mais informações sobre o mesmo, utilize o
                    <a role="button" href="#" data-bs-toggle="modal" data-bs-target="#modal_contato">
                        Fale Conosco
                    </a>
                    ou envie uma mensagem para
                    <a href="mailto:<?= env('app.mail.contact') ?>"><?= env('app.mail.contact') ?></a>
                </p>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
