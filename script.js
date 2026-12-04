// Logika Dark Mode
document.addEventListener('DOMContentLoaded', function() {
    
    const themeToggle = document.getElementById('themeToggle');
    const htmlElement = document.documentElement;
    
    
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        htmlElement.setAttribute('data-theme', savedTheme);
        console.log('Tema dimuat dari memori:', savedTheme);
    }

    
    function toggleTheme() {
        const currentTheme = htmlElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        htmlElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        
        console.log('Tombol diklik! Tema berubah jadi:', newTheme);
    }

    
    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
        console.log('Tombol Dark Mode berhasil ditemukan dan siap diklik.');
    } else {
        console.warn('PERINGATAN: Tombol dengan id="themeToggle" tidak ditemukan di halaman ini!');
    }

});