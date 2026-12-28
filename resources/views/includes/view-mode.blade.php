{{-- Applies the saved list/card choice before first paint, so lists never flash. --}}
<script>
    (function () {
        var view = 'card';
        try { view = localStorage.getItem('view') === 'list' ? 'list' : 'card'; } catch (e) {}
        document.documentElement.dataset.view = view;
    })();
</script>
