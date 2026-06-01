import { ref, onMounted, onBeforeUnmount } from 'vue';

/**
 * useCineEffects — wires the cinematic scroll system used across Fusion pages.
 *
 * - Reveals elements with `.reveal` / `.scroll-animate` / `.counter` via IntersectionObserver.
 * - Animates numeric counters (`.counter` with data-target / data-prefix / data-suffix / data-group).
 * - Tracks scroll progress (0-100) for the top progress bar.
 * - Optional light parallax for elements with `.cine-parallax`.
 *
 * Returns: { scrollProgress } reactive ref (bind to .cine-scroll-progress width).
 */
export function useCineEffects(options = {}) {
  const { parallax = true } = options;
  const scrollProgress = ref(0);

  let observer = null;
  let onScroll = null;
  let onParallax = null;

  const animateCounter = (el) => {
    const target = parseFloat(el.dataset.target || '0');
    const group = el.dataset.group === 'true';
    const prefix = el.dataset.prefix || '';
    const suffix = el.dataset.suffix || '';
    const decimals = parseInt(el.dataset.decimals || '0', 10);
    const duration = 1800;
    const startTime = performance.now();
    const fmt = (n) => {
      const fixed = decimals > 0 ? n.toFixed(decimals) : Math.floor(n).toString();
      if (!group) return fixed;
      return Number(fixed).toLocaleString('pt-BR', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
      });
    };
    const tick = (now) => {
      const p = Math.min((now - startTime) / duration, 1);
      const eased = 1 - Math.pow(1 - p, 3);
      el.textContent = prefix + fmt(eased * target) + suffix;
      if (p < 1) requestAnimationFrame(tick);
      else el.textContent = prefix + fmt(target) + suffix;
    };
    requestAnimationFrame(tick);
  };

  onMounted(() => {
    // Scroll reveals + counters
    observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('is-visible', 'animate-fadeInUp');
          if (entry.target.classList.contains('counter')) {
            animateCounter(entry.target);
          }
          observer.unobserve(entry.target);
        });
      },
      { threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
    );

    document
      .querySelectorAll('.reveal, .scroll-animate, .counter')
      .forEach((el) => observer.observe(el));

    // Scroll progress bar
    onScroll = () => {
      const st = window.scrollY || document.documentElement.scrollTop;
      const h = document.documentElement.scrollHeight - window.innerHeight;
      scrollProgress.value = h > 0 ? (st / h) * 100 : 0;
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Optional parallax for hero backgrounds
    if (parallax) {
      const layers = document.querySelectorAll('.cine-parallax');
      if (layers.length) {
        onParallax = () => {
          const offset = (window.scrollY || 0) * 0.25;
          layers.forEach((el) => {
            el.style.transform = `translateY(${offset}px)`;
          });
        };
        window.addEventListener('scroll', onParallax, { passive: true });
      }
    }
  });

  onBeforeUnmount(() => {
    if (observer) observer.disconnect();
    if (onScroll) window.removeEventListener('scroll', onScroll);
    if (onParallax) window.removeEventListener('scroll', onParallax);
  });

  return { scrollProgress };
}
