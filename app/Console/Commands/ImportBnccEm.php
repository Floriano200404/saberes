<?php

namespace App\Console\Commands;

use App\Models\BnccSkill;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Smalot\PdfParser\Parser;

#[Signature('bncc:import-em {arquivo : Caminho do PDF do BNCC do Ensino Médio}')]
#[Description('Importa habilidades BNCC do Ensino Médio a partir do PDF oficial')]
class ImportBnccEm extends Command
{
    private const MAPA_AREA = [
        'LGG' => 'Linguagens',
        'MAT' => 'Matemática',
        'CNT' => 'Ciências da Natureza',
        'CHS' => 'Ciências Humanas',
    ];

    public function handle(): int
    {
        $arquivo = $this->argument('arquivo');

        if (! file_exists($arquivo)) {
            $this->error("Arquivo não encontrado: {$arquivo}");

            return self::FAILURE;
        }

        $this->info('Lendo PDF... (pode demorar uns segundos)');
        $parser = new Parser();
        $texto = $parser->parseFile($arquivo)->getText();

        $padrao = '/\(EM13([A-Z]{2,4})(\d{3})\)\s*(.{20,800}?)(?=\(EM13[A-Z]{2,4}\d{3}\)|COMPETÊNCIA ESPECÍFICA|$)/s';
        preg_match_all($padrao, $texto, $matches);

        $total = count($matches[0]);
        $this->info("Encontradas {$total} habilidades.");

        if ($total === 0) {
            $this->error('Nenhuma habilidade encontrada. Verifique o PDF.');

            return self::FAILURE;
        }

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $importadas = 0;
        $puladas = 0;

        foreach ($matches[1] as $i => $area) {
            if (! isset(self::MAPA_AREA[$area])) {
                $puladas++;
                $bar->advance();

                continue;
            }

            $codigo = 'EM13'.$area.$matches[2][$i];
            $descricao = trim(preg_replace('/\s+/', ' ', $matches[3][$i]));

            BnccSkill::updateOrCreate(
                ['codigo' => $codigo],
                [
                    'disciplina' => self::MAPA_AREA[$area],
                    'serie' => 'Ensino Médio',
                    'descricao' => $descricao,
                ],
            );

            $importadas++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Importadas: {$importadas} habilidades.");

        if ($puladas > 0) {
            $this->warn("Puladas (área desconhecida): {$puladas}");
        }

        return self::SUCCESS;
    }
}
