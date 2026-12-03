<div class="modal fade" id="createEventModal" tabindex="-1" aria-labelledby="createEventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-0 border-2 border-dark">
            <div class="modal-header bg-dark text-white rounded-0 border-bottom border-dark py-3 px-4">
                <div>
                    <span class="font-oswald text-uppercase d-block" style="font-size: 10px; letter-spacing: 2px; color: #cccccc;">
                        Announcement & Promo Control
                    </span>
                    <h5 class="modal-title font-black-ops text-uppercase m-0" id="createEventModalLabel" style="letter-spacing: 0.5px;">
                        BUAT EVENT / ANNOUNCEMENT BARU
                    </h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="createEventForm" onsubmit="submitCreateEvent(event)" enctype="multipart/form-data">
                <div class="modal-body p-4 bg-white">
                    <div id="createEventErrors" class="alert alert-light border border-dark rounded-0 font-montserrat small d-none mb-3"></div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label font-oswald text-uppercase small fw-bold text-dark">Label Badge <span class="text-danger">*</span></label>
                            <input type="text" id="createEventBadge" class="form-control rounded-0 border-dark font-montserrat small" value="ANNOUNCEMENT" required>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label font-oswald text-uppercase small fw-bold text-dark">Judul Event / Pengumuman <span class="text-danger">*</span></label>
                            <input type="text" id="createEventTitle" class="form-control rounded-0 border-dark font-montserrat small" placeholder="Contoh: RESTOCK HOT WHEELS PREMIUM JDM!" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label font-oswald text-uppercase small fw-bold text-dark">Deskripsi Lengkap Event <span class="text-danger">*</span></label>
                            <textarea id="createEventDescription" rows="3" class="form-control rounded-0 border-dark font-montserrat small" placeholder="Tulis detail promo, jadwal rilis, atau syarat ketentuan event..." required></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label font-oswald text-uppercase small fw-bold text-dark">Banner / Gambar Event</label>
                            <input type="file"
                                   id="createEventImage"
                                   accept="image/png,image/jpeg,image/jpg,image/webp"
                                   onchange="previewEventImage(this, 'createEventPreviewBox', 'createEventPreviewImg')"
                                   class="form-control rounded-0 border-dark font-montserrat small">
                            <small class="text-muted font-montserrat" style="font-size: 11px;">Format JPG, PNG, atau WEBP. Maksimal 2MB.</small>

                            <div id="createEventPreviewBox" class="mt-2 p-2 border border-dark bg-light d-none">
                                <span class="d-block font-oswald text-uppercase small text-muted mb-1">Preview Gambar:</span>
                                <img id="createEventPreviewImg" src="" alt="Preview Event" style="max-height: 140px; width: auto; border: 1px solid #111111;">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label font-oswald text-uppercase small fw-bold text-dark">Teks Tombol (Opsional)</label>
                            <input type="text" id="createEventBtnText" class="form-control rounded-0 border-dark font-montserrat small" placeholder="Contoh: Lihat Katalog">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label font-oswald text-uppercase small fw-bold text-dark">Link Tombol (Opsional)</label>
                            <input type="text" id="createEventBtnLink" class="form-control rounded-0 border-dark font-montserrat small" placeholder="/katalog">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label font-oswald text-uppercase small fw-bold text-dark">Status Tayang</label>
                            <input type="hidden" id="createEventStatus" value="1">
                            <div class="dropdown w-100">
                                <button class="btn btn-outline-dark dropdown-toggle rounded-0 w-100 d-flex justify-content-between align-items-center font-oswald text-uppercase small fw-semibold py-2 px-3"
                                        type="button"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                    <span id="createEventStatusLabel">Aktif (Tayang)</span>
                                </button>
                                <ul class="dropdown-menu rounded-0 border border-dark w-100 p-0">
                                    <li>
                                        <button type="button" data-status-val="1" onclick="selectCreateEventStatus('1', 'Aktif (Tayang)', this)" class="dropdown-item zz-role-option zz-create-event-status active rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                            Aktif (Tayang)
                                        </button>
                                    </li>
                                    <li>
                                        <button type="button" data-status-val="0" onclick="selectCreateEventStatus('0', 'Nonaktif (Mati)', this)" class="dropdown-item zz-role-option zz-create-event-status rounded-0 font-oswald text-uppercase small fw-semibold py-2 px-3">
                                            Nonaktif (Mati)
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-white border-top border-dark rounded-0 px-4 py-3">
                    <button type="button" class="btn btn-outline-dark rounded-0 px-4 font-oswald text-uppercase" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="createEventSubmitBtn" class="btn btn-dark rounded-0 px-4 font-oswald text-uppercase fw-semibold">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Event
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>