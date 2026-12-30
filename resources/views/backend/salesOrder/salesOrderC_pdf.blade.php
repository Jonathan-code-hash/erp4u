<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <title>Fatura {{ $salesOrder->sONumber }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 4px 6px; border-bottom: 1px solid #cbd5e1; }
        th { background: #eef0ff; text-align: left; }
        .num { text-align: right; }
        .sem { border: none; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td class="sem"><img src="{{ $logoBase64 }}" alt="ERP4U" style="width: 70px;"></td>
            <td class="sem num">
                <h2>Fatura n.º {{ $salesOrder->sONumber }}</h2>
                Data: {{ $salesOrder->sODate }}
            </td>
        </tr>
    </table>
    <p>
        <strong>Cliente:</strong> {{ $salesOrder->clientCode }} · {{ $salesOrder->clientLink?->name }}<br>
        {{ $salesOrder->clientLink?->address1 }}, {{ $salesOrder->clientLink?->postalCode }}
        {{ $salesOrder->clientLink?->town }} · NIF {{ $salesOrder->clientLink?->nif }}
    </p>
    <table>
        <thead>
            <tr>
                <th>Artigo</th>
                <th>Descrição</th>
                <th class="num">Qtd.</th>
                <th>Un.</th>
                <th class="num">Preço</th>
                <th class="num">IVA</th>
                <th class="num">Valor</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($detailLines as $line)
                <tr>
                    <td>{{ $line['productCode'] }}</td>
                    <td>{{ $line['description'] }}</td>
                    <td class="num">{{ number_format($line['quantity'], 3, ',', '.') }}</td>
                    <td>{{ $line['unit'] }}</td>
                    <td class="num">{{ number_format($line['unitPrice'], 2, ',', '.') }}</td>
                    <td class="num">{{ $line['taxRate'] }}%</td>
                    <td class="num">{{ number_format($line['lineNet'], 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <h4>Resumo do IVA</h4>
    <table style="width: 50%;">
        <tr>
            <th>Taxa</th>
            <th class="num">IVA</th>
        </tr>
        @foreach ($taxSummary as $tax)
            <tr>
                <td>{{ $tax['taxRateCode'] }} · {{ $tax['taxRate'] }}%</td>
                <td class="num">{{ number_format($tax['taxAmount'], 2, ',', '.') }} €</td>
            </tr>
        @endforeach
    </table>
    <table style="width: 50%; margin-left: 50%;">
        <tr>
            <td class="sem">Total sem IVA</td>
            <td class="sem num">{{ number_format($salesOrder->totalNet, 2, ',', '.') }} €</td>
        </tr>
        <tr>
            <td class="sem">IVA</td>
            <td class="sem num">{{ number_format($salesOrder->totalTax, 2, ',', '.') }} €</td>
        </tr>
        <tr>
            <td class="sem">Desconto financeiro</td>
            <td class="sem num">{{ number_format($salesOrder->financialDiscount, 2, ',', '.') }} €</td>
        </tr>
        <tr>
            <td class="sem"><strong>Total</strong></td>
            <td class="sem num"><strong>{{ number_format($salesOrder->totalGross, 2, ',', '.') }} €</strong></td>
        </tr>
    </table>
    @if ($salesOrder->sOObservation)
        <p><strong>Observações:</strong> {{ $salesOrder->sOObservation }}</p>
    @endif
</body>
</html>
