/**
 * ICAIESF 2027 Main Orchestration Script
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Initialize Navigation
  if (typeof initNavigation === 'function') {
    initNavigation();
  }

  // 2. Initialize Live Countdown
  const cdWrapper = document.getElementById('countdown-widget');
  if (cdWrapper && typeof initCountdown === 'function') {
    const target = cdWrapper.getAttribute('data-target') || '2027-02-15T00:00:00Z';
    initCountdown(target);
  }

  // 3. Initialize Step Counters
  if (typeof initAnimatedCounters === 'function') {
    initAnimatedCounters();
  }

  // 4. Initialize Viewport Intersection Reveal
  initViewportReveals();

  // 5. Initialize Circular Milestone Journey Roadmap
  initDatesRoadmap();

  // 6. Initialize Sponsor Scroller Controls
  initSponsorScroller();

  // 7. Initialize Speakers Mobile Carousel Dots
  initSpeakerCarousel();
});

/**
 * Scroll reveal animations via IntersectionObserver
 */
function initViewportReveals() {
  const revealElements = document.querySelectorAll('.reveal-up');
  if (!revealElements.length) return;

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('in-view');
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

  revealElements.forEach(el => observer.observe(el));
}

/**
 * Circular Milestone Journey scroll animation & active milestone interaction
 */
function initDatesRoadmap() {
  const section = document.getElementById('important-dates-schedule');
  if (!section) return;

  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced) {
    section.classList.add('is-animated');
  } else {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          section.classList.add('is-animated');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.16 });

    observer.observe(section);
  }

  const milestones = section.querySelectorAll('.roadmap-milestone');
  milestones.forEach(item => {
    const setActive = () => {
      milestones.forEach(m => m.classList.remove('is-active'));
      item.classList.add('is-active');
    };
    const btn = item.querySelector('.roadmap-node');
    if (btn) {
      btn.addEventListener('click', setActive);
      btn.addEventListener('focus', setActive);
    }
    item.addEventListener('mouseenter', setActive);
  });
}

/**
 * Sponsor Scroller manual buttons
 */
function initSponsorScroller() {
  const track = document.getElementById('sponsor-track');
  const prevBtn = document.getElementById('sponsor-prev');
  const nextBtn = document.getElementById('sponsor-next');

  if (track && prevBtn && nextBtn) {
    prevBtn.addEventListener('click', () => {
      track.scrollBy({ left: -220, behavior: 'smooth' });
    });
    nextBtn.addEventListener('click', () => {
      track.scrollBy({ left: 220, behavior: 'smooth' });
    });
  }
}

/**
 * Speaker Mobile Snap Slider Dots
 */
function initSpeakerCarousel() {
  const slider = document.getElementById('speaker-mobile-slider');
  const dots = document.querySelectorAll('.speaker-dot');

  if (slider && dots.length) {
    slider.addEventListener('scroll', () => {
      const scrollPos = slider.scrollLeft;
      const firstCard = slider.querySelector('.speaker-mobile-card');
      const cardWidth = firstCard ? (firstCard.offsetWidth + 16) : 224;
      const activeIndex = Math.min(Math.round(scrollPos / cardWidth), dots.length - 1);
      
      dots.forEach((dot, idx) => {
        if (idx === activeIndex) {
          dot.style.width = '20px';
          dot.style.background = 'var(--color-primary-700)';
        } else {
          dot.style.width = '8px';
          dot.style.background = 'var(--color-border)';
        }
      });
    }, { passive: true });

    dots.forEach((dot, idx) => {
      dot.addEventListener('click', () => {
        const cards = slider.querySelectorAll('.speaker-mobile-card');
        if (cards[idx]) {
          cards[idx].scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
      });
    });
  }
}

/**
 * Authoritative document download & notice helper
 */
function downloadFile(filename) {
  if (filename === 'Paper_Guidelines.pdf') {
    const link = document.createElement('a');
    link.href = 'assets/docs/Paper_Guidelines.pdf';
    link.setAttribute('download', 'ICAIESF_2027_Paper_Guidelines.pdf');
    link.setAttribute('target', '_blank');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    return;
  }

  if (filename === 'ICAIESF_Brochure.pdf') {
    if (typeof showBrochureNotice === 'function') {
      showBrochureNotice();
    }
    return;
  }

  // Fallback for valid resource paths
  if (filename && filename !== '#') {
    window.open(filename, '_blank');
  }
}
window.downloadFile = downloadFile;

/**
 * Technical Committee Collapsible Accordion Toggle
 */
function toggleTechCommittee() {
  const trigger = document.getElementById('techCommitteeTrigger');
  const panel = document.getElementById('techCommitteeContent');
  const label = document.getElementById('techTriggerLabel');
  const chevron = document.getElementById('techTriggerChevron');
  if (!trigger || !panel) return;

  const isExpanded = trigger.getAttribute('aria-expanded') === 'true';
  const newExpanded = !isExpanded;

  trigger.setAttribute('aria-expanded', String(newExpanded));
  if (newExpanded) {
    panel.hidden = false;
    panel.classList.add('is-open');
    if (label) label.textContent = 'Hide Committee Members';
    if (chevron) chevron.classList.add('rotate-180');
  } else {
    panel.classList.remove('is-open');
    panel.hidden = true;
    if (label) label.textContent = 'View Committee Members';
    if (chevron) chevron.classList.remove('rotate-180');
  }
}
window.toggleTechCommittee = toggleTechCommittee;

// Floating Scroll-to-Top Button
document.addEventListener('DOMContentLoaded', () => {
  const scrollBtn = document.getElementById('scroll-to-top-btn');
  if (!scrollBtn) return;

  const toggleScrollBtn = () => {
    if (window.scrollY > 300) {
      scrollBtn.classList.add('visible');
    } else {
      scrollBtn.classList.remove('visible');
    }
  };

  window.addEventListener('scroll', toggleScrollBtn, { passive: true });
  toggleScrollBtn();

  scrollBtn.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
});
