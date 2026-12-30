@extends('admin.admin_master')
@section('admin')
    @php
        $selectedFamily = trim((string) old('product_family', $product->family ?? ''));
        $selectedUnit = trim((string) old('product_unit', $product->unit ?? ''));
        $selectedTax = trim((string) old('taxRateCode_Product', $product->taxRateCode ?? ''));
    @endphp
    <div class="page-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Editar Artigo</h4>
                    <form
                        method="post"
                        action="{{ route('product.update') }}"
                        id="myForm"
                        enctype="multipart/form-data"
                    >
                        @csrf
                        <input type="hidden" name="id" value="{{ $product->id }}" />
                        <input type="hidden" name="remove_image" id="remove_image" value="0" />
                        <div class="mb-3">
                            <label for="code" class="form-label">Código (EAN-13)</label>
                            <input id="code" type="text" class="form-control" value="{{ $product->code }}" readonly />
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Descrição</label>
                            <input
                                id="description"
                                name="description"
                                type="text"
                                class="form-control"
                                value="{{ old('description', $product->description) }}"
                            />
                            @error('description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="product_family" class="form-label">Família</label>
                            <select id="product_family" name="product_family" class="select2 form-select">
                                <option value="">(escolher)</option>
                                @foreach ($families as $f)
                                    <option
                                        value="{{ $f->family }}"
                                        {{ $selectedFamily === $f->family ? 'selected' : '' }}
                                    >
                                        {{ $f->family }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="product_unit" class="form-label">Unidade</label>
                            <select id="product_unit" name="product_unit" class="select2 form-select">
                                <option value="">(escolher)</option>
                                @foreach ($units as $u)
                                    <option value="{{ $u->unit }}" {{ $selectedUnit === $u->unit ? 'selected' : '' }}>
                                        {{ $u->unit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="product_taxRateCode" class="form-label">Taxa de IVA</label>
                            <select id="product_taxRateCode" name="taxRateCode_Product" class="form-select">
                                <option value="">(escolher)</option>
                                @foreach ($taxRates as $t)
                                    <option
                                        value="{{ $t->taxRateCode }}"
                                        data-description="{{ $t->descriptionTaxRate }}"
                                        data-rate="{{ (float) $t->taxRate }}"
                                        {{ $selectedTax === (string) $t->taxRateCode ? 'selected' : '' }}
                                    >
                                        {{ $t->taxRateCode }}
                                    </option>
                                @endforeach
                            </select>
                            <small id="lbTaxDescription" class="text-muted"></small>
                        </div>
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Stock</label>
                            <input
                                id="quantity"
                                name="quantity"
                                type="number"
                                step="0.001"
                                min="0"
                                class="form-control"
                                value="{{ old('quantity', (float) $product->quantity) }}"
                            />
                            @error('quantity')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="salePrice" class="form-label">Preço de venda</label>
                            <input
                                id="salePrice"
                                name="salePrice"
                                type="number"
                                step="0.01"
                                min="0"
                                class="form-control"
                                value="{{ old('salePrice', (float) $product->salePrice) }}"
                            />
                            @error('salePrice')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Imagem</label>
                            <input
                                id="image"
                                name="image"
                                type="file"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp,image/*"
                            />
                            @error('image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <img
                                id="showImage"
                                src="{{ asset($product->image ?: 'upload/no_image.jpg') }}"
                                alt=""
                                style="width: 120px; height: 120px"
                            />
                            <button type="button" id="btnClear" class="btn btn-outline-secondary btn-sm">Limpar</button>
                        </div>
                        <input type="submit" class="btn btn-primary" value="Atualizar Artigo" />
                        <a href="{{ route('product.all') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        const defaultImage = "{{ asset('upload/no_image.jpg') }}";
        $('#myForm').validate({
            rules: {
                description: { required: true },
                product_family: { required: true },
                product_unit: { required: true },
                taxRateCode_Product: { required: true },
            },
            errorClass: 'text-danger',
        });
        $('.select2').select2();

        function formatTaxOption(option) {
            if (!option.id) return option.text;

            let d = $(option.element).data('description'),
                r = $(option.element).data('rate');

            return $(`<div class="tax-option-row">
            <span>${option.id}</span> · <span>${d}</span> · <span>${r}%</span>
        </div>`);
        }

        $('#product_taxRateCode').select2({ templateResult: formatTaxOption });
        $('#image').change(function (e) {
            let file = e.target.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function (event) {
                    $('#showImage').attr('src', event.target.result);
                };
                reader.readAsDataURL(file);
                $('#remove_image').val('0');
            }
        });
        $('#btnClear').click(function () {
            $('#image').val('');
            $('#showImage').attr('src', defaultImage);
            $('#remove_image').val('1');
        });

        function updateTaxDescription() {
            let o = $('#product_taxRateCode').find('option:selected');
            $('#lbTaxDescription').text(
                o.data('description') ? o.data('description') + ' (' + o.data('rate') + '%)' : '',
            );
        }

        $('#product_taxRateCode').on('change', updateTaxDescription);
        updateTaxDescription();
    </script>
@endpush
