// Konfirmácia pred mazaním
function confirmDelete(noteId) {
    if (confirm('Naozaj chcete vymazať túto poznámku?')) {
        document.getElementById('delete-form-' + noteId).submit();
    }
}

// Automatické skrytie správ po 5 sekundách
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.3s';
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.style.display = 'none';
            }, 300);
        }, 5000);
    });
});

// Počítanie znakov v textarey
const textarea = document.getElementById('content');
if (textarea) {
    textarea.addEventListener('input', function() {
        const charCount = this.value.length;
        console.log('Počet znakov: ' + charCount);
    });
}
