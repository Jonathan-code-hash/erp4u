@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Editar Cliente</h4>
                    <form method="post" action="{{ route('client.update') }}" id="clientForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $client->id }}" />
                        @include('backend.client.client_form')
                        <input type="submit" class="btn btn-primary" value="Atualizar Cliente" />
                        <a href="{{ route('client.all') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $('.select2').select2();
        $('#clientForm').validate({
            rules: {
                code: { required: true, digits: true },
                name: { required: true },
                address1: { required: true },
                town: { required: true },
                postalCode: { required: true },
                nif: { required: true },
                email: { email: true },
            },
            errorClass: 'text-danger',
        });
    </script>
@endpush
