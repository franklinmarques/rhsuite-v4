<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="pt-BR" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="color-scheme" content="dark light">
    <meta name="supported-color-schemes" content="dark light">
    <title></title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet" type="text/css"/>
    <style type="text/css">
        body {
            margin: 0;
            padding: 0;
            -webkit-text-size-adjust: 100%;
            background-color: #eee;
        }

        table, td, tr {
            vertical-align: top;
            border-collapse: collapse;
        }

        fieldset ul > li {
            list-style-type: none;
            background-color: transparent;
        }

        * {
            line-height: inherit;
        }

        .im {
            color: inherit;
        }

        .block-grid {
            margin: 0 auto;
            min-width: 320px;
            max-width: 500px;
            overflow-wrap: break-word;
            word-wrap: break-word;
            word-break: break-word;
            font-family: 'Open Sans', Helvetica, Arial, sans-serif;
            border-collapse: collapse;
            display: table;
        }

        .block-grid col.num12 {
            min-width: 320px;
            max-width: 500px;
            display: table-cell;
            vertical-align: top;
        }

        @media only screen and (min-width: 520px) {
            .block-grid {
                width: 500px !important;
            }

            .block-grid .col {
                vertical-align: top;
            }

            .block-grid .col.num12 {
                width: 500px !important;
            }
        }

        @media (max-width: 520px) {
            .block-grid, .col {
                max-width: 100% !important;
                width: 100% !important;
                display: block !important;
            }

            .col > div {
                margin: 0 auto;
            }
        }
    </style>
</head>
<body>
<table bgcolor="#eee" cellpadding="0" cellspacing="0" role="presentation" width="100%"
       style="table-layout: fixed; vertical-align: top; min-width: 320px; margin: 0 auto; border-spacing: 0; border-collapse: collapse; mso-table-lspace: 0; mso-table-rspace: 0;">
    <tbody>
    <tr>
        <td style="word-break: break-word; border-collapse: collapse;" valign="top">
            <div style="background-color: transparent;">
                <div class="block-grid" style="background-color: #111343;">
                    <div class="col num12">
                        <div style="color: #FFFFFF; line-height: 120%; padding: 20px;">
                            <img src="<?= base_url('imagens/usuarios/logo_ame_v2.png') ?>" alt=""
                                 style="float: left; height: auto; width: auto; max-height: 40px; max-width: 120px; vertical-align: middle;">
                            <p style="font-size: 28px; line-height: 33px; margin: 0 0 0 45px;">
                                <strong>
                                    <span style="font-size: 17px;">
                                        <?= $this->renderSection('header') ?>
                                    </span>
                                </strong>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="block-grid" style="background-color: #FFFFFF; width: 100%;">
                    <div class="col num12">
                        <div style="width: 100% !important;">
                            <div style="font-size: 16px;">
                                <div style="padding: 0 25px;">
                                    <?= $this->renderSection('content') ?>
                                </div>
                            </div>
                            <br/>
                            <div align="center" class="button-container" style="padding: 60px 10px 30px;">
                                <a href="https://www.rhsuite.com.br/ame/login"
                                   style="-webkit-text-size-adjust: none; text-decoration: none; display: inline-block; color: #ffffff; background-color: #111343; border-radius: 8px; -webkit-border-radius: 8px; -moz-border-radius: 8px; width: auto; border: 1px solid #111343; padding-top: 0; padding-bottom: 0; text-align: center; mso-border-alt: none; word-break: keep-all;"
                                   target="_blank">
                                    <span style="padding-left: 60px; padding-right: 60px; font-size: 14px; display: inline-block;">
                                                    <span style="font-size: 16px; line-height: 32px;"><span
                                                                style="font-size: 14px;">Entrar no Portal</span></span>
                                                    </span></a>
                            </div>
                            <div style="padding: 2px 0; background-color: #dfdfdf; font-size: 13px; text-align: center;">
                                <p style="text-align: center; color: #777; text-shadow: 1px 2px 4px rgba(0, 0, 0, .15);">
                                    Copyright © <?= date('Y') ?> <?= getenv('app.name') ?> - Automação de RH<br/>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </td>
    </tr>
    </tbody>
</table>
</body>
</html>