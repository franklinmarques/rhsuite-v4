<?php

/**
 * @var int $id
 * @var object $teste
 * @var array $perguntas
 * @var array $competencias
 * @var string $textoExemplo
 */

use App\Enums\RecrutamentoModelo\TipoEnum;
use Mihatori\CodeigniterVite\Vite;

$tipo_D = TipoEnum::DIGITACAO->value;
$tipo_I = TipoEnum::INTERPRETACAO->value;

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - Relatório de Modelo de Teste Online</title>
    <?= Vite::tags()['css'] ?>
    <style>
        @page {
            margin: 40px 20px;
        }

        .text-nowrap {
            white-space: nowrap;
        }

        tr.group, tr.group:hover {
            background-color: #ddd !important;
        }

        ul {
            list-style-type: none;
        }
    </style>
</head>
<body style="color: #000;">
<div class="container-fluid">

    <htmlpageheader name="myHeader">
        <table id="table" class="table table-condensed" style="border-bottom: 2px solid #000;">
            <thead>
            <tr>
                <td style="width: auto;">
                    <img src="<?= base_url(session('foto')) ?>"
                         style="height: auto; width: auto; max-height: 60px; max-width:94px; text-align:left; vertical-align: middle; padding: 0 10px 5px 0;"
                         alt="">
                </td>
                <td style="width: 100%; vertical-align: top;">
                    <p>
                        <img src="<?= base_url(session('foto_descricao')) ?>"
                             style="height: auto; width: auto; max-height: 92px; max-width: 508px; text-align:left; vertical-align: middle; padding: 0 10px 5px 5px;"
                             alt="">
                    </p>
                </td>
            </tr>
            </thead>
        </table>
    </htmlpageheader>
    <sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>

    <div>
        <?php if (in_array($teste->tipo, [$tipo_D, $tipo_I])): ?>
            <div class="row">
                <div class="col-sm-4">
                    <div class="panel panel-default" style="border: 1px solid #999">
                        <div class="panel-heading text-center"
                             style="background: #eee !important;">
                            <?php if ($teste->tipo === $tipo_D): ?>
                                <h3 class="panel-title" style="color: #333;">Escreva o texto abaixo na caixa ao
                                    lado</h3>
                            <?php elseif ($teste->tipo === $tipo_I): ?>
                                <h3 class="panel-title" style="color: #333;">Interprete o texto abaixo na caixa ao
                                    lado</h3>
                            <?php endif; ?>
                        </div>
                        <div class="panel-body">
                            <object id="panel-manual" type="image/png"
                                    data="<?= url_to('modelos_de_testes_online.texto_exemplo', $id) ?>" width="100%"
                                    height="500px"></object>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="panel panel-default"
                         style="border-color: #999; border-radius: 1px; box-shadow: 0 1px 1px rgba(0, 0, 0, .01);">
                        <div class="panel-body">
                            <h3 class="text-center"
                                style="font-weight: bold; color: darkblue;"><?= strtoupper($teste->nome) ?></h3>
                        </div>
                    </div>
                    <?php foreach ($perguntas as $k => $pergunta): ?>
                        <table class="table">
                            <tr>
                                <?php if ($teste->tipo === $tipo_D): ?>
                                    <td>Escreva neste espaço o texto proposto ao lado</td>
                                <?php elseif ($teste->tipo === $tipo_I): ?>
                                    <td>Escreva neste espaço o seu entendimento sobre o texto proposto</td>
                                <?php endif; ?>
                                <td></td>
                            </tr>
                        </table>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-sm-12">
                    <div class="panel panel-default"
                         style="border-radius: 1px; box-shadow: 0 1px 1px rgba(0, 0, 0, .01);">
                        <div class="panel-body">
                            <h3 class="text-center"
                                style="font-weight: bold; color: darkblue;"><?= strtoupper($teste->nome) ?></h3>
                        </div>
                    </div>
                    <?php if ($teste->tipo === TipoEnum::QUESTOES_DISSERTATIVAS->value): ?>
                        <?php foreach ($competencias as $competencia): ?>
                            <?php foreach ($competencia as $k => $pergunta): ?>
                                <table class="table">
                                    <tr>
                                        <th>
                                            <p>
                                                <strong><?= nl2br($pergunta->pergunta); ?></strong>
                                            </p>
                                        </th>
                                    </tr>
                                    <tr>
                                        <td>
                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                        </td>
                                    </tr>
                                </table>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <?php foreach ($perguntas as $k => $pergunta): ?>
                            <table class="table table-striped table-condensed">
                                <tr>
                                    <th>
                                        <p>
                                            <strong><?= nl2br($pergunta->pergunta); ?></strong>
                                        </p>
                                        <br>
                                        <br>
                                    </th>
                                </tr>
                                <tr>
                                    <td>
                                        <ul>
                                            <?= nl2br($pergunta->alternativas); ?>
                                        </ul>
                                        <br>
                                        <br>
                                    </td>
                                </tr>
                            </table>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= Vite::tags()['js'] ?>
</body>
</html>