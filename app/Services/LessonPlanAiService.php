<?php

namespace App\Services;

use App\Models\BnccSkill;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class LessonPlanAiService
{
    private const ENDPOINT = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';

    private const CAMPOS = ['objetivos', 'metodologia', 'atividades', 'avaliacao', 'recursos'];

    public function sugerir(
        string $disciplina,
        string $serie,
        string $tema,
        string $conteudo,
        Collection $habilidades,
    ): array {
        $apiKey = config('services.gemini.key');

        if (empty($apiKey)) {
            throw new RuntimeException('Chave da API Gemini não configurada (GEMINI_API_KEY).');
        }

        $prompt = $this->montarPrompt($disciplina, $serie, $tema, $conteudo, $habilidades);

        $response = Http::timeout(30)
            ->post(self::ENDPOINT.'?key='.$apiKey, [
                'contents' => [
                    ['parts' => [['text' => $prompt]]],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                    'responseSchema' => $this->schema(),
                    'temperature' => 0.7,
                ],
            ]);

        if ($response->failed()) {
            throw new RuntimeException(
                'Erro ao chamar Gemini: '.($response->json('error.message') ?? $response->status())
            );
        }

        $jsonText = data_get($response->json(), 'candidates.0.content.parts.0.text');

        if (! $jsonText) {
            throw new RuntimeException('Resposta da IA vazia ou inválida.');
        }

        $sugestoes = json_decode($jsonText, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('IA retornou JSON inválido: '.json_last_error_msg());
        }

        return collect(self::CAMPOS)
            ->mapWithKeys(fn (string $campo) => [$campo => (string) ($sugestoes[$campo] ?? '')])
            ->all();
    }

    private function montarPrompt(
        string $disciplina,
        string $serie,
        string $tema,
        string $conteudo,
        Collection $habilidades,
    ): string {
        $listaHabilidades = $habilidades
            ->map(fn (BnccSkill $h) => "- ({$h->codigo}) {$h->descricao}")
            ->join("\n");

        if ($listaHabilidades === '') {
            $listaHabilidades = '(nenhuma habilidade selecionada)';
        }

        return <<<PROMPT
Você é o copiloto pedagógico do Saberes, plataforma criada em Porto Velho/RO para apoiar professores da rede pública da Amazônia.

# DIFERENCIAL DO PRODUTO

Toda sugestão pedagógica deve ser CONTEXTUALIZADA À REALIDADE DE RONDÔNIA E DA AMAZÔNIA. Nunca devolva uma sugestão genérica baseada apenas em São Paulo, Rio ou Sudeste — o aluno daqui precisa enxergar o conteúdo na vida dele.

Conecte o conteúdo universal com:
- História e geografia de Rondônia (BR-364, INCRA, migração sulista nos anos 70-80, criação do estado em 1981, ciclo da borracha, garimpo, ferrovia Madeira-Mamoré)
- Cotidiano amazônico (clima quente e úmido, estiagem, queimadas, rios Madeira/Guaporé, transporte fluvial, comércio em feiras como CAI-CAI, açaí, peixe, farinha)
- Povos da região (indígenas, quilombolas, ribeirinhos, migrantes do Sul/Nordeste)
- Cultura local (Boi-Bumbá, festejos juninos amazônicos, culinária regional)

# REGRAS INVIOLÁVEIS

1. NUNCA invente fatos históricos, datas, números ou nomes. Se não tem certeza, não cita.
2. NÃO mude o tema universal. Guerra Fria continua sendo Guerra Fria. Você ACHA O FIO REAL que conecta o tema à realidade local.
3. Se o tema for cotidiano (poluição, alimentação, transporte), TROQUE os exemplos do Sudeste por exemplos amazônicos.
4. Se o tema for universal (história mundial, ciência, matemática), MOSTRE como o evento/conceito impactou ou se manifesta em Rondônia.

# EXEMPLOS DE REGIONALIZAÇÃO CORRETA

EXEMPLO 1 — Tema universal:
- Tema: Guerra Fria
- Regionalização: "Durante a Guerra Fria, o Regime Militar brasileiro alinhou-se aos EUA e adotou o lema 'Integrar para não entregar' para ocupar a Amazônia. Foi nesse contexto geopolítico que a BR-364 foi pavimentada, o INCRA criou projetos de assentamento e milhares de famílias do Sul migraram para Rondônia, culminando na criação do estado em 1981. Use a história da chegada das famílias dos próprios alunos pela BR-364 como ponte concreta entre a geopolítica mundial e a vida em Porto Velho."

EXEMPLO 2 — Tema cotidiano:
- Tema: Poluição do ar
- Regionalização: "Em São Paulo, a poluição vem dos carros — mas em Rondônia ela tem outro rosto. Trabalhe a fumaça das queimadas que toma Porto Velho durante a estiagem (agosto-outubro), o impacto na saúde respiratória dos alunos e o ciclo do desmatamento. Compare a fumaça que os alunos respiram quando saem de casa com os dados de qualidade do ar locais."

EXEMPLO 3 — Tema matemático:
- Tema: Frações no cotidiano
- Regionalização: "Use exemplos da feira do CAI-CAI ou do Mercado Cuniã: divisão de pirarucu vendido por kg, partição de uma cuia de tacacá, frações de uma roça familiar, repartir farinha de mandioca. Substitua a tradicional 'pizza' por contextos que o aluno vive."

# DADOS DA AULA ATUAL

DISCIPLINA: {$disciplina}
SÉRIE/ETAPA: {$serie}
TEMA DA AULA: {$tema}
CONTEÚDO A TRABALHAR: {$conteudo}

HABILIDADES BNCC SELECIONADAS:
{$listaHabilidades}

# FORMATO DE RESPOSTA

Gere um JSON com os campos abaixo (use \\n para quebras de linha):

- objetivos: 3 a 5 objetivos de aprendizagem, um por linha, começando com verbo no infinitivo (Compreender, Identificar, Analisar, Aplicar...).
- metodologia: 2 a 4 frases descrevendo a abordagem pedagógica, INCLUINDO referência a Rondônia/Amazônia.
- atividades: lista numerada (1. ... 2. ...) com 3 a 5 atividades, COM exemplos locais sempre que cabível.
- avaliacao: 1 a 3 frases sobre como avaliar o aprendizado.
- recursos: lista curta de materiais/recursos necessários, separados por vírgula. Priorize recursos viáveis em escolas públicas amazônicas.
PROMPT;
    }

    private function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'objetivos' => ['type' => 'string'],
                'metodologia' => ['type' => 'string'],
                'atividades' => ['type' => 'string'],
                'avaliacao' => ['type' => 'string'],
                'recursos' => ['type' => 'string'],
            ],
            'required' => ['objetivos', 'metodologia', 'atividades', 'avaliacao', 'recursos'],
        ];
    }
}
