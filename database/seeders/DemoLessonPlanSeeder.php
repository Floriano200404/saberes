<?php

namespace Database\Seeders;

use App\Models\BnccSkill;
use App\Models\LessonPlan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoLessonPlanSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if (! $user) {
            $this->command->warn('Nenhum usuário no banco. Cadastre um antes de rodar o demo.');

            return;
        }

        $planos = [
            [
                'tema' => 'Operações com frações no cotidiano',
                'conteudo' => 'Soma e subtração de frações com mesmo denominador, partindo de situações práticas: receitas, divisão de pizza, organização de tempo.',
                'objetivos' => "Compreender frações como parte de um todo.\nResolver operações com frações de mesmo denominador.\nAplicar frações em situações cotidianas.",
                'metodologia' => 'Aula expositiva dialogada com uso de material concreto (pizza de papel, frutas). Trabalho em duplas resolvendo problemas.',
                'atividades' => "1. Atividade introdutória: dividir pizza de papel em frações.\n2. Lista de exercícios em dupla.\n3. Problema desafio: planejar uma receita usando frações.",
                'avaliacao' => 'Observação participativa durante atividades + correção da lista de exercícios + apresentação oral do problema desafio.',
                'recursos' => 'Pizzas de papel, lista impressa, lousa, projetor.',
                'habilidades' => ['EF06MA07', 'EF06MA08', 'EF06MA09', 'EF06MA10'],
            ],
            [
                'tema' => 'Números primos e divisibilidade',
                'conteudo' => 'Identificação de números primos e compostos, critérios de divisibilidade por 2, 3, 5 e 10. Aplicação em problemas de organização e agrupamento.',
                'objetivos' => "Reconhecer números primos e compostos.\nAplicar critérios de divisibilidade.\nResolver problemas de múltiplos e divisores.",
                'metodologia' => 'Investigação guiada usando crivo de Eratóstenes. Discussão em grupo sobre padrões observados.',
                'atividades' => "1. Construção do crivo de Eratóstenes (1 a 100).\n2. Análise dos padrões dos primos.\n3. Resolução de problemas com critérios de divisibilidade.",
                'avaliacao' => 'Participação na investigação + lista de problemas + autoavaliação escrita.',
                'recursos' => 'Tabela do crivo, lápis colorido, calculadora.',
                'habilidades' => ['EF06MA05', 'EF06MA06'],
            ],
            [
                'tema' => 'Algoritmos do dia a dia',
                'conteudo' => 'Construção de algoritmos em linguagem natural para resolver problemas simples. Representação por fluxograma. Conexão com pensamento computacional.',
                'objetivos' => "Construir algoritmo em linguagem natural.\nRepresentar passos por fluxograma.\nIdentificar situações cotidianas que envolvem algoritmos.",
                'metodologia' => 'Aula prática: alunos descrevem como fazer uma receita ou ir até a escola, depois traduzem em fluxograma.',
                'atividades' => "1. Discussão: o que é um algoritmo?\n2. Escrever passo a passo de uma rotina (escovar dente, fazer pipoca).\n3. Desenhar fluxograma com formas geométricas padrão.",
                'avaliacao' => 'Apresentação dos fluxogramas em grupo + troca de algoritmos entre equipes para teste de clareza.',
                'recursos' => 'Folha A3, canetas coloridas, modelo de formas de fluxograma.',
                'habilidades' => ['EF06MA04'],
            ],
        ];

        foreach ($planos as $dados) {
            $codigos = $dados['habilidades'];
            unset($dados['habilidades']);

            $plano = LessonPlan::create([
                ...$dados,
                'user_id' => $user->id,
                'escola' => 'EMEF Joaquim Nabuco',
                'serie' => '6º ano',
                'turma' => 'A',
                'disciplina' => 'Matemática',
            ]);

            $ids = BnccSkill::whereIn('codigo', $codigos)->pluck('id');
            $plano->bnccSkills()->sync($ids);
        }

        $this->command->info('Demo: 3 planejamentos criados para '.$user->email);
    }
}
