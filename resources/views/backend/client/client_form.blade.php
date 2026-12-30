<div class="mb-3">
    <label for="code" class="form-label">Código</label>
    <input id="code" name="code" type="number" class="form-control"
        value="{{ old('code', $client->code ?? '') }}" autofocus />
    @error('code')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
<div class="mb-3">
    <label for="name" class="form-label">Nome</label>
    <input id="name" name="name" class="form-control"
        value="{{ old('name', $client->name ?? '') }}" />
    @error('name')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
<div class="mb-3">
    <label for="address1" class="form-label">Morada</label>
    <input id="address1" name="address1" class="form-control"
        value="{{ old('address1', $client->address1 ?? '') }}" />
    @error('address1')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
<div class="mb-3">
    <label for="address2" class="form-label">Morada (continuação)</label>
    <input id="address2" name="address2" class="form-control"
        value="{{ old('address2', $client->address2 ?? '') }}" />
    @error('address2')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
<div class="mb-3">
    <label for="town" class="form-label">Localidade</label>
    <input id="town" name="town" class="form-control"
        value="{{ old('town', $client->town ?? '') }}" />
    @error('town')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
<div class="mb-3">
    <label for="postalCode" class="form-label">Código Postal</label>
    <select id="postalCode" name="postalCode" class="select2 form-select">
        <option value="">Escolher o código postal</option>
        @foreach ($postalCodes as $postalCode)
            <option value="{{ $postalCode->postalCode }}"
                @selected(old('postalCode', $client->postalCode ?? '') == $postalCode->postalCode)>
                {{ $postalCode->postalCode }} ({{ $postalCode->location }})
            </option>
        @endforeach
    </select>
    @error('postalCode')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
<div class="mb-3">
    <label for="nif" class="form-label">NIF</label>
    <input id="nif" name="nif" class="form-control"
        value="{{ old('nif', $client->nif ?? '') }}" />
    @error('nif')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input id="email" name="email" type="email" class="form-control"
        value="{{ old('email', $client->email ?? '') }}" />
    @error('email')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
<div class="mb-3">
    <label for="phone" class="form-label">Telefone</label>
    <input id="phone" name="phone" class="form-control"
        value="{{ old('phone', $client->phone ?? '') }}" />
    @error('phone')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
