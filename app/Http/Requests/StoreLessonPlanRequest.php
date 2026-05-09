<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLessonPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'escola' => ['required', 'string', 'max:255'],
            'serie' => ['required', 'string', 'max:255'],
            'turma' => ['required', 'string', 'max:255'],
            'disciplina' => ['required', 'string', 'max:255'],
            'tema' => ['required', 'string', 'max:255'],
            'conteudo' => ['required', 'string'],
            'objetivos' => ['nullable', 'string'],
            'metodologia' => ['nullable', 'string'],
            'atividades' => ['nullable', 'string'],
            'avaliacao' => ['nullable', 'string'],
            'recursos' => ['nullable', 'string'],
            'bncc_skill_ids' => ['nullable', 'array'],
            'bncc_skill_ids.*' => ['integer', 'exists:bncc_skills,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'escola.required' => 'Informe a escola.',
            'serie.required' => 'Informe a série.',
            'turma.required' => 'Informe a turma.',
            'disciplina.required' => 'Informe a disciplina.',
            'tema.required' => 'Informe o tema da aula.',
            'conteudo.required' => 'Descreva o conteúdo a ser trabalhado.',
            'bncc_skill_ids.*.exists' => 'Uma das habilidades selecionadas é inválida.',
        ];
    }
}
