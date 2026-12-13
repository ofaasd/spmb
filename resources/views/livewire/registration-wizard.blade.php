<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 mb-6 border-b-2 border-[#cbd5e1]/70">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-[#1f4e9c]/15 text-xs font-extrabold uppercase tracking-wider text-[#163a75]">Panitia Sistem Penerimaan Murid Baru — SMP Ma'had Islam</span>
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#163a75] mt-2">Formulir Pendaftaran &amp; Quisioner</h1>
        </div>
        @if($draftNotice)
            <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-[#27ae60] text-white text-xs font-bold shadow-sm">
                {{ $draftNotice }}
            </span>
        @endif
    </div>

    {{-- Stepper 4 Langkah (Indikator Non-Klik) --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
        @foreach([
            1 => 'A. Data Calon Siswa',
            2 => 'B. Data Orang Tua / Wali',
            3 => 'C. Keterangan & Berkas',
            4 => 'Quisioner & Kirim',
        ] as $num => $label)
            <div class="rounded-2xl px-4 py-3 text-left border select-none cursor-default transition-all duration-200 {{ $step === $num ? 'bg-[#1f4e9c] text-white border-[#163a75] shadow-sm' : ($step > $num ? 'bg-[#163a75] text-white border-[#163a75]' : 'bg-white text-[#64748b] border-[#cbd5e1]') }}">
                <span class="block text-[11px] font-extrabold uppercase {{ $step === $num ? 'text-[#f7dc16]' : '' }}">Bagian {{ $num }}</span>
                <span class="block text-xs font-bold truncate">{{ $label }}</span>
            </div>
        @endforeach
    </div>

    <div class="bg-white rounded-3xl border border-[#cbd5e1]/80 shadow-sm border-t-4 border-t-[#1f4e9c] p-6 md:p-8">
        {{-- BAGIAN 1: A. DATA CALON SISWA --}}
        @if($step === 1)
            <h2 class="text-lg font-extrabold text-[#163a75] mb-5 pb-2 border-b border-[#f3f6fb]">A. Data Calon Siswa</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-[#163a75] mb-1">Gelombang Pendaftaran *</label>
                    @if($waves->isEmpty())
                        <div class="rounded-xl border border-[#e74c3c] bg-[#e74c3c]/10 px-4 py-3 text-sm font-semibold text-[#e74c3c]">
                            Saat ini belum ada gelombang pendaftaran yang sedang dibuka.
                        </div>
                    @else
                        <select wire:model.live="registration_wave_id" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                            @foreach($waves as $wave)
                                <option value="{{ $wave->id }}">{{ $wave->name }} ({{ $wave->start_date->format('d M') }} - {{ $wave->end_date->format('d M Y') }})</option>
                            @endforeach
                        </select>
                    @endif
                    @error('registration_wave_id') <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-[#163a75] mb-1">1. Nama Lengkap *</label>
                    <input type="text" wire:model.live.debounce.400ms="full_name" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    @error('full_name') <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-[#163a75] mb-1">2. Tempat Lahir *</label>
                    <input type="text" wire:model.live.debounce.400ms="birth_place" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    @error('birth_place') <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-[#163a75] mb-1">Tanggal Lahir * <span class="text-xs font-normal text-[#64748b]">(Usia 11–15 tahun)</span></label>
                    <input type="date" wire:model.live="birth_date"
                           min="{{ now()->subYears(16)->addDay()->toDateString() }}"
                           max="{{ now()->subYears(11)->toDateString() }}"
                           class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    @if($birth_date && ! $errors->has('birth_date'))
                        <p class="text-xs text-[#27ae60] font-semibold mt-1">Verifikasi usia lolos: {{ \Carbon\Carbon::parse($birth_date)->age }} tahun (rentang usia SMP).</p>
                    @endif
                    @error('birth_date') <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-[#163a75] mb-1">Jenis Kelamin *</label>
                    <select wire:model.live="gender" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Anak ke-</label>
                        <input type="number" min="1" wire:model.blur="child_order" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Dari (Saudara)</label>
                        <input type="number" min="1" wire:model.blur="siblings_count" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-[#163a75] mb-1">3. Alamat Tempat Tinggal *</label>
                    <textarea wire:model.live.debounce.400ms="address" rows="2" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm"></textarea>
                    @error('address') <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div wire:key="select-province"
                         x-data="{
                            ts: null,
                            init() {
                                if (!window.TomSelect) return;
                                this.ts = new window.TomSelect(this.$refs.select, {
                                    create: false,
                                    allowEmptyOption: true,
                                    placeholder: 'Cari & pilih Provinsi...',
                                    onChange: (value) => $wire.set('province_code', value || '')
                                });
                            }
                         }">
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Provinsi *</label>
                        <div wire:ignore>
                            <select x-ref="select" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                                <option value="">-- Pilih Provinsi --</option>
                                @foreach($provinces as $code => $name)
                                    <option value="{{ $code }}" @selected($province_code === (string) $code)>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('province') <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div wire:key="select-city-{{ $province_code }}"
                         x-data="{
                            ts: null,
                            init() {
                                if (!window.TomSelect) return;
                                this.ts = new window.TomSelect(this.$refs.select, {
                                    create: false,
                                    allowEmptyOption: true,
                                    placeholder: 'Cari & pilih Kota/Kab...',
                                    onChange: (value) => $wire.set('city_code', value || '')
                                });
                            }
                         }">
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Kota / Kabupaten *</label>
                        <div wire:ignore>
                            <select x-ref="select" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm" @disabled($cities->isEmpty())>
                                <option value="">{{ $province_code ? '-- Pilih Kota / Kabupaten --' : '-- Pilih Provinsi dahulu --' }}</option>
                                @foreach($cities as $code => $name)
                                    <option value="{{ $code }}" @selected($city_code === (string) $code)>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('city') <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div wire:key="select-district-{{ $city_code }}"
                         x-data="{
                            ts: null,
                            init() {
                                if (!window.TomSelect) return;
                                this.ts = new window.TomSelect(this.$refs.select, {
                                    create: false,
                                    allowEmptyOption: true,
                                    placeholder: 'Cari & pilih Kecamatan...',
                                    onChange: (value) => $wire.set('district_code', value || '')
                                });
                            }
                         }">
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Kecamatan *</label>
                        <div wire:ignore>
                            <select x-ref="select" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm" @disabled($districts->isEmpty())>
                                <option value="">{{ $city_code ? '-- Pilih Kecamatan --' : '-- Pilih Kota dahulu --' }}</option>
                                @foreach($districts as $code => $name)
                                    <option value="{{ $code }}" @selected($district_code === (string) $code)>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('kecamatan') <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-[#163a75] mb-1">Telp / HP *</label>
                    <input type="text" wire:model.live.debounce.400ms="phone" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    @error('phone') <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-[#163a75] mb-1">4. Agama *</label>
                    <input type="text" wire:model.live="religion" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    @error('religion') <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-[#163a75] mb-1">5. Asal Sekolah (SD / MI) *</label>
                    <input type="text" wire:model.live.debounce.400ms="previous_school" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    @error('previous_school') <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-[#163a75] mb-1">6. NISN</label>
                    <input type="text" wire:model.blur="nisn" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-[#163a75] mb-1">7. Alamat Asal Sekolah (SD)</label>
                    <input type="text" wire:model.blur="previous_school_address" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                </div>
            </div>
        @endif

        {{-- BAGIAN 2: B. DATA ORANG TUA / WALI --}}
        @if($step === 2)
            <h2 class="text-lg font-extrabold text-[#163a75] mb-5 pb-2 border-b border-[#f3f6fb]">B. Data Orang Tua / Wali</h2>

            {{-- Data Bapak --}}
            <div class="mb-6 pb-6 border-b border-[#f3f6fb]">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#163a75] mb-3">Data Bapak / Wali</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-[#163a75] mb-1">1. Nama Lengkap (Ayah / Bapak) *</label>
                        <input type="text" wire:model.live.debounce.400ms="father_name" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                        @error('father_name') <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Usia Bapak (Tahun)</label>
                        <input type="number" min="20" max="100" wire:model.blur="father_age" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Pendidikan Terakhir Bapak</label>
                        <input type="text" wire:model.blur="father_education" placeholder="Contoh: S1 / SMA" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Pekerjaan Bapak</label>
                        <input type="text" wire:model.blur="father_job" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Penghasilan Bapak / Bulan</label>
                        <input type="text" wire:model.blur="father_income" placeholder="Contoh: Rp 4.500.000" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Telp / WA Bapak *</label>
                        <input type="text" wire:model.live.debounce.400ms="father_phone" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                        @error('father_phone') <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Data Ibu --}}
            <div class="mb-6 pb-6 border-b border-[#f3f6fb]">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#163a75] mb-3">Data Ibu</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Nama Lengkap (Ibu) *</label>
                        <input type="text" wire:model.live.debounce.400ms="mother_name" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                        @error('mother_name') <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Usia Ibu (Tahun)</label>
                        <input type="number" min="20" max="100" wire:model.blur="mother_age" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Pendidikan Terakhir Ibu</label>
                        <input type="text" wire:model.blur="mother_education" placeholder="Contoh: S1 / SMA" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Pekerjaan Ibu</label>
                        <input type="text" wire:model.blur="mother_job" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Penghasilan Ibu / Bulan</label>
                        <input type="text" wire:model.blur="mother_income" placeholder="Contoh: Rp 3.000.000 / Tidak Bekerja" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-[#163a75] mb-1">Telp / WA Ibu</label>
                        <input type="text" wire:model.blur="mother_phone" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                    </div>
                </div>
            </div>

            {{-- Alamat & Agama Orang Tua --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-sm font-bold text-[#163a75]">2. Alamat Tempat Tinggal Orang Tua / Wali</label>
                        <button type="button" wire:click="copyStudentAddress" class="text-xs font-bold text-[#163a75] hover:underline">
                            Samakan dengan alamat calon siswa
                        </button>
                    </div>
                    <textarea wire:model.blur="parent_address" rows="2" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#163a75] mb-1">3. Agama Orang Tua</label>
                    <input type="text" wire:model.blur="parent_religion" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                </div>
            </div>
        @endif

        {{-- BAGIAN 3: C. KETERANGAN & BERKAS YANG DILAMPIRKAN --}}
        @if($step === 3)
            <h2 class="text-lg font-extrabold text-[#163a75] mb-2">C. Keterangan &amp; Berkas yang Dilampirkan</h2>
            <p class="text-xs text-[#64748b] mb-6 pb-3 border-b border-[#f3f6fb]">
                Unggah dokumen persyaratan sesuai formulir pendaftaran (disimpan secara privat dan aman).
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                @foreach([
                    ['upload_skl', 'existing_skl', '1. FC. Ijazah / Rapor Kelas VI / SKHU (1 lembar)', 'PDF/JPG/PNG maks 2 MB'],
                    ['upload_photo', 'existing_photo', '2. Pas Foto 3 x 4 (2 lembar)', 'JPG/PNG maks 2 MB'],
                    ['upload_kk', 'existing_kk', '3. FC. Kartu Keluarga (1 lembar)', 'PDF/JPG/PNG maks 2 MB'],
                    ['upload_akta', 'existing_akta', '4. FC. Akta Kelahiran (1 lembar)', 'PDF/JPG/PNG maks 2 MB'],
                    ['upload_nisn', 'existing_nisn', '5. FC. Kartu NISN (1 lembar)', 'PDF/JPG/PNG maks 2 MB'],
                    ['upload_achievement', 'existing_achievement', '6. Piagam Prestasi / Syahadah (Opsional)', 'PDF/JPG/PNG maks 2 MB'],
                ] as [$modelProp, $existingProp, $label, $hint])
                    <div class="rounded-2xl border border-[#cbd5e1] p-4 bg-[#f8fafc]">
                        <label class="block text-sm font-bold text-[#163a75] mb-1">{{ $label }}</label>
                        <p class="text-xs text-[#64748b] mb-2">{{ $hint }}</p>
                        <input type="file" wire:model="{{ $modelProp }}" class="block w-full text-xs text-[#163a75] file:mr-3 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#1f4e9c] file:text-white hover:file:bg-[#163a75]">
                        <div wire:loading wire:target="{{ $modelProp }}" class="text-xs text-[#163a75] font-bold mt-1">Mengunggah...</div>
                        @if($this->{$existingProp})
                            <p class="text-xs text-[#27ae60] font-bold mt-2">&#10003; Berkas sudah terlampir.</p>
                        @endif
                        @error($modelProp) <p class="text-xs text-[#e74c3c] mt-1">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>

            <div>
                <label class="block text-sm font-bold text-[#163a75] mb-1">Selain mendaftar di sekolah ini, apakah juga mendaftar di SMP / MTs lain? (Sebutkan bila ada)</label>
                <input type="text" wire:model.blur="other_school_applied" placeholder="Contoh: SMP Negeri 1 Semarang (kosongkan jika tidak ada)" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
            </div>
        @endif

        {{-- BAGIAN 4: QUISIONER (DIISI OLEH CALON SISWA ATAU ORANG TUA / WALI) --}}
        @if($step === 4)
            <div class="mb-5 pb-3 border-b border-[#f3f6fb]">
                <h2 class="text-lg font-extrabold text-[#163a75]">Quisioner</h2>
                <p class="text-xs font-extrabold uppercase tracking-wider text-[#163a75] mt-1">
                    Diisi oleh Calon Siswa atau Orang Tua / Wali
                </p>
            </div>

            <div class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-[#f8fafc] p-5 rounded-2xl border border-[#cbd5e1]">
                    <div class="md:col-span-2 text-sm font-bold text-[#163a75]">Tanggungan Keluarga</div>
                    <div>
                        <label class="block text-xs font-bold text-[#1e3a6e] mb-1">Jumlah anak yang sekolah</label>
                        <input type="number" min="0" wire:model.blur="dependents_schooling_count" class="w-full rounded-xl border border-[#cbd5e1] bg-white px-4 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#1e3a6e] mb-1">Jumlah anak belum sekolah</label>
                        <input type="number" min="0" wire:model.blur="dependents_not_schooling_count" class="w-full rounded-xl border border-[#cbd5e1] bg-white px-4 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-[#163a75] mb-1">Dari mana memperoleh informasi tentang SMP Ma'had Islam?</label>
                    <input type="text" wire:model.blur="info_source" placeholder="Contoh: Website sekolah / Keluarga / Alumni / Media Sosial / Brosur" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-bold text-[#163a75] mb-1">Apa alasan memilih SMP Ma'had Islam?</label>
                    <textarea wire:model.blur="reason_choosing_school" rows="2" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-bold text-[#163a75] mb-1">Apa harapan terhadap SMP Ma'had Islam?</label>
                    <textarea wire:model.blur="expectations" rows="2" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm"></textarea>
                </div>

                {{-- Tabel Penjelasan Ibadah --}}
                <div>
                    <label class="block text-sm font-bold text-[#163a75] mb-2">Penjelasan Ibadah Keluarga (pilih kolom yang sesuai)</label>
                    <div class="overflow-x-auto border border-[#cbd5e1] rounded-2xl">
                        <table class="w-full text-xs sm:text-sm border-collapse">
                            <thead>
                                <tr class="bg-[#163a75] text-white">
                                    <th class="p-3 text-left border-b border-[#1e3a6e]">Jenis Ibadah</th>
                                    <th class="p-3 text-center border-b border-[#1e3a6e]">Bapak</th>
                                    <th class="p-3 text-center border-b border-[#1e3a6e]">Ibu</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f3f6fb]">
                                @foreach([
                                    'sholat_5_waktu' => 'a. Sholat 5 Waktu',
                                    'sholat_berjamaah' => 'b. Sholat berjama\'ah di Masjid',
                                    'sholat_sunnah' => 'c. Sholat Sunnah',
                                    'puasa_sunnah' => 'd. Puasa Sunnah',
                                    'tilawah_quran' => 'e. Tilawah Al-Qur\'an',
                                ] as $key => $label)
                                    <tr>
                                        <td class="p-3 font-semibold text-[#163a75]">{{ $label }}</td>
                                        <td class="p-2.5">
                                            <select wire:model="worship_habits.{{ $key }}.bapak" class="w-full rounded-xl border border-[#cbd5e1] px-3 py-1.5 text-xs">
                                                <option value="Selalu">Selalu</option>
                                                <option value="Kadang">Kadang</option>
                                                <option value="Tidak Pernah">Tidak Pernah</option>
                                            </select>
                                        </td>
                                        <td class="p-2.5">
                                            <select wire:model="worship_habits.{{ $key }}.ibu" class="w-full rounded-xl border border-[#cbd5e1] px-3 py-1.5 text-xs">
                                                <option value="Selalu">Selalu</option>
                                                <option value="Kadang">Kadang</option>
                                                <option value="Tidak Pernah">Tidak Pernah</option>
                                            </select>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <p class="text-xs italic text-[#64748b] pt-2">
                    Demikian semua data dan keterangan di atas dibuat dengan sebenar-benarnya.
                </p>
            </div>
        @endif

        {{-- Navigation Buttons --}}
        <div class="mt-8 pt-6 border-t border-[#f3f6fb] flex flex-wrap items-center justify-between gap-3">
            <div class="flex gap-2">
                @if($step > 1)
                    <button type="button" wire:click="prevStep" wire:loading.attr="disabled"
                            class="cursor-pointer disabled:cursor-not-allowed disabled:opacity-70 px-5 py-2.5 rounded-full border border-[#cbd5e1] hover:bg-[#f3f6fb] text-[#163a75] text-sm font-bold transition">
                        &larr; Sebelumnya
                    </button>
                @endif
                <button type="button" wire:click="saveDraft" wire:loading.attr="disabled" wire:target="saveDraft"
                        class="cursor-pointer disabled:cursor-not-allowed disabled:opacity-70 inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#f3f6fb] hover:bg-[#dfe6e9] text-[#163a75] text-sm font-semibold transition">
                    <svg wire:loading wire:target="saveDraft" class="animate-spin h-4 w-4 text-[#1f4e9c]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <span wire:loading.remove wire:target="saveDraft">Simpan Draft</span>
                    <span wire:loading wire:target="saveDraft">Menyimpan...</span>
                </button>
            </div>

            <div>
                @if($step < 4)
                    <button type="button" wire:click="nextStep" wire:loading.attr="disabled" wire:target="nextStep"
                            class="cursor-pointer disabled:cursor-not-allowed disabled:opacity-75 inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#1f4e9c] hover:bg-[#163a75] text-white text-sm font-bold shadow-sm transition">
                        <svg wire:loading wire:target="nextStep" class="animate-spin h-4 w-4 text-[#f7dc16]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="nextStep">Simpan &amp; Lanjut &rarr;</span>
                        <span wire:loading wire:target="nextStep">Menyimpan &amp; Memproses...</span>
                    </button>
                @else
                    <button type="button" wire:click="submitFinal" wire:loading.attr="disabled" wire:target="submitFinal"
                            class="cursor-pointer disabled:cursor-not-allowed disabled:opacity-75 inline-flex items-center gap-2 px-7 py-3 rounded-full bg-[#f7dc16] hover:bg-[#e5be00] text-[#163a75] text-sm font-extrabold shadow-sm transition">
                        <svg wire:loading wire:target="submitFinal" class="animate-spin h-4 w-4 text-[#163a75]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="submitFinal">Kirim Pendaftaran Final &#10003;</span>
                        <span wire:loading wire:target="submitFinal">Mengirim Pendaftaran...</span>
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
