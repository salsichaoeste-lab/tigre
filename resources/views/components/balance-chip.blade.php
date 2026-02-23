<div class="balance-chip">
    <span class="label">Saldo</span>
    <span class="amount">R$ @if(isset($balance)){{ number_format($balance,2,',','.') }}@else 0,00 @endif</span>
</div>
