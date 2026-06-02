document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('srms-theme');
    if (savedTheme) document.documentElement.dataset.theme = savedTheme;

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.theme = next;
            localStorage.setItem('srms-theme', next);
        });
    });

    document.querySelectorAll('[data-menu-toggle]').forEach((button) => {
        button.addEventListener('click', () => document.body.classList.toggle('menu-open'));
    });

    document.querySelectorAll('.table-search').forEach((input) => {
        const table = input.closest('.panel')?.querySelector('[data-filterable]');
        if (!table) return;
        input.addEventListener('input', () => {
            const needle = input.value.toLowerCase();
            table.querySelectorAll('tbody tr').forEach((row) => {
                row.hidden = !row.textContent.toLowerCase().includes(needle);
            });
        });
    });

    if (!window.Chart) return;

    document.querySelectorAll('canvas[data-values]').forEach((canvas) => {
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: JSON.parse(canvas.dataset.labels || '[]'),
                datasets: [{ label: 'Average %', data: JSON.parse(canvas.dataset.values || '[]'), backgroundColor: '#0f766e', borderRadius: 6 }]
            },
            options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, max: 100 } } }
        });
    });

    document.querySelectorAll('canvas[data-result-chart]').forEach((canvas) => {
        const values = JSON.parse(canvas.dataset.resultChart || '[]');
        new Chart(canvas, {
            type: 'line',
            data: {
                labels: values.map((_, index) => `Exam ${index + 1}`),
                datasets: [{ label: 'Percentage', data: values, borderColor: '#0f766e', backgroundColor: 'rgba(15,118,110,.12)', fill: true, tension: .35 }]
            },
            options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, max: 100 } } }
        });
    });
});

