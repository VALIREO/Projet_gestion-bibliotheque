        // Toggle sidebar
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('sidebar-collapsed');
            document.getElementById('mainContent').classList.toggle('main-content-expanded');
        });
        
        // Responsive sidebar for mobile
        function handleResponsiveSidebar() {
            if (window.innerWidth < 768) {
                document.getElementById('sidebar').classList.add('sidebar-collapsed');
                document.getElementById('mainContent').classList.add('main-content-expanded');
            } else {
                document.getElementById('sidebar').classList.remove('sidebar-collapsed');
                document.getElementById('mainContent').classList.remove('main-content-expanded');
            }
        }
        
        window.addEventListener('resize', handleResponsiveSidebar);
        handleResponsiveSidebar();