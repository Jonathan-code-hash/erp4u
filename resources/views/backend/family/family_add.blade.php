@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Adicionar Família</h4>
                    <form method="post" action="{{ route('family.store') }}" id="myForm">
                        @csrf
                        <div class="mb-3">
                            <label for="family" class="form-label">Família</label>
                            <input
                                id="family"
                                name="family"
                                class="form-control"
                                value="{{ old('family') }}"
                                autofocus
                            />
                            @error('family')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <input type="submit" class="btn btn-primary" value="Adicionar Família" />
                        <a href="{{ route('family.all') }}" class="btn btn-secondary">Cancelar</a>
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
                family: { required: true },
            },
            messages: {
                family: { required: 'A família é obrigatória.' },
            },
            errorClass: 'text-danger',
        });
    </script>
@endpush
