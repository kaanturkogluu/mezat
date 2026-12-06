/* Yönetim Paneli Yardımcı Etkileşimleri */
(function () {
    'use strict';

    // Mobil yönetim paneli menü aç/kapa
    const adminMenuBtn = document.querySelector('[data-admin-menu-toggle]');
    const adminMenuBody = document.querySelector('[data-admin-menu-body]');

    if (adminMenuBtn && adminMenuBody) {
        adminMenuBtn.addEventListener('click', function () {
            const isOpen = adminMenuBody.classList.toggle('is-open');
            adminMenuBtn.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // Dinamik özellik satırı ekleme/silme
    const attrContainer = document.querySelector('[data-attr-rows]');
    const addAttrBtn = document.querySelector('[data-add-attr]');

    if (attrContainer && addAttrBtn) {
        addAttrBtn.addEventListener('click', function () {
            const row = document.createElement('div');
            row.className = 'attr-row';
            row.innerHTML =
                '<input type="text" name="attr_labels[]" class="field__input" placeholder="Özellik adı (ör. Habbe Ölçüsü)" />' +
                '<input type="text" name="attr_values[]" class="field__input" placeholder="Değer (ör. 9 × 11 mm)" />' +
                '<button type="button" class="adm-btn adm-btn--danger adm-btn--sm" data-remove-attr>Sil</button>';
            attrContainer.appendChild(row);
        });

        attrContainer.addEventListener('click', function (event) {
            const target = event.target;
            if (target && target.hasAttribute('data-remove-attr')) {
                const row = target.closest('.attr-row');
                if (row) {
                    row.remove();
                }
            }
        });
    }

    // Yüklemeden önce çoklu fotoğraf önizlemesi
    const fileInput = document.querySelector('[data-photo-input]');
    const previewGrid = document.querySelector('[data-photo-preview]');

    if (fileInput && previewGrid) {
        fileInput.addEventListener('change', function () {
            previewGrid.innerHTML = '';
            const files = Array.from(fileInput.files || []);
            files.forEach(function (file) {
                if (!file.type.startsWith('image/')) {
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (e) {
                    const tile = document.createElement('div');
                    tile.className = 'image-tile';
                    tile.innerHTML =
                        '<img class="image-tile__photo" alt="Önizleme" src="' + e.target.result + '" />' +
                        '<div class="image-tile__bar"><span>Yeni Fotoğraf</span></div>';
                    previewGrid.appendChild(tile);
                };
                reader.readAsDataURL(file);
            });
        });
    }

    // Silme onayı
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('submit', function (event) {
            const msg = el.getAttribute('data-confirm') || 'Bu kaydı silmek istediğinize emin misiniz?';
            if (!window.confirm(msg)) {
                event.preventDefault();
            }
        });
    });
})();
