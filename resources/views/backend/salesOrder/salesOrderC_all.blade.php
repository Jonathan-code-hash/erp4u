@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">
                        Encomendas de venda
                        <a href="{{ route('salesOrder.add') }}" class="btn btn-primary btn-sm float-end">
                            Nova Encomenda
                        </a>
                    </h4>
                    <table id="datatable" class="table table-bordered dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>N.º</th>
                                <th>Data</th>
                                <th>Cliente</th>
                                <th>Sem IVA</th>
                                <th>IVA</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($salesOrders as $item)
                                <tr>
                                    <td>{{ $item->sONumber }}</td>
                                    <td>{{ $item->sODate }}</td>
                                    <td>{{ $item->clientCode }} · {{ $item->clientLink?->name }}</td>
                                    <td class="text-end">{{ number_format($item->totalNet, 2, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($item->totalTax, 2, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($item->totalGross, 2, ',', '.') }}</td>
                                    <td>
                                        @if ($item->status === 1)
                                            <span class="badge bg-success">Confirmada</span>
                                        @else
                                            <span class="badge bg-warning">Rascunho</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status === 0)
                                            <form action="{{ route('salesOrder.confirm', $item) }}"
                                                method="POST" class="d-inline confirm-form">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    Confirmar
                                                </button>
                                            </form>
                                            <a href="{{ route('salesOrder.delete', $item->id) }}"
                                                class="btn btn-danger btn-sm delete-btn">Apagar</a>
                                        @else
                                            <a href="{{ route('salesOrder.pdf', $item->id) }}"
                                                class="btn btn-secondary btn-sm" target="_blank">Fatura PDF</a>
                                        @endif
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
                text: 'O rascunho e as suas linhas vão ser apagados.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sim, apagar',
                cancelButtonText: 'Cancelar',
            }).then((r) => { if (r.isConfirmed) window.location.href = url; });
        });
    </script>
@endpush
