@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Nova Encomenda de Venda</h4>
                    <form method="post" action="{{ route('salesOrder.store') }}" id="salesOrderForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-2 mb-3">
                                <label class="form-label">N.º</label>
                                <input type="text" class="form-control" placeholder="(atribuído ao gravar)" disabled>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="sODate" class="form-label">Data</label>
                                <input id="sODate" name="sODate" type="date" class="form-control"
                                    value="{{ old('sODate', now()->format('Y-m-d')) }}">
                                @error('sODate')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-7 mb-3">
                                <label for="clientCode" class="form-label">Cliente</label>
                                <select id="clientCode" name="clientCode" class="form-select">
                                    <option value="">(escolher)</option>
                                    @foreach ($clients as $client)
                                        <option value="{{ $client->code }}"
                                            @selected(old('clientCode') == $client->code)>
                                            {{ $client->code }} · {{ $client->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('clientCode')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="sOObservation" class="form-label">Observações</label>
                            <textarea id="sOObservation" name="sOObservation" class="form-control"
                                rows="2">{{ old('sOObservation') }}</textarea>
                        </div>
                        <div id="salesOrderFormPage" data-products='@json($products)' data-initial-lines='[]'>
                            <div class="row align-items-end">
                                <div class="col-md-8 mb-3">
                                    <label for="productPicker" class="form-label">Artigo</label>
                                    <select id="productPicker" class="form-select">
                                        <option value="">(escolher um artigo)</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <button type="button" id="btnAddLine" class="btn btn-success">
                                        Acrescentar linha
                                    </button>
                                </div>
                            </div>
                            <table id="orderLinesTable" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Artigo</th>
                                        <th>Quantidade</th>
                                        <th>Preço unitário</th>
                                        <th>Stock</th>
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
                            @foreach ($errors->get('lines.*') as $messages)
                                <span class="text-danger d-block">{{ $messages[0] }}</span>
                            @endforeach
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="financialDiscount" class="form-label">Desconto financeiro (€)</label>
                                    <input id="financialDiscount" name="financialDiscount" type="number"
                                        step="0.01" min="0" class="form-control"
                                        value="{{ old('financialDiscount', 0) }}">
                                </div>
                                <div class="col-md-8 mb-3 text-end">
                                    <div>Total sem IVA: <strong id="totalNet">0,00</strong></div>
                                    <div>IVA: <strong id="totalTax">0,00</strong></div>
                                    <div>Total: <strong id="totalGross">0,00</strong></div>
                                </div>
                            </div>
                        </div>
                        <input type="submit" class="btn btn-primary" value="Gravar Rascunho">
                        <a href="{{ route('salesOrder.all') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('js/salesOrderForm.js') }}"></script>
@endpush
