import * as FilePond from 'filepond';
import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';
import FilePondPluginFileValidateSize from 'filepond-plugin-file-validate-size';

import 'filepond/dist/filepond.min.css';
import '../css/filepond.css';

FilePond.registerPlugin(FilePondPluginFileValidateType, FilePondPluginFileValidateSize);

const mimeByExt = {
    pdf: 'application/pdf',
    doc: 'application/msword',
    docx: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ppt: 'application/vnd.ms-powerpoint',
    pptx: 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    jpg: 'image/jpeg',
    jpeg: 'image/jpeg',
    png: 'image/png',
};

const tipeMateri = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.ms-powerpoint',
    'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    'image/jpeg',
    'image/png',
];

const tipeTugas = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'image/jpeg',
    'image/png',
];

FilePond.setOptions({
    storeAsFile: true,
    allowMultiple: false,
    maxFiles: 1,
    maxFileSize: '5MB',
    credits: false,
    labelIdle: 'Tarik & lepas berkas atau <span class="filepond--label-action">pilih berkas</span>',
    labelFileTypeNotAllowed: 'Format berkas tidak didukung',
    fileValidateTypeLabelExpectedTypes: 'Gunakan: {allTypes}.',
    fileValidateTypeLabelExpectedTypesMap: {
        'application/pdf': 'PDF',
        'application/msword': 'DOC',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document': 'DOCX',
        'application/vnd.ms-powerpoint': 'PPT',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation': 'PPTX',
        'image/jpeg': 'JPG',
        'image/png': 'PNG',
    },
    labelMaxFileSizeExceeded: 'Ukuran berkas terlalu besar',
    labelMaxFileSize: 'Ukuran maksimal {filesize}',
    labelFileWaitingForSize: 'Menghitung ukuran...',
    labelFileSizeNotAvailable: 'Ukuran tidak tersedia',
    labelFileProcessing: 'Mengunggah',
    labelFileProcessingComplete: 'Selesai',
    labelFileProcessingError: 'Terjadi kesalahan saat mengunggah',
    labelTapToCancel: 'ketuk untuk batal',
    fileValidateTypeDetectType: function (source, type) {
        if (type) return Promise.resolve(type);
        const ext = (source.name.split('.').pop() || '').toLowerCase();
        return Promise.resolve(mimeByExt[ext] || type);
    },
});

function pasangFilePond() {
    document.querySelectorAll('input[type="file"][data-filepond]').forEach(function (input) {
        if (input.filepond) return;

        const jenis = input.getAttribute('data-filepond') || 'tugas';
        const accepted = jenis === 'materi' ? tipeMateri : tipeTugas;
        const wajib = input.hasAttribute('data-filepond-required');
        const pesan = document.createElement('p');
        pesan.className = 'mt-1 text-[11px] font-medium text-red-600 hidden';
        pesan.textContent = 'Pilih berkas terlebih dahulu.';

        const pond = FilePond.create(input, {
            acceptedFileTypes: accepted,
            onaddfile: function () {
                pesan.classList.add('hidden');
            },
            onremovefile: function () {
                if (wajib && (!input.files || input.files.length === 0)) {
                    pesan.classList.remove('hidden');
                }
            },
        });

        if (pond.element && pond.element.parentNode) {
            pond.element.parentNode.insertBefore(pesan, pond.element.nextSibling);
        }

        if (wajib) {
            const form = input.closest('form');
            if (form) {
                form.addEventListener('submit', function (e) {
                    if (!input.files || input.files.length === 0) {
                        e.preventDefault();
                        pesan.classList.remove('hidden');
                        if (pond.element && pond.element.scrollIntoView) {
                            pond.element.scrollIntoView({ block: 'nearest' });
                        }
                    }
                });
            }
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', pasangFilePond);
} else {
    pasangFilePond();
}
