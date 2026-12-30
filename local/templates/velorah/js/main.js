document.addEventListener('DOMContentLoaded', () => {
  initLiveClocks();
  initScrollReveals();
  initParallax();
  initSpotlight();
  initChat();
  initMobileMenu();
});

function initLiveClocks() {
  const clocks = [
    { el: document.getElementById('clockLondon'), tz: 'Europe/London' },
    { el: document.getElementById('clockZurich'), tz: 'Europe/Zurich' },
    { el: document.getElementById('clockTokyo'), tz: 'Asia/Tokyo' }
  ];

  function update() {
    const now = new Date();
    clocks.forEach(({ el, tz }) => {
      if (!el) return;
      try {
        const timeStr = new Intl.DateTimeFormat('en-GB', {
          timeZone: tz,
          hour: '2-digit',
          minute: '2-digit',
          second: '2-digit',
          hour12: false
        }).format(now);
        el.textContent = timeStr;
      } catch (err) {
        el.textContent = now.toTimeString().slice(0, 8);
      }
    });
  }

  update();
  setInterval(update, 1000);
}

function initScrollReveals() {
  const elements = document.querySelectorAll('.reveal');
  if (!elements.length) return;

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        obs.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.15,
    rootMargin: '0px 0px -40px 0px'
  });

  elements.forEach(el => observer.observe(el));
}

function initParallax() {
  const showcase = document.getElementById('showcase');
  const mock = document.getElementById('showcaseMock');
  const grass = document.getElementById('showcaseGrass');
  if (!showcase || (!mock && !grass)) return;

  let ticking = false;

  function update() {
    const rect = showcase.getBoundingClientRect();
    const windowHeight = window.innerHeight;

    if (rect.bottom > 0 && rect.top < windowHeight) {
      const progress = Math.min(Math.max((windowHeight - rect.top) / (windowHeight + rect.height), 0), 1);
      const isMobile = window.innerWidth < 1024;

      if (mock && !isMobile) {
        const mockTranslateY = (progress - 0.5) * -50;
        mock.style.transform = `translateY(${mockTranslateY.toFixed(1)}px)`;
      }

      if (grass) {
        const grassTranslateY = isMobile
          ? (progress - 0.5) * -40
          : (progress - 0.5) * -120;
        grass.style.transform = `translateY(${grassTranslateY.toFixed(1)}px)`;
      }
    }

    ticking = false;
  }

  window.addEventListener('scroll', () => {
    if (!ticking) {
      requestAnimationFrame(update);
      ticking = true;
    }
  }, { passive: true });

  window.addEventListener('resize', () => {
    if (!ticking) {
      requestAnimationFrame(update);
      ticking = true;
    }
  }, { passive: true });

  update();
}

function initSpotlight() {
  const cards = document.querySelectorAll('.spotlight-card');
  cards.forEach(card => {
    card.addEventListener('pointermove', e => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      card.style.setProperty('--spot-x', `${x}px`);
      card.style.setProperty('--spot-y', `${y}px`);
    });

    card.addEventListener('pointerleave', () => {
      card.style.setProperty('--spot-x', '-9999px');
      card.style.setProperty('--spot-y', '-9999px');
    });
  });
}

function initChat() {
  const form = document.getElementById('chatForm');
  const input = document.getElementById('chatInput');
  const container = document.getElementById('chatMessages');
  if (!form || !input || !container) return;

  const responses = [
    "Thank you for sharing your vision. We typically review new commission requests within 24 hours.",
    "Our current focus is on high-fidelity WebGL flagships, spatial interactive narratives, and brand architecture.",
    "For new commissions, our minimum engagement timeline is 2 weeks for design sprints and 6 weeks for full flagship launches.",
    "We partner directly with founders and creative directors to craft bespoke, award-winning digital experiences.",
    "You can also reach our creative director directly at director@velorah.studio."
  ];

  let responseIndex = 0;

  form.addEventListener('submit', e => {
    e.preventDefault();
    const text = input.value.trim();
    if (!text) return;

    appendMsg(text, 'user');
    input.value = '';

    setTimeout(() => {
      const reply = responses[responseIndex % responses.length];
      responseIndex++;
      appendMsg(reply, 'assistant');
    }, 600);
  });

  function appendMsg(content, sender) {
    const msg = document.createElement('div');
    msg.className = `chat-msg chat-msg--${sender}`;
    msg.textContent = content;
    container.appendChild(msg);
    container.scrollTop = container.scrollHeight;
  }
}

function initMobileMenu() {
  const btn = document.querySelector('.menu-btn');
  const menu = document.querySelector('.mobile-menu');
  if (!btn || !menu) return;

  btn.addEventListener('click', () => {
    const isOpen = btn.getAttribute('aria-expanded') === 'true';
    btn.setAttribute('aria-expanded', !isOpen);
    menu.setAttribute('aria-hidden', isOpen);
    menu.style.display = isOpen ? 'none' : 'block';
  });

  menu.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      btn.setAttribute('aria-expanded', 'false');
      menu.setAttribute('aria-hidden', 'true');
      menu.style.display = 'none';
    });
  });
}
