@php
    $rundownRows = old('rundown', $concert->rundown ?? []);
    $rundownRows = count($rundownRows) ? array_values($rundownRows) : [['time' => '', 'activity' => '']];
    $faqRows = old('faqs', $concert->faqs ?? []);
    $faqRows = count($faqRows) ? array_values($faqRows) : [['question' => '', 'answer' => '']];
@endphp

<div x-data="{
        rundown: {{ \Illuminate\Support\Js::from($rundownRows) }},
        faqs: {{ \Illuminate\Support\Js::from($faqRows) }}
     }"
     class="space-y-5">
    <div class="grid gap-5 xl:grid-cols-3">
        <div class="card space-y-4 p-6 xl:col-span-2">
            <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Informasi Konser</h2>

            <div class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <label class="label" for="title">Judul konser</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $concert->title) }}" required class="field" placeholder="Neon Night Fest 2026">
                    @error('title') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="genre">Genre</label>
                    <input id="genre" name="genre" type="text" value="{{ old('genre', $concert->genre) }}" required class="field" placeholder="Pop / Rock / EDM">
                    @error('genre') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="label" for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="5" required class="field" placeholder="Ceritakan suasana dan daya tarik konser ini...">{{ old('description', $concert->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="start_at">Tanggal &amp; jam mulai</label>
                    <input id="start_at" name="start_at" type="datetime-local" value="{{ old('start_at', $concert->start_at?->format('Y-m-d\TH:i')) }}" required class="field">
                    @error('start_at') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="end_at">Tanggal &amp; jam selesai</label>
                    <input id="end_at" name="end_at" type="datetime-local" value="{{ old('end_at', $concert->end_at?->format('Y-m-d\TH:i')) }}" class="field">
                    @error('end_at') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="venue">Nama venue</label>
                    <input id="venue" name="venue" type="text" value="{{ old('venue', $concert->venue) }}" required class="field" placeholder="Istora Senayan">
                    @error('venue') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label" for="city">Kota</label>
                    <input id="city" name="city" type="text" value="{{ old('city', $concert->city) }}" required class="field" placeholder="Jakarta">
                    @error('city') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="label" for="address">Alamat lengkap</label>
                <textarea id="address" name="address" rows="2" required class="field" placeholder="Jl. Pintu Satu Senayan, Gelora...">{{ old('address', $concert->address) }}</textarea>
                @error('address') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="label" for="map_url">Link peta (Google Maps)</label>
                <input id="map_url" name="map_url" type="url" value="{{ old('map_url', $concert->map_url) }}" class="field" placeholder="https://maps.google.com/...">
                @error('map_url') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="label" for="terms">Syarat &amp; ketentuan</label>
                <textarea id="terms" name="terms" rows="4" class="field" placeholder="Satu tiket untuk satu orang...">{{ old('terms', $concert->terms) }}</textarea>
                @error('terms') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-5">
            <div class="card p-6">
                <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Poster &amp; Status</h2>

                <div class="mt-4 aspect-[4/5] overflow-hidden rounded-xl border border-white/10 bg-ink-soft">
                    @if ($concert->posterUrl())
                        <img src="{{ $concert->posterUrl() }}" alt="Poster saat ini" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center text-center text-xs text-zinc-600">
                            Belum ada poster<br>(akan memakai poster neon otomatis)
                        </div>
                    @endif
                </div>

                <div class="mt-4">
                    <label class="label" for="poster">Unggah poster baru</label>
                    <input id="poster" name="poster" type="file" accept="image/png,image/jpeg,image/webp" class="block w-full cursor-pointer rounded-xl border border-dashed border-white/20 bg-ink-soft px-4 py-3 text-xs text-zinc-400 file:mr-3 file:rounded-full file:border-0 file:bg-neon file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-ink">
                    <p class="mt-1 text-[11px] text-zinc-500">JPG/PNG/WEBP, rasio 4:5, maks. 4 MB.</p>
                    @error('poster') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="mt-4">
                    <label class="label" for="status">Status publikasi</label>
                    <select id="status" name="status" class="field">
                        <option value="draft" @selected(old('status', $concert->status) === 'draft')>Draft (tidak tampil di publik)</option>
                        <option value="published" @selected(old('status', $concert->status) === 'published')>Publish (tampil di publik)</option>
                    </select>
                    @error('status') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="mt-4">
                    <label class="label" for="official_url">URL sumber resmi (opsional)</label>
                    <input id="official_url" name="official_url" type="url" value="{{ old('official_url', $concert->official_url) }}" class="field" placeholder="https://...">
                    <p class="mt-1 text-[11px] text-zinc-500">Jika diisi dan bukan event demo, halaman event menautkan ke kanal tiket resmi.</p>
                    @error('official_url') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="mt-4">
                    <label class="label" for="official_source">Nama sumber / promoter (opsional)</label>
                    <input id="official_source" name="official_source" type="text" value="{{ old('official_source', $concert->official_source) }}" class="field" placeholder="PK Entertainment">
                    @error('official_source') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <label class="mt-4 flex items-center gap-2 text-sm text-zinc-300">
                    <input type="checkbox" name="is_demo" value="1" @checked(old('is_demo', $concert->is_demo)) class="h-4 w-4 rounded border-white/20 bg-ink-soft accent-[#A3E635]">
                    Tandai sebagai event DEMO (fiktif)
                </label>
            </div>

            <div class="card p-6">
                <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Rundown Acara</h2>
                <div class="mt-3 space-y-2">
                    <template x-for="(row, index) in rundown" :key="index">
                        <div class="flex gap-2">
                            <input type="time" :name="`rundown[${index}][time]`" x-model="row.time" class="field !w-28 !px-2 text-xs">
                            <input type="text" :name="`rundown[${index}][activity]`" x-model="row.activity" class="field flex-1 !px-3 text-xs" placeholder="Door open / Opening act">
                            <button type="button" @click="rundown.splice(index, 1)" class="px-1 text-rose-400" aria-label="Hapus baris">✕</button>
                        </div>
                    </template>
                </div>
                <button type="button" @click="rundown.push({ time: '', activity: '' })" class="btn-ghost mt-3 w-full !py-2 text-[10px]">+ Tambah Baris</button>

                <h2 class="mt-6 text-sm font-bold tracking-widest text-zinc-400 uppercase">FAQ</h2>
                <div class="mt-3 space-y-2">
                    <template x-for="(row, index) in faqs" :key="index">
                        <div class="rounded-xl border border-white/10 bg-ink-soft p-3">
                            <div class="flex items-center gap-2">
                                <input type="text" :name="`faqs[${index}][question]`" x-model="row.question" class="field !px-3 text-xs" placeholder="Pertanyaan">
                                <button type="button" @click="faqs.splice(index, 1)" class="px-1 text-rose-400" aria-label="Hapus FAQ">✕</button>
                            </div>
                            <textarea :name="`faqs[${index}][answer]`" x-model="row.answer" rows="2" class="field mt-2 !px-3 text-xs" placeholder="Jawaban"></textarea>
                        </div>
                    </template>
                </div>
                <button type="button" @click="faqs.push({ question: '', answer: '' })" class="btn-ghost mt-3 w-full !py-2 text-[10px]">+ Tambah FAQ</button>
            </div>
        </div>
    </div>
</div>
