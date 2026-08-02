import { useEffect, useState } from 'react';
import { usePage } from '@inertiajs/react';

export default function FlashMessage() {
    const { flash } = usePage().props as any;
    const [visible, setVisible] = useState(false);

    useEffect(() => {
        if (flash.message) {
            setVisible(true);
            // Define o tempo que a mensagem fica na tela (ex: 4 segundos)
            const timer = setTimeout(() => setVisible(false), 4000);
            return () => clearTimeout(timer);
        }
    }, [flash.message]); // Só dispara quando a mensagem mudar

    if (!visible || !flash.message) return null;

    return (
        <div className="fixed top-5 right-5 z-50 animate-in fade-in slide-in-from-top-4 duration-300">
            <div className="bg-green-600 text-white px-6 py-3 rounded-lg shadow-xl flex items-center gap-3">
                <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M5 13l4 4L19 7" />
                </svg>
                <span className="font-bold">{flash.message}</span>
                <button onClick={() => setVisible(false)} className="ml-4 hover:text-gray-200 text-xl font-bold">
                    &times;
                </button>
            </div>
        </div>
    );
}   