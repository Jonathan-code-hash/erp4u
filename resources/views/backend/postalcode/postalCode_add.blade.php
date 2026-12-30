@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Adicionar Código Postal</h4>
                    <form method="post" action="{{ route('postalCode.store') }}" id="myForm">
                        @csrf
                        <div class="mb-3">
                            <label for="postalCode" class="form-label">Código Postal</label>
                            <input
                                id="postalCode"
                                name="postalCode"
                                class="form-control"
                                value="{{ old('postalCode') }}"
                                placeholder="2000-123"
                                autofocus
                            />
                            @error('postalCode')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="location" class="form-label">Localidade</label>
                            <input id="location" name="location" class="form-control" value="{{ old('location') }}" />
                            @error('location')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <input type="submit" class="btn btn-primary" value="Adicionar CP" />
                        <a href="{{ route('postalCode.all') }}" class="btn btn-secondary">Cancelar</a>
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
                postalCode: { required: true },
                location: { required: true },
            },
            messages: {
                postalCode: { required: 'O código postal é obrigatório.' },
                location: { required: 'A localidade é obrigatória.' },
            },
            errorClass: 'text-danger',
        });
    </script>
@endpush
