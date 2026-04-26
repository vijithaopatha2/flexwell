document.addEventListener('DOMContentLoaded', function(){
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggle-btn');
    const body = document.body;
    const isMobile = window.innerWidth <= 576;

    // Initially hide sidebar on mobile
    if(isMobile) {
        sidebar.classList.add('hidden');
        toggleBtn.innerHTML = '&#x25B6;'; // Hamburger menu symbol
    }

    toggleBtn.addEventListener('click', function(){
        if(isMobile) {
            sidebar.classList.toggle('hidden');
            if(sidebar.classList.contains('hidden')){
                toggleBtn.innerHTML = '&#x25B6;'; // Hamburger menu
            } else {
                toggleBtn.innerHTML = '&#x25C0;'; // X symbol
            }
        } else {
            sidebar.classList.toggle('hidden');
            body.classList.toggle('sidebar-hidden');
            if(sidebar.classList.contains('hidden')){
                toggleBtn.innerHTML = '&#x25B6;'; 
            } else {
                toggleBtn.innerHTML = '&#x25C0;'; 
            }
        }
    });

    document.addEventListener('click', function(event) {
        if(isMobile && 
           !sidebar.classList.contains('hidden') && 
           !sidebar.contains(event.target) && 
           !toggleBtn.contains(event.target)) {
            sidebar.classList.add('hidden');
            toggleBtn.innerHTML = '&#x25B6;';
        }
    });

    const wdropdown = document.getElementById('workoutDropdown');
    if (wdropdown) {
        const dropdownBtn = wdropdown.querySelector('.dropdown-btn');
        const dropdownContent = wdropdown.querySelector('.dropdown-content');

        dropdownBtn.addEventListener('click', function(e) {
            e.preventDefault();
            wdropdown.classList.toggle('active');
            dropdownContent.style.display = wdropdown.classList.contains('active') ? 'block' : 'none';
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!wdropdown.contains(e.target)) {
                wdropdown.classList.remove('active');
                dropdownContent.style.display = 'none';
            }
        });
    }

    const ddropdown = document.getElementById('dietDropdown');
    if (ddropdown) {
        const dropdownBtn = ddropdown.querySelector('.dropdown-btn');
        const dropdownContent = ddropdown.querySelector('.dropdown-content');

        dropdownBtn.addEventListener('click', function(e) {
            e.preventDefault();
            ddropdown.classList.toggle('active');
            dropdownContent.style.display = ddropdown.classList.contains('active') ? 'block' : 'none';
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!ddropdown.contains(e.target)) {
                ddropdown.classList.remove('active');
                dropdownContent.style.display = 'none';
            }
        });
    }
});


