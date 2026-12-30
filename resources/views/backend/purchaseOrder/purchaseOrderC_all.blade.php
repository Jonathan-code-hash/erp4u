@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Encomendas a fornecedores
                        <a href="{{ route('purchaseOrder.add') }}" class="btn btn-primary btn-sm float-end">
                            Nova Encomenda
                        </a>
                    </h4>
                    <table id="datatable" class="table table-bordered dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>N.º</th>
                                <th>Data</th>
                                <th>Fornecedor</th>
                                <th>Sem IVA</th>
                                <th>IVA</th>
                                <th>Total</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($purchaseOrders as $item)
                                <tr>
                                    <td>{{ $item->pONumber }}</td>
                                    <td>{{ $item->pODate }}</td>
                                    <td>{{ $item->supplierCode }} · {{ $item->supplierLink?->name }}</td>
                                    <td class="text-end">{{ number_format($item->totalNet, 2, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($item->totalTax, 2, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($item->totalGross, 2, ',', '.') }}</td>
                                    <td>

                                        <a href="{{ route('purchaseOrder.edit', $item->id) }}"
                                            class="btn btn-info btn-sm">Editar</a>
                                        <a href="{{ route('purchaseOrder.pdf', $item->id) }}" class="btn btn-secondary btn-sm"
                                            target="_blank">PDF</a>
                                        <a href="{{ route('purchaseOrder.delete', $item->id) }}"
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
        $('#datatable').DataTable({ order: [[0, 'desc']] });
        $(document).on('click', '.delete-btn', function (e) {
            e.preventDefault();
            const url = $(this).attr('href');
            Swal.fire({
                title: 'Tem a certeza?',
                text: 'A encomenda e as linhas vão ser apagadas.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sim, apagar',
                cancelButtonText: 'Cancelar'
            }).then((r) => { if (r.isConfirmed) window.location.href = url; });
        });
    </script>
@endpush