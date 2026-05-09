<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['disciplina', 'serie', 'tema', 'conteudo_padrao'])]
class LessonTopic extends Model
{
    public function bnccSkills(): BelongsToMany
    {
        return $this->belongsToMany(BnccSkill::class);
    }
}
