<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['codigo', 'disciplina', 'serie', 'descricao'])]
class BnccSkill extends Model
{
    public function lessonPlans(): BelongsToMany
    {
        return $this->belongsToMany(LessonPlan::class);
    }

    public function lessonTopics(): BelongsToMany
    {
        return $this->belongsToMany(LessonTopic::class);
    }
}
