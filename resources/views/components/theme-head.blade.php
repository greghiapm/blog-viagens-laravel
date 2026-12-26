<script>
    (() => {
        const salvo = localStorage.getItem('tema');
        if (salvo === 'escuro' || (!salvo && matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark');
    })();
</script>
