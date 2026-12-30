@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">
                        Fornecedores
                        <a href="{{ route('supplier.add') }}" class="btn btn-primary btn-sm float-end">
                            Adicionar Fornecedor
                        </a>
                    </h4>
                    <table id="datatable" class="table-bordered dt-responsive nowrap w-100 table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Código</th>
                                <th>Nome</th>
                                <th>Código Postal</th>
                                <th>Localidade do CP</th>
                                <th>NIF</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($suppliers as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->code }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->postalCode }}</td>
                                    <td>{{ $item->postalCodeLink->location ?? '—' }}</td>
                                    <td>{{ $item->nif }}</td>
                                    <td>
                                        <a href="{{ route('supplier.edit', $item->id) }}" class="btn btn-info btn-sm"
                                            >Editar</a>
                                        <a
                                            href="{{ route('supplier.delete', $item->id) }}"
                                            class="btn btn-danger btn-sm delete-btn"
                                        >Apagar</a>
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
                text: 'O fornecedor vai ser apagado.',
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
