<div x-data="{
    priceDisplay: '{{ old('price', number_format($sparepart->price, 0, '', '')) }}' ? new Intl.NumberFormat('id-ID').format('{{ old('price', number_format($sparepart->price, 0, '', '')) }}') : '',
    price: '{{ old('price', number_format($sparepart->price, 0, '', '')) }}',
    is_active: {{ old('is_active', $sparepart->is_active) ? 'true' : 'false' }},
    allRacks: {{ Js::from($racks) }},
    selectedRackName: '{{ old('rack_name', $sparepart->rack ? $sparepart->rack->name : '') }}',
    selectedRackLevel: '{{ old('rack_level', $sparepart->rack ? $sparepart->rack->level : '') }}',
    selectedRackColumn: '{{ old('rack_column', $sparepart->rack ? $sparepart->rack->column : '') }}',
    rack_id: '{{ old('rack_id', $sparepart->rack_id) }}',
    formatPrice(e) {
        const raw = e.target.value.replace(/\D/g, '');
        this.price = raw;
        this.priceDisplay = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
        this.$nextTick(() => { e.target.value = this.priceDisplay; });
    },
    get uniqueRackNames() {
        return [...new Set(this.allRacks.map(r => r.name))];
    },
    get availableLevels() {
        if (!this.selectedRackName) return [];
        return [...new Set(this.allRacks.filter(r => r.name === this.selectedRackName).map(r => r.level))];
    },
    get availableColumns() {
        if (!this.selectedRackName || !this.selectedRackLevel) return [];
        return this.allRacks.filter(r => r.name === this.selectedRackName && r.level == this.selectedRackLevel).map(r => r.column);
    },
    updateRackId() {
        const r = this.allRacks.find(r => r.name === this.selectedRackName && r.level == this.selectedRackLevel && r.column === this.selectedRackColumn);
        this.rack_id = r ? r.id : '';
    },
    init() {
        if(this.rack_id && !this.selectedRackName) {
            const rack = this.allRacks.find(r => r.id == this.rack_id);
            if(rack) {
                this.selectedRackName = rack.name;
                this.selectedRackLevel = rack.level;
                this.selectedRackColumn = rack.column;
            }
        }
    }
}" class="space-y-8 animate-in fade-in duration-700 w-full">

    <div class="flex items-center gap-4">
        <a href="{{ route('admin.spareparts.index') }}" class="flex h-10 w-10 items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 transition hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-400 dark:hover:bg-zinc-700 dark:hover:text-white no-underline">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h2 class="text-xl font-bold text-zinc-900 dark:text-white">Edit Sparepart: <span class="text-orange-500">{{ $sparepart->name }}</span></h2>
    </div>

    @if($errors->any())
        <div class="flex flex-col gap-1 rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-4 text-sm font-semibold text-red-700 dark:text-red-400">
            <div class="flex items-center gap-3">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Terdapat kesalahan pengisian form:</span>
            </div>
            <ul class="ml-8 list-disc text-xs mt-1 font-medium">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-[32px] border border-zinc-200 bg-white p-6 md:p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <form action="{{ route('admin.spareparts.update', $sparepart->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid gap-6 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Nama Barang *</label>
                    <input type="text" name="name" value="{{ old('name', $sparepart->name) }}" required placeholder="Contoh: Kampas Rem Depan Vario"
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                </div>
                
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Part Number / SKU (Unik) *</label>
                    <div class="relative">
                        <input type="text" id="part_number_input" name="sku" value="{{ old('sku', $sparepart->sku) }}" required placeholder="Contoh: 06455-KVB-T01"
                            class="w-full rounded-xl border border-orange-200 bg-orange-50/50 pl-4 pr-12 py-3 text-sm font-bold text-orange-600 outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-900 dark:border-orange-800/40 dark:bg-orange-500/5 dark:focus:bg-zinc-900">
                        {{-- Scan Button (Mobile Camera) --}}
                        <button type="button" @click="$dispatch('open-modal', 'camera-scanner-modal')" class="absolute right-2 top-1/2 -translate-y-1/2 flex h-8 w-8 items-center justify-center rounded-lg bg-orange-100 text-orange-600 transition hover:bg-orange-600 hover:text-white dark:bg-orange-950/40 dark:text-orange-400">
                            <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Satuan (Unit) *</label>
                    <input type="text" name="unit" value="{{ old('unit', $sparepart->unit) }}" required placeholder="Contoh: Pcs, Set, Liter"
                        class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                </div>
                
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Harga Jual (Rp) *</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-zinc-400">Rp</span>
                        <input type="text" inputmode="numeric" :value="priceDisplay" @input="formatPrice($event)" @focus="$event.target.select()" required placeholder="0" autocomplete="off"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 py-3 pl-11 pr-4 text-sm font-bold text-emerald-600 outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800">
                        <input type="hidden" name="price" :value="price">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Stok Barang *</label>
                        <input type="number" name="stock" value="{{ old('stock', $sparepart->stock) }}" required min="0"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Min. Stok *</label>
                        <input type="number" name="min_stock" value="{{ old('min_stock', $sparepart->min_stock) }}" required min="0"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white">
                    </div>
                </div>

                {{-- Rack Integration --}}
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4 border-t border-zinc-100 pt-6 dark:border-zinc-800 mt-2">
                    <div class="md:col-span-3 mb-1">
                        <label class="block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Pilih Lokasi Rak (Opsional)</label>
                        <input type="hidden" name="rack_id" x-model="rack_id">
                        <input type="hidden" name="rack_name" x-model="selectedRackName">
                        <input type="hidden" name="rack_level" x-model="selectedRackLevel">
                        <input type="hidden" name="rack_column" x-model="selectedRackColumn">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Nama Rak</label>
                        <select x-model="selectedRackName" @change="selectedRackLevel = ''; selectedRackColumn = ''; updateRackId()"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white appearance-none">
                            <option value="">— Pilih Rak —</option>
                            <template x-for="name in uniqueRackNames" :key="name">
                                <option :value="name" x-text="name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Tingkat</label>
                        <select x-model="selectedRackLevel" @change="selectedRackColumn = ''; updateRackId()" :disabled="!selectedRackName"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition disabled:opacity-50 focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white appearance-none">
                            <option value="">— Tingkat —</option>
                            <template x-for="lvl in availableLevels" :key="lvl">
                                <option :value="lvl" x-text="'L' + lvl"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Kolom</label>
                        <select x-model="selectedRackColumn" @change="updateRackId()" :disabled="!selectedRackLevel"
                            class="w-full rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition disabled:opacity-50 focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-900 focus:ring-4 focus:ring-orange-500/10 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white appearance-none">
                            <option value="">— Kolom —</option>
                            <template x-for="col in availableColumns" :key="col">
                                <option :value="col" x-text="col"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Keterangan / Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full resize-none rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm font-medium outline-none transition focus:border-orange-500 focus:bg-white dark:focus:bg-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">{{ old('description', $sparepart->description) }}</textarea>
                </div>
                
                <div class="md:col-span-2 flex items-center gap-3 bg-zinc-50 dark:bg-zinc-800/50 p-4 rounded-xl">
                    <div class="relative flex h-6 w-11 flex-shrink-0 cursor-pointer items-center rounded-full transition-colors" :class="is_active ? 'bg-emerald-500' : 'bg-zinc-300 dark:bg-zinc-600'">
                        <input type="checkbox" name="is_active" value="1" class="hidden" x-model="is_active">
                        <div class="h-4 w-4 transform rounded-full bg-white shadow transition-transform" :class="is_active ? 'translate-x-6' : 'translate-x-1'"></div>
                    </div>
                    <span class="text-sm font-bold text-zinc-700 dark:text-zinc-300">Barang Aktif (Tersedia)</span>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-4 border-t border-zinc-100 dark:border-zinc-800 pt-6">
                <a href="{{ route('admin.spareparts.index') }}"
                    class="rounded-xl border border-zinc-200 bg-white px-6 py-3 text-sm font-bold text-zinc-600 transition hover:bg-zinc-50 active:scale-95 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300 dark:hover:bg-zinc-700 no-underline">
                    Batal
                </a>
                <button type="submit"
                    class="flex items-center gap-2 rounded-xl bg-orange-600 px-8 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-orange-700 active:scale-95 cursor-pointer border-none">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Barcode Scanner Modal --}}
    <x-ui.modal name="camera-scanner-modal" icon="camera" accent="orange" maxWidth="md">
        <x-slot:body>
            <h3 class="text-lg font-bold text-zinc-900 dark:text-white mb-2">Scan Barcode / SKU</h3>
            <p class="text-xs text-zinc-500 mb-4">Arahkan kamera HP Anda ke barcode produk secara horizontal.</p>
            
            {{-- Camera Switcher --}}
            <div class="mb-4 flex items-center gap-3 bg-zinc-50 dark:bg-zinc-800/50 p-3 rounded-xl border border-zinc-200/50 dark:border-zinc-700/50">
                <span class="text-xs font-bold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 flex items-center gap-1.5 shrink-0">
                    <svg class="h-4 w-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Pilih Kamera:
                </span>
                <select id="camera-selector" onchange="switchCamera(this.value)" class="flex-1 rounded-lg border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-800 px-3 py-2 text-xs font-bold text-zinc-700 dark:text-zinc-200 outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                    <option value="">Memuat daftar kamera...</option>
                </select>
            </div>

            {{-- Camera Viewport --}}
            <div class="relative w-full overflow-hidden rounded-2xl bg-black aspect-video border border-zinc-200 dark:border-zinc-800">
                <div id="scanner-reader" class="w-full h-full"></div>
                <div class="absolute inset-0 border-2 border-dashed border-orange-500/50 pointer-events-none rounded-xl m-8 flex items-center justify-center">
                    <div class="w-full h-0.5 bg-red-500 animate-pulse"></div>
                </div>
            </div>
            
            <div id="scanner-success" class="mt-4 p-3.5 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold rounded-2xl text-center hidden">
                ✓ SKU Terdeteksi: <span id="scanned-sku-val" class="font-bold text-white underline"></span>
            </div>
            
            <div id="scanner-error" class="mt-2 text-xs text-red-500 hidden text-center"></div>
        </x-slot:body>
        <x-slot:footer>
            <button type="button" onclick="stopScanner()" class="rounded-xl border border-zinc-200 bg-white px-5 py-2.5 text-sm font-semibold text-zinc-600 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">Tutup</button>
        </x-slot:footer>
    </x-ui.modal>

    @push('scripts')
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        let html5QrcodeScanner = null;
        let lastScannedCode = null;
        let lastScanTime = 0;
        let currentCameraId = null;
        let availableCameras = [];

        function startScanner() {
            // Reset state
            lastScannedCode = null;
            lastScanTime = 0;
            currentCameraId = null;
            availableCameras = [];
            
            const errorDiv = document.getElementById('scanner-error');
            if (errorDiv) {
                errorDiv.classList.add('hidden');
                errorDiv.innerText = '';
            }

            const successDiv = document.getElementById('scanner-success');
            if (successDiv) {
                successDiv.classList.add('hidden');
            }

            // Initialize scanner with prioritized 1D and 2D barcode formats
            html5QrcodeScanner = new Html5Qrcode("scanner-reader", {
                formatsToSupport: [
                    Html5QrcodeSupportedFormats.CODE_128,
                    Html5QrcodeSupportedFormats.CODE_39,
                    Html5QrcodeSupportedFormats.EAN_13,
                    Html5QrcodeSupportedFormats.EAN_8,
                    Html5QrcodeSupportedFormats.UPC_A,
                    Html5QrcodeSupportedFormats.UPC_E,
                    Html5QrcodeSupportedFormats.ITF,
                    Html5QrcodeSupportedFormats.QR_CODE
                ]
            });

            // Get cameras list
            Html5Qrcode.getCameras().then(devices => {
                availableCameras = devices || [];
                populateCameraSelector();

                // Select the best camera (prioritizing back camera)
                let selectedId = null;
                if (devices && devices.length > 0) {
                    // Try to find a back/rear camera
                    const backCamera = devices.find(device => {
                        const label = device.label.toLowerCase();
                        return label.includes('back') || label.includes('rear') || label.includes('environment') || label.includes('direction/0');
                    });
                    if (backCamera) {
                        selectedId = backCamera.id;
                    } else {
                        // Fallback: usually the last camera in the list on Android/iOS is the back camera
                        selectedId = devices[devices.length - 1].id;
                    }
                }

                // If we couldn't find a device or list is empty, default to constraint
                if (!selectedId) {
                    startScannerWithConstraint({ facingMode: "environment" });
                } else {
                    currentCameraId = selectedId;
                    const selector = document.getElementById('camera-selector');
                    if (selector) selector.value = selectedId;
                    
                    startScannerWithDevice(selectedId);
                }
            }).catch(err => {
                console.warn("Failed to get cameras, using constraint", err);
                startScannerWithConstraint({ facingMode: "environment" });
            });
        }

        function populateCameraSelector() {
            const selector = document.getElementById('camera-selector');
            if (!selector) return;

            selector.innerHTML = '';
            
            if (availableCameras.length === 0) {
                const opt = document.createElement('option');
                opt.value = "";
                opt.innerText = "Kamera Default (Belakang)";
                selector.appendChild(opt);
                return;
            }

            availableCameras.forEach((camera, index) => {
                const opt = document.createElement('option');
                opt.value = camera.id;
                opt.innerText = camera.label || `Kamera ${index + 1} (${index === availableCameras.length - 1 ? 'Belakang' : 'Depan/Lainnya'})`;
                selector.appendChild(opt);
            });
        }

        function switchCamera(cameraId) {
            if (!cameraId || cameraId === currentCameraId) return;
            currentCameraId = cameraId;

            if (html5QrcodeScanner) {
                html5QrcodeScanner.stop().then(() => {
                    startScannerWithDevice(cameraId);
                }).catch(err => {
                    console.error("Failed to stop scanner during switch", err);
                    startScannerWithDevice(cameraId);
                });
            } else {
                startScannerWithDevice(cameraId);
            }
        }

        function startScannerWithDevice(cameraId) {
            const config = getScannerConfig();
            
            html5QrcodeScanner.start(
                cameraId,
                config,
                successCallback,
                errorCallback
            ).then(() => {
                // Once running, re-query cameras to fetch actual labels (permission is now granted)
                Html5Qrcode.getCameras().then(devices => {
                    availableCameras = devices || [];
                    populateCameraSelector();
                    const selector = document.getElementById('camera-selector');
                    if (selector) selector.value = cameraId;
                }).catch(e => console.log(e));
            }).catch(err => {
                console.warn("Failed to start with camera ID, trying constraints fallback", err);
                startScannerWithConstraint({ facingMode: "environment" });
            });
        }

        function startScannerWithConstraint(constraint) {
            const config = getScannerConfig();
            html5QrcodeScanner.start(
                constraint,
                config,
                successCallback,
                errorCallback
            ).catch(err => {
                console.error("Scanner failed with constraint", err);
                const errorDiv = document.getElementById('scanner-error');
                if (errorDiv) {
                    errorDiv.classList.remove('hidden');
                    errorDiv.innerText = "Gagal mengakses kamera. Pastikan izin kamera telah diberikan dan gunakan HTTPS.";
                }
            });
        }

        function getScannerConfig() {
            return { 
                fps: 25, 
                qrbox: (viewfinderWidth, viewfinderHeight) => {
                    const boxWidth = Math.floor(viewfinderWidth * 0.85);
                    const boxHeight = Math.floor(viewfinderHeight * 0.35);
                    return {
                        width: Math.max(boxWidth, 250),
                        height: Math.max(boxHeight, 120)
                    };
                },
                videoConstraints: {
                    width: { ideal: 1920 },
                    height: { ideal: 1080 }
                },
                experimentalFeatures: {
                    useBarCodeDetectorIfSupported: true
                }
            };
        }

        const successCallback = (decodedText, decodedResult) => {
            const now = Date.now();
            if (decodedText === lastScannedCode && (now - lastScanTime < 2000)) {
                return;
            }
            
            lastScannedCode = decodedText;
            lastScanTime = now;

            // Success callback: populate the outer page's input field
            document.getElementById('part_number_input').value = decodedText;
            
            // Audio feedback (beep)
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = audioCtx.createOscillator();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(800, audioCtx.currentTime);
                osc.connect(audioCtx.destination);
                osc.start();
                osc.stop(audioCtx.currentTime + 0.12);
            } catch (e) {
                console.log('Beep audio not supported or blocked');
            }

            // Show success notification inside modal
            const successDiv = document.getElementById('scanner-success');
            const skuVal = document.getElementById('scanned-sku-val');
            if (successDiv && skuVal) {
                skuVal.innerText = decodedText;
                successDiv.classList.remove('hidden');
            }
        };

        const errorCallback = (errorMessage) => {
            // Ignore verbose errors
        };

        function stopScanner() {
            if (html5QrcodeScanner) {
                html5QrcodeScanner.stop().then(() => {
                    html5QrcodeScanner = null;
                    // Close modal using dispatch
                    window.dispatchEvent(new CustomEvent('close-modal', { detail: 'camera-scanner-modal' }));
                }).catch(err => {
                    console.error("Failed to stop scanner", err);
                    html5QrcodeScanner = null;
                    window.dispatchEvent(new CustomEvent('close-modal', { detail: 'camera-scanner-modal' }));
                });
            } else {
                window.dispatchEvent(new CustomEvent('close-modal', { detail: 'camera-scanner-modal' }));
            }
        }

        // Connect Alpine Modal Event
        window.addEventListener('open-modal', (event) => {
            if (event.detail === 'camera-scanner-modal') {
                setTimeout(startScanner, 200);
            }
        });

        window.addEventListener('close-modal', (event) => {
            if (event.detail === 'camera-scanner-modal') {
                if (html5QrcodeScanner) {
                    html5QrcodeScanner.stop().then(() => { html5QrcodeScanner = null; }).catch(() => {});
                }
            }
        });
    </script>
    @endpush
</div>
