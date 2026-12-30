@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Editar Código Postal</h4>
                    <form method="post" action="{{ route('postalCode.update') }}" id="myForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $postalCode->id }}" />
                        <div class="mb-3">
                            <label for="postalCode" class="form-label">Código Postal</label>
                            <input
                                id="postalCode"
                                name="postalCode"
                                class="form-control"
                                value="{{ old('postalCode', $postalCode->postalCode) }}"
                            />
                            @error('postalCode')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="location" class="form-label">Localidade</label>
                            <input
                                id="location"
                                name="location"
                                class="form-control"
                                value="{{ old('location', $postalCode->location) }}"
                            />
                            @error('location')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <input type="submit" class="btn btn-primary" value="Atualizar CP" />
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
            errorClass: 'text-danger',
        });
    </script>
@endpush
