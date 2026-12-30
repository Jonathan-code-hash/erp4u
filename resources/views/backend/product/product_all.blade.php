@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">
                        Artigos
                        <a href="{{ route('product.add') }}" class="btn btn-primary btn-sm float-end">
                            Adicionar Artigo
                        </a>
                    </h4>
                    <table id="datatable" class="table-bordered dt-responsive nowrap w-100 table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Imagem</th>
                                <th>Código</th>
                                <th>Descrição</th>
                                <th>Família</th>
                                <th>Unidade</th>
                                <th>Stock</th>
                                <th>Preço venda</th>
                                <th>IVA</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <img src="{{ asset($item->image) }}" alt="" style="width: 60px; height: 60px" />
                                    </td>
                                    <td>{{ $item->code }}</td>
                                    <td>{{ $item->description }}</td>
                                    <td>{{ $item->family }}</td>
                                    <td>{{ $item->unit }}</td>
                                    <td class="text-end">{{ number_format((float) $item->quantity, 3, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format((float) $item->salePrice, 2, ',', '.') }} €</td>
                                    <td>
                                        @if ($item->codeRateLink)
                                            {{ (float) $item->codeRateLink->taxRate }}%
({{ $item->codeRateLink->descriptionTaxRate }})
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('product.edit', $item->id) }}" class="btn btn-info btn-sm"
                                            >Editar</a>
                                        <a
                                            href="{{ route('product.delete', $item->id) }}"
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
                text: 'O artigo e a imagem vão ser apagados.',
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
