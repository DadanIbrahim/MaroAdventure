@php
    $currentItinerary = old('itinerary_json')
        ? json_decode(old('itinerary_json'), true)
        : ($trip->itinerary ?? []);
    if (! is_array($currentItinerary)) {
        $currentItinerary = [];
    }

    $includeText = old('facilities_include_text', isset($trip) && is_array($trip->facilities_include) ? implode("\n", $trip->facilities_include) : '');
    $excludeText = old('facilities_exclude_text', isset($trip) && is_array($trip->facilities_exclude) ? implode("\n", $trip->facilities_exclude) : '');
    $packingText = old('packing_list_text', isset($trip) && is_array($trip->packing_list) ? implode("\n", $trip->packing_list) : '');
@endphp

<div class="col-12 mt-4">
    <div class="card border bg-light bg-opacity-50 rounded-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-list-check text-primary me-1"></i> Detail Rundown, Fasilitas &amp; Perlengkapan
                </h6>
                <small class="text-muted">Opsional — jika dikosongkan, halaman detail trip akan menampilkan template bawaan.</small>
            </div>
            <button type="button" id="btn-fill-trip-template" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                <i class="bi bi-magic me-1"></i> Isi Template Bawaan
            </button>
        </div>

        <div class="card-body">
            <!-- 1. RUNDOWN PERJALANAN -->
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label fw-bold mb-0">
                        <i class="bi bi-calendar-week text-primary me-1"></i> Rundown Perjalanan (Itinerary)
                    </label>
                    <button type="button" id="btn-add-itinerary-day" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Hari
                    </button>
                </div>

                <input type="hidden" name="itinerary_json" id="itinerary_json_input" value="{{ json_encode($currentItinerary) }}">
                <div id="itinerary-days-container" class="d-flex flex-column gap-3"></div>
                <div id="itinerary-empty-state" class="text-center text-muted small py-3 bg-white rounded border border-dashed {{ count($currentItinerary) > 0 ? 'd-none' : '' }}">
                    Belum ada rundown khusus. Klik <strong>Tambah Hari</strong> atau <strong>Isi Template Bawaan</strong>.
                </div>
            </div>

            <hr class="my-4">

            <!-- 2. FASILITAS INCLUDE & EXCLUDE -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold text-success">
                        <i class="bi bi-check-circle-fill me-1"></i> Fasilitas Sudah Termasuk (Include)
                    </label>
                    <textarea name="facilities_include_text" id="facilities_include_text" class="form-control" rows="6" placeholder="Satu poin per baris, contoh:&#10;Pemandu Gunung Resmi (Certified Guide APGI)&#10;Tiket Masuk &amp; Simaksi Resmi&#10;Tenda Dome &amp; Cooking Set">{{ $includeText }}</textarea>
                    <div class="form-text">Tulis 1 fasilitas per baris (tekan Enter untuk poin baru).</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold text-danger">
                        <i class="bi bi-x-circle-fill me-1"></i> Fasilitas Tidak Termasuk (Exclude)
                    </label>
                    <textarea name="facilities_exclude_text" id="facilities_exclude_text" class="form-control" rows="6" placeholder="Satu poin per baris, contoh:&#10;Transportasi dari kota asal ke Meeting Point&#10;Perlengkapan pribadi (Sleeping bag, jaket)&#10;Porter pribadi">{{ $excludeText }}</textarea>
                    <div class="form-text">Tulis 1 poin per baris (tekan Enter untuk poin baru).</div>
                </div>
            </div>

            <!-- 3. PERLENGKAPAN WAJIB -->
            <div>
                <label class="form-label fw-bold text-dark">
                    <i class="bi bi-backpack2-fill text-primary me-1"></i> Perlengkapan Wajib (Packing List)
                </label>
                <textarea name="packing_list_text" id="packing_list_text" class="form-control" rows="5" placeholder="Satu poin per baris, contoh:&#10;Sepatu / Sandal Gunung beralas grip&#10;Jaket Gunung (Windproof / Polar)&#10;Headlamp / Senter &amp; Baterai Cadangan">{{ $packingText }}</textarea>
                <div class="form-text">Tulis 1 perlengkapan per baris (tekan Enter untuk poin baru).</div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const jsonInput = document.getElementById('itinerary_json_input');
    const daysContainer = document.getElementById('itinerary-days-container');
    const emptyState = document.getElementById('itinerary-empty-state');
    const btnAddDay = document.getElementById('btn-add-itinerary-day');
    const btnFillTemplate = document.getElementById('btn-fill-trip-template');
    const includeTextarea = document.getElementById('facilities_include_text');
    const excludeTextarea = document.getElementById('facilities_exclude_text');
    const packingTextarea = document.getElementById('packing_list_text');

    if (!jsonInput || !daysContainer) return;

    let itineraryData = [];
    try {
        const parsed = JSON.parse(jsonInput.value || '[]');
        if (Array.isArray(parsed)) {
            itineraryData = parsed;
        }
    } catch (e) {
        itineraryData = [];
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function syncJsonInput(notifyDirty = true) {
        jsonInput.value = JSON.stringify(itineraryData);
        if (notifyDirty) {
            jsonInput.dispatchEvent(new Event('input', { bubbles: true }));
            jsonInput.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    function renderItinerary() {
        daysContainer.innerHTML = '';
        if (itineraryData.length === 0) {
            emptyState.classList.remove('d-none');
            return;
        }
        emptyState.classList.add('d-none');

        itineraryData.forEach((day, dayIndex) => {
            const activities = Array.isArray(day.activities) ? day.activities : [];
            const dayCard = document.createElement('div');
            dayCard.className = 'card border shadow-xs bg-white';

            let activitiesHtml = '';
            activities.forEach((act, actIndex) => {
                activitiesHtml += `
                    <div class="row g-2 align-items-start mb-2 pb-2 border-bottom activity-row">
                        <div class="col-md-3">
                            <input type="text" class="form-control form-control-sm act-time" data-day="${dayIndex}" data-act="${actIndex}" value="${escapeHtml(act.time)}" placeholder="Jam (cth: 07.30 - 08.30)">
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control form-control-sm act-title" data-day="${dayIndex}" data-act="${actIndex}" value="${escapeHtml(act.title)}" placeholder="Judul Kegiatan">
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control form-control-sm act-desc" data-day="${dayIndex}" data-act="${actIndex}" value="${escapeHtml(act.description)}" placeholder="Keterangan singkat">
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-activity" data-day="${dayIndex}" data-act="${actIndex}" title="Hapus kegiatan">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>
                `;
            });

            dayCard.innerHTML = `
                <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center gap-2">
                    <div class="flex-grow-1">
                        <input type="text" class="form-control form-control-sm fw-bold day-title-input" data-day="${dayIndex}" value="${escapeHtml(day.day_title)}" placeholder="Judul Hari (cth: Hari 1: Registrasi, Trekking, & Sunset Camp)">
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-day" data-day="${dayIndex}" title="Hapus hari ini">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
                <div class="card-body py-3">
                    <div class="activities-list">${activitiesHtml}</div>
                    <button type="button" class="btn btn-sm btn-outline-primary mt-1 btn-add-activity" data-day="${dayIndex}">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Kegiatan
                    </button>
                </div>
            `;

            daysContainer.appendChild(dayCard);
        });
    }

    daysContainer.addEventListener('input', function (e) {
        const target = e.target;
        const dayIndex = parseInt(target.getAttribute('data-day'), 10);
        if (isNaN(dayIndex) || !itineraryData[dayIndex]) return;

        if (target.classList.contains('day-title-input')) {
            itineraryData[dayIndex].day_title = target.value;
        } else {
            const actIndex = parseInt(target.getAttribute('data-act'), 10);
            if (isNaN(actIndex) || !itineraryData[dayIndex].activities[actIndex]) return;

            if (target.classList.contains('act-time')) {
                itineraryData[dayIndex].activities[actIndex].time = target.value;
            } else if (target.classList.contains('act-title')) {
                itineraryData[dayIndex].activities[actIndex].title = target.value;
            } else if (target.classList.contains('act-desc')) {
                itineraryData[dayIndex].activities[actIndex].description = target.value;
            }
        }
        syncJsonInput(true);
    });

    daysContainer.addEventListener('click', function (e) {
        const btnAddAct = e.target.closest('.btn-add-activity');
        if (btnAddAct) {
            const dayIndex = parseInt(btnAddAct.getAttribute('data-day'), 10);
            itineraryData[dayIndex].activities = itineraryData[dayIndex].activities || [];
            itineraryData[dayIndex].activities.push({ time: '', title: '', description: '' });
            syncJsonInput(true);
            renderItinerary();
            return;
        }

        const btnRemoveAct = e.target.closest('.btn-remove-activity');
        if (btnRemoveAct) {
            const dayIndex = parseInt(btnRemoveAct.getAttribute('data-day'), 10);
            const actIndex = parseInt(btnRemoveAct.getAttribute('data-act'), 10);
            itineraryData[dayIndex].activities.splice(actIndex, 1);
            syncJsonInput(true);
            renderItinerary();
            return;
        }

        const btnRemoveDay = e.target.closest('.btn-remove-day');
        if (btnRemoveDay) {
            const dayIndex = parseInt(btnRemoveDay.getAttribute('data-day'), 10);
            itineraryData.splice(dayIndex, 1);
            syncJsonInput(true);
            renderItinerary();
        }
    });

    if (btnAddDay) {
        btnAddDay.addEventListener('click', function () {
            const nextNum = itineraryData.length + 1;
            itineraryData.push({
                day_title: `Hari ${nextNum}: `,
                activities: [{ time: '', title: '', description: '' }]
            });
            syncJsonInput(true);
            renderItinerary();
        });
    }

    if (btnFillTemplate) {
        btnFillTemplate.addEventListener('click', function () {
            itineraryData = [
                {
                    day_title: 'Hari 1: Registrasi, Trekking, & Sunset Camp',
                    activities: [
                        { time: '07.30 - 08.30', title: 'Meeting Point & Briefing', description: 'Kumpul di Basecamp, pemeriksaan peralatan tim, safety briefing, dan doa bersama.' },
                        { time: '08.30 - 12.30', title: 'Trekking Awal (Basecamp - Pos 2)', description: 'Memulai pendakian melewati hutan pinus dan jalur vegetasi asri.' },
                        { time: '12.30 - 13.30', title: 'Istirahat Makan Siang', description: 'Makan siang bersama dan rehidrasi di shelter pos bayangan.' },
                        { time: '13.30 - 16.30', title: 'Menuju Camp Area & Sunset Spot', description: 'Mendirikan tenda tim, bersantai menikmati kopi hangat dan golden sunset.' },
                        { time: '19.00 - 21.00', title: 'Makan Malam Tim & Istirahat', description: 'Makan malam menu hangat outdoor, sharing cerita santai, dan istirahat.' }
                    ]
                },
                {
                    day_title: 'Hari 2: Golden Sunrise Puncak & Kembali ke Basecamp',
                    activities: [
                        { time: '05.00 - 06.30', title: 'Golden Sunrise Summit', description: 'Menikmati matahari terbit spektakuler di puncak tertinggi dan samudera awan.' },
                        { time: '06.30 - 08.30', title: 'Sarapan Pagi & Sesi Foto Dokumentasi', description: 'Sarapan bergizi di camp dan dokumentasi foto kenangan bersama kelompok.' },
                        { time: '08.30 - 09.30', title: 'Packing & Operasi Bersih (Leave No Trace)', description: 'Merapikan tenda dan membawa kembali seluruh sampah pendakian.' },
                        { time: '09.30 - 13.30', title: 'Trekking Turun Menuju Basecamp', description: 'Tiba di basecamp awal, bersih-bersih, makan siang penutup, dan trip selesai.' }
                    ]
                }
            ];

            if (includeTextarea) {
                includeTextarea.value = [
                    'Pemandu Gunung Resmi (Certified Guide APGI)',
                    'Tiket Masuk & Simaksi Resmi Taman Nasional',
                    'Tenda Dome Kapasitas 4 (isi 3 orang)',
                    'Logistik Makanan Selama Pendakian & Cooking Set',
                    'Asuransi Kecelakaan Petualangan Resmi',
                    'P3K Standar & Protokol Evakuasi Darurat'
                ].join('\n');
                includeTextarea.dispatchEvent(new Event('input', { bubbles: true }));
            }

            if (excludeTextarea) {
                excludeTextarea.value = [
                    'Transportasi dari kota asal menuju Meeting Point',
                    'Perlengkapan pribadi (Sleeping bag, jaket, sepatu)',
                    'Porter pribadi pengangkut carrier individu',
                    'Pengeluaran pribadi dan tips sukarela kru'
                ].join('\n');
                excludeTextarea.dispatchEvent(new Event('input', { bubbles: true }));
            }

            if (packingTextarea) {
                packingTextarea.value = [
                    'Sepatu / Sandal Gunung beralas grip',
                    'Jaket Gunung (Windproof / Polar)',
                    'Jas Hujan / Ponco & Pakaian Ganti',
                    'Headlamp / Senter & Baterai Cadangan',
                    'Obat-obatan pribadi / inhaler (jika asma)',
                    'Botol minum min. 1.5 Liter & Snack pribadi'
                ].join('\n');
                packingTextarea.dispatchEvent(new Event('input', { bubbles: true }));
            }

            syncJsonInput(true);
            renderItinerary();
        });
    }

    renderItinerary();
});
</script>
@endpush
