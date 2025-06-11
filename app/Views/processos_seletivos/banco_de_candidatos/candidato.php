<?php

use App\Cells\FileinputCell;
use App\Entities\RecrutamentoExperienciaProfissionalEntity;
use App\Entities\RecrutamentoFormacaoAcademicaEntity;
use App\Entities\RecrutamentoObjetivoProfissionalEntity;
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
 * @var RecrutamentoFormacaoAcademicaEntity $formacaoAcademicaPrimario
 * @var RecrutamentoFormacaoAcademicaEntity[] $formacoesAcademicasEnsinoMedio
 * @var RecrutamentoFormacaoAcademicaEntity[] $formacoesAcademicasGraduacao
 * @var RecrutamentoFormacaoAcademicaEntity[] $formacoesAcademicasPosGraduacao
 * @var RecrutamentoFormacaoAcademicaEntity[] $formacoesAcademicasMestrado
 * @var RecrutamentoExperienciaProfissionalEntity[] $historicosProfissionais
 * @var RecrutamentoObjetivoProfissionalEntity $objetivosProfissionais
 */
?>

<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', [
    'items' => ['banco_de_candidatos' => 'Banco de Candidatos'],
    'active' => 'Cadastro de Candidato'
]) ?>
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
        <?php if ($candidato->id): ?>
            <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane"
                            type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Dados pessoais
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="formacao-tab" data-bs-toggle="tab" data-bs-target="#formacao-tab-pane"
                            type="button" role="tab" aria-controls="formacao-tab-pane" aria-selected="false">Formação
                        acadêmica
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="historico-tab" data-bs-toggle="tab"
                            data-bs-target="#historico-tab-pane" type="button" role="tab"
                            aria-controls="historico-tab-pane" aria-selected="false">Histórico profissional
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="objetivos-tab" data-bs-toggle="tab"
                            data-bs-target="#objetivos-tab-pane" type="button" role="tab"
                            aria-controls="objetivos-tab-pane" aria-selected="false">Objetivos profissionais
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="documentos-tab" data-bs-toggle="tab"
                            data-bs-target="#documentos-tab-pane" type="button" role="tab"
                            aria-controls="documentos-tab-pane" aria-selected="false">Documentos
                    </button>
                </li>
            </ul>
        <?php endif; ?>

        <div class="tab-content" id="myTabContent">
            <div class="tab-pane show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab"
                 tabindex="0">
                <?= form_open('meu-perfil', ['id' => 'form_home', 'class' => 'form-horizontal'], ['id' => "$candidato->id"]); ?>
                <?= csrf_field(); ?>
                <input type="hidden" name="senha"/>
                <div class="row">
                    <div class="col text-end">
                        <button type="button" class="btn btn-sm btn-success" onclick="saveDadosPessoais()">
                            <i class="fa fa-save"></i> Salvar
                        </button>
                    </div>
                </div>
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

            <?php if ($candidato->id): ?>
                <div class="tab-pane" id="formacao-tab-pane" role="tabpanel" aria-labelledby="formacao-tab"
                     tabindex="0">
                    <div class="alert alert-info" role="alert">
                        <i class="fa fa-exclamation-circle"></i> O nível cujo nome da instituição estiver em branco será
                        removido do cadastro.
                    </div>
                    <?= form_open('formacao', ['id' => 'form_formacao_academica', 'class' => 'form-horizontal'], ['id' => "$candidato->id"]); ?>
                    <?= csrf_field(); ?>
                    <div class="row">
                        <div class="col text-end">
                            <button type="button" class="btn btn-sm btn-success" onclick="saveFormacaoAcademica()">
                                <i class="fa fa-save"></i> Salvar
                            </button>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="escolaridade_atual" class="col-auto col-form-label d-flex justify-content-end">Nível
                            de
                            escolaridade mais elevado</label>
                        <div class="col-auto">
                            <?= form_dropdown('escolaridade', $escolaridades, $candidato->escolaridade, 'id="escolaridade_atual" class="form-select"') ?>
                            <div class="help-block text-muted"><em>Níveis superiores ao valor deste campo não serão
                                    considerados.</em></div>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <fieldset>
                        <legend class="text-primary"><h4>Ensino Fundamental</h4></legend>
                        <div class="row mb-3">
                            <label for="instituicao_0" class="col-2 col-form-label text-end">Instituição</label>
                            <div class="col-6">
                                <input id="instituicao_0" name="instituicao[0]" type="text" class="form-control"
                                       value="<?= $formacaoAcademicaPrimario->instituicao ?>" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            <label for="ano_conclusao_0" class="col-auto col-form-label">Ano de conclusão</label>
                            <div class="col-1">
                                <input id="ano_conclusao_0" name="ano_conclusao[0]" type="text"
                                       class="form-control" value="<?= $formacaoAcademicaPrimario->ano_conclusao ?>">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="col-auto align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="concluido_0"
                                           name="concluido[0]"<?= $formacaoAcademicaPrimario->concluido ? ' checked' : '' ?>>
                                    <label class="form-check-label" for="concluido_0">
                                        Concluído
                                    </label>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend class="text-primary"><h4>Ensino Médio</h4></legend>
                        <?php foreach ($formacoesAcademicasEnsinoMedio as $i => $formacaoAcademicaEnsinoMedio): ?>
                            <?php $i += 1 ?>
                            <hr>
                            <input type="hidden" name="id[<?= $i ?>]" value="<?= $formacaoAcademicaEnsinoMedio->id ?>">
                            <div class="row mb-3">
                                <label for="curso_<?= $i ?>"
                                       class="col-2 col-form-label text-end">Curso <?= $i ?></label>
                                <div class="col-6">
                                    <input id="curso_<?= $i ?>" name="curso[<?= $i ?>]" type="text"
                                           class="form-control" value="<?= $formacaoAcademicaEnsinoMedio->curso ?>">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <label class="col-auto col-form-label">Tipo</label>
                                <div class="col-auto">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="tipo[<?= $i ?>]"
                                               id="tipo_<?= $i ?>_N"
                                               value="N"<?= $formacaoAcademicaEnsinoMedio->tipo == 'N' ? ' checked' : '' ?>>
                                        <label class="form-check-label" for="tipo_<?= $i ?>_N">Normal</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="tipo[<?= $i ?>]"
                                               id="tipo_<?= $i ?>_T"
                                               value="T"<?= $formacaoAcademicaEnsinoMedio->tipo == 'T' ? ' checked' : '' ?>>
                                        <label class="form-check-label" for="tipo_<?= $i ?>_T">Técnico</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="instituicao_<?= $i ?>"
                                       class="col-2 col-form-label text-end">Instituição</label>
                                <div class="col-6">
                                    <input id="instituicao_<?= $i ?>" name="instituicao[<?= $i ?>]" type="text"
                                           class="form-control"
                                           value="<?= $formacaoAcademicaEnsinoMedio->instituicao ?>" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <label for="ano_conclusao_<?= $i ?>" class="col-auto col-form-label">Ano de
                                    conclusão</label>
                                <div class="col-1">
                                    <input id="ano_conclusao_<?= $i ?>" name="ano_conclusao[<?= $i ?>]" type="text"
                                           class="form-control"
                                           value="<?= $formacaoAcademicaEnsinoMedio->ano_conclusao ?>">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </fieldset>
                    <fieldset>
                        <legend class="text-primary"><h4>Graduação</h4></legend>
                        <?php foreach ($formacoesAcademicasGraduacao as $i => $formacaoAcademicaGraduacao): ?>
                            <?php $i += 4 ?>
                            <hr>
                            <input type="hidden" name="id[<?= $i ?>]" value="<?= $formacaoAcademicaGraduacao->id ?>">
                            <div class="row mb-3">
                                <label for="curso_<?= $i ?>"
                                       class="col-2 col-form-label text-end">Curso <?= $i - 3 ?></label>
                                <div class="col-6">
                                    <input id="curso_<?= $i ?>" name="curso[<?= $i ?>]" type="text"
                                           class="form-control" value="<?= $formacaoAcademicaGraduacao->curso ?>">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <label class="col-auto col-form-label">Tipo</label>
                                <div class="col-auto">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="tipo[<?= $i ?>]"
                                               id="tipo_<?= $i ?>_N"
                                               value="B"<?= $formacaoAcademicaGraduacao->tipo == 'B' ? ' checked' : '' ?>>
                                        <label class="form-check-label" for="tipo_<?= $i ?>_B">Bacharel</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="tipo[<?= $i ?>]"
                                               id="tipo_<?= $i ?>_T"
                                               value="T"<?= $formacaoAcademicaGraduacao->tipo == 'T' ? ' checked' : '' ?>>
                                        <label class="form-check-label" for="tipo_<?= $i ?>_T">Tecnólogo</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="instituicao_<?= $i ?>"
                                       class="col-2 col-form-label text-end">Instituição</label>
                                <div class="col-6">
                                    <input id="instituicao_<?= $i ?>" name="instituicao[<?= $i ?>]" type="text"
                                           class="form-control" value="<?= $formacaoAcademicaGraduacao->instituicao ?>"
                                           required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <label for="ano_conclusao_<?= $i ?>" class="col-auto col-form-label">Ano de
                                    conclusão</label>
                                <div class="col-1">
                                    <input id="ano_conclusao_<?= $i ?>" name="ano_conclusao[<?= $i ?>]" type="text"
                                           class="form-control"
                                           value="<?= $formacaoAcademicaGraduacao->ano_conclusao ?>">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </fieldset>
                    <fieldset>
                        <legend class="text-primary"><h4>Pós-Graduação</h4></legend>
                        <?php foreach ($formacoesAcademicasPosGraduacao as $i => $formacaoAcademicaPosGraduacao): ?>
                            <?php $i += 10 ?>
                            <hr>
                            <input type="hidden" name="id[<?= $i ?>]" value="<?= $formacaoAcademicaPosGraduacao->id ?>">
                            <div class="row mb-3">
                                <label for="curso_<?= $i ?>"
                                       class="col-2 col-form-label text-end">Curso <?= $i - 9 ?></label>
                                <div class="col-6">
                                    <input id="curso_<?= $i ?>" name="curso[<?= $i ?>]" type="text"
                                           class="form-control" value="<?= $formacaoAcademicaPosGraduacao->curso ?>">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <label for="ano_conclusao_<?= $i ?>" class="col-auto col-form-label">Ano de
                                    conclusão</label>
                                <div class="col-1">
                                    <input id="ano_conclusao_<?= $i ?>" name="ano_conclusao[<?= $i ?>]" type="text"
                                           class="form-control"
                                           value="<?= $formacaoAcademicaPosGraduacao->ano_conclusao ?>">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="instituicao_<?= $i ?>"
                                       class="col-2 col-form-label text-end">Instituição</label>
                                <div class="col-6">
                                    <input id="instituicao_<?= $i ?>" name="instituicao[<?= $i ?>]" type="text"
                                           class="form-control"
                                           value="<?= $formacaoAcademicaPosGraduacao->instituicao ?>" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </fieldset>
                    <fieldset>
                        <legend class="text-primary"><h4>Mestrado</h4></legend>
                        <?php foreach ($formacoesAcademicasMestrado as $i => $formacaoAcademicaMestrado): ?>
                            <?php $i += 13 ?>
                            <hr>
                            <input type="hidden" name="id[<?= $i ?>]" value="<?= $formacaoAcademicaMestrado->id ?>">
                            <div class="row mb-3">
                                <label for="curso_<?= $i ?>"
                                       class="col-2 col-form-label text-end">Curso <?= $i - 12 ?></label>
                                <div class="col-6">
                                    <input id="curso_<?= $i ?>" name="curso[<?= $i ?>]" type="text"
                                           class="form-control" value="<?= $formacaoAcademicaMestrado->curso ?>">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <label for="ano_conclusao_<?= $i ?>" class="col-auto col-form-label">Ano de
                                    conclusão</label>
                                <div class="col-1">
                                    <input id="ano_conclusao_<?= $i ?>" name="ano_conclusao[<?= $i ?>]" type="text"
                                           class="form-control"
                                           value="<?= $formacaoAcademicaMestrado->ano_conclusao ?>">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="instituicao_<?= $i ?>"
                                       class="col-2 col-form-label text-end">Instituição</label>
                                <div class="col-6">
                                    <input id="instituicao_<?= $i ?>" name="instituicao[<?= $i ?>]" type="text"
                                           class="form-control" value="<?= $formacaoAcademicaMestrado->instituicao ?>"
                                           required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </fieldset>
                    <?= form_close(); ?>
                </div>

                <div class="tab-pane" id="historico-tab-pane" role="tabpanel" aria-labelledby="historico-tab"
                     tabindex="0">
                    <div class="alert alert-info" role="alert">
                        <i class="fa fa-exclamation-circle"></i> O grupo cujo nome da empresa estiver em branco será
                        removido do cadastro.
                    </div>
                    <?= form_open('historico', ['id' => 'form_historico_profissional', 'class' => 'form-horizontal'], ['id' => "$candidato->id"]); ?>
                    <?= csrf_field(); ?>
                    <div class="row">
                        <div class="col text-end">
                            <button type="button" class="btn btn-sm btn-success" onclick="saveHistoricoProfissional()">
                                <i class="fa fa-save"></i> Salvar
                            </button>
                        </div>
                    </div>
                    <fieldset>
                        <legend class="text-primary"><h4>Experiência profissional</h4></legend>
                        <?php foreach ($historicosProfissionais as $i => $historicoProfissional): ?>
                            <hr>
                            <input type="hidden" name="id[<?= $i ?>]" value="<?= $historicoProfissional->id ?>">
                            <div class="row mb-3">
                                <label for="instituicao_<?= $i ?>"
                                       class="col-2 col-form-label text-end">Empresa <?= $i + 1 ?></label>
                                <div class="col-7">
                                    <input id="instituicao_<?= $i ?>" name="instituicao[<?= $i ?>]" type="text"
                                           class="form-control" value="<?= $historicoProfissional->instituicao ?>"
                                           required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col text-end">
                                    <?php if ($historicoProfissional->id): ?>
                                        <button class="btn btn-sm btn-danger"
                                                onclick="deleteHistoricoProfissional('<?= $historicoProfissional->id ?>')">
                                            <i class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-danger" disabled>
                                            <i class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="data_entrada_<?= $i ?>" class="col-2 col-form-label text-end">Data de
                                    entrada</label>
                                <div class="col-2">
                                    <input id="data_entrada_<?= $i ?>" name="data_entrada[<?= $i ?>]" type="text"
                                           class="form-control text-center flatpickr"
                                           value="<?= $historicoProfissional->data_entrada ?>" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <label for="data_saida_<?= $i ?>" class="col-auto col-form-label text-end">Data de
                                    saída</label>
                                <div class="col-2">
                                    <input id="data_saida_<?= $i ?>" name="data_saida[<?= $i ?>]" type="text"
                                           class="form-control text-center flatpickr"
                                           value="<?= $historicoProfissional->data_saida ?>">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="cargo_entrada_<?= $i ?>" class="col-2 col-form-label text-end">Cargo de
                                    entrada</label>
                                <div class="col-7">
                                    <input id="cargo_entrada_<?= $i ?>" name="cargo_entrada[<?= $i ?>]" type="text"
                                           class="form-control" value="<?= $historicoProfissional->cargo_entrada ?>"
                                           required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="cargo_saida_<?= $i ?>" class="col-2 col-form-label text-end">Cargo de
                                    saída</label>
                                <div class="col-7">
                                    <input id="cargo_saida_<?= $i ?>" name="cargo_saida[<?= $i ?>]" type="text"
                                           class="form-control" value="<?= $historicoProfissional->cargo_saida ?>">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="salario_entrada_<?= $i ?>" class="col-2 col-form-label text-end">Salário de
                                    entrada</label>
                                <div class="col-2">
                                    <div class="input-group">
                                        <span class="input-group-text" id="salario_entrada_<?= $i ?>_addon">R$</span>
                                        <input id="salario_entrada_<?= $i ?>" name="salario_entrada[<?= $i ?>]"
                                               type="text" class="form-control"
                                               value="<?= $historicoProfissional->salario_entrada ?>"
                                               aria-describedby="salario_entrada_<?= $i ?>_addon" required>
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <label for="salario_saida_<?= $i ?>" class="col-auto col-form-label text-end">Salário de
                                    saída</label>
                                <div class="col-2">
                                    <div class="input-group">
                                        <span class="input-group-text" id="salario_saida_<?= $i ?>_addon">R$</span>
                                        <input id="salario_saida_<?= $i ?>" name="salario_saida[<?= $i ?>]" type="text"
                                               value="<?= $historicoProfissional->salario_saida ?>"
                                               class="form-control" aria-describedby="salario_saida_<?= $i ?>_addon">
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>

                            </div>
                            <div class="row mb-3">
                                <label for="motivo_saida_<?= $i ?>" class="col-2 col-form-label text-end">Razão da
                                    saída</label>
                                <div class="col-7">
                                    <input id="motivo_saida_<?= $i ?>" name="motivo_saida[<?= $i ?>]" type="text"
                                           class="form-control" value="<?= $historicoProfissional->motivo_saida ?>">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="realizacoes_<?= $i ?>"
                                       class="col-2 col-form-label text-end">Realizações</label>
                                <div class="col-7">
                                    <textarea id="realizacoes_<?= $i ?>" name="realizacoes_[<?= $i ?>]"
                                              class="form-control"
                                              rows="3"><?= $historicoProfissional->realizacoes ?></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </fieldset>
                    <?= form_close(); ?>
                </div>

                <div class="tab-pane" id="objetivos-tab-pane" role="tabpanel" aria-labelledby="objetivos-tab"
                     tabindex="0">
                    <?= form_open('objetivos', ['id' => 'form_objetivos_profissionais', 'class' => 'form-horizontal'], ['id' => "$candidato->id"]); ?>
                    <?= csrf_field(); ?>
                    <div class="row">
                        <div class="col text-end">
                            <button type="button" class="btn btn-sm btn-success" onclick="saveObjetivosProfissionais()">
                                <i class="fa fa-save"></i> Salvar
                            </button>
                        </div>
                    </div>
                    <fieldset>
                        <legend class="text-primary"><h4>Objetivos profissionais</h4></legend>
                        <div class="row mb-3">
                            <label for="objetivos" class="col-2 col-form-label text-end">Objetivos</label>
                            <div class="col-7">
                                <textarea id="objetivos" name="objetivos" class="form-control" rows="3"
                                          required><?= $objetivosProfissionais->objetivos ?></textarea>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="areas_interesse" class="col-2 col-form-label text-end">Áreas de
                                interesse</label>
                            <div class="col-7">
                                <textarea id="areas_interesse" name="areas_interesse" class="form-control" rows="3"
                                          required><?= $objetivosProfissionais->areas_interesse ?></textarea>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="pretensao_salarial" class="col-2 col-form-label text-end">Pretensão
                                salarial</label>
                            <div class="col-2">
                                <div class="input-group">
                                    <span class="input-group-text" id="pretensao_salarial_addon">R$</span>
                                    <input id="pretensao_salarial" name="pretensao_salarial" type="text"
                                           value="<?= $objetivosProfissionais->pretensao_salarial ?>"
                                           class="form-control" aria-describedby="pretensao_salarial_addon">
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </fieldset>
                    <?= form_close(); ?>
                </div>

                <div class="tab-pane" id="documentos-tab-pane" role="tabpanel" aria-labelledby="documentos-tab"
                     tabindex="0">
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn btn-sm btn-primary" onclick="addDocumento()">
                                <i class="fa fa-plus"></i> Documento
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table id="table_documentos" class="table align-middle table-striped table-sm mt-3 w-100">
                                <thead>
                                <tr>
                                    <th scope="col">Nome/tipo</th>
                                    <th scope="col">Arquivo</th>
                                    <th scope="col" class="text-center">Ações</th>
                                </tr>
                                </thead>
                                <tbody class="table-group-divider align-top"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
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
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnSaveSenha" onclick="saveSenha()">
                    Salvar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_documento" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title w-100">Novo documento</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" id="form_documento" class="row">
                    <div class="col-12 mb-3">
                        <label for="tipo" class="form-label">Nome/tipo</label>
                        <input type="text" name="tipo" class="form-control new-password" id="tipo" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="arquivo" class="form-label">Arquivo .pdf</label>
                        <input type="file" name="arquivo" class="form-control new-password" id="arquivo"
                               accept="application/pdf" required>
                        <div class="invalid-feedback"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="saveDocumento()">
                    Salvar
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">

    let save_method = 'add';
    let id_documento = '';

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
    const modalDocumento = new bootstrap.Modal('#modal_documento');

    window.editSenha = () => {
        $('#form_senha')[0].reset();
        $('#form_senha [name="id"]').val('');
        clearErrors('#form_senha');
        modalSenha.show(null);
    };
    const modalSenhaElement = document.getElementById('modal_senha');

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

    window.saveDadosPessoais = () => {
        if (!formValidate('#form_home')) {
            return false;
        }
        let url, type;
        if (save_method === 'add') {
            url = '<?= url_to('banco_de_candidatos.create') ?>'
            type = 'POST';
        } else {
            url = '<?= url_to('banco_de_candidatos.update', $candidato->id) ?>';
            type = 'PUT';
        }
        $.ajax({
            url: url,
            type: type,
            data: $('#form_home').serialize(),
            dataType: 'json',
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                }
            },
            error: event => {
                showErrors('#form_home', event);
            }
        });
    };

    window.saveFormacaoAcademica = () => {
        if (!formValidate('#form_formacao_academica')) {
            return false;
        }
        $.ajax({
            url: '<?= url_to('banco_de_candidatos.save_formacao', $candidato->id) ?>',
            type: 'POST',
            data: $('#form_formacao_academica').serialize(),
            dataType: 'json',
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                }
            },
            error: event => {
                showErrors('#form_formacao_academica', event);
            }
        });
    };

    window.saveHistoricoProfissional = () => {
        if (!formValidate('#form_historico_profissional')) {
            return false;
        }
        $.ajax({
            url: '<?= url_to('banco_de_candidatos.save_historico', $candidato->id) ?>',
            type: 'POST',
            data: $('#form_historico_profissional').serialize(),
            dataType: 'json',
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                }
            },
            error: event => {
                showErrors('#form_historico_profissional', event);
            }
        });
    };

    window.deleteHistoricoProfissional = (id, label) => {
        confirmDeletion('Deseja remover o item "' + label + '" do histórico profissional?', () => {
            $.ajax({
                url: ('<?= url_to('banco_de_candidatos.delete_historico', 0) ?>').replace('0', id),
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableDocumentos.draw();
                }
            });
        })
    };

    window.saveObjetivosProfissionais = () => {
        if (!formValidate('#form_objetivos_profissionais')) {
            return false;
        }
        $.ajax({
            url: '<?= url_to('banco_de_candidatos.save_objetivos', $candidato->id) ?>',
            type: 'POST',
            data: $('#form_objetivos_profissionais').serialize(),
            dataType: 'json',
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                }
            },
            error: event => {
                showErrors('#form_objetivos_profissionais', event);
            }
        });
    };

    const tableDocumentos = new DataTable('#table_documentos', {
        lengthChange: false,
        searching: false,
        ajax: {
            url: '<?= url_to('banco_de_candidatos.list_documentos', $candidato->id) ?>'
        },
        columnDefs: [
            {
                width: '50%',
                targets: [0, 1]
            },
            {
                className: 'text-center text-nowrap',
                orderable: false,
                searchable: false,
                targets: -1
            }
        ]
    });

    window.addDocumento = () => {
        save_method = 'add';
        id_documento = '';
        $('#form_documento')[0].reset();
        clearErrors('#form_documento');
        modalDocumento.show(null);
        $('#modal_documento .modal-title').text('Novo documento');
    };

    window.editDocumento = url => {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            beforeSend: () => {
                save_method = 'update';
                $('#form_documento')[0].reset();
                clearErrors('#form_documento');
            },
            success: json => {
                fillForm('#form_documento', json);
                id_documento = json.id;
                $('#modal_documento .modal-title').text('Editar documento');
                modalDocumento.show(null);
            }
        });
    };

    window.saveDocumento = () => {
        if (!formValidate('#form_documento')) {
            return false;
        }
        let url;
        if (save_method === 'add') {
            url = '<?= url_to('banco_de_candidatos.create_documento', $candidato->id) ?>'
        } else {
            url = ('<?= url_to('banco_de_candidatos.update_documento', 0) ?>').replace('0', id_documento);
        }
        $.ajax({
            url: url,
            type: 'POST',
            data: $('#form_documento').serialize(),
            dataType: 'json',
            enctype: 'multipart/form-data',
            processData: false,
            contentType: false,
            cache: false,
            success: (json, textStatus) => {
                if (textStatus === 'nocontent') {
                    toastInfo('Não há alterações a serem salvas.');
                } else {
                    toastSuccess(json?.message);
                    modalDocumento.hide();
                    tableDocumentos.draw();
                }
            },
            error: event => {
                showErrors('#form_documento', event);
            }
        });
    };

    window.deleteDocumento = (url, label) => {
        confirmDeletion('Deseja remover o arquivo "' + label + '"?', () => {
            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                success: json => {
                    toastSuccess(json?.message);
                    tableDocumentos.draw();
                }
            });
        })
    };

</script>
<?= $this->endSection() ?>
