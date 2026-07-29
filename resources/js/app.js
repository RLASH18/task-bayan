/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';
import 'emoji-picker-element';

// Inject custom scrollbar styles into emoji-picker shadow root
const injectEmojiPickerScrollbar = () => {
    const css = `
        ::-webkit-scrollbar {
            width: 4px !important;
            height: 4px !important;
        }
        ::-webkit-scrollbar-track {
            background: transparent !important;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.3) !important;
            border-radius: 9999px !important;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(5, 150, 105, 0.6) !important;
        }
        * {
            scrollbar-width: thin !important;
            scrollbar-color: rgba(148, 163, 184, 0.3) transparent !important;
        }
    `;

    document.querySelectorAll('emoji-picker').forEach(picker => {
        if (picker.shadowRoot && !picker.shadowRoot.querySelector('style.custom-emoji-scrollbar')) {
            const styleElement = document.createElement('style');
            styleElement.className = 'custom-emoji-scrollbar';
            styleElement.textContent = css;
            picker.shadowRoot.appendChild(styleElement);
        }
    });
};

document.addEventListener('DOMContentLoaded', injectEmojiPickerScrollbar);
document.addEventListener('livewire:navigated', injectEmojiPickerScrollbar);
window.addEventListener('click', () => setTimeout(injectEmojiPickerScrollbar, 50));
