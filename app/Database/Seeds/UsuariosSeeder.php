<?php

namespace App\Database\Seeds;

use App\Enums\UsuarioTipoEnum;
use App\Enums\UsuarioTipoTelaInicialEnum;
use App\Libraries\Auth;
use CodeIgniter\Database\Seeder;

class UsuariosSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'id' => 1,
                'nome' => 'Diego Trindade',
                'tipo' => UsuarioTipoEnum::FUNCIONARIO->value,
                'foto' => '2013-01-19_01.38_.19_.jpg',
                'tipo_tela_inicial' => UsuarioTipoTelaInicialEnum::IMAGEM_PADRAO->value,
                'email' => 'contato@diegotrrindade.com.brbrbrbr',
                'senha' => '6d3c9558aa138d1f113e8087e43d18b2',
                'token' => '548dccfcab193',
            ],
            [
                'id' => 2,
                'nome' => 'PeopleNet',
                'tipo' => UsuarioTipoEnum::ADMINISTRADOR->value,
                'foto' => 'MultiRh.png',
                'cabecalho' => 'Academia PeopleNet - We Build Education',
                'tipo_tela_inicial' => UsuarioTipoTelaInicialEnum::IMAGEM_PADRAO->value,
                'imagem_fundo' => 'fdmrh3.jpg',
                'email' => 'mhffortes@hotmail.com',
                'senha' => Auth::encryptPassword('Gy3C9UbErAb@314@030594G6P7y'),
                'token' => '645bceb0523a4',
            ],
            [
                'id' => 78,
                'nome' => 'AME',
                'tipo' => UsuarioTipoEnum::EMPRESA->value,
                'url' => 'ame',
                'foto' => 'NOVOLOGOAME.png',
                'foto_descricao' => 'Descricao_AME.png',
                'cabecalho' => 'Sistema de Gestão Operacional',
                'tipo_tela_inicial' => UsuarioTipoTelaInicialEnum::IMAGEM_PERSONALIZADA->value,
                'imagem_fundo' => 'Fundo_SGO_11.jpg',
                'video_fundo' => 'video_(1).mp4',
                'assinatura_digital' => 'Assinatura_MHF2_-_PNG.png',
                'email' => 'rh@ame-sp.org.br',
                'senha' => Auth::encryptPassword('bErAb@314@030594G6P7yGy3C9U'),
                'token' => '60de34c3e7514',
                'hash_acesso' => '{"PD":"11","SA":"23","EO":"24","JD":"13","GP":"12","PS":"14","PC":"15","DO":"16","AS":"17","DE":"18","PE":"19","OS":"20","GC":"26","FA":"21","RG":"25","PJ":"24","PL":"22","ES":["101","102","103","104","105","106","107","108","109","110","111","112","113","114","115","116","117","118","119"]}',
                'hash_acesso_original' => 'iSJwyGf2TQuVnowt1iLStrnAJqAS+P+S9cU9lAcSz/KUpc87aJz8fiS7ejSPyhOAkqX+m0ZwF07iET0Ffmd8riESqYmuEs4TgvkAfCkmegUjVE0jAvpU9vasy4WB2BLctK+fJpuJBEPk8CFbZAPfPjURlGy9sq1hfij2iaUaJfniFTcJABBLKzN+8oDnQ7Kxd+XiMyOYGipug0UOdassEzFW6dTXwQwLg/NGqHw5MWLtsy4p1ZxKlY0+V5mAzJVKp8QjtLBQqbXR6DiWVHE14WeRMJpUyE5Ecl3wAzctPWY=',
            ],
            [
                'id' => 92,
                'nome' => 'PeopleNet',
                'tipo' => UsuarioTipoEnum::ADMINISTRADOR->value,
                'url' => 'luchiodi',
                'foto' => 'FOTO_LU.jpg',
                'tipo_tela_inicial' => UsuarioTipoTelaInicialEnum::IMAGEM_PADRAO->value,
                'email' => 'luchiodi@hotmail.com',
                'senha' => '0dc5a889afc961d850a9652fb7ace61c',
                'token' => '560871a4e9aff',
            ],
            [
                'id' => 172,
                'nome' => 'Rafael',
                'tipo' => UsuarioTipoEnum::ADMINISTRADOR->value,
                'foto' => 'LOGO_PEOPLENETCORP.png',
                'cabecalho' => 'Academia PeopleNet - We Build Education',
                'tipo_tela_inicial' => UsuarioTipoTelaInicialEnum::IMAGEM_PADRAO->value,
                'email' => 'rafaelcxxxxxx8869@gmail.commmm',
                'senha' => '303b54ad1e2cbd447e4d3151ac551ca8',
                'token' => '55de30e4880dc',
            ],
            [
                'id' => 1606,
                'nome' => 'Pherfil Soluções e Serviços',
                'tipo' => UsuarioTipoEnum::EMPRESA->value,
                'url' => 'pherfil',
                'foto' => 'logo2.png',
                'foto_descricao' => 'cabecalho.jpg',
                'cabecalho' => 'GESTÃO DE PROCESSOS SELETIVOS',
                'tipo_tela_inicial' => UsuarioTipoTelaInicialEnum::IMAGEM_PERSONALIZADA->value,
                'imagem_fundo' => 'fundo2.jpg',
                'email' => 'giovanabovo@pherfil.com.br',
                'senha' => '303b54ad1e2cbd447e4d3151ac551ca9',
                'token' => '5afc53355e3fb',
            ],
        ];
        $this->db->table('usuarios')->insertBatch($data);
    }
}
