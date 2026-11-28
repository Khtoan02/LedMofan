import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { startUI } from './ui';

gsap.registerPlugin(ScrollTrigger);
window.gsap = gsap;

startUI();


// Premium Animations and Interactions
document.addEventListener('DOMContentLoaded', () => {
  // GSAP Fade in scroll reveal animations
  const fadeElements = document.querySelectorAll('.gsap-reveal');
  fadeElements.forEach((element) => {
    const delay = element.dataset.delay || 0;
    const direction = element.dataset.direction || 'up';
    
    let fromVars = {
      opacity: 0,
      duration: 1,
      delay: parseFloat(delay),
      ease: 'power3.out',
      scrollTrigger: {
        trigger: element,
        start: 'top 85%',
        toggleActions: 'play none none none'
      }
    };
    
    if (direction === 'up') fromVars.y = 40;
    else if (direction === 'down') fromVars.y = -40;
    else if (direction === 'left') fromVars.x = 40;
    else if (direction === 'right') fromVars.x = -40;
    
    gsap.from(element, fromVars);
  });

  // Glowing mouse-follow effect for premium LED product cards
  const glowCards = document.querySelectorAll('.glow-card');
  glowCards.forEach((card) => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      
      card.style.setProperty('--mouse-x', `${x}px`);
      card.style.setProperty('--mouse-y', `${y}px`);
    });
  });
});

