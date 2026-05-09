export interface User {
    id: number;
    name: string;
    email: string;
    email_verified_at?: string;
}

export interface BnccSkill {
    id: number;
    codigo: string;
    disciplina: string;
    serie: string;
    descricao: string;
}

export interface LessonTopic {
    id: number;
    disciplina: string;
    serie: string;
    tema: string;
    conteudo_padrao: string;
}

export interface LessonPlan {
    id: number;
    user_id: number;
    escola: string;
    serie: string;
    turma: string;
    disciplina: string;
    tema: string;
    conteudo: string;
    objetivos: string | null;
    metodologia: string | null;
    atividades: string | null;
    avaliacao: string | null;
    recursos: string | null;
    created_at: string;
    updated_at: string;
    bncc_skills?: BnccSkill[];
    bncc_skills_count?: number;
}

export type PageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    auth: {
        user: User;
    };
};
