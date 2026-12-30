@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">
                        Clientes
                        <a href="{{ route('client.add') }}" class="btn btn-primary btn-sm float-end">
                            Adicionar Cliente
                        </a>
                    </h4>
                    <table id="datatable" class="table table-bordered dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Código</th>
                                <th>Nome</th>
                                <th>Código Postal</th>
                                <th>Localidade</th>
                                <th>NIF</th>
                                <th>Telefone</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clients as $key => $client)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $client->code }}</td>
                                    <td>{{ $client->name }}</td>
                                    <td>{{ $client->postalCode }}</td>
                                    <td>{{ $client->postalCodeLink->location ?? '—' }}</td>
                                    <td>{{ $client->nif }}</td>
                                    <td>{{ $client->phone ?: '—' }}</td>
                                    <td>
                                        <a href="{{ route('client.edit', $client->id) }}"
                                            class="btn btn-info btn-sm">Editar</a>
                                        <a href="{{ route('client.delete', $client->id) }}"
                                            class="btn btn-danger btn-sm delete-btn">Apagar</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $('#datatable').DataTable();
        $(document).on('click', '.delete-btn', function (e) {
            e.preventDefault();
            const url = $(this).attr('href');
            Swal.fire({
                title: 'Tem a certeza?',
                text: 'O cliente vai ser apagado.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sim, apagar',
                cancelButtonText: 'Cancelar',
            }).then((r) => {
                if (r.isConfirmed) window.location.href = url;
            });
        });
    </script>
@endpush
