import '@tabler/core/dist/css/tabler.min.css';
import '@tabler/icons-webfont/dist/tabler-icons.min.css';
import '@tabler/core/dist/js/tabler.min.js';
import 'trix';
import 'trix/dist/trix.css';
import Sortable from 'sortablejs';

// Trix: zuia upload ya faili ndani ya editor (maandishi tu)
document.addEventListener('trix-file-accept', (e) => e.preventDefault());

// Modal ya kufuta (inatumika na kila CRUD)
document.addEventListener('show.bs.modal', (e) => {
    if (e.target.id !== 'delete-modal' || !e.relatedTarget) return;
    e.target.querySelector('form').action = e.relatedTarget.dataset.action;
    e.target.querySelector('[data-name]').textContent = e.relatedTarget.dataset.name;
});

// ---- Drag-and-drop (Livewire + SortableJS) ----
function initSortable(el) {
    if (el._sortable) return;
    const type = el.dataset.sortable; // 'modules' | 'lessons'

    el._sortable = new Sortable(el, {
        animation: 150,
        draggable: '[data-id]',
        handle: el.dataset.handle,
        group: el.dataset.group || undefined,
        ghostClass: 'bg-primary-lt',
        onEnd(evt) {
            const root = el.closest('[wire\\:id]');
            if (!root || !window.Livewire) return;

            const component = window.Livewire.find(root.getAttribute('wire:id'));
            const idsOf = (list) => [...list.children].filter((c) => c.dataset.id).map((c) => c.dataset.id);

            if (type === 'modules') {
                component.call('reorderModules', idsOf(el));
            } else {
                // Somo likihamishwa kati ya moduli, tuma orodha zote mbili
                const lists = evt.from === evt.to ? [evt.to] : [evt.from, evt.to];
                component.call('reorderLessons', lists.map((l) => ({
                    module_id: l.dataset.moduleId,
                    ids: idsOf(l),
                })));
            }
        },
    });
}

const scan = () => document.querySelectorAll('[data-sortable]').forEach(initSortable);

// MutationObserver: inafanya kazi hata Livewire ikiunda upya DOM
new MutationObserver(scan).observe(document.documentElement, { childList: true, subtree: true });
document.addEventListener('DOMContentLoaded', scan);