import { Head, Link, router } from "@inertiajs/react";
import { useState, useEffect } from "react";
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

interface Produto {
    id: number;
    nome_produto: string;
    descricao: string;
    preco_base: number;
}

interface Props {
    produtos: Produto[];
    filters: {
        search?: string;
    };
}

export default function Index({ produtos, filters }: Props) {
    const [search, setSearch] = useState(filters.search || "");

    // Função de deletar movida para dentro do componente para facilitar o uso do router
    const confirmarExclusao = (id: number) => {
        if (confirm("Tem certeza que deseja apagar este produto?")) {
            router.delete(route('produtos.destroy', id), {
                preserveScroll: true,
                // Removi o alert porque o flash message do Layout já vai avisar
            });
        }
    };

    useEffect(() => {
        const delayDebounceFn = setTimeout(() => {
            router.get(
                route('produtos.index'), 
                { search: search }, 
                { 
                    preserveState: true, 
                    replace: true 
                }
            );
        }, 300);

        return () => clearTimeout(delayDebounceFn);
    }, [search]);

    return (
        <AuthenticatedLayout
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Vendo Produtos</h2>}
        >
            <Head title="Listagem de Produtos" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        
                        <div className="flex justify-between items-center mb-6">
                            <input
                                type="text"
                                placeholder="Pesquisar produtos..."
                                className="border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 w-64"
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                            />
                            
                            {/* Botão de Criar Novo (Opcional, mas útil) */}
                            <Link 
                                href={route('produtos.create')} 
                                className="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800 transition"
                            >
                                + Novo Produto
                            </Link>
                        </div>
                        
                        <div className="overflow-x-auto">
                            <table className="w-full text-sm text-center text-gray-500 border-collapse">
                                <thead className="text-xs text-gray-700 uppercase bg-gray-100">
                                    <tr>
                                        <th className="px-6 py-3">Nome</th>
                                        <th className="px-6 py-3">Descrição</th>
                                        <th className="px-6 py-3">Preço</th>
                                        <th className="px-6 py-3 text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {produtos.length > 0 ? (
                                        produtos.map((produto) => (
                                            <tr key={produto.id} className="bg-white border-b hover:bg-gray-50">
                                                <td className="px-6 py-4 font-medium text-gray-900">{produto.nome_produto}</td>
                                                <td className="px-6 py-4 max-w-xs truncate">{produto.descricao}</td>
                                                <td className="px-6 py-4">
                                                    {new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(produto.preco_base)}
                                                </td>
                                                {/* CORREÇÃO AQUI: Apenas uma célula para os dois botões */}
                                                <td className="px-6 py-4 flex gap-4 justify-center items-center">
                                                    <Link
                                                        href={route('produtos.edit', produto.id)}
                                                        className="text-blue-600 hover:text-blue-900 font-bold"
                                                    >
                                                        Editar
                                                    </Link>

                                                    <button 
                                                        onClick={() => confirmarExclusao(produto.id)}
                                                        className="text-red-600 hover:text-red-900 font-bold"
                                                    >
                                                        Excluir
                                                    </button>
                                                </td>
                                            </tr>
                                        ))
                                    ) : (
                                        <tr>
                                            <td colSpan={4} className="px-6 py-10 text-center text-gray-400 font-italic">
                                                Nenhum produto encontrado.
                                            </td>
                                        </tr>
                                    )}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}