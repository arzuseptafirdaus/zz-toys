@php
    $popupEvent = $activeEvent ?? \App\Models\Event::where('is_active', true)->latest()->first();
@endphp

@if($popupEvent)
    @php
        $evImgUrl = null;
        if ($popupEvent->image) {
            if (\Illuminate\Support\Str::startsWith($popupEvent->image, ['http://', 'https://'])) {
                $evImgUrl = $popupEvent->image;
            } elseif (file_exists(public_path(ltrim($popupEvent->image, '/')))) {
                $evImgUrl = asset(ltrim($popupEvent->image, '/'));
            } else {
                $evImgUrl = asset('storage/' . ltrim($popupEvent->image, '/'));
            }
        }
    @endphp

    <style>
        .zz-event-popup-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.75);
            z-index: 1055;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        .zz-event-popup-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .zz-event-popup-box {
            background-color: #ffffff;
            border: 2px solid #000000;
            box-shadow: 8px 8px 0px #000000;
            max-width: 500px;
            width: 100%;
            max-height: 88vh;
            display: flex;
            flex-direction: column;
            position: relative;
            transform: translateY(14px);
            transition: transform 0.25s ease;
            overflow: hidden;
        }

        .zz-event-popup-overlay.show .zz-event-popup-box {
            transform: translateY(0);
        }

        .zz-event-popup-close {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 34px;
            height: 34px;
            background-color: #000000;
            color: #ffffff;
            border: 1.5px solid #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 20;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .zz-event-popup-close:hover {
            background-color: #ffffff;
            color: #000000;
            border-color: #000000;
        }

        /* Area Konten Scrollable dengan Scrollbar Tersembunyi */
        .zz-event-popup-scroll {
            flex: 1 1 auto;
            overflow-y: auto;
            overflow-x: hidden;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .zz-event-popup-scroll::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }

        .zz-event-popup-banner {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            display: block;
            border-bottom: 2px solid #000000;
            background-color: #111111;
        }

        /* Footer Tombol Tetap di Bawah */
        .zz-event-popup-footer {
            flex-shrink: 0;
            padding: 14px 20px;
            background-color: #ffffff;
            border-top: 2px solid #000000;
        }
    </style>

    <div id="zzUserEventPopup" class="zz-event-popup-overlay" role="dialog" aria-modal="true" aria-labelledby="zzEventPopupTitle">
        <div class="zz-event-popup-box">
            {{-- Tombol Silang (X) Selalu Terlihat di Pojok Kanan Atas --}}
            <button type="button" onclick="closeUserEventPopup()" class="zz-event-popup-close" aria-label="Tutup Pengumuman" title="Tutup">
                <i class="fa-solid fa-xmark fs-6"></i>
            </button>

            {{-- Area Konten Bisa Digeser Atas-Bawah (Scrollbar Invisible) --}}
            <div class="zz-event-popup-scroll">
                @if($evImgUrl)
                    <img src="{{ $evImgUrl }}" alt="{{ $popupEvent->title }}" class="zz-event-popup-banner">
                @endif

                <div class="p-4 {{ !$evImgUrl ? 'pt-5' : '' }}">
                    <div class="mb-2">
                        <span class="badge bg-black text-white rounded-0 font-oswald text-uppercase px-3 py-1" style="font-size: 11px; letter-spacing: 1.5px;">
                            <i class="fa-solid fa-bullhorn me-1"></i> {{ $popupEvent->badge }}
                        </span>
                    </div>

                    <h3 id="zzEventPopupTitle" class="font-black-ops text-uppercase text-dark mb-2" style="font-size: 1.45rem; line-height: 1.2;">
                        {{ $popupEvent->title }}
                    </h3>

                    <p class="font-montserrat text-secondary mb-0" style="font-size: 13px; line-height: 1.65;">
                        {!! nl2br(e($popupEvent->description)) !!}
                    </p>
                </div>
            </div>

            {{-- Footer Aksi Selalu Terlihat di Bawah --}}
            <div class="zz-event-popup-footer d-flex flex-wrap gap-2">
                @if($popupEvent->button_text)
                    <a href="{{ $popupEvent->button_link ?: route('products.index') }}"
                       class="btn btn-dark rounded-0 font-oswald text-uppercase fw-bold py-2 px-4 flex-grow-1"
                       style="background-color: #000000; letter-spacing: 0.5px;">
                        {{ $popupEvent->button_text }} <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                @endif

                <button type="button"
                        onclick="closeUserEventPopup()"
                        class="btn btn-outline-dark rounded-0 font-oswald text-uppercase fw-semibold py-2 px-3 {{ $popupEvent->button_text ? '' : 'w-100' }}">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const popup = document.getElementById('zzUserEventPopup');
            if (!popup) return;

            setTimeout(() => {
                popup.classList.add('show');
                document.body.style.overflow = 'hidden';
            }, 300);

            popup.addEventListener('click', function (e) {
                if (e.target === popup) {
                    closeUserEventPopup();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && popup.classList.contains('show')) {
                    closeUserEventPopup();
                }
            });
        });

        function closeUserEventPopup() {
            const popup = document.getElementById('zzUserEventPopup');
            if (popup) popup.classList.remove('show');
            document.body.style.overflow = '';
        }
    </script>
@endif