<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'user_id',
    'escola',
    'serie',
    'turma',
    'disciplina',
    'tema',
    'conteudo',
    'objetivos',
    'metodologia',
    'atividades',
    'avaliacao',
    'recursos',
])]
class LessonPlan extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bnccSkills(): BelongsToMany
    {
        return $this->belongsToMany(BnccSkill::class);
    }
}
