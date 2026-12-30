@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Adicionar Fornecedor</h4>
                    <form method="post" action="{{ route('supplier.store') }}" id="myForm">
                        @csrf
                        <div class="mb-3">
                            <label for="code" class="form-label">Código</label>
                            <input
                                id="code"
                                name="code"
                                type="number"
                                class="form-control"
                                value="{{ old('code') }}"
                                autofocus
                            />
                            @error('code')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nome</label>
                            <input id="name" name="name" class="form-control" value="{{ old('name') }}" />
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="address1" class="form-label">Morada</label>
                            <input id="address1" name="address1" class="form-control" value="{{ old('address1') }}" />
                            @error('address1')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="address2" class="form-label">Morada (continuação)</label>
                            <input id="address2" name="address2" class="form-control" value="{{ old('address2') }}" />
                            @error('address2')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="town" class="form-label">Localidade</label>
                            <input id="town" name="town" class="form-control" value="{{ old('town') }}" />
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
                                        @selected(old('postalCode') == $pc->postalCode)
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
                            <input id="nif" name="nif" class="form-control" value="{{ old('nif') }}" />
                            @error('nif')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <input type="submit" class="btn btn-primary" value="Adicionar Fornecedor" />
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
            messages: {
                code: { required: 'O código é obrigatório.' },
                name: { required: 'O nome é obrigatório.' },
                address1: { required: 'A morada é obrigatória.' },
                town: { required: 'A localidade é obrigatória.' },
                postalCode: { required: 'Escolha o código postal.' },
                nif: { required: 'O NIF é obrigatório.' },
            },
            errorClass: 'text-danger',
        });
    </script>
@endpush
