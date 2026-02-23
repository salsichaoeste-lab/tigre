@extends('layouts.app')

@section('content')
<div style="padding:22px; max-width:720px; margin:24px auto;">
    <h2>Retorno de pagamento</h2>
    <p><strong>Pedido:</strong> {{ $order_id ?? '—' }}</p>
    <p><strong>Status (fornecido):</strong> {{ $status ?? '—' }}</p>
    <p><strong>Transação:</strong> {{ $transaction_id ?? '—' }}</p>
    <p><strong>Valor:</strong> R$ {{ isset($amount) ? number_format((float)$amount,2,',','.') : '—' }}</p>

    <div style="margin-top:18px;">
        <button id="confirmBtn" style="padding:10px 16px;border-radius:8px;background:#0f63d0;color:#fff;border:none;font-weight:700">Confirmar pagamento</button>
        <a href="/" style="margin-left:12px;">Voltar à home</a>
    </div>

    <p style="margin-top:12px;color:#6b7280;font-size:13px">Se você já foi redirecionado pelo provedor, clique em "Confirmar pagamento" para registrar o pagamento no sistema (requer sessão autenticada).</p>
</div>

<script>
(function(){
    const orderId = "{{ $order_id ?? '' }}";
    const transactionId = "{{ $transaction_id ?? '' }}";
    const amount = "{{ $amount ?? '' }}";
    const provider = "{{ $provider ?? '' }}";
    const csrf = '{{ csrf_token() }}';

    async function confirm() {
        if (!orderId || !transactionId || !amount) {
            alert('Parâmetros insuficientes para confirmação automática.');
            return;
        }
        try {
            const res = await fetch('/payments/confirm', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ order_id: orderId, transaction_id: transactionId, amount: amount, provider: provider })
            });
            const json = await res.json();
            if (res.ok) {
                alert('Pagamento processado: ' + (json.status || 'ok'));
                window.location = '/profile';
            } else {
                alert('Resposta do servidor: ' + JSON.stringify(json));
            }
        } catch (e) {
            alert('Erro ao confirmar pagamento: ' + e.message);
        }
    }

    document.getElementById('confirmBtn').addEventListener('click', async function(){
        // If user not authenticated, server will reject; inform user
        await confirm();
    });

    // Auto-trigger confirmation if user is authenticated (window.App.authenticated set by layout when available)
    if (window.App && window.App.authenticated && orderId && transactionId && amount) {
        // small delay to let page render
        setTimeout(confirm, 800);
    }
})();
</script>
@endsection
