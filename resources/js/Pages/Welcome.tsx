import { PageProps } from '@/types';
import { Head, Link } from '@inertiajs/react';
import { BookOpenCheck, FileDown, Zap } from 'lucide-react';

export default function Welcome({ auth }: PageProps) {
    return (
        <>
            <Head title="Saberes — Copiloto pedagógico" />
            <div className="min-h-screen bg-gradient-to-b from-sky-50 via-white to-white">
                <header className="mx-auto flex max-w-6xl items-center justify-between px-6 py-6">
                    <div className="text-2xl font-bold text-sky-700">
                        Saberes
                    </div>
                    <nav className="flex items-center gap-3 text-sm">
                        {auth.user ? (
                            <Link
                                href={route('dashboard')}
                                className="rounded-lg bg-sky-600 px-4 py-2 font-medium text-white shadow-sm transition hover:bg-sky-700"
                            >
                                Ir para o painel
                            </Link>
                        ) : (
                            <>
                                <Link
                                    href={route('login')}
                                    className="px-4 py-2 font-medium text-gray-700 transition hover:text-sky-700"
                                >
                                    Entrar
                                </Link>
                                <Link
                                    href={route('register')}
                                    className="rounded-lg bg-sky-600 px-4 py-2 font-medium text-white shadow-sm transition hover:bg-sky-700"
                                >
                                    Criar conta
                                </Link>
                            </>
                        )}
                    </nav>
                </header>

                <main className="mx-auto max-w-4xl px-6 py-20 text-center">
                    <p className="mb-4 text-sm font-semibold uppercase tracking-widest text-sky-600">
                        Copiloto pedagógico
                    </p>
                    <h1 className="text-5xl font-bold leading-tight text-gray-900 sm:text-6xl">
                        Devolva tempo
                        <br />
                        para o que importa:
                        <br />
                        <span className="text-sky-600">
                            ensinar.
                        </span>
                    </h1>
                    <p className="mx-auto mt-6 max-w-2xl text-lg text-gray-600">
                        Crie planejamentos pedagógicos alinhados à BNCC em
                        minutos. Selecione a turma, o conteúdo e exporte um PDF
                        pronto para entregar à coordenação.
                    </p>

                    <div className="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        {auth.user ? (
                            <Link
                                href={route('planos.create')}
                                className="rounded-lg bg-sky-600 px-6 py-3 text-base font-semibold text-white shadow-md transition hover:bg-sky-700"
                            >
                                Criar novo planejamento
                            </Link>
                        ) : (
                            <Link
                                href={route('register')}
                                className="rounded-lg bg-sky-600 px-6 py-3 text-base font-semibold text-white shadow-md transition hover:bg-sky-700"
                            >
                                Começar grátis
                            </Link>
                        )}
                    </div>

                    <div className="mt-20 grid gap-6 sm:grid-cols-3">
                        <Beneficio
                            Icone={Zap}
                            titulo="Rápido"
                            descricao="Do conteúdo ao PDF em menos de 5 minutos."
                        />
                        <Beneficio
                            Icone={BookOpenCheck}
                            titulo="Alinhado à BNCC"
                            descricao="Habilidades catalogadas por disciplina e série."
                        />
                        <Beneficio
                            Icone={FileDown}
                            titulo="Pronto para entregar"
                            descricao="Exporte em PDF padronizado a qualquer momento."
                        />
                    </div>
                </main>

                <footer className="border-t border-gray-200 py-8 text-center text-sm text-gray-500">
                    Feito para professores da rede pública brasileira.
                </footer>
            </div>
        </>
    );
}

function Beneficio({
    Icone,
    titulo,
    descricao,
}: {
    Icone: React.ComponentType<{ className?: string }>;
    titulo: string;
    descricao: string;
}) {
    return (
        <div className="rounded-lg bg-white p-6 text-left shadow-sm ring-1 ring-gray-100">
            <div className="mb-3 inline-flex rounded-lg bg-amber-100 p-2 text-amber-700">
                <Icone className="h-5 w-5" />
            </div>
            <h3 className="font-semibold text-gray-900">{titulo}</h3>
            <p className="mt-2 text-sm text-gray-600">{descricao}</p>
        </div>
    );
}
