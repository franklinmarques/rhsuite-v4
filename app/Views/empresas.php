<?php

use App\Enums\UsuarioEmpresaStatusEnum;

?>
<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Empresas']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Empresas</span>
        <span class="tools d-flex ms-auto">
                <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
            </span>
    </header>
    <div class="card-body">
        <div class="tab-pane show active" id="nav_office" role="tabpanel" aria-labelledby="nav_office-tab"
             tabindex="0">
            <div class="row-cols-auto mb-5">
                <a class="btn btn-sm btn-default" href="<?= url_to('empresas.new') ?>">
                    <i class="fa fa-plus"></i> Nova empresa
                </a>
            </div>
            <div class="table-responsive">
                <table id="table_empresas" class="table table-striped table-sm align-middle mt-3 w-100">
                    <thead>
                    <tr>
                        <th scope="col">Nome</th>
                        <th scope="col">E-mail</th>
                        <th scope="col" class="text-nowrap">Situação ativa</th>
                        <th scope="col" class="text-center">Ações</th>
                    </tr>
                    </thead>
                    <tbody class="table-group-divider align-top"></tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    const tableEmpresas = new DataTable('#table_empresas', {
        processing: true,
        serverSide: true,
        order: [[0, 'asc']],
        ajax: {
            url: '<?= url_to('empresas.list') ?>',
            type: 'POST'
        },
        columnDefs: [
            {
                name: 'nome',
                targets: 0
            },
            {
                name: 'email',
                targets: 1
            },
            {
                name: 'status',
                type: 'html',
                width: '20%',
                className: 'text-center pe-3',
                render: (td) => {
                    if (td === '<?= UsuarioEmpresaStatusEnum::ATIVO->value ?>') {
                        return '<i class="fa fa-check text-success"></i>';
                    }
                    if (td === '<?= UsuarioEmpresaStatusEnum::BLOQUEADO->value ?>') {
                        return '<i class="fa fa-times text-danger"></i>';
                    }
                    return null;
                },
                targets: 2
            },
            {
                type: 'string',
                width: '40%',
                targets: [0, 1]
            },
            {
                type: 'html',
                className: 'text-nowrap',
                targets: -1,
                orderable: false,
                searchable: false
            }
        ]
    });

    window.deleteEmpresa = (url, label) => {
        confirmDeletion('Deseja excluir "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableEmpresas.draw();
                }
            });
        })
    };
</script>
<?= $this->endSection() ?>
