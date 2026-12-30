@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Adicionar Unidade</h4>
                    <form method="post" action="{{ route('unitMeasure.store') }}" id="myForm">
                        @csrf
                        <div class="mb-3">
                            <label for="unit" class="form-label">Unidade</label>
                            <input id="unit" name="unit" class="form-control" value="{{ old('unit') }}" autofocus />
                            @error('unit')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <input type="submit" class="btn btn-primary" value="Adicionar Unidade" />
                        <a href="{{ route('unitMeasure.all') }}" class="btn btn-secondary">Cancelar</a>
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
                unit: { required: true },
            },
            messages: {
                unit: { required: 'A unidade é obrigatória.' },
            },
            errorClass: 'text-danger',
        });
    </script>
@endpush
