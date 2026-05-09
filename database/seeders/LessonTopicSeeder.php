<?php

namespace Database\Seeders;

use App\Models\LessonTopic;
use Illuminate\Database\Seeder;

class LessonTopicSeeder extends Seeder
{
    public function run(): void
    {
        $temas = [
            'Linguagens' => [
                ['Análise de discurso midiático', 'Análise crítica de notícias, postagens e propagandas: identificar intenções, vieses, estratégias persuasivas e públicos-alvo em diferentes meios de comunicação.'],
                ['Variações linguísticas no Brasil', 'Reconhecer a diversidade linguística brasileira (regionalismos, sotaques, gírias) e refletir sobre preconceito linguístico, valorizando o falar de cada região.'],
                ['Produção de podcast escolar', 'Planejar, gravar e editar um podcast curto com tema relevante para a comunidade escolar, trabalhando roteiro, oralidade e edição de áudio.'],
                ['Literatura amazônica contemporânea', 'Leitura e análise de autores e obras que retratam a Amazônia: identidade, território, conflitos e tradições orais ribeirinhas e indígenas.'],
                ['Leitura crítica de textos jornalísticos', 'Diferenciar fato de opinião, identificar fontes, comparar coberturas e desenvolver postura crítica frente à imprensa local e nacional.'],
            ],
            'Matemática' => [
                ['Funções e taxas de variação', 'Analisar funções de 1º e 2º grau a partir de gráficos e tabelas; interpretar taxas de variação em contextos econômicos, sociais e científicos.'],
                ['Probabilidade e estatística no cotidiano', 'Coleta, organização e interpretação de dados; cálculo de probabilidades simples e leitura crítica de gráficos e pesquisas divulgadas na mídia.'],
                ['Matemática financeira', 'Juros simples e compostos, financiamentos, descontos e inflação aplicados a situações concretas do consumidor brasileiro.'],
                ['Geometria espacial: volumes e áreas', 'Cálculo de volumes e áreas de sólidos (prismas, cilindros, cones, esferas) com aplicações em embalagens, construções e meio ambiente.'],
                ['Frações e proporções no cotidiano', 'Operações com frações, razão, proporção e regra de três aplicadas a receitas, divisões, escalas e situações comerciais.'],
            ],
            'Ciências da Natureza' => [
                ['Ecossistemas e biodiversidade amazônica', 'Estrutura e funcionamento dos ecossistemas amazônicos, espécies-chave, cadeias alimentares e pressões antrópicas sobre a biodiversidade local.'],
                ['Poluição do ar e impactos ambientais', 'Causas, tipos e consequências da poluição atmosférica, com foco nas queimadas amazônicas, na qualidade do ar urbano e nos efeitos sobre a saúde.'],
                ['Genética e hereditariedade', 'Conceitos básicos de DNA, genes, herança mendeliana e suas aplicações (testes genéticos, agronegócio, doenças hereditárias).'],
                ['Reações químicas no cotidiano', 'Identificação de reações químicas em situações cotidianas: combustão, oxidação, fermentação, digestão e processos industriais.'],
                ['Energia e suas transformações', 'Formas de energia (cinética, potencial, química, elétrica), transformações e fontes renováveis x não renováveis no contexto brasileiro.'],
            ],
            'Ciências Humanas' => [
                ['Guerra Fria e seus desdobramentos', 'Disputa entre EUA e URSS, corrida armamentista e ideológica, e seus impactos no Brasil (Regime Militar, geopolítica da Amazônia, BR-364, INCRA).'],
                ['Globalização e desigualdades regionais', 'Processos de globalização econômica e cultural; análise das desigualdades regionais brasileiras e do papel das regiões periféricas na economia mundial.'],
                ['Geografia da Amazônia: ocupação e conflitos', 'Histórico da ocupação amazônica, conflitos por terra, povos tradicionais, desmatamento e o papel estratégico da região para o Brasil e o mundo.'],
                ['Cidadania, democracia e direitos', 'Conceitos de cidadania, formas de participação política, direitos humanos e desafios contemporâneos da democracia brasileira.'],
                ['Movimentos sociais no Brasil', 'Histórico e atuação dos principais movimentos sociais (sem-terra, sindicais, feministas, indígenas, negros, LGBTQIA+) e suas conquistas.'],
            ],
        ];

        foreach ($temas as $disciplina => $lista) {
            foreach ($lista as [$tema, $conteudo]) {
                LessonTopic::updateOrCreate(
                    ['disciplina' => $disciplina, 'serie' => 'Ensino Médio', 'tema' => $tema],
                    ['conteudo_padrao' => $conteudo],
                );
            }
        }

        $this->command->info('20 temas pré-cadastrados criados/atualizados.');
    }
}
