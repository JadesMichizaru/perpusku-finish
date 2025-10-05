// Navbar scroll effect
document.addEventListener("DOMContentLoaded", function() {
    const navbar = document.querySelector('.navbar');

    function onScroll() {
      if (window.scrollY > 50) {
        navbar.classList.add('navbar-scrolled');
      } else {
        navbar.classList.remove('navbar-scrolled');
      }
    }
    window.addEventListener('scroll', onScroll);
    onScroll();
  });

// Scrollspy Active Link
document.addEventListener("DOMContentLoaded", function() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link[href^="#"]');

    function activateNavLinkOnScroll() {
        let scrollPos = window.scrollY || window.pageYOffset;

        sections.forEach(section => {
            const sectionTop = section.offsetTop - 80; // adjust offset for navbar height
            const sectionHeight = section.offsetHeight;
            const sectionId = section.getAttribute('id');

            if (
                scrollPos >= sectionTop &&
                scrollPos < sectionTop + sectionHeight
            ) {
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${sectionId}`) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }

    window.addEventListener('scroll', activateNavLinkOnScroll);
    activateNavLinkOnScroll();
});

// Enhanced Hamburger menu with animations and click outside functionality
document.addEventListener("DOMContentLoaded", function() {
    const hamburger = document.querySelector('.navbar-toggler');
    const navMenu = document.querySelector('.navbar-collapse');
    const navLinks = document.querySelectorAll('.nav-link');

    // Helper to check if click is inside the hamburger or navMenu
    function isClickInsideMenu(event) {
        return hamburger.contains(event.target) || navMenu.contains(event.target);
    }

    // Function to close menu with animation
    function closeMenu() {
        if (navMenu && navMenu.classList.contains('show')) {
            navMenu.classList.remove('show');
            hamburger.classList.remove('rotated');
            
            // Reset nav links animation
            navLinks.forEach((link, index) => {
                link.style.setProperty('--nav-index', index);
                link.style.animation = 'none';
                link.offsetHeight; // Trigger reflow
                link.style.animation = null;
            });
        }
    }

    // Function to open menu with animation
    function openMenu() {
        if (navMenu && !navMenu.classList.contains('show')) {
            navMenu.classList.add('show');
            hamburger.classList.add('rotated');
            
            // Animate nav links with staggered delay
            navLinks.forEach((link, index) => {
                link.style.setProperty('--nav-index', index);
                link.style.animation = 'slideInLeft 0.2s ease forwards';
                link.style.animationDelay = `${index * 0.1}s`;
            });
        }
    }

    // Toggle menu when hamburger is clicked
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function(e) {
            e.stopPropagation(); // Prevent event bubbling to document
            
            if (navMenu.classList.contains('show')) {
                closeMenu();
            } else {
                openMenu();
            }
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        if (navMenu && navMenu.classList.contains('show')) {
            if (!isClickInsideMenu(event)) {
                closeMenu();
            }
        }
    });

    // Close menu when clicking on nav links (optional - for better UX)
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            // Only close on mobile
            if (window.innerWidth <= 991) {
                closeMenu();
            }
        });
    });

    // Close menu on window resize if mobile menu is open
    window.addEventListener('resize', function() {
        if (window.innerWidth > 991 && navMenu.classList.contains('show')) {
            closeMenu();
        }
    });
});

