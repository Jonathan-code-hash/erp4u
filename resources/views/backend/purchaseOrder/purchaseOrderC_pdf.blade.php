<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <title>Encomenda {{ $purchaseOrder->pONumber }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #0f172a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 4px 6px;
            border-bottom: 1px solid #cbd5e1;
        }

        th {
            background: #eef0ff;
            text-align: left;
        }

        .num {
            text-align: right;
        }

        .sem {
            border: none;
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <td class="sem"><img src="{{ $logoBase64 }}" alt="ERP4U" style="width: 70px;"></td>
            <td class="sem num">
                <h2>Encomenda a fornecedor n.º {{ $purchaseOrder->pONumber }}</h2>
                Data: {{ $purchaseOrder->pODate }}
            </td>
        </tr>
    </table>
    <p><strong>Fornecedor:</strong> {{ $purchaseOrder->supplierCode }} · {{ $purchaseOrder->supplierLink?->name }}<br>
        {{ $purchaseOrder->supplierLink?->address1 }}, {{ $purchaseOrder->supplierLink?->postalCode }}
        {{ $purchaseOrder->supplierLink?->town }} · NIF {{ $purchaseOrder->supplierLink?->nif }}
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
            @foreach($detailLines as $line)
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
        @foreach($taxSummary as $t)
            <tr>
                <td>{{ $t['taxRateCode'] }} · {{ $t['taxRate'] }}%</td>
                <td class="num">{{ number_format($t['taxAmount'], 2, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>
    <table style="width: 50%; margin-left: 50%;">
        <tr>
            <td class="sem">Total sem IVA</td>
            <td class="sem num">{{ number_format($purchaseOrder->totalNet, 2, ',', '.') }} €</td>
        </tr>
        <tr>
            <td class="sem">IVA</td>
            <td class="sem num">{{ number_format($purchaseOrder->totalTax, 2, ',', '.') }} €</td>
        </tr>
        <tr>
            <td class="sem">Desconto financeiro</td>
            <td class="sem num">{{ number_format($purchaseOrder->financialDiscount, 2, ',', '.') }} €</td>
        </tr>
        <tr>
            <td class="sem"><strong>Total</strong></td>
            <td class="sem num"><strong>{{ number_format($purchaseOrder->totalGross, 2, ',', '.') }} €</strong></td>
        </tr>
    </table>
    @if($purchaseOrder->pOObservation)
        <p><strong>Observações:</strong> {{ $purchaseOrder->pOObservation }}</p>
    @endif
</body>

</html>