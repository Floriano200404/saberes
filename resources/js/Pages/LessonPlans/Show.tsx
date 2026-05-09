import PrimaryButton from '@/Components/PrimaryButton';
import SecondaryButton from '@/Components/SecondaryButton';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { LessonPlan } from '@/types';
import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, FileDown } from 'lucide-react';

interface Props {
    plano: LessonPlan;
}

export default function Show({ plano }: Props) {
    const data = new Date(plano.created_at).toLocaleDateString('pt-BR');

    return (
        <AuthenticatedLayout
            header={
                <div className="flex items-center justify-between gap-3">
                    <h2 className="text-xl font-semibold leading-tight text-gray-800">
                        {plano.tema}
                    </h2>
                    <div className="flex items-center gap-2">
                        <Link href={route('planos.index')}>
                            <SecondaryButton className="inline-flex items-center gap-1">
                                <ArrowLeft className="h-4 w-4" />
                                Voltar
                            </SecondaryButton>
                        </Link>
                        <a href={route('planos.pdf', plano.id)}>
                            <PrimaryButton className="inline-flex items-center gap-2">
                                <FileDown className="h-4 w-4" />
                                Exportar PDF
                            </PrimaryButton>
                        </a>
                    </div>
                </div>
            }
        >
            <Head title={plano.tema} />

            <div className="py-12">
                <div className="mx-auto max-w-4xl space-y-6 sm:px-6 lg:px-8">
                    <Cabecalho plano={plano} data={data} />

                    <Secao titulo="Conteúdo">
                        <p className="whitespace-pre-wrap text-gray-700">
                            {plano.conteudo}
                        </p>
                    </Secao>

                    {plano.objetivos && (
                        <Secao titulo="Objetivos">
                            <Texto value={plano.objetivos} />
                        </Secao>
                    )}
                    {plano.metodologia && (
                        <Secao titulo="Metodologia">
                            <Texto value={plano.metodologia} />
                        </Secao>
                    )}
                    {plano.atividades && (
                        <Secao titulo="Atividades">
                            <Texto value={plano.atividades} />
                        </Secao>
                    )}
                    {plano.avaliacao && (
                        <Secao titulo="Avaliação">
                            <Texto value={plano.avaliacao} />
                        </Secao>
                    )}
                    {plano.recursos && (
                        <Secao titulo="Recursos">
                            <Texto value={plano.recursos} />
                        </Secao>
                    )}

                    {plano.bncc_skills && plano.bncc_skills.length > 0 && (
                        <Secao titulo="Habilidades BNCC">
                            <ul className="space-y-3">
                                {plano.bncc_skills.map((h) => (
                                    <li
                                        key={h.id}
                                        className="border-l-4 border-sky-500 pl-4"
                                    >
                                        <p className="font-mono text-xs text-sky-600">
                                            {h.codigo}
                                        </p>
                                        <p className="text-sm text-gray-700">
                                            {h.descricao}
                                        </p>
                                    </li>
                                ))}
                            </ul>
                        </Secao>
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

function Cabecalho({ plano, data }: { plano: LessonPlan; data: string }) {
    return (
        <div className="rounded-lg bg-white p-6 shadow-sm">
            <p className="text-xs uppercase tracking-wide text-gray-500">
                {plano.escola}
            </p>
            <p className="mt-1 text-lg font-semibold text-gray-900">
                {plano.disciplina} · {plano.serie} {plano.turma}
            </p>
            <p className="mt-2 text-sm text-gray-500">Criado em {data}</p>
        </div>
    );
}

function Secao({
    titulo,
    children,
}: {
    titulo: string;
    children: React.ReactNode;
}) {
    return (
        <section className="rounded-lg bg-white p-6 shadow-sm">
            <h3 className="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-700">
                {titulo}
            </h3>
            {children}
        </section>
    );
}

function Texto({ value }: { value: string }) {
    return <p className="whitespace-pre-wrap text-gray-700">{value}</p>;
}
