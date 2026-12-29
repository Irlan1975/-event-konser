<div class="card p-6 space-y-4">
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="label" for="code">Kode Voucher</label>
            <input id="code" name="code" type="text" value="{{ old('code', $voucher->code) }}" required class="field uppercase" placeholder="PROMO10">
            @error('code') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="name">Nama Promo</label>
            <input id="name" name="name" type="text" value="{{ old('name', $voucher->name) }}" required class="field" placeholder="Diskon 10%">
            @error('name') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="label" for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="field" placeholder="Keterangan promo">{{ old('description', $voucher->description) }}</textarea>
        @error('description') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div>
            <label class="label" for="type">Jenis Diskon</label>
            <select id="type" name="type" class="field">
                <option value="percent" @selected(old('type', $voucher->type) === 'percent')>Persentase (%)</option>
                <option value="fixed" @selected(old('type', $voucher->type) === 'fixed')>Nominal (Rp)</option>
            </select>
            @error('type') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="value">Nilai Diskon</label>
            <input id="value" name="value" type="number" step="0.01" min="0" value="{{ old('value', $voucher->value) }}" required class="field">
            @error('value') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="max_discount">Maks. Potongan (opsional)</label>
            <input id="max_discount" name="max_discount" type="number" step="0.01" min="0" value="{{ old('max_discount', $voucher->max_discount) }}" class="field">
            @error('max_discount') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="label" for="min_purchase">Minimal Pembelian</label>
            <input id="min_purchase" name="min_purchase" type="number" step="0.01" min="0" value="{{ old('min_purchase', $voucher->min_purchase ?? 0) }}" class="field">
            @error('min_purchase') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="per_user_limit">Batas per Pengguna</label>
            <input id="per_user_limit" name="per_user_limit" type="number" min="1" value="{{ old('per_user_limit', $voucher->per_user_limit ?? 1) }}" required class="field">
            @error('per_user_limit') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div>
            <label class="label" for="starts_at">Tanggal Mulai (opsional)</label>
            <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $voucher->starts_at?->format('Y-m-d\\TH:i')) }}" class="field">
            @error('starts_at') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="ends_at">Tanggal Berakhir</label>
            <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', $voucher->ends_at?->format('Y-m-d\\TH:i')) }}" required class="field">
            @error('ends_at') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="quota">Kuota (opsional)</label>
            <input id="quota" name="quota" type="number" min="1" value="{{ old('quota', $voucher->quota) }}" class="field" placeholder="Tanpa batas">
            @error('quota') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>
    </div>

    <label class="flex items-center gap-3 text-sm text-zinc-300">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $voucher->is_active ?? true)) class="h-4 w-4 rounded border-line bg-ink-soft accent-[#A3E635]">
        Voucher aktif
    </label>
</div>