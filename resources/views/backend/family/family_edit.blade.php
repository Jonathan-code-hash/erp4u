@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Editar Família</h4>
                    <form method="post" action="{{ route('family.update') }}" id="myForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $family->id }}" />
                        <div class="mb-3">
                            <label for="family" class="form-label">Família</label>
                            <input
                                id="family"
                                name="family"
                                class="form-control"
                                value="{{ old('family', $family->family) }}"
                            />
                            @error('family')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <input type="submit" class="btn btn-primary" value="Atualizar Família" />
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
            errorClass: 'text-danger',
        });
    </script>
@endpush
