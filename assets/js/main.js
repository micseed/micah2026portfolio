/**
 * Main Portfolio Interactions & Dynamic Logic
 * ADS 133 - Web Content Management System (WCMS)
 */

document.addEventListener('DOMContentLoaded', () => {
  'use strict';

  /* ==========================================================================
     1. Sticky Navbar, Scroll Progress Bar & Blur on Scroll
     ========================================================================== */
  const header = document.querySelector('.site-header');
  const backToTopBtn = document.querySelector('.back-to-top');
  const scrollProgressBar = document.getElementById('scrollProgressBar');

  const onScrollHandler = () => {
    const scrollY = window.pageYOffset || document.documentElement.scrollTop;

    // Header shadow & backdrop blur intensification
    if (header) {
      if (scrollY > 20) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    }

    // Dynamic scroll progress bar calculation
    if (scrollProgressBar) {
      const docHeight = document.documentElement.scrollHeight - window.innerHeight;
      const progress = docHeight > 0 ? (scrollY / docHeight) * 100 : 0;
      scrollProgressBar.style.width = Math.min(100, Math.max(0, progress)) + '%';
    }

    // Back to top button visibility
    if (backToTopBtn) {
      if (scrollY > 380) {
        backToTopBtn.classList.add('visible');
      } else {
        backToTopBtn.classList.remove('visible');
      }
    }
  };

  window.addEventListener('scroll', onScrollHandler, { passive: true });
  onScrollHandler();

  if (backToTopBtn) {
    backToTopBtn.addEventListener('click', () => {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }

  /* ==========================================================================
     2. Mobile Navigation Drawer
     ========================================================================== */
  const mobileToggle = document.querySelector('.mobile-nav-toggle');
  const mobileDrawer = document.querySelector('.mobile-nav-drawer');
  const mobileOverlay = document.querySelector('.mobile-nav-overlay');
  const mobileLinks = document.querySelectorAll('.mobile-nav-links a');

  function openMobileMenu() {
    if (!mobileDrawer) return;
    mobileDrawer.classList.add('active');
    if (mobileOverlay) mobileOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
    if (mobileToggle) {
      mobileToggle.setAttribute('aria-expanded', 'true');
      mobileToggle.classList.add('open');
    }
  }

  function closeMobileMenu() {
    if (!mobileDrawer) return;
    mobileDrawer.classList.remove('active');
    if (mobileOverlay) mobileOverlay.classList.remove('active');
    document.body.style.overflow = '';
    if (mobileToggle) {
      mobileToggle.setAttribute('aria-expanded', 'false');
      mobileToggle.classList.remove('open');
    }
  }

  if (mobileToggle) {
    mobileToggle.addEventListener('click', () => {
      const isOpen = mobileDrawer && mobileDrawer.classList.contains('active');
      if (isOpen) {
        closeMobileMenu();
      } else {
        openMobileMenu();
      }
    });
  }

  if (mobileOverlay) {
    mobileOverlay.addEventListener('click', closeMobileMenu);
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && mobileDrawer && mobileDrawer.classList.contains('active')) {
      closeMobileMenu();
    }
  });

  /* ==========================================================================
     3. Smooth Section Navigation & Navbar Click Transitions
     ========================================================================== */
  const allNavLinks = document.querySelectorAll('.nav-links a, .mobile-nav-links a, .hero-actions a[href*="#"], .site-footer a[href*="#"]');

  allNavLinks.forEach(link => {
    link.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (!href || href === '#' || href === '#!') return;

      const hashIndex = href.indexOf('#');
      if (hashIndex === -1) return;

      const linkPath = href.substring(0, hashIndex);
      const targetId = href.substring(hashIndex + 1);

      // Verify if anchor belongs to current page
      const currentFile = window.location.pathname.split('/').pop() || 'index.php';
      const isCurrentPage = !linkPath || linkPath === currentFile || (currentFile === 'index.php' && linkPath === '') || (currentFile === '' && linkPath === 'index.php');

      if (!isCurrentPage) return; // Allow normal navigation to other pages

      const targetEl = document.getElementById(targetId);
      if (!targetEl) return;

      e.preventDefault();

      // Close mobile drawer if currently open
      closeMobileMenu();

      // Calculate smooth scroll offset factoring in the fixed header height
      const headerEl = document.querySelector('.site-header');
      const headerHeight = headerEl ? headerEl.offsetHeight : 70;
      const targetOffset = targetEl.getBoundingClientRect().top + window.pageYOffset - (headerHeight + 20);

      window.scrollTo({
        top: Math.max(0, targetOffset),
        behavior: 'smooth'
      });

      // Update URL hash cleanly without instant browser jumping
      if (window.history && window.history.pushState) {
        window.history.pushState(null, null, '#' + targetId);
      }

      // Provide immediate active pill highlight on navbar
      document.querySelectorAll('.nav-links a, .mobile-nav-links a').forEach(navItem => {
        const itemHref = navItem.getAttribute('href') || '';
        const itemHash = itemHref.includes('#') ? itemHref.split('#')[1] : '';
        if (itemHash === targetId) {
          navItem.classList.add('active');
        } else if (itemHash) {
          navItem.classList.remove('active');
        }
      });

      // Subtle pulse glow on the target section badge to draw user focus smoothly
      targetEl.classList.remove('section-targeted');
      void targetEl.offsetWidth; // Force CSS reflow
      targetEl.classList.add('section-targeted');
      setTimeout(() => {
        targetEl.classList.remove('section-targeted');
      }, 1400);
    });
  });

  // Adjust scroll position if arriving on page with hash in URL
  if (window.location.hash) {
    const hashId = window.location.hash.substring(1);
    const initialTarget = document.getElementById(hashId);
    if (initialTarget) {
      setTimeout(() => {
        const headerEl = document.querySelector('.site-header');
        const headerHeight = headerEl ? headerEl.offsetHeight : 70;
        const targetOffset = initialTarget.getBoundingClientRect().top + window.pageYOffset - (headerHeight + 20);
        window.scrollTo({
          top: Math.max(0, targetOffset),
          behavior: 'smooth'
        });
        initialTarget.classList.add('section-targeted');
        setTimeout(() => initialTarget.classList.remove('section-targeted'), 1400);
      }, 250);
    }
  }

  /* ==========================================================================
     3. Project Category Filter
     ========================================================================== */
  const filterButtons = document.querySelectorAll('.filter-tab-btn');
  const projectCards = document.querySelectorAll('.project-card');

  if (filterButtons.length > 0 && projectCards.length > 0) {
    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        // Toggle active button
        filterButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const filterValue = btn.getAttribute('data-filter');

        projectCards.forEach(card => {
          const cardCategory = card.getAttribute('data-category');
          
          if (filterValue === 'all' || cardCategory === filterValue) {
            card.style.display = 'flex';
            requestAnimationFrame(() => {
              card.style.opacity = '1';
              card.style.transform = 'translateY(0) scale(1)';
            });
          } else {
            card.style.opacity = '0';
            card.style.transform = 'translateY(12px) scale(0.98)';
            setTimeout(() => {
              if (btn.getAttribute('data-filter') !== 'all' && card.getAttribute('data-category') !== btn.getAttribute('data-filter')) {
                card.style.display = 'none';
              }
            }, 250);
          }
        });
      });
    });
  }

  /* ==========================================================================
     4. Timeline / Resume Tab Switcher (Experience vs Education)
     ========================================================================== */
  const timelineTabs = document.querySelectorAll('.timeline-tab-btn');
  const timelinePanels = document.querySelectorAll('.timeline-panel');

  if (timelineTabs.length > 0) {
    timelineTabs.forEach(tab => {
      tab.addEventListener('click', () => {
        timelineTabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');

        const targetId = tab.getAttribute('data-target');
        timelinePanels.forEach(panel => {
          if (panel.id === targetId) {
            panel.classList.add('active');
            panel.style.display = 'block';
          } else {
            panel.classList.remove('active');
            panel.style.display = 'none';
          }
        });
      });
    });
  }

  /* ==========================================================================
     5. One-Click Copy Email to Clipboard
     ========================================================================== */
  const copyEmailBtns = document.querySelectorAll('.copy-email-btn');

  copyEmailBtns.forEach(btn => {
    btn.addEventListener('click', async (e) => {
      e.preventDefault();
      const email = btn.getAttribute('data-email') || 'micahsedigo200615@gmail.com';

      try {
        await navigator.clipboard.writeText(email);
        const originalText = btn.innerHTML;
        btn.innerHTML = `
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="inline-icon text-success"><polyline points="20 6 9 17 4 12"></polyline></svg>
          <span>Email Copied!</span>
        `;
        btn.classList.add('copied');

        setTimeout(() => {
          btn.innerHTML = originalText;
          btn.classList.remove('copied');
        }, 2500);
      } catch (err) {
        // Fallback for older browsers
        const textarea = document.createElement('textarea');
        textarea.value = email;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);

        btn.innerText = 'Copied!';
        setTimeout(() => {
          btn.innerText = 'Copy Email';
        }, 2000);
      }
    });
  });

  /* ==========================================================================
     6. Dynamic Timezone Clock (Manila GMT+8)
     ========================================================================== */
  const localTimeEl = document.getElementById('local-live-time');
  if (localTimeEl) {
    function updateLocalClock() {
      try {
        const options = {
          timeZone: 'Asia/Manila',
          hour: '2-digit',
          minute: '2-digit',
          second: '2-digit',
          hour12: true
        };
        const formatter = new Intl.DateTimeFormat([], options);
        localTimeEl.textContent = formatter.format(new Date());
      } catch (e) {
        const now = new Date();
        localTimeEl.textContent = now.toLocaleTimeString();
      }
    }
    updateLocalClock();
    setInterval(updateLocalClock, 1000);
  }

  /* ==========================================================================
     7. Active Nav Section Spy (Highlight current section link dynamically)
     ========================================================================== */
  const desktopAndMobileNavLinks = document.querySelectorAll('.nav-links a, .mobile-nav-links a');
  const pageSections = document.querySelectorAll('section[id]');

  if (pageSections.length > 0 && desktopAndMobileNavLinks.length > 0) {
    const observerOptions = {
      root: null,
      rootMargin: '-20% 0px -60% 0px',
      threshold: 0
    };

    const spyObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const currentId = entry.target.getAttribute('id');
          desktopAndMobileNavLinks.forEach(link => {
            const href = link.getAttribute('href') || '';
            const linkHash = href.includes('#') ? href.split('#')[1] : '';
            if (linkHash === currentId) {
              link.classList.add('active');
            } else if (linkHash) {
              link.classList.remove('active');
            }
          });
        }
      });
    }, observerOptions);

    pageSections.forEach(sec => spyObserver.observe(sec));

    // When scrolled near the top (Hero section), remove active from sub-section links
    window.addEventListener('scroll', () => {
      if (window.scrollY < 180) {
        desktopAndMobileNavLinks.forEach(link => {
          const href = link.getAttribute('href') || '';
          if (href.includes('#')) {
            link.classList.remove('active');
          }
        });
      }
    }, { passive: true });
  }

  /* ==========================================================================
     8. Silky Scroll Reveal System (Fade in & float up smoothly)
     ========================================================================== */
  const revealElements = document.querySelectorAll(
    '.hero-content, .hero-visual-card, .section-header, .bento-card, .skill-category-card, .project-card, .timeline-item, .contact-card-info, .contact-form-card'
  );

  if (revealElements.length > 0) {
    // Add staggered delay classes for cards in grid containers
    const grids = document.querySelectorAll('.bento-grid, .skills-grid, .projects-grid, .timeline-spine');
    grids.forEach(grid => {
      Array.from(grid.children).forEach((child, i) => {
        child.classList.add(`reveal-delay-${(i % 5) + 1}`);
      });
    });

    if ('IntersectionObserver' in window) {
      const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('revealed');
            observer.unobserve(entry.target);
          }
        });
      }, {
        root: null,
        rootMargin: '0px 0px -40px 0px',
        threshold: 0.08
      });

      revealElements.forEach(el => {
        el.classList.add('reveal-on-scroll');
        revealObserver.observe(el);
      });
    } else {
      revealElements.forEach(el => el.classList.add('revealed'));
    }
  }

  /* ==========================================================================
     8. Interactive Contact Form Handler
     ========================================================================== */
  const contactForm = document.getElementById('portfolioContactForm');
  const formStatus = document.getElementById('formStatusAlert');

  if (contactForm && formStatus) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      
      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const originalBtnHtml = submitBtn ? submitBtn.innerHTML : 'Send Message';
      
      const name = contactForm.querySelector('[name="name"]').value.trim();
      const email = contactForm.querySelector('[name="email"]').value.trim();
      const message = contactForm.querySelector('[name="message"]').value.trim();

      if (!name || !email || !message) {
        showFormAlert('Please fill out all required fields.', 'error');
        return;
      }

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
          <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
          <span>Sending Message...</span>
        `;
      }

      setTimeout(() => {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalBtnHtml;
        }
        showFormAlert(`Thank you, ${name}! Your message has been received. I will get back to you soon.`, 'success');
        contactForm.reset();
      }, 1200);
    });

    function showFormAlert(message, type) {
      formStatus.className = `alert-box alert-${type}`;
      formStatus.innerHTML = `
        <div class="alert-content">
          ${type === 'success' 
            ? '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="alert-icon"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>'
            : '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="alert-icon"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>'
          }
          <span>${message}</span>
        </div>
      `;
      formStatus.style.display = 'block';

      if (type === 'success') {
        setTimeout(() => {
          formStatus.style.display = 'none';
        }, 7000);
      }
    }
  }
});

