<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLessonPlanRequest;
use App\Models\BnccSkill;
use App\Models\LessonPlan;
use App\Models\LessonTopic;
use App\Services\LessonPlanAiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response;

class LessonPlanController extends Controller
{
    public function index(): Response
    {
        $planos = auth()->user()
            ->lessonPlans()
            ->withCount('bnccSkills')
            ->latest()
            ->get();

        return Inertia::render('LessonPlans/Index', [
            'planos' => $planos,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('LessonPlans/Create', [
            'disciplinas' => ['Linguagens', 'Matemática', 'Ciências da Natureza', 'Ciências Humanas'],
            'series' => ['Ensino Médio'],
            'temas' => LessonTopic::orderBy('disciplina')->orderBy('tema')->get(),
            'habilidades' => BnccSkill::orderBy('codigo')->get(),
        ]);
    }

    public function store(StoreLessonPlanRequest $request): RedirectResponse
    {
        $dados = $request->validated();
        $skillIds = $dados['bncc_skill_ids'] ?? [];
        unset($dados['bncc_skill_ids']);

        $plano = auth()->user()->lessonPlans()->create($dados);
        $plano->bnccSkills()->sync($skillIds);

        return redirect()->route('planos.show', $plano);
    }

    public function show(LessonPlan $plano): Response
    {
        abort_unless($plano->user_id === auth()->id(), 403);

        $plano->load('bnccSkills');

        return Inertia::render('LessonPlans/Show', [
            'plano' => $plano,
        ]);
    }

    public function sugerir(Request $request, LessonPlanAiService $ai): JsonResponse
    {
        $dados = $request->validate([
            'disciplina' => ['required', 'string'],
            'serie' => ['required', 'string'],
            'tema' => ['required', 'string'],
            'conteudo' => ['required', 'string'],
            'bncc_skill_ids' => ['array'],
            'bncc_skill_ids.*' => ['integer', 'exists:bncc_skills,id'],
        ]);

        $habilidades = BnccSkill::whereIn('id', $dados['bncc_skill_ids'] ?? [])->get();

        try {
            $sugestoes = $ai->sugerir(
                $dados['disciplina'],
                $dados['serie'],
                $dados['tema'],
                $dados['conteudo'],
                $habilidades,
            );
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json($sugestoes);
    }

    public function pdf(LessonPlan $plano): HttpResponse
    {
        abort_unless($plano->user_id === auth()->id(), 403);

        $plano->load('bnccSkills', 'user');

        $pdf = Pdf::loadView('pdf.lesson-plan', ['plano' => $plano]);

        $nome = 'planejamento-'.\Illuminate\Support\Str::slug($plano->tema).'.pdf';

        return $pdf->download($nome);
    }
}
