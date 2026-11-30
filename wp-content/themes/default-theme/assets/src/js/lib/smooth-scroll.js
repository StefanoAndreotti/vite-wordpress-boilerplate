import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

let lenis = null;

// Lenis pilotato dal ticker di GSAP (invece del proprio requestAnimationFrame):
// così ogni animazione GSAP legata allo scroll (ScrollTrigger) resta
// sincronizzata frame per frame con lo smooth scroll, senza jitter.
export function initSmoothScroll() {
  if (lenis || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    return lenis;
  }

  lenis = new Lenis({ anchors: true });

  lenis.on('scroll', ScrollTrigger.update);

  gsap.ticker.add((time) => {
    lenis.raf(time * 1000);
  });
  gsap.ticker.lagSmoothing(0);

  return lenis;
}

// Istanza Lenis per gli altri moduli (stop()/start() per modali, scrollTo()...).
// `null` se lo smooth scroll è disattivo (prefers-reduced-motion).
export function getLenis() {
  return lenis;
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initSmoothScroll);
} else {
  initSmoothScroll();
}
