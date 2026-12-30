@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">
                        Taxas de IVA
                        <a href="{{ route('taxRate.add') }}" class="btn btn-primary btn-sm float-end">
                            Adicionar Taxa
                        </a>
                    </h4>
                    <table id="datatable" class="table-bordered dt-responsive nowrap w-100 table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Código</th>
                                <th>Descrição</th>
                                <th>Taxa (%)</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($taxRates as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->taxRateCode }}</td>
                                    <td>{{ $item->descriptionTaxRate }}</td>
                                    <td>{{ $item->taxRate }}</td>
                                    <td>
                                        <a href="{{ route('taxRate.edit', $item->id) }}" class="btn btn-info btn-sm"
                                            >Editar</a>
                                        <a
                                            href="{{ route('taxRate.delete', $item->id) }}"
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
                text: 'A taxa de IVA vai ser apagada.',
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
