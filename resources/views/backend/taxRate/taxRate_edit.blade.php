@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Editar Taxa de IVA</h4>
                    <form method="post" action="{{ route('taxRate.update') }}" id="myForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $taxRate->id }}" />
                        <div class="mb-3">
                            <label for="taxRateCode" class="form-label">Código</label>
                            <input
                                id="taxRateCode"
                                name="taxRateCode"
                                type="number"
                                class="form-control"
                                value="{{ old('taxRateCode', $taxRate->taxRateCode) }}"
                            />
                            @error('taxRateCode')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="descriptionTaxRate" class="form-label">Descrição</label>
                            <input
                                id="descriptionTaxRate"
                                name="descriptionTaxRate"
                                class="form-control"
                                value="{{ old('descriptionTaxRate', $taxRate->descriptionTaxRate) }}"
                            />
                            @error('descriptionTaxRate')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="taxRate" class="form-label">Taxa (%)</label>
                            <input
                                id="taxRate"
                                name="taxRate"
                                type="number"
                                step="0.01"
                                class="form-control"
                                value="{{ old('taxRate', $taxRate->taxRate) }}"
                            />
                            @error('taxRate')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <input type="submit" class="btn btn-primary" value="Atualizar Taxa" />
                        <a href="{{ route('taxRate.all') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $('#myForm').validate({
            rules: {
                taxRateCode: { required: true },
                descriptionTaxRate: { required: true },
                taxRate: { required: true },
            },
            errorClass: 'text-danger',
        });
    </script>
@endpush
