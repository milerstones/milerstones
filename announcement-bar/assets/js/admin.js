document.addEventListener('DOMContentLoaded', () => {
    const input = document.querySelector('input[name="announcement_bar_text"]');
    const picker = document.querySelector('emoji-picker');

    if (input && picker) {
        picker.addEventListener('emoji-click', event => {
            input.value += event.detail.unicode;
        });
    }
});
