
document.addEventListener('DOMContentLoaded', function() {
    // Debug: Log when DOM is loaded
    console.log('DOM fully loaded');
    
    const menuToggle = document.getElementById('menuToggle');
    const drawer = document.getElementById('drawer');
    
    // Debug: Log elements
    console.log('Menu Toggle Element:', menuToggle);
    console.log('Drawer Element:', drawer);
    
    if (menuToggle && drawer) {
        console.log('Both elements found in DOM');
        
        menuToggle.addEventListener('click', function(e) {
            console.log('Menu Toggle Clicked!');
            e.stopPropagation(); // Prevent event bubbling
            
            menuToggle.classList.toggle('active');
            console.log('Active class toggled. Current state:', menuToggle.classList.contains('active'));
            
            if (drawer.classList.contains('open')) {
                console.log('Closing drawer...');
                drawer.classList.remove('open');
                drawer.classList.add('close');
                setTimeout(() => {
                    drawer.classList.remove('close');
                    console.log('Close animation completed');
                }, 700);
            } else {
                console.log('Opening drawer...');
                drawer.classList.add('open');
                console.log('Drawer classes after open:', drawer.className);
            }
        });
        
        // Close drawer when clicking outside
        document.addEventListener('click', function(e) {
            if (drawer.classList.contains('open') && 
                !drawer.contains(e.target) && 
                e.target !== menuToggle && 
                !menuToggle.contains(e.target)) {
                console.log('Clicked outside, closing drawer');
                drawer.classList.remove('open');
                drawer.classList.add('close');
                menuToggle.classList.remove('active');
                setTimeout(() => {
                    drawer.classList.remove('close');
                }, 700);
            }
        });
        
    } else {
        console.error('Error: Elements not found:', {
            menuToggleExists: !!menuToggle,
            drawerExists: !!drawer
        });
    }

    // Highlight active menu item
    try {
        const currentPath = window.location.pathname;
        console.log('Current path:', currentPath);
        
        document.querySelectorAll('.menu-item').forEach(item => {
            const href = item.getAttribute('href');
            console.log('Checking menu item:', href);
            if (href === currentPath) {
                item.classList.add('active');
                console.log('Active menu item set:', href);
            }
        });
    } catch (error) {
        console.error('Error highlighting active menu item:', error);
    }
    
    // Debug: Log all click events on the document
    document.addEventListener('click', function(e) {
        console.log('Click event on:', e.target);
    }, true);
});
