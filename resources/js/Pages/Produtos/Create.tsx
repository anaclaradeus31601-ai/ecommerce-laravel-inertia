import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm } from '@inertiajs/react';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import Checkbox from '@/Components/Checkbox';
import { ChangeEvent, FormEvent } from 'react';

interface AtributoVariacao {
    atributo_id: number;
    nome: string; 
    valor: string;
}

interface Variacao {
    sku_variacao: string;
    preco_adicional: string | number;
    estoque: number;
    atributos: AtributoVariacao[];
}

interface Categoria {
    id: number;
    nome: string;
}

interface ProdutoFormData {
    variacoes: Variacao[];
    nome_produto: string;
    sku: string;
    descricao: string;
    descricao_curta: string;
    preco_base: string | number;
    preco_promocional: string | number;
    custo_medio: string | number;
    estoque: number;
    estoque_minimo: number;
    gerenciar_estoque: boolean;
    baixa_estoque: boolean;
    peso_kg: string | number;
    comprimento_cm: string | number;
    largura_cm: string | number;
    altura_cm: string | number;
    disponivel: boolean;
    destaque: boolean;
    novidade: boolean;
    mais_vendido: boolean;
    visibilidade: string;
    categoria_id: string;
    data_publicacao: string;
}

export default function Create({ categorias = [] }: { categorias: Categoria[] }) {

    const { data, setData, post, processing, errors } = useForm<ProdutoFormData>({
        nome_produto: '',
        variacoes: [],
        sku: '',
        descricao: '',
        descricao_curta: '',
        preco_base: '',
        preco_promocional: '',
        custo_medio: '',
        estoque: 0,
        estoque_minimo: 5,
        gerenciar_estoque: true,
        baixa_estoque: true,
        peso_kg: '',
        comprimento_cm: '',
        largura_cm: '',
        altura_cm: '',
        disponivel: true,
        destaque: false,
        novidade: true,
        mais_vendido: false,
        visibilidade: 'PUBLICO',
        categoria_id: '',
        data_publicacao: new Date().toISOString().slice(0, 16),
    });

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        post(route('produtos.store'));
    };

    const addVariacao = () => {
        const novaVariacao: Variacao = {
            sku_variacao: `${data.sku}-VAR-${data.variacoes.length + 1}`,
            preco_adicional: 0,
            estoque: 0,
            atributos: [
                { atributo_id: 1, nome: 'Cor', valor: '' },
                { atributo_id: 2, nome: 'Tamanho', valor: '' }
            ]
        };
        setData('variacoes', [...data.variacoes, novaVariacao]);
    };

    const updateVariacao = (index: number, field: keyof Variacao, value: any) => {
        const novasVariacoes = [...data.variacoes];
        novasVariacoes[index] = { ...novasVariacoes[index], [field]: value };
        setData('variacoes', novasVariacoes);
    };

    const updateAtributo = (vIndex: number, aIndex: number, valor: string) => {
        const novasVariacoes = [...data.variacoes];
        novasVariacoes[vIndex].atributos[aIndex].valor = valor;
        setData('variacoes', novasVariacoes);
    };

    const handleInputChange = (field: keyof ProdutoFormData) =>
        (e: ChangeEvent<HTMLInputElement | HTMLTextAreaElement>) => {
            setData(field, e.target.value);
        };

    const handleCheckboxChange = (field: keyof ProdutoFormData) =>
        (e: ChangeEvent<HTMLInputElement>) => {
            setData(field, e.target.checked);
        };

    const handleNumberInputChange = (field: keyof ProdutoFormData) =>
        (e: ChangeEvent<HTMLInputElement>) => {
            const value = e.target.value;
            if (field === 'estoque') {
                setData(field, value === '' ? 0 : parseInt(value) || 0);
            } else {
                setData(field, value);
            }
        };

    return (
        <AuthenticatedLayout
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Cadastrar Novo Produto</h2>}
        >
            <Head title="Novo Produto" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <form onSubmit={handleSubmit} className="bg-white p-6 shadow sm:rounded-lg space-y-8">

                        {/* Seção 1: Identificação */}
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div className="md:col-span-2">
                                <InputLabel htmlFor="nome_produto" value="Nome do Produto" />
                                <TextInput
                                    id="nome_produto"
                                    className="mt-1 block w-full"
                                    value={data.nome_produto}
                                    onChange={handleInputChange('nome_produto')}
                                    required
                                />
                                <InputError message={errors.nome_produto} className="mt-2" />
                            </div>

                            <div>
                                <InputLabel htmlFor="sku" value="SKU (Código Único)" />
                                <TextInput
                                    id="sku"
                                    className="mt-1 block w-full"
                                    value={data.sku}
                                    onChange={handleInputChange('sku')}
                                    required
                                />
                                <InputError message={errors.sku} className="mt-2" />
                            </div>
                        </div>

                        {/* Seção 2: Descrições */}
                        <div className="space-y-4">
                            <div>
                                <InputLabel value="Descrição Curta" />
                                <TextInput
                                    className="mt-1 block w-full"
                                    value={data.descricao_curta}
                                    onChange={handleInputChange('descricao_curta')}
                                />
                            </div>
                            <div>
                                <InputLabel value="Descrição Completa" />
                                <textarea
                                    className="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    rows={3}
                                    value={data.descricao}
                                    onChange={handleInputChange('descricao')}
                                />
                            </div>
                        </div>

                        {/* Seção 3: Financeiro e Categoria */}
                        <div className="grid grid-cols-1 md:grid-cols-4 gap-6 border-t pt-6">
                            <div>
                                <InputLabel value="Preço Base (R$)" />
                                <TextInput
                                    type="number"
                                    step="0.01"
                                    className="w-full"
                                    value={data.preco_base}
                                    onChange={handleInputChange('preco_base')}
                                    required
                                />
                                <InputError message={errors.preco_base} className="mt-2" />
                            </div>
                            <div>
                                <InputLabel value="Preço Promo (R$)" />
                                <TextInput
                                    type="number"
                                    step="0.01"
                                    className="w-full"
                                    value={data.preco_promocional}
                                    onChange={handleInputChange('preco_promocional')}
                                />
                            </div>
                            <div>
                                <InputLabel value="Estoque Geral" />
                                <TextInput
                                    type="number"
                                    className="w-full"
                                    value={data.estoque}
                                    onChange={handleNumberInputChange('estoque')}
                                    required
                                />
                            </div>
                            <div>
                                <InputLabel value="Categoria" />
                                <select
                                    className="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    value={data.categoria_id}
                                    onChange={(e: ChangeEvent<HTMLSelectElement>) => setData('categoria_id', e.target.value)}
                                    required
                                >
                                    <option value="">Selecione...</option>
                                    {categorias.map((cat) => (
                                        <option key={cat.id} value={cat.id}>{cat.nome}</option>
                                    ))}
                                </select>
                            </div>
                        </div>

                        {/* SEÇÃO 4: GRADE DE VARIAÇÕES */}
                        <div className="bg-gray-50 p-6 shadow-inner sm:rounded-lg border-t-4 border-indigo-500">
                            <div className="flex justify-between items-center mb-6">
                                <div>
                                    <h3 className="text-lg font-bold text-gray-800">Variações e Atributos</h3>
                                    <p className="text-sm text-gray-500">Defina cores, tamanhos e preços adicionais.</p>
                                </div>
                                <button
                                    type="button"
                                    onClick={addVariacao}
                                    className="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition"
                                >
                                    + Adicionar Variante
                                </button>
                            </div>

                            <div className="space-y-4">
                                {data.variacoes.length === 0 && (
                                    <div className="text-center py-8 border-2 border-dashed border-gray-300 rounded-lg text-gray-400">
                                        Nenhuma variação adicionada.
                                    </div>
                                )}
                                {data.variacoes.map((variacao, vIndex) => (
                                    <div key={vIndex} className="p-4 border bg-white rounded-lg grid grid-cols-1 md:grid-cols-4 gap-4 items-end shadow-sm">
                                        <div>
                                            <InputLabel value="SKU Var." />
                                            <TextInput
                                                className="w-full text-sm"
                                                value={variacao.sku_variacao}
                                                onChange={(e) => updateVariacao(vIndex, 'sku_variacao', e.target.value)}
                                            />
                                        </div>

                                        {variacao.atributos.map((atrib, aIndex) => (
                                            <div key={aIndex}>
                                                <InputLabel value={atrib.nome} />
                                                <TextInput
                                                    className="w-full text-sm"
                                                    value={atrib.valor}
                                                    onChange={(e) => updateAtributo(vIndex, aIndex, e.target.value)}
                                                />
                                            </div>
                                        ))}

                                        <div className="flex gap-2 items-end">
                                            <div className="flex-1">
                                                <InputLabel value="Estoque" />
                                                <TextInput
                                                    type="number"
                                                    className="w-full text-sm"
                                                    value={variacao.estoque}
                                                    onChange={(e) => updateVariacao(vIndex, 'estoque', e.target.value)}
                                                />
                                            </div>
                                            <button
                                                type="button"
                                                onClick={() => {
                                                    const novas = [...data.variacoes];
                                                    novas.splice(vIndex, 1);
                                                    setData('variacoes', novas);
                                                }}
                                                className="bg-red-100 text-red-600 p-2 rounded hover:bg-red-200"
                                            >
                                                Remover
                                            </button>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>

                        {/* Seção 5: Flags (Status do Produto) */}
                        <div className="flex flex-wrap gap-6 bg-gray-100 p-4 rounded-lg">
                            <label className="flex items-center space-x-2 cursor-pointer">
                                <Checkbox checked={data.disponivel} onChange={handleCheckboxChange('disponivel')} />
                                <span className="text-sm font-medium text-gray-700">Disponível para venda</span>
                            </label>
                            <label className="flex items-center space-x-2 cursor-pointer">
                                <Checkbox checked={data.destaque} onChange={handleCheckboxChange('destaque')} />
                                <span className="text-sm font-medium text-gray-700">Destaque</span>
                            </label>
                            <label className="flex items-center space-x-2 cursor-pointer">
                                <Checkbox checked={data.novidade} onChange={handleCheckboxChange('novidade')} />
                                <span className="text-sm font-medium text-gray-700">Novidade</span>
                            </label>
                        </div>

                        <div className="flex items-center justify-end border-t pt-6">
                            <PrimaryButton disabled={processing}>
                                {processing ? 'Gravando...' : 'Criar Produto com Grade'}
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}