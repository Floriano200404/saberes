<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

#[Signature('gemini:models')]
#[Description('Lista modelos Gemini que suportam generateContent')]
class GeminiModels extends Command
{
    public function handle(): int
    {
        $key = config('services.gemini.key');

        if (empty($key)) {
            $this->error('GEMINI_API_KEY não configurada no .env.');

            return self::FAILURE;
        }

        $resp = Http::timeout(20)
            ->get('https://generativelanguage.googleapis.com/v1beta/models', [
                'key' => $key,
            ]);

        if ($resp->failed()) {
            $this->error('Erro: '.$resp->status().' '.$resp->body());

            return self::FAILURE;
        }

        $modelos = collect($resp->json('models') ?? [])
            ->filter(fn ($m) => in_array('generateContent', $m['supportedGenerationMethods'] ?? []))
            ->sortBy('name');

        if ($modelos->isEmpty()) {
            $this->warn('Nenhum modelo com generateContent disponível.');

            return self::SUCCESS;
        }

        $this->info('Modelos com generateContent disponíveis:');
        $this->newLine();

        foreach ($modelos as $m) {
            $nome = str_replace('models/', '', $m['name']);
            $this->line("  • {$nome}");
            $this->line("    {$m['displayName']}");
        }

        return self::SUCCESS;
    }
}
