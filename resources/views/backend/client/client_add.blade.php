@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Adicionar Cliente</h4>
                    <form method="post" action="{{ route('client.store') }}" id="clientForm">
                        @csrf
                        @include('backend.client.client_form')
                        <input type="submit" class="btn btn-primary" value="Adicionar Cliente" />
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
            messages: {
                code: { required: 'O código é obrigatório.', digits: 'Use apenas números.' },
                name: { required: 'O nome é obrigatório.' },
                address1: { required: 'A morada é obrigatória.' },
                town: { required: 'A localidade é obrigatória.' },
                postalCode: { required: 'Escolha o código postal.' },
                nif: { required: 'O NIF é obrigatório.' },
                email: { email: 'Introduza um email válido.' },
            },
            errorClass: 'text-danger',
        });
    </script>
@endpush
