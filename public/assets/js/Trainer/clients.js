document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('.cli_table tr[data-href]');
    rows.forEach(row => {
        row.addEventListener('click', function() {
            window.location.href = this.dataset.href;
        });
    row.style.cursor = 'pointer';
    });
});
