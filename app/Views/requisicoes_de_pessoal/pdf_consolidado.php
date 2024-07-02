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

use Mihatori\CodeigniterVite\Vite;

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - Relatório Consolidado de Requisição de Pessoal</title>
    <?= Vite::tags()['css'] ?>
    <style>
        .btn-success {
            background-color: #5cb85c;
            border-color: #4cae4c;
            color: #fff;
        }

        .btn-primary {
            background-color: #337ab7 !important;
            border-color: #2e6da4 !important;
            color: #fff;
        }

        .btn-info {
            color: #fff;
            background-color: #5bc0de;
            border-color: #46b8da;
        }

        .btn-warning {
            color: #fff;
            background-color: #f0ad4e;
            border-color: #eea236;
        }

        .btn-danger {
            color: #fff;
            background-color: #d9534f;
            border-color: #d43f3a;
        }

        .text-nowrap {
            white-space: nowrap;
        }

        tr.group, tr.group:hover {
            background-color: #ddd !important;
        }
    </style>
</head>
<body style="color: #000;">
<div class="container-fluid">
    <htmlpageheader name="myHeader">
        <div style="color: #000;">
            <table>
                <tr>
                    <td>
                        <img src="<?= base_url($foto) ?>"
                             style="height: auto; width: auto; max-height: 60px; max-width:94px; text-align: left; vertical-align: middle; padding: 0 10px 5px 0;"
                             alt="">
                    </td>
                    <td style="vertical-align: top;">
                        <p>
                            <img src="<?= base_url($fotoDescricao) ?>"
                                 style="height: auto; width: auto; max-height: 92px; max-width: 508px; text-align: left; vertical-align: middle; padding: 0 10px 5px 5px;"
                                 alt="">
                        </p>
                    </td>
                </tr>
            </table>
            <table class="table table-condensed" style="width: 100%;">
                <thead>
                <tr style='border-top: 5px solid #ddd;'>
                    <th colspan="2">
                        <h4 class="text-center" style="margin-top: 10px; text-align: center;">RELATÓRIO CONSOLIDADO DE
                            REQUISIÇÃO DE PESSOAL</h4>
                    </th>
                </tr>
                </thead>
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
    </htmlpageheader>
    <sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>

    <hr>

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
</body>
</html>