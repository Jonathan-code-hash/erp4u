@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Editar Unidade</h4>
                    <form method="post" action="{{ route('unitMeasure.update') }}" id="myForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $unitMeasure->id }}" />
                        <div class="mb-3">
                            <label for="unit" class="form-label">Unidade</label>
                            <input
                                id="unit"
                                name="unit"
                                class="form-control"
                                value="{{ old('unit', $unitMeasure->unit) }}"
                            />
                            @error('unit')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <input type="submit" class="btn btn-primary" value="Atualizar Unidade" />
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
            errorClass: 'text-danger',
        });
    </script>
@endpush
