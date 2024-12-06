<?php

use App\Cells\FileinputCell;
use App\Entities\RecrutamentoUsuarioEntity;
use App\Enums\GeneroEnum;
use App\Enums\RecutamentoUsuario\EstadoCivilEnum;
use App\Enums\RecutamentoUsuario\NivelAcessoEnum;
use App\Enums\RecutamentoUsuario\StatusEnum;

/**
 * @var RecrutamentoUsuarioEntity $candidato
 * @var array $status
 * @var array $niveisDeAcesso
 * @var array $estados
 * @var array $cidades
 * @var array $escolaridades
 * @var array $deficiencias
 * @var array $fontesDeContratacao
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['active' => 'Cadastro de Candidato']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <header class="card-header text-bg-default d-flex align-items-center">
        <span><i class="<?= service('menu')->activeIcon ?>"></i> Novo Candidato</span>
        <span class="tools d-flex ms-auto">
             <a href="#" class="disabled"><i class="fa fa-question-circle"></i></a>
        </span>
    </header>
    <div class="card-body">
        <div class="row">
            <div class="col mb-3">
                <img src="https://www.rhsuite.com.br/ame/assets/images/recrusel.jpg" width="100%" height="auto" alt="">
            </div>
        </div>
        <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane"
                        type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Dados cadastrais
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="formacao-tab" data-bs-toggle="tab" data-bs-target="#formacao-tab-pane"
                        type="button" role="tab" aria-controls="formacao-tab-pane" aria-selected="false">Formação
                    acadêmica
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="historico-tab" data-bs-toggle="tab" data-bs-target="#historico-tab-pane"
                        type="button" role="tab" aria-controls="historico-tab-pane" aria-selected="false">Histórico
                    profissional
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="curriculo-tab" data-bs-toggle="tab" data-bs-target="#curriculo-tab-pane"
                        type="button" role="tab" aria-controls="curriculo-tab-pane" aria-selected="false">Currículo
                </button>
            </li>
        </ul>

        <div class="tab-content" id="myTabContent">
            <div class="tab-pane show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab"
                 tabindex="0">
                <?= form_open('meu-perfil', ['id' => 'form_home', 'data-aviso' => 'alert', 'class' => 'form-horizontal ajax-upload'], ['id' => "$candidato->id"]); ?>
                <?= csrf_field(); ?>
                <input type="hidden" name="senha"/>
                <fieldset>
                    <legend class="text-primary"><h4>Campos obrigatórios</h4></legend>
                    <div class="mb-3 row">
                        <label for="foto" class="col-sm-2 col-form-label d-flex justify-content-end">Foto</label>
                        <div class="col">
                            <?= view_cell(FileinputCell::class, ['name' => 'foto', 'type' => 'image', 'path' => $candidato->foto?->getClientPath()]); ?>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="nome" class="col-sm-2 col-form-label d-flex justify-content-end">Nome&nbsp;</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="nome" name="nome"
                                   value="<?= $candidato->nome ?>" required>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="data_nascimento" class="col-sm-2 col-form-label d-flex justify-content-end">Data de
                            nascimento</label>
                        <div class="col-2">
                            <input type="text" class="form-control text-center flatpickr" id="data_nascimento"
                                   name="data_nascimento" value="<?= $candidato->data_nascimento ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                        <label for="sexo" class="col-sm-1 col-form-label d-flex justify-content-end">Sexo</label>
                        <div class="col-auto">
                            <?= form_dropdown('sexo', GeneroEnum::dropdown(), $candidato->sexo, 'id="sexo" class="form-select"') ?>
                            <div class="invalid-feedback"></div>
                        </div>
                        <label for="data_nascimento" class="col-2 col-form-label d-flex justify-content-end">Estado
                            civil</label>
                        <div class="col-auto">
                            <?= form_dropdown('estado_civil', EstadoCivilEnum::dropdown(), $candidato->estado_civil, 'id="estado_civil" class="form-select"') ?>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="telefone"
                               class="col-sm-2 col-form-label d-flex justify-content-end">Telefone&nbsp;</label>
                        <div class="col">
                            <input type="text" class="form-control" id="telefone" name="telefone"
                                   value="<?= $candidato->telefone ?>" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <label for="email" class="col-sm-1 col-form-label d-flex justify-content-end">E-mail</label>
                        <div class="col">
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= $candidato->email ?>" placeholder="Ex.: nome@exemplo.com">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-warning" onclick="editSenha();"><i
                                        class="fa fa-lock"></i> Editar senha
                            </button>
                        </div>
                    </div>
                    <?php if ($candidato->id): ?>
                        <div class="mb-3 row">
                            <label for="data_inscricao" class="col-sm-2 col-form-label d-flex justify-content-end">Data/hora
                                de inscrição</label>
                            <div class="col-2">
                                <input type="text" class="form-control text-center flatpickr_2" id="data_inscricao"
                                       name="data_inscricao" value="<?= $candidato->data_inscricao ?>">
                                <div class="invalid-feedback"></div>
                            </div>
                            <label for="data_edicao" class="col-2 col-form-label d-flex justify-content-end">Data/hora
                                de atualização</label>
                            <div class="col-2">
                                <input type="text" class="form-control text-center flatpickr_2" id="data_edicao"
                                       name="data_edicao" value="<?= $candidato->data_edicao ?>">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </fieldset>
                <fieldset>
                    <legend class="text-primary"><h4>Campos complementares</h4></legend>
                    <div class="mb-3 row">
                        <label for="nome_mae" class="col-sm-2 col-form-label d-flex justify-content-end">Nome da
                            mãe</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="nome_mae" name="nome_mae"
                                   value="<?= $candidato->nome_mae ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="nome_pai" class="col-sm-2 col-form-label d-flex justify-content-end">Nome do
                            pai</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="nome_pai" name="nome_pai"
                                   value="<?= $candidato->nome_pai ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="status" class="col-2 col-form-label d-flex justify-content-end">Status&nbsp;</label>
                        <div class="col-auto">
                            <?= form_dropdown('status', StatusEnum::dropdown(), $candidato->status, 'id="status" class="form-select" required') ?>
                            <div class="invalid-feedback"></div>
                        </div>
                        <label for="nivel_acesso" class="col-2 col-form-label d-flex justify-content-end">Nível de
                            acesso&nbsp;</label>
                        <div class="col-auto">
                            <?= form_dropdown('nivel_acesso', NivelAcessoEnum::dropdown(), $candidato->nivel_acesso, 'id="nivel_acesso" class="form-select" required') ?>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="rg" class="col-sm-2 col-form-label d-flex justify-content-end">RG</label>
                        <div class="col-2">
                            <input type="text" class="form-control" id="rg" name="rg" value="<?= $candidato->rg ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                        <label for="rg_orgao_emissor" class="col-2 col-form-label d-flex justify-content-end">Órgão
                            emissor do RG</label>
                        <div class="col">
                            <input type="text" class="form-control" id="rg_orgao_emissor" name="rg_orgao_emissor"
                                   value="<?= $candidato->rg_orgao_emissor ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                        <label for="rg_data_emissao" class="col-2 col-form-label d-flex justify-content-end">Data de
                            emissão do RG</label>
                        <div class="col-2">
                            <input type="text" class="form-control text-center flatpickr" id="rg_data_emissao"
                                   name="rg_data_emissao" value="<?= $candidato->rg_data_emissao ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="cpf" class="col-sm-2 col-form-label d-flex justify-content-end">CPF</label>
                        <div class="col-2">
                            <input type="text" class="form-control" id="cpf" name="cpf" value="<?= $candidato->cpf ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                        <label for="pis" class="col-1 col-form-label d-flex justify-content-end">PIS</label>
                        <div class="col-2">
                            <input type="text" class="form-control" id="pis" name="pis" value="<?= $candidato->pis ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                        <label for="cep" class="col-1 col-form-label d-flex justify-content-end">CEP</label>
                        <div class="col">
                            <div class="input-group">
                                <input type="text" class="form-control" id="cep" name="cep"
                                       value="<?= $candidato->cep ?>" aria-describedby="cep-addon">
                                <button class="btn btn-secondary" type="button" id="cep-addon" onclick="consultarCep()">
                                    <i
                                            class="fa fa-search"></i> Consultar CEP
                                </button>
                            </div>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="logradouro"
                               class="col-sm-2 col-form-label d-flex justify-content-end">Logradouro</label>
                        <div class="col">
                            <input type="text" class="form-control" id="logradouro" name="logradouro"
                                   value="<?= $candidato->logradouro ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                        <label for="numero" class="col-1 col-form-label d-flex justify-content-end">Número</label>
                        <div class="col-2">
                            <input type="text" class="form-control" id="numero" name="numero"
                                   value="<?= $candidato->numero ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="complemento"
                               class="col-sm-2 col-form-label d-flex justify-content-end">Complemento</label>
                        <div class="col">
                            <input type="text" class="form-control" id="complemento" name="complemento"
                                   value="<?= $candidato->complemento ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                        <label for="bairro" class="col-sm-1 col-form-label d-flex justify-content-end">Bairro</label>
                        <div class="col">
                            <input type="text" class="form-control" id="bairro" name="bairro"
                                   value="<?= $candidato->bairro ?>">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="estado" class="col-sm-2 col-form-label d-flex justify-content-end">Estado</label>
                        <div class="col-auto">
                            <?= form_dropdown('estado', $estados, $candidato->estado, 'id="estado" class="form-select" onchange="atualizarCidades()"') ?>
                            <div class="invalid-feedback"></div>
                        </div>
                        <label for="cidade" class="col-1 col-form-label d-flex justify-content-end">Cidade</label>
                        <div class="col">
                            <?= form_dropdown('cidade', $cidades, $candidato->cidade, 'id="cidade" class="form-select"') ?>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="escolaridade" class="col-sm-2 col-form-label d-flex justify-content-end">Escolaridade</label>
                        <div class="col-auto">
                            <?= form_dropdown('escolaridade', $escolaridades, $candidato->escolaridade, 'id="escolaridade" class="form-select"') ?>
                            <div class="invalid-feedback"></div>
                        </div>
                        <label for="deficiencia"
                               class="col-sm-1 col-form-label d-flex justify-content-end">Deficiência</label>
                        <div class="col-auto">
                            <?= form_dropdown('deficiencia', $deficiencias, $candidato->deficiencia, 'id="deficiencia" class="form-select"') ?>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="fonte_contratacao" class="col-sm-2 col-form-label d-flex justify-content-end">Fonte
                            de contratação</label>
                        <div class="col-auto">
                            <?= form_dropdown('fonte_contratacao', $fontesDeContratacao, $candidato->fonte_contratacao, 'id="fonte_contratacao" class="form-select"') ?>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </fieldset>
                <?php if ($candidato->id): ?>
                    <fieldset>
                        <legend class="text-primary"><h4>Profissões</h4></legend>
                        <div class="mb-3 row">
                            <label for="profissao_cargo_funcao_1"
                                   class="col-sm-2 col-form-label d-flex justify-content-end">Profissão 1</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="profissao_cargo_funcao_1"
                                       name="profissao_cargo_funcao_1" placeholder="Profissão/cargo/função"
                                       value="<?= $candidato->profissao_cargo_funcao_1 ?>">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="profissao_cargo_funcao_2"
                                   class="col-sm-2 col-form-label d-flex justify-content-end">Profissão 2</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="profissao_cargo_funcao_2"
                                       name="profissao_cargo_funcao_2" placeholder="Profissão/cargo/função"
                                       value="<?= $candidato->profissao_cargo_funcao_2 ?>">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </fieldset>
                <?php endif; ?>
                <div class="mb-3 row">
                    <div class="col-sm-3 offset-2">
                        <button name="submit" class="btn btn-success"><i class="fa fa-save"></i> Salvar</button>
                    </div>
                </div>
                <?= form_close(); ?>
            </div>

            <div class="tab-pane" id="formacao-tab-pane" role="tabpanel" aria-labelledby="formacao-tab" tabindex="0">
                <div class="row"></div>
            </div>

            <div class="tab-pane" id="historico-tab-pane" role="tabpanel" aria-labelledby="historico-tab" tabindex="0">
                <div class="row"></div>
            </div>

            <div class="tab-pane" id="curriculo-tab-pane" role="tabpanel" aria-labelledby="curriculo-tab" tabindex="0">
                <div class="row"></div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('modal') ?>
<div class="modal fade" id="modal_senha" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title w-100">Editar senha</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_senha" class="row">
                    <div class="col-12 mb-3">
                        <label for="nova_senha" class="form-label">Nova senha</label>
                        <div class="input-group">
                            <input type="text" name="nova_senha" class="form-control new-password" id="nova_senha"
                                   aria-describedby="nova_senha-addon" required>
                            <button class="input-group-text px-1" type="button" id="nova_senha-addon">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="confirmacao_nova_senha" class="form-label">Confirmação da nova senha</label>
                        <div class="input-group">
                            <input type="text" name="confirmacao_nova_senha" class="form-control new-password"
                                   id="confirmacao_nova_senha" aria-describedby="confirmacao_nova_senha-addon" required>
                            <button class="input-group-text px-1" type="button" id="confirmacao_nova_senha-addon">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveSenha" onclick="saveSenha()">
                    Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">

    const fp = flatpickr('.flatpickr', {
        altFormat: 'd/m/Y',
        dateFormat: 'Y-m-d',
        altInput: true,
    });
    const fp2 = flatpickr('.flatpickr_2', {
        altFormat: 'd/m/Y H:i',
        dateFormat: 'Y-m-d H:i',
        altInput: true,
        enableTime: true
    });

    const modalSenha = new bootstrap.Modal('#modal_senha');

    window.editSenha = () => {
        $('#form_senha')[0].reset();
        $('#form_senha [name="id"]').val('');
        clearErrors('#form_senha');
        modalSenha.show();
    };

    const modalSenhaElement = document.getElementById('modal_senha')

    modalSenhaElement.addEventListener('hidden.bs.modal', () => {
        $('.input-group:has(input) button').each((e, v) => {
            const input = $(v).parents('.input-group').find('input')[0];
            if (!input.className.includes('new-password')) {
                input.className = 'form-control new-password';
                v.innerHTML = '<i class="fa fa-eye">';
            }
        });
    });

    window.consultarCep = () => {
        const cep = $('#cep').val();
        if (cep === '') {
            return false;
        }
        $.ajax({
            url: '<?= url_to('banco_de_candidatos.consultar_cep') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                cep: cep
            },
            success: json => {
                $('#logradouro').val(json.logradouro);
                $('#complemento').val(json.complemento);
                $('#bairro').val(json.bairro);
                $('#estado').val(json.estado);
                $('#numero').val(json.numero);
                $('#cidade').html($(json.cidades).html());
            },
            error: event => {
                console.log(event);
                showErrors('#form_home', event);
            }
        });
    }

    window.atualizarCidades = () => {
        $.ajax({
            url: '<?= url_to('banco_de_candidatos.atualizar_cidades') ?>',
            type: 'GET',
            dataType: 'json',
            data: {
                estado: $('#estado').val()
            },
            success: json => {
                $('#cidade').html($(json.cidades).html());
            }
        });
    }

    window.saveSenha = () => {
        if (!formValidate('#form_senha')) {
            return false;
        }
        $.ajax({
            url: '<?= url_to('banco_de_candidatos.save_senha', $candidato->id) ?>',
            type: 'POST',
            dataType: 'json',
            data: $('#form_senha').serialize(),
            success: json => {
                toastSuccess(json?.message);
                modalSenha.hide();
                $('#senha').val($('#nova_senha').val());
            },
            error: event => {
                showErrors('#form_senha', event);
            }
        });
    };

</script>
<?= $this->endSection() ?>
