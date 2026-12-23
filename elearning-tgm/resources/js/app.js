import {
    createIcons,
    LayoutDashboard, UserCheck, Users, School, BookOpen, Layers,
    ClipboardList, ClipboardCheck, Menu, ChevronDown, User, Settings,
    LogOut, Search, Plus, Save, Download, ExternalLink, Pencil, Trash2,
    Send, Inbox, Paperclip, Upload, Check, X,
} from 'lucide';

// Hanya ikon yang dipakai aplikasi, supaya bundle tetap kecil.
const icons = {
    LayoutDashboard, UserCheck, Users, School, BookOpen, Layers,
    ClipboardList, ClipboardCheck, Menu, ChevronDown, User, Settings,
    LogOut, Search, Plus, Save, Download, ExternalLink, Pencil, Trash2,
    Send, Inbox, Paperclip, Upload, Check, X,
};

function renderIcons() {
    createIcons({ icons });
}

window.renderIcons = renderIcons;

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', renderIcons);
} else {
    renderIcons();
}

// FilePond (beserta CSS-nya) hanya dimuat di halaman yang punya input berkas.
// Vite memecahnya menjadi chunk terpisah, jadi halaman lain tidak membayar biayanya.
if (document.querySelector('input[type="file"][data-filepond]')) {
    import('./filepond');
}
