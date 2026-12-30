@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Editar Fornecedor</h4>
                    <form method="post" action="{{ route('supplier.update') }}" id="myForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $supplier->id }}" />
                        <div class="mb-3">
                            <label for="code" class="form-label">Código</label>
                            <input
                                id="code"
                                name="code"
                                type="number"
                                class="form-control"
                                value="{{ old('code', $supplier->code) }}"
                            />
                            @error('code')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nome</label>
                            <input
                                id="name"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $supplier->name) }}"
                            />
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="address1" class="form-label">Morada</label>
                            <input
                                id="address1"
                                name="address1"
                                class="form-control"
                                value="{{ old('address1', $supplier->address1) }}"
                            />
                            @error('address1')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="address2" class="form-label">Morada (continuação)</label>
                            <input
                                id="address2"
                                name="address2"
                                class="form-control"
                                value="{{ old('address2', $supplier->address2) }}"
                            />
                            @error('address2')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="town" class="form-label">Localidade</label>
                            <input
                                id="town"
                                name="town"
                                class="form-control"
                                value="{{ old('town', $supplier->town) }}"
                            />
                            @error('town')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="postalCode" class="form-label">Código Postal</label>
                            <select id="postalCode" name="postalCode" class="select2 form-select">
                                <option value="">Escolher o código postal</option>
                                @foreach ($postalCodes as $pc)
                                    <option
                                        value="{{ $pc->postalCode }}"
                                        @selected(old('postalCode', $supplier->postalCode) == $pc->postalCode)
                                    >
                                        {{ $pc->postalCode }} ({{ $pc->location }})
                                    </option>
                                @endforeach
                            </select>
                            @error('postalCode')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nif" class="form-label">NIF</label>
                            <input id="nif" name="nif" class="form-control" value="{{ old('nif', $supplier->nif) }}" />
                            @error('nif')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <input type="submit" class="btn btn-primary" value="Atualizar Fornecedor" />
                        <a href="{{ route('supplier.all') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $('.select2').select2();
        $('#myForm').validate({
            rules: {
                code: { required: true },
                name: { required: true },
                address1: { required: true },
                town: { required: true },
                postalCode: { required: true },
                nif: { required: true },
            },
            errorClass: 'text-danger',
        });
    </script>
@endpush
