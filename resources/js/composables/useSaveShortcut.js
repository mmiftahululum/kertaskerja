import { onMounted, onUnmounted } from 'vue';

/**
 * Registers an Alt+S keyboard shortcut to trigger form submission.
 * Runs HTML5 validation via formRef.reportValidity() when provided.
 */
export function useSaveShortcut(onSave, { formRef = null, isEnabled = () => true } = {}) {
    const handleKeydown = (e) => {
        if (!e.altKey || e.ctrlKey || e.metaKey || e.shiftKey) return;
        const isSKey = e.code === 'KeyS' || e.key?.toLowerCase() === 's';
        if (!isSKey) return;

        if (!isEnabled()) return;

        e.preventDefault();

        const formEl = formRef?.value;
        if (formEl && typeof formEl.reportValidity === 'function' && !formEl.reportValidity()) {
            return;
        }

        onSave();
    };

    onMounted(() => window.addEventListener('keydown', handleKeydown));
    onUnmounted(() => window.removeEventListener('keydown', handleKeydown));
}
