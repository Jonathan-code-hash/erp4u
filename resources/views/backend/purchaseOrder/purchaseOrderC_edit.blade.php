@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Editar Encomenda {{ $purchaseOrder->pONumber }}</h4>
                    <form method="post" action="{{ route('purchaseOrder.update') }}" id="purchaseOrderForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $purchaseOrder->id }}">
                        <div class="row">
                            <div class="col-md-2 mb-3">
                                <label for="pONumber" class="form-label">N.º</label>
                                <input id="pONumber" name="pONumber" type="text" class="form-control"
                                    value="{{ old('pONumber', $purchaseOrder->pONumber) }}">
                                @error('pONumber')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="pODate" class="form-label">Data</label>
                                <input id="pODate" name="pODate" type="date" class="form-control"
                                    value="{{ old('pODate', $purchaseOrder->pODate) }}">
                                @error('pODate')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-7 mb-3">
                                <label for="supplierCode" class="form-label">Fornecedor</label>
                                <select id="supplierCode" name="supplierCode" class="form-select">
                                    @foreach($suppliers as $s)
                                        <option value="{{ $s->code }}" @selected(old('supplierCode', $purchaseOrder->supplierCode) == $s->code)>
                                            {{ $s->code }} · {{ $s->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="pOObservation" class="form-label">Observações</label>
                            <textarea id="pOObservation" name="pOObservation" class="form-control"
                                rows="2">{{ old('pOObservation', $purchaseOrder->pOObservation) }}</textarea>
                        </div>
                        @include('backend.purchaseOrder.purchaseOrder_lines')
                        <input type="submit" class="btn btn-primary" value="Atualizar Encomenda">
                        <a href="{{ route('purchaseOrder.all') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('js/purchaseOrderForm.js') }}"></script>
@endpush