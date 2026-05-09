<?php

namespace Database\Seeders;

use App\Models\BnccSkill;
use Illuminate\Database\Seeder;

class BnccSkillSeeder extends Seeder
{
    public function run(): void
    {
        $disciplina = 'Matemática';
        $serie = '6º ano';

        $habilidades = [
            'EF06MA01' => 'Comparar, ordenar, ler e escrever números naturais e números racionais cuja representação decimal é finita, fazendo uso da reta numérica.',
            'EF06MA02' => 'Reconhecer o sistema de numeração decimal e destacar semelhanças e diferenças com outros sistemas, sistematizando suas principais características (base, valor posicional e função do zero).',
            'EF06MA03' => 'Resolver e elaborar problemas que envolvam cálculos (mentais ou escritos, exatos ou aproximados) com números naturais, por meio de estratégias variadas, com e sem uso de calculadora.',
            'EF06MA04' => 'Construir algoritmo em linguagem natural e representá-lo por fluxograma que indique a resolução de um problema simples.',
            'EF06MA05' => 'Classificar números naturais em primos e compostos, estabelecer relações entre números (múltiplo, divisor, fator) e investigar critérios de divisibilidade.',
            'EF06MA06' => 'Resolver e elaborar problemas que envolvam as ideias de múltiplo e de divisor.',
            'EF06MA07' => 'Compreender, comparar e ordenar frações associadas às ideias de partes de inteiros, resultado da divisão, razão e operador.',
            'EF06MA08' => 'Reconhecer que os números racionais positivos podem ser expressos nas formas fracionária e decimal, estabelecendo relações entre essas representações.',
            'EF06MA09' => 'Resolver e elaborar problemas que envolvam o cálculo da fração de uma quantidade e cujo resultado seja um número natural.',
            'EF06MA10' => 'Resolver e elaborar problemas que envolvam adição ou subtração com números racionais positivos na representação fracionária.',
        ];

        foreach ($habilidades as $codigo => $descricao) {
            BnccSkill::updateOrCreate(
                ['codigo' => $codigo],
                [
                    'disciplina' => $disciplina,
                    'serie' => $serie,
                    'descricao' => $descricao,
                ],
            );
        }
    }
}
