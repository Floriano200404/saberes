import PrimaryButton from '@/Components/PrimaryButton';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { LessonPlan } from '@/types';
import { Head, Link } from '@inertiajs/react';

interface Props {
    planos: LessonPlan[];
}

export default function Index({ planos }: Props) {
    return (
        <AuthenticatedLayout
            header={
                <div className="flex items-center justify-between">
                    <h2 className="text-xl font-semibold leading-tight text-gray-800">
                        Meus planejamentos
                    </h2>
                    <Link href={route('planos.create')}>
                        <PrimaryButton>+ Novo planejamento</PrimaryButton>
                    </Link>
                </div>
            }
        >
            <Head title="Planejamentos" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    {planos.length === 0 ? (
                        <EstadoVazio />
                    ) : (
                        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            {planos.map((plano) => (
                                <CardPlano key={plano.id} plano={plano} />
                            ))}
                        </div>
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

function CardPlano({ plano }: { plano: LessonPlan }) {
    const data = new Date(plano.created_at).toLocaleDateString('pt-BR');

    return (
        <Link
            href={route('planos.show', plano.id)}
            className="block overflow-hidden rounded-lg bg-white shadow-sm transition hover:shadow-md"
        >
            <div className="p-6">
                <p className="text-xs uppercase tracking-wide text-gray-500">
                    {plano.disciplina} · {plano.serie} {plano.turma}
                </p>
                <h3 className="mt-2 text-lg font-semibold text-gray-900">
                    {plano.tema}
                </h3>
                <p className="mt-1 line-clamp-2 text-sm text-gray-600">
                    {plano.conteudo}
                </p>
                <div className="mt-4 flex items-center justify-between text-xs text-gray-500">
                    <span>{plano.escola}</span>
                    <span>{data}</span>
                </div>
                {typeof plano.bncc_skills_count === 'number' &&
                    plano.bncc_skills_count > 0 && (
                        <p className="mt-2 text-xs text-sky-600">
                            {plano.bncc_skills_count} habilidade
                            {plano.bncc_skills_count > 1 ? 's' : ''} BNCC
                        </p>
                    )}
            </div>
        </Link>
    );
}

function EstadoVazio() {
    return (
        <div className="rounded-lg bg-white p-12 text-center shadow-sm">
            <h3 className="text-lg font-semibold text-gray-900">
                Nenhum planejamento ainda
            </h3>
            <p className="mt-2 text-sm text-gray-600">
                Crie seu primeiro plano de aula em poucos cliques.
            </p>
            <Link href={route('planos.create')} className="mt-6 inline-block">
                <PrimaryButton>Criar primeiro plano</PrimaryButton>
            </Link>
        </div>
    );
}
