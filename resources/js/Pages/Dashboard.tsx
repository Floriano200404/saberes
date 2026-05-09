import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { LessonPlan, PageProps } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowRight, FolderOpen, Sparkles } from 'lucide-react';

interface Props {
    totalPlanos: number;
    ultimosPlanos: LessonPlan[];
}

export default function Dashboard({ totalPlanos, ultimosPlanos }: Props) {
    const user = usePage<PageProps>().props.auth.user;
    const primeiroNome = user.name.split(' ')[0];

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    Painel
                </h2>
            }
        >
            <Head title="Painel" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                    <Saudacao
                        nome={primeiroNome}
                        totalPlanos={totalPlanos}
                    />

                    <Atalhos />

                    {ultimosPlanos.length > 0 && (
                        <UltimosPlanos planos={ultimosPlanos} />
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

function Saudacao({
    nome,
    totalPlanos,
}: {
    nome: string;
    totalPlanos: number;
}) {
    return (
        <div className="rounded-lg bg-white p-8 shadow-sm">
            <h2 className="text-2xl font-bold text-gray-900">
                Olá, {nome} 👋
            </h2>
            <p className="mt-2 text-gray-600">
                {totalPlanos === 0
                    ? 'Vamos criar seu primeiro planejamento?'
                    : `Você já organizou ${totalPlanos} planejamento${totalPlanos > 1 ? 's' : ''}. Continue de onde parou.`}
            </p>
        </div>
    );
}

function Atalhos() {
    return (
        <div className="grid gap-4 sm:grid-cols-2">
            <Link
                href={route('planos.create')}
                className="group flex items-start gap-4 rounded-lg bg-sky-600 p-8 text-white shadow-sm transition hover:bg-sky-700"
            >
                <div className="rounded-lg bg-white/15 p-3">
                    <Sparkles className="h-6 w-6" />
                </div>
                <div className="flex-1">
                    <p className="text-sm font-semibold uppercase tracking-wide text-sky-100">
                        Começar agora
                    </p>
                    <h3 className="mt-1 text-2xl font-bold">
                        Novo planejamento
                    </h3>
                    <p className="mt-2 text-sm text-sky-100">
                        Selecione turma, conteúdo e habilidades BNCC.
                    </p>
                </div>
                <ArrowRight className="mt-1 h-5 w-5 transition group-hover:translate-x-1" />
            </Link>

            <Link
                href={route('planos.index')}
                className="flex items-start gap-4 rounded-lg bg-white p-8 shadow-sm ring-1 ring-gray-100 transition hover:ring-sky-200"
            >
                <div className="rounded-lg bg-amber-100 p-3 text-amber-700">
                    <FolderOpen className="h-6 w-6" />
                </div>
                <div className="flex-1">
                    <p className="text-sm font-semibold uppercase tracking-wide text-gray-500">
                        Histórico
                    </p>
                    <h3 className="mt-1 text-2xl font-bold text-gray-900">
                        Meus planejamentos
                    </h3>
                    <p className="mt-2 text-sm text-gray-600">
                        Acesse, visualize e exporte planos anteriores.
                    </p>
                </div>
            </Link>
        </div>
    );
}

function UltimosPlanos({ planos }: { planos: LessonPlan[] }) {
    return (
        <div className="rounded-lg bg-white p-6 shadow-sm">
            <div className="mb-4 flex items-center justify-between">
                <h3 className="text-sm font-semibold uppercase tracking-wide text-gray-700">
                    Últimos planejamentos
                </h3>
                <Link
                    href={route('planos.index')}
                    className="text-sm font-medium text-sky-600 hover:text-sky-700"
                >
                    Ver todos →
                </Link>
            </div>
            <ul className="divide-y divide-gray-100">
                {planos.map((plano) => (
                    <li key={plano.id}>
                        <Link
                            href={route('planos.show', plano.id)}
                            className="flex items-center justify-between py-3 transition hover:bg-gray-50"
                        >
                            <div>
                                <p className="font-medium text-gray-900">
                                    {plano.tema}
                                </p>
                                <p className="text-sm text-gray-500">
                                    {plano.disciplina} · {plano.serie}{' '}
                                    {plano.turma} · {plano.escola}
                                </p>
                            </div>
                            <div className="text-right text-sm text-gray-400">
                                {new Date(
                                    plano.created_at,
                                ).toLocaleDateString('pt-BR')}
                            </div>
                        </Link>
                    </li>
                ))}
            </ul>
        </div>
    );
}
