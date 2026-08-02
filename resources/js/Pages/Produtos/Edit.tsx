import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm } from '@inertiajs/react';
import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import Checkbox from '@/Components/Checkbox';

interface Categoria {
    id: number;
    nome: string;
}

export default function Edit({ produto, categorias = [] }: { produto: any, categorias: Categoria[] }) {
    
    // Verificação de segurança para evitar erro de 'undefined' antes do render
    if (!produto) return null;

    const { data, setData, put, processing, errors } = useForm({
        nome_produto: produto.nome_produto || '',
        sku: produto.sku || '', // Mesmo desabilitado no visual, o valor está aqui no estado
        descricao: produto.descricao || '',
        descricao_curta: produto.descricao_curta || '',
        preco_base: produto.preco_base || '',
        preco_promocional: produto.preco_promocional || '',
        estoque: produto.estoque || 0,
        categoria_id: produto.categoria_id || '',
        disponivel: !!produto.disponivel,
        destaque: !!produto.destaque,
        novidade: !!produto.novidade,
        visibilidade: produto.visibilidade || 'PUBLICO',
        custo_medio: produto.custo_medio || '',
        estoque_minimo: produto.estoque_minimo || 5,
        gerenciar_estoque: !!produto.gerenciar_estoque,
        baixa_estoque: !!produto.baixa_estoque,
        peso_kg: produto.peso_kg || '',
        comprimento_cm: produto.comprimento_cm || '',
        largura_cm: produto.largura_cm || '',
        altura_cm: produto.altura_cm || '',
        mais_vendido: !!produto.mais_vendido,
        data_publicacao: produto.data_publicacao ? produto.data_publicacao.replace(' ', 'T') : '',
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        
        // Usamos put para atualizar. O SKU irá no objeto 'data'
        put(route('produtos.update', produto.id), {
            preserveScroll: true,
            onSuccess: () => {
                // Não precisamos de alert, o Layout já mostra a Flash Message
            },
        });
    };

    return (
        <AuthenticatedLayout
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Editar Produto: {produto.nome_produto}</h2>}
        >
            <Head title="Editar Produto" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <form onSubmit={handleSubmit} className="bg-white p-6 shadow sm:rounded-lg space-y-6">
                        
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <InputLabel htmlFor="nome_produto" value="Nome do Produto" />
                                <TextInput
                                    id="nome_produto"
                                    className="mt-1 block w-full"
                                    value={data.nome_produto}
                                    onChange={(e) => setData('nome_produto', e.target.value)}
                                    required
                                />
                                <InputError message={errors.nome_produto} className="mt-2" />
                            </div>

                            <div>
                                <InputLabel htmlFor="sku" value="SKU (Código Único - Não editável)" />
                                <TextInput
                                    id="sku"
                                    className="mt-1 block w-full bg-gray-100 cursor-not-allowed" // Estilo de desabilitado
                                    readOnly // <--- USE READONLY EM VEZ DE DISABLED
                                    value={data.sku}
                                    required
                                />
                                <InputError message={errors.sku} className="mt-2" />
                            </div>
                        </div>

                        <div>
                            <InputLabel htmlFor="descricao_curta" value="Descrição Curta" />
                            <TextInput
                                id="descricao_curta"
                                className="mt-1 block w-full"
                                value={data.descricao_curta}
                                onChange={(e) => setData('descricao_curta', e.target.value)}
                            />
                            <InputError message={errors.descricao_curta} className="mt-2" />
                        </div>

                        <div>
                            <InputLabel htmlFor="descricao" value="Descrição Completa" />
                            <textarea
                                className="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                rows={4}
                                value={data.descricao}
                                onChange={(e) => setData('descricao', e.target.value)}
                            />
                            <InputError message={errors.descricao} className="mt-2" />
                        </div>

                        <div className="flex flex-wrap gap-6 border-t pt-4">
                            <label className="flex items-center">
                                <Checkbox
                                    checked={data.disponivel}
                                    onChange={(e) => setData('disponivel', e.target.checked)}
                                />
                                <span className="ms-2 text-sm text-gray-600">Disponível para venda</span>
                            </label>

                            <label className="flex items-center">
                                <Checkbox
                                    checked={data.destaque}
                                    onChange={(e) => setData('destaque', e.target.checked)}
                                />
                                <span className="ms-2 text-sm text-gray-600">Produto em Destaque</span>
                            </label>
                        </div>


                        {/* Seção 3: Preços e Categoria */}
<div className="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div>
        <InputLabel htmlFor="preco_base" value="Preço Base (R$)" />
        <TextInput
            id="preco_base"
            type="number"
            step="0.01"
            className="mt-1 block w-full"
            value={data.preco_base}
            onChange={(e) => setData('preco_base', e.target.value)}
        />
        <InputError message={errors.preco_base} className="mt-2" />
    </div>

    {/* O CAMPO QUE FALTOU: */}
    <div>
        <InputLabel htmlFor="preco_promocional" value="Preço Promo (R$)" />
        <TextInput
            id="preco_promocional"
            type="number"
            step="0.01"
            className="mt-1 block w-full text-green-600 font-bold"
            value={data.preco_promocional}
            onChange={(e) => setData('preco_promocional', e.target.value)}
        />
        <InputError message={errors.preco_promocional} className="mt-2" />
    </div>

    <div>
        <InputLabel htmlFor="estoque" value="Estoque Atual" />
        <TextInput
            id="estoque"
            type="number"
            className="mt-1 block w-full"
            value={data.estoque}
            onChange={(e) => setData('estoque', e.target.value)}
        />
        <InputError message={errors.estoque} className="mt-2" />
    </div>

    <div>
        <InputLabel htmlFor="categoria_id" value="Categoria" />
        <select
            id="categoria_id"
            className="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            value={data.categoria_id}
            onChange={(e) => setData('categoria_id', e.target.value)}
        >
            <option value="">Selecione...</option>
            {categorias.map((cat) => (
                <option key={cat.id} value={cat.id}>{cat.nome}</option>
            ))}
        </select>
        <InputError message={errors.categoria_id} className="mt-2" />
    </div>
</div>

                        {/* Nova Seção: Estoque e Custos */}
                        <div className="border-t pt-6">
                            <h3 className="text-lg font-medium mb-4 text-gray-700">Controle de Estoque e Custos</h3>
                            <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <InputLabel value="Custo Médio (R$)" />
                                    <TextInput type="number" step="0.01" className="w-full" value={data.custo_medio} onChange={e => setData('custo_medio', e.target.value)} />
                                </div>
                                <div>
                                    <InputLabel value="Estoque Mínimo" />
                                    <TextInput type="number" className="w-full" value={data.estoque_minimo} onChange={e => setData('estoque_minimo', e.target.value)} />
                                </div>
                                <div className="flex items-center mt-6">
                                    <Checkbox checked={data.gerenciar_estoque} onChange={e => setData('gerenciar_estoque', e.target.checked)} />
                                    <span className="ml-2 text-sm">Gerenciar Estoque</span>
                                </div>
                                <div className="flex items-center mt-6">
                                    <Checkbox checked={data.baixa_estoque} onChange={e => setData('baixa_estoque', e.target.checked)} />
                                    <span className="ml-2 text-sm">Dar Baixa Automática</span>
                                </div>
                            </div>
                        </div>

                        {/* Nova Seção: Dimensões Logísticas */}
                        <div className="border-t pt-6">
                            <h3 className="text-lg font-medium mb-4 text-gray-700">Dimensões e Peso (Frete)</h3>
                            <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <InputLabel value="Peso (kg)" />
                                    <TextInput type="number" step="0.001" className="w-full" value={data.peso_kg} onChange={e => setData('peso_kg', e.target.value)} />
                                </div>
                                <div>
                                    <InputLabel value="Comprimento (cm)" />
                                    <TextInput type="number" step="0.01" className="w-full" value={data.comprimento_cm} onChange={e => setData('comprimento_cm', e.target.value)} />
                                </div>
                                <div>
                                    <InputLabel value="Largura (cm)" />
                                    <TextInput type="number" step="0.01" className="w-full" value={data.largura_cm} onChange={e => setData('largura_cm', e.target.value)} />
                                </div>
                                <div>
                                    <InputLabel value="Altura (cm)" />
                                    <TextInput type="number" step="0.01" className="w-full" value={data.altura_cm} onChange={e => setData('altura_cm', e.target.value)} />
                                </div>
                            </div>
                        </div>

                        <div className="border-t pt-6 flex gap-6">
                            <label className="flex items-center">
                                <Checkbox checked={data.mais_vendido} onChange={e => setData('mais_vendido', e.target.checked)} />
                                <span className="ml-2 text-lg font-bold text-orange-400">Selo Mais Vendido</span>
                            </label>
                            
                            <div className="flex-1">
                                <InputLabel value="Data de Publicação" />
                                <TextInput type="datetime-local" className="w-full" value={data.data_publicacao} onChange={e => setData('data_publicacao', e.target.value)} />
                            </div>
                        </div>

                        <div className="flex items-center justify-end mt-4">
                            <PrimaryButton disabled={processing}>
                                {processing ? 'Salvando...' : 'Salvar Alterações'}
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}