@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">
                        Unidades de Medida
                        <a href="{{ route('unitMeasure.add') }}" class="btn btn-primary btn-sm float-end">
                            Adicionar Unidade
                        </a>
                    </h4>
                    <table id="datatable" class="table-bordered dt-responsive nowrap w-100 table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Unidade</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($unitMeasures as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->unit }}</td>
                                    <td>
                                        <a href="{{ route('unitMeasure.edit', $item->id) }}" class="btn btn-info btn-sm"
                                            >Editar</a>
                                        <a
                                            href="{{ route('unitMeasure.delete', $item->id) }}"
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
                text: 'A unidade vai ser apagada.',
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
