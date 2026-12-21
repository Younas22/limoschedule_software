{{-- Restores the desktop sidebar's open/closed state before the first paint
     (see window.laSidebar in resources/js/app.js). --}}
<script>
    try {
        if (localStorage.getItem('la-sidebar-collapsed') === '1') {
            document.documentElement.classList.add('la-sb-collapsed');
        }
    } catch (e) {}
</script>
