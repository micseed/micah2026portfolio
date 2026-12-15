/**
 * Professional Multi-Mode Theme Engine (Light / Dark / System)
 * Handles instant persistence, zero-flash restoration, and reactive OS theme changes.
 */

(function () {
  'use strict';

  const STORAGE_KEY = 'theme-preference';
  const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');

  /**
   * Retrieves the current stored preference ('light', 'dark', or 'system')
   * Defaults to 'system'
   */
  function getStoredPreference() {
    return localStorage.getItem(STORAGE_KEY) || 'system';
  }

  /**
   * Resolves the effective color theme ('light' or 'dark') based on preference
   */
  function resolveEffectiveTheme(preference) {
    if (preference === 'system') {
      return mediaQuery.matches ? 'dark' : 'light';
    }
    return preference === 'dark' ? 'dark' : 'light';
  }

  /**
   * Updates DOM attributes and syncs all theme switcher UI elements
   */
  function applyTheme(preference, shouldPersist = true) {
    const effectiveTheme = resolveEffectiveTheme(preference);

    // Set attributes on root HTML element
    document.documentElement.setAttribute('data-theme', effectiveTheme);
    document.documentElement.setAttribute('data-theme-preference', preference);

    // Save choice
    if (shouldPersist) {
      localStorage.setItem(STORAGE_KEY, preference);
    }

    // Update all segmented switcher buttons and dropdown options
    updateThemeControls(preference, effectiveTheme);

    // Dispatch custom event for extensible components (e.g. charts, canvas)
    document.dispatchEvent(new CustomEvent('portfolio:theme-change', {
      detail: {
        preference: preference,
        effectiveTheme: effectiveTheme
      }
    }));
  }

  /**
   * Synchronizes visual states of switcher controls (buttons, badges, indicators)
   */
  function updateThemeControls(preference, effectiveTheme) {
    // 1. Segmented buttons (data-theme-choice)
    const buttons = document.querySelectorAll('[data-theme-choice]');
    buttons.forEach(btn => {
      const choice = btn.getAttribute('data-theme-choice');
      const isSelected = (choice === preference);
      btn.classList.toggle('active', isSelected);
      btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
    });

    // 2. Active pill indicator positioning (if present)
    const indicators = document.querySelectorAll('.theme-slider-indicator');
    indicators.forEach(indicator => {
      const container = indicator.closest('.theme-switcher-segmented');
      if (container) {
        const activeBtn = container.querySelector(`[data-theme-choice="${preference}"]`);
        if (activeBtn) {
          indicator.style.transform = `translateX(${activeBtn.offsetLeft}px)`;
          indicator.style.width = `${activeBtn.offsetWidth}px`;
        }
      }
    });

    // 3. Dropdown theme label / icon updates
    const currentThemeLabels = document.querySelectorAll('[data-current-theme-label]');
    currentThemeLabels.forEach(label => {
      label.textContent = preference.charAt(0).toUpperCase() + preference.slice(1);
    });

    const activeThemeIcons = document.querySelectorAll('.active-theme-icon');
    activeThemeIcons.forEach(iconWrapper => {
      const sunIcon = iconWrapper.querySelector('.icon-sun');
      const moonIcon = iconWrapper.querySelector('.icon-moon');
      const systemIcon = iconWrapper.querySelector('.icon-system');

      if (sunIcon) sunIcon.style.display = effectiveTheme === 'light' ? 'inline-block' : 'none';
      if (moonIcon) moonIcon.style.display = effectiveTheme === 'dark' ? 'inline-block' : 'none';
      if (systemIcon && preference === 'system') {
        // Can show system indicator if preferred
      }
    });
  }

  // Initialize theme on DOM ready or immediately
  function initTheme() {
    const preference = getStoredPreference();
    applyTheme(preference, false);

    // Listen for click events on any theme toggle element
    document.addEventListener('click', (e) => {
      const trigger = e.target.closest('[data-theme-choice]');
      if (!trigger) return;

      e.preventDefault();
      const chosenTheme = trigger.getAttribute('data-theme-choice');
      if (['light', 'dark', 'system'].includes(chosenTheme)) {
        applyTheme(chosenTheme, true);
      }
    });

    // Listen for OS system theme changes
    try {
      mediaQuery.addEventListener('change', (e) => {
        if (getStoredPreference() === 'system') {
          applyTheme('system', false);
        }
      });
    } catch (err) {
      // Fallback for older browsers
      if (typeof mediaQuery.addListener === 'function') {
        mediaQuery.addListener((e) => {
          if (getStoredPreference() === 'system') {
            applyTheme('system', false);
          }
        });
      }
    }

    // Window resize recalibrates the sliding indicator
    window.addEventListener('resize', () => {
      updateThemeControls(getStoredPreference(), resolveEffectiveTheme(getStoredPreference()));
    });
  }

  // Execute initialization immediately or wait for DOMContentLoaded
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTheme);
  } else {
    initTheme();
  }

  // Expose public API on window for programmatic control
  window.PortfolioTheme = {
    set: (pref) => applyTheme(pref, true),
    get: () => getStoredPreference(),
    getEffective: () => resolveEffectiveTheme(getStoredPreference())
  };
})();

