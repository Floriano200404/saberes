import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import SecondaryButton from '@/Components/SecondaryButton';
import TextInput from '@/Components/TextInput';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { BnccSkill, LessonTopic } from '@/types';
import { Head, Link, useForm } from '@inertiajs/react';
import axios from 'axios';
import { Loader2, Sparkles } from 'lucide-react';
import { FormEventHandler, useMemo, useState } from 'react';

const CAMPOS_IA = [
    'objetivos',
    'metodologia',
    'atividades',
    'avaliacao',
    'recursos',
] as const;
type CampoIA = (typeof CAMPOS_IA)[number];

interface Props {
    disciplinas: string[];
    series: string[];
    temas: LessonTopic[];
    habilidades: BnccSkill[];
}

export default function Create({
    disciplinas,
    series,
    temas,
    habilidades,
}: Props) {
    const { data, setData, post, processing, errors } = useForm({
        escola: '',
        serie: '',
        turma: '',
        disciplina: '',
        tema: '',
        conteudo: '',
        objetivos: '',
        metodologia: '',
        atividades: '',
        avaliacao: '',
        recursos: '',
        bncc_skill_ids: [] as number[],
    });

    const [gerandoSugestao, setGerandoSugestao] = useState(false);
    const [erroSugestao, setErroSugestao] = useState<string | null>(null);

    const temasFiltrados = useMemo(
        () =>
            temas.filter(
                (t) =>
                    t.disciplina === data.disciplina &&
                    t.serie === data.serie,
            ),
        [temas, data.disciplina, data.serie],
    );

    const habilidadesFiltradas = useMemo(
        () =>
            habilidades.filter(
                (h) =>
                    h.disciplina === data.disciplina &&
                    h.serie === data.serie,
            ),
        [habilidades, data.disciplina, data.serie],
    );

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route('planos.store'));
    };

    const trocarDisciplina = (valor: string) => {
        setData((d) => ({
            ...d,
            disciplina: valor,
            tema: '',
            conteudo: '',
            bncc_skill_ids: [],
        }));
    };

    const trocarSerie = (valor: string) => {
        setData((d) => ({
            ...d,
            serie: valor,
            tema: '',
            conteudo: '',
            bncc_skill_ids: [],
        }));
    };

    const selecionarTema = (tema: string) => {
        const escolhido = temasFiltrados.find((t) => t.tema === tema);
        setData((d) => ({
            ...d,
            tema,
            conteudo: escolhido?.conteudo_padrao ?? '',
        }));
    };

    const toggleSkill = (id: number) => {
        setData(
            'bncc_skill_ids',
            data.bncc_skill_ids.includes(id)
                ? data.bncc_skill_ids.filter((s) => s !== id)
                : [...data.bncc_skill_ids, id],
        );
    };

    const gerarSugestao = async () => {
        setErroSugestao(null);

        if (!data.disciplina || !data.serie || !data.tema || !data.conteudo) {
            setErroSugestao(
                'Preencha disciplina, série, tema e conteúdo antes de gerar sugestões.',
            );
            return;
        }

        setGerandoSugestao(true);
        try {
            const { data: sugestoes } = await axios.post<
                Record<CampoIA, string>
            >(route('planos.sugerir'), {
                disciplina: data.disciplina,
                serie: data.serie,
                tema: data.tema,
                conteudo: data.conteudo,
                bncc_skill_ids: data.bncc_skill_ids,
            });

            CAMPOS_IA.forEach((campo) => {
                if (sugestoes[campo]) {
                    setData(campo, sugestoes[campo]);
                }
            });
        } catch (err) {
            const msg =
                (err as { response?: { data?: { message?: string } } })
                    ?.response?.data?.message ??
                'Não foi possível gerar sugestões agora.';
            setErroSugestao(msg);
        } finally {
            setGerandoSugestao(false);
        }
    };

    const podeEscolherSerie = !!data.disciplina;
    const podeEscolherTema = !!data.disciplina && !!data.serie;

    return (
        <AuthenticatedLayout
            header={
                <div>
                    <h2 className="text-xl font-semibold leading-tight text-gray-800">
                        Vamos planejar sua próxima aula
                    </h2>
                    <p className="mt-1 text-sm text-gray-500">
                        Escolha a disciplina, série e tema. A IA gera o resto.
                    </p>
                </div>
            }
        >
            <Head title="Novo planejamento" />

            <div className="py-12">
                <div className="mx-auto max-w-4xl sm:px-6 lg:px-8">
                    <form
                        onSubmit={submit}
                        className="space-y-6 rounded-lg bg-white p-8 shadow-sm"
                    >
                        <Secao titulo="Turma">
                            <div className="grid gap-4 sm:grid-cols-2">
                                <Campo label="Escola" erro={errors.escola}>
                                    <TextInput
                                        value={data.escola}
                                        onChange={(e) =>
                                            setData('escola', e.target.value)
                                        }
                                        className="w-full"
                                        placeholder="Ex: EEEFM Major Guapindaia"
                                    />
                                </Campo>
                                <Campo label="Turma" erro={errors.turma}>
                                    <TextInput
                                        value={data.turma}
                                        onChange={(e) =>
                                            setData('turma', e.target.value)
                                        }
                                        className="w-full"
                                        placeholder="Ex: A"
                                    />
                                </Campo>
                                <Campo
                                    label="Disciplina"
                                    erro={errors.disciplina}
                                >
                                    <Select
                                        value={data.disciplina}
                                        onChange={trocarDisciplina}
                                        placeholder="Selecione a disciplina"
                                        opcoes={disciplinas.map((d) => ({
                                            value: d,
                                            label: d,
                                        }))}
                                    />
                                </Campo>
                                <Campo label="Série" erro={errors.serie}>
                                    <Select
                                        value={data.serie}
                                        onChange={trocarSerie}
                                        placeholder={
                                            podeEscolherSerie
                                                ? 'Selecione a série'
                                                : 'Escolha a disciplina primeiro'
                                        }
                                        opcoes={series.map((s) => ({
                                            value: s,
                                            label: s,
                                        }))}
                                        disabled={!podeEscolherSerie}
                                    />
                                </Campo>
                            </div>
                        </Secao>

                        <Secao titulo="Conteúdo da aula">
                            <Campo label="Tema" erro={errors.tema}>
                                <Select
                                    value={data.tema}
                                    onChange={selecionarTema}
                                    placeholder={
                                        podeEscolherTema
                                            ? temasFiltrados.length > 0
                                                ? 'Selecione o tema'
                                                : 'Nenhum tema cadastrado para essa combinação'
                                            : 'Escolha disciplina e série primeiro'
                                    }
                                    opcoes={temasFiltrados.map((t) => ({
                                        value: t.tema,
                                        label: t.tema,
                                    }))}
                                    disabled={
                                        !podeEscolherTema ||
                                        temasFiltrados.length === 0
                                    }
                                />
                            </Campo>
                            <Campo
                                label="O que será trabalhado"
                                erro={errors.conteudo}
                            >
                                <textarea
                                    value={data.conteudo}
                                    onChange={(e) =>
                                        setData('conteudo', e.target.value)
                                    }
                                    rows={3}
                                    className="block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                                    placeholder="Auto-preenchido ao escolher o tema. Você pode editar."
                                />
                            </Campo>
                        </Secao>

                        <Secao titulo="Habilidades BNCC">
                            {!podeEscolherTema ? (
                                <p className="rounded-md bg-gray-50 p-4 text-sm text-gray-500">
                                    Escolha disciplina e série para ver as
                                    habilidades disponíveis.
                                </p>
                            ) : habilidadesFiltradas.length === 0 ? (
                                <p className="rounded-md bg-gray-50 p-4 text-sm text-gray-500">
                                    Nenhuma habilidade BNCC cadastrada para essa
                                    combinação.
                                </p>
                            ) : (
                                <>
                                    <p className="mb-3 text-sm text-gray-600">
                                        Selecione as habilidades trabalhadas
                                        nesta aula. ({habilidadesFiltradas.length}{' '}
                                        disponíveis)
                                    </p>
                                    <div className="max-h-80 space-y-2 overflow-y-auto pr-2">
                                        {habilidadesFiltradas.map((h) => (
                                            <label
                                                key={h.id}
                                                className="flex cursor-pointer items-start gap-3 rounded-md border border-gray-200 p-3 hover:bg-gray-50"
                                            >
                                                <input
                                                    type="checkbox"
                                                    checked={data.bncc_skill_ids.includes(
                                                        h.id,
                                                    )}
                                                    onChange={() =>
                                                        toggleSkill(h.id)
                                                    }
                                                    className="mt-1 rounded border-gray-300 text-sky-600 focus:ring-sky-500"
                                                />
                                                <div>
                                                    <p className="font-mono text-xs text-sky-600">
                                                        {h.codigo}
                                                    </p>
                                                    <p className="text-sm text-gray-700">
                                                        {h.descricao}
                                                    </p>
                                                </div>
                                            </label>
                                        ))}
                                    </div>
                                </>
                            )}
                            <InputError
                                message={errors.bncc_skill_ids}
                                className="mt-2"
                            />
                        </Secao>

                        <div className="rounded-lg border-2 border-dashed border-amber-300 bg-amber-50 p-5">
                            <div className="flex items-start justify-between gap-4">
                                <div className="flex items-start gap-3">
                                    <div className="rounded-lg bg-amber-200 p-2 text-amber-800">
                                        <Sparkles className="h-5 w-5" />
                                    </div>
                                    <div>
                                        <p className="text-sm font-semibold text-amber-900">
                                            Autopreenchimento com IA
                                        </p>
                                        <p className="mt-1 text-xs text-amber-800">
                                            A IA gera objetivos, metodologia,
                                            atividades, avaliação e recursos
                                            contextualizados à realidade de
                                            Rondônia.
                                        </p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    onClick={gerarSugestao}
                                    disabled={gerandoSugestao}
                                    className="inline-flex shrink-0 items-center gap-2 rounded-md bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    {gerandoSugestao ? (
                                        <>
                                            <Loader2 className="h-4 w-4 animate-spin" />
                                            Gerando…
                                        </>
                                    ) : (
                                        <>
                                            <Sparkles className="h-4 w-4" />
                                            Gerar sugestões
                                        </>
                                    )}
                                </button>
                            </div>
                            {erroSugestao && (
                                <p className="mt-3 rounded-md bg-red-100 p-2 text-sm text-red-700">
                                    {erroSugestao}
                                </p>
                            )}
                        </div>

                        <Secao titulo="Plano pedagógico">
                            <Campo label="Objetivos" erro={errors.objetivos}>
                                <Textarea
                                    value={data.objetivos}
                                    onChange={(v) => setData('objetivos', v)}
                                />
                            </Campo>
                            <Campo
                                label="Metodologia"
                                erro={errors.metodologia}
                            >
                                <Textarea
                                    value={data.metodologia}
                                    onChange={(v) => setData('metodologia', v)}
                                />
                            </Campo>
                            <Campo label="Atividades" erro={errors.atividades}>
                                <Textarea
                                    value={data.atividades}
                                    onChange={(v) => setData('atividades', v)}
                                />
                            </Campo>
                            <Campo label="Avaliação" erro={errors.avaliacao}>
                                <Textarea
                                    value={data.avaliacao}
                                    onChange={(v) => setData('avaliacao', v)}
                                />
                            </Campo>
                            <Campo label="Recursos" erro={errors.recursos}>
                                <Textarea
                                    value={data.recursos}
                                    onChange={(v) => setData('recursos', v)}
                                />
                            </Campo>
                        </Secao>

                        <div className="flex items-center justify-end gap-3 border-t border-gray-200 pt-6">
                            <Link href={route('planos.index')}>
                                <SecondaryButton>Cancelar</SecondaryButton>
                            </Link>
                            <PrimaryButton disabled={processing}>
                                {processing ? 'Salvando…' : 'Salvar plano'}
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </AuthenticatedLayout>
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
        <section>
            <h3 className="mb-4 text-sm font-semibold uppercase tracking-wide text-gray-700">
                {titulo}
            </h3>
            <div className="space-y-4">{children}</div>
        </section>
    );
}

function Campo({
    label,
    erro,
    children,
}: {
    label: string;
    erro?: string;
    children: React.ReactNode;
}) {
    return (
        <div>
            <InputLabel value={label} />
            <div className="mt-1">{children}</div>
            <InputError message={erro} className="mt-2" />
        </div>
    );
}

function Select({
    value,
    onChange,
    opcoes,
    placeholder,
    disabled,
}: {
    value: string;
    onChange: (v: string) => void;
    opcoes: { value: string; label: string }[];
    placeholder?: string;
    disabled?: boolean;
}) {
    return (
        <select
            value={value}
            onChange={(e) => onChange(e.target.value)}
            disabled={disabled}
            className="block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 disabled:cursor-not-allowed disabled:bg-gray-50 disabled:text-gray-400"
        >
            <option value="">{placeholder ?? 'Selecione…'}</option>
            {opcoes.map((o) => (
                <option key={o.value} value={o.value}>
                    {o.label}
                </option>
            ))}
        </select>
    );
}

function Textarea({
    value,
    onChange,
}: {
    value: string;
    onChange: (v: string) => void;
}) {
    return (
        <textarea
            value={value}
            onChange={(e) => onChange(e.target.value)}
            rows={3}
            className="block w-full rounded-md border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
        />
    );
}
