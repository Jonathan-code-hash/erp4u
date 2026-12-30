<div id="purchaseOrderFormPage" data-products='@json($products)' data-initial-lines='@json($initialLines)'>
    <div class="row align-items-end">
        <div class="col-md-8 mb-3">
            <label for="productPicker" class="form-label">Artigo</label>
            <select id="productPicker" class="form-select">
                <option value="">(escolher um artigo)</option>
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <button type="button" id="btnAddLine" class="btn btn-success">Acrescentar linha</button>
        </div>
    </div>
    <table id="orderLinesTable" class="table table-bordered">
        <thead>
            <tr>
                <th>Artigo</th>
                <th>Quantidade</th>
                <th>Preço unitário</th>
                <th>IVA</th>
                <th class="text-end">Valor</th>
                <th></th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    @error('lines')
        <span class="text-danger">{{ $message }}</span>
    @enderror
    @foreach($errors->get('lines.*') as $messages)
        <span class="text-danger d-block">{{ $messages[0] }}</span>
    @endforeach
    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="financialDiscount" class="form-label">Desconto financeiro (€)</label>
            <input id="financialDiscount" name="financialDiscount" type="number" step="0.01" min="0"
                class="form-control" value="{{ old('financialDiscount', $purchaseOrder->financialDiscount ?? 0) }}">
        </div>
        <div class="col-md-8 mb-3 text-end">
            <div>Total sem IVA: <strong id="totalNet">0,00</strong></div>
            <div>IVA: <strong id="totalTax">0,00</strong></div>
            <div>Total: <strong id="totalGross">0,00</strong></div>
        </div>
    </div>
</div>