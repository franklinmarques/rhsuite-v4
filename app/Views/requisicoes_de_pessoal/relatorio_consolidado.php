<?php

/**
 * @var string $foto
 * @var string $fotoDescricao
 * @var string $dataInicio
 * @var string $dataTermino
 * @var string $status
 * @var int $totalRequisicoes
 * @var int $totalVagas
 * @var int $qtdeCandidatosTrabalhados
 * @var int $qtdeCandidatosEntrevistadosRh
 * @var int $qtdeCandidatosAprovadosRh
 * @var int $qtdeCandidatosEntrevistadosRequisitante
 * @var int $qtdeCandidatosAprovadosRequisitante
 * @var int $qtdeCandidatosAntecedentesCriminais
 * @var int $qtdeCandidatosRestricoesFinanceiras
 * @var int $qtdeCandidatosAptosExameMedico
 * @var int $qtdeCandidatosContratados
 */


?>
<?= $this->extend('layout/default') ?>

<?= $this->section('content') ?>
<?= view_cell('BreadcrumbCell', ['items' => ['requisicoes_de_pessoal' => 'Requisições de Pessoal'], 'active' => 'Relatório Consolidado']) ?>
<div id="alert"></div>
<section class="card border-secondary">
    <div class="card-body">
        <div class="row">
            <div class="col mb-3">
                <button class="btn btn-sm btn-secondary" onclick="history.back()" title="Voltar">
                    <i class="fa fa-arrow-left"></i><span class="d-none d-sm-inline"> Voltar</span>
                </button>
            </div>
            <div class="col-auto mb-3">
                <button id="printRelatorioConsolidado" class="btn btn-sm btn-primary float-end"
                        onclick="imprimirRelatorioConsolidado()" title="Imprimir relatório consolidado">
                    <i class="fa fa-print"></i><span class="d-none d-sm-inline"> Imprimir</span>
                </button>
            </div>
        </div>

        <table class="table table-condensed consolidado">
            <thead>
            <tr style='border-top: 5px solid #ddd;'>
                <th colspan="3">
                    <div class="row">
                        <div class="col-sm-12">
                            <img src="<?= base_url($foto) ?>" alt=""
                                 style="height: auto; width: auto; max-height: 92px; max-width: 254px; text-align: left; vertical-align: middle; padding: 0 10px 5px 5px;">
                            <p class="text-left">
                                <img src="<?= base_url($fotoDescricao) ?>" alt=""
                                     style="height: auto; width: auto; max-height: 92px; max-width: 508px; text-align: left; vertical-align: middle; padding: 0 10px 5px 5px;">
                            </p>
                        </div>
                    </div>
                </th>
            </tr>
            </thead>
            <tbody>
            <tr style='border-top: 5px solid #ddd;'>
                <td colspan="3">
                    <h2 class="text-center" style="margin-top: 10px;">RELATÓRIO CONSOLIDADO DE REQUISIÇÃO DE
                        PESSOAL</h2>
                </td>
            </tr>
            </tbody>
        </table>

        <table class="table table-condensed">
            <tbody>
            <tr>
                <td><strong>Data de início:</strong> <?= $dataInicio ?></td>
            </tr>
            <tr>
                <td><strong>Data de término:</strong> <?= $dataTermino ?></td>
            </tr>
            <tr>
                <td><strong>Status:</strong> <?= $status ?></td>
            </tr>
            <tr>
                <td><strong>Total de requisições:</strong> <?= $totalRequisicoes ?></td>
            </tr>
            <tr>
                <td><strong>Total de vagas:</strong> <?= $totalVagas ?></td>
            </tr>
            </tbody>
        </table>

        <br>

        <table class="table table-condensed">
            <tbody>
            <tr>
                <td><strong>Qtde. candidatos trabalhados: </strong><?= $qtdeCandidatosTrabalhados ?>
                </td>
            </tr>
            <tr>
                <td><strong>Qtde. candidatos entrevistados pelo RH: </strong><?= $qtdeCandidatosEntrevistadosRh ?>
                </td>
            </tr>
            <tr>
                <td><strong>Qtde. candidatos aprovados pelo RH: </strong><?= $qtdeCandidatosAprovadosRh ?>
                </td>
            </tr>
            <tr>
                <td><strong>Qtde. candidatos entrevistados pelo
                        requisitante: </strong><?= $qtdeCandidatosEntrevistadosRequisitante ?>
                </td>
            </tr>
            <tr>
                <td><strong>Qtde. candidatos aprovados pelo
                        requisitante: </strong><?= $qtdeCandidatosAprovadosRequisitante ?>
                </td>
            </tr>
            <tr>
                <td><strong>Qtde. candidatos com antecedentes
                        criminais: </strong><?= $qtdeCandidatosAntecedentesCriminais ?>
                </td>
            </tr>
            <tr>
                <td><strong>Qtde. candidatos com restrições
                        financeiras: </strong><?= $qtdeCandidatosRestricoesFinanceiras ?>
                </td>
            </tr>
            <tr>
                <td><strong>Qtde. candidatos aptos no exame médico: </strong><?= $qtdeCandidatosAptosExameMedico ?>
                </td>
            </tr>
            <tr>
                <td><strong>Qtde. candidatos contratados: </strong><?= $qtdeCandidatosContratados ?>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="module">
    window.imprimirRelatorioConsolidado = () => {
    };
</script>
<?= $this->endSection() ?>
