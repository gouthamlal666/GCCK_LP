/* RAG GCC Kochi landing page · behaviour (loads before Alpine) */
(function () {
  'use strict';

  /* ---------- Config: fill these in before launch ---------- */
  var CONFIG = {
    // POST endpoint for leads: the Laravel route that saves them to the database (see routes/web.php).
    // Empty = demo mode (logs and shows thank-you).
    formEndpoint: '/leads',
    // reCAPTCHA v3 site key. Empty = skipped. Load the reCAPTCHA script in <head> when set.
    recaptchaSiteKey: '',
    thankYouPath: '/services/global-capability-centre-kochi/thank-you/',
  };

  /* ---------- Tracking (GTM dataLayer) ---------- */
  window.dataLayer = window.dataLayer || [];
  function track(event, params) {
    window.dataLayer.push(Object.assign({ event: event }, params || {}));
  }
  window.ragTrack = track;

  /* ---------- First-touch attribution (cookie, 90 days) ---------- */
  var ATTR_KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'fbclid', 'li_fat_id'];
  function readCookie(name) {
    var m = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
    return m ? decodeURIComponent(m[1]) : null;
  }
  function getAttribution() {
    var stored = {};
    try { stored = JSON.parse(readCookie('rag_ft') || '{}'); } catch (e) { stored = {}; }
    var qs = new URLSearchParams(location.search);
    var fresh = {};
    ATTR_KEYS.forEach(function (k) { if (qs.get(k)) fresh[k] = qs.get(k); });
    if (!stored.landing_url && (Object.keys(fresh).length || !Object.keys(stored).length)) {
      stored = Object.assign({ landing_url: location.href.split('#')[0] }, fresh);
      document.cookie = 'rag_ft=' + encodeURIComponent(JSON.stringify(stored)) + '; max-age=' + 60 * 60 * 24 * 90 + '; path=/; SameSite=Lax';
    }
    return stored;
  }
  var attribution = getAttribution();

  /* ---------- Delegated click tracking ---------- */
  document.addEventListener('click', function (e) {
    var a = e.target.closest('[data-track]');
    if (!a) return;
    var type = a.getAttribute('data-track');
    var where = a.getAttribute('data-location') || 'unknown';
    if (type === 'whatsapp') track('whatsapp_click', { button_location: where });
    if (type === 'estimate') track('cta_click', { button_location: where });
  });

  /* ---------- Scroll depth (50 / 90) ---------- */
  var depthSent = {};
  window.addEventListener('scroll', function () {
    var h = document.documentElement;
    var pct = (h.scrollTop + innerHeight) / h.scrollHeight;
    [50, 90].forEach(function (d) {
      if (!depthSent[d] && pct >= d / 100) { depthSent[d] = true; track('scroll_depth', { percent: d }); }
    });
  }, { passive: true });

  document.addEventListener('alpine:init', function () {
    var Alpine = window.Alpine;

    /* Page shell: header, sticky mobile bar */
    Alpine.data('page', function () {
      return {
        menu: false,
        scrolled: false,
        showBar: false,
        showTop: false,
        progress: 0,
        active: '',
        modal: false,
        lastFocus: null,
        init: function () {
          var self = this;
          var ids = ['why-kochi', 'services', 'how-it-works', 'cost', 'kochi-centre', 'faq'];
          var ticking = false;
          var onScroll = function () {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(function () {
              ticking = false;
              var h = document.documentElement;
              var y = h.scrollTop || document.body.scrollTop;
              self.scrolled = y > 24;
              var max = h.scrollHeight - innerHeight;
              var p = max > 0 ? y / max : 0;
              self.progress = p;
              self.showTop = y > innerHeight * 1.5;
              var finalForm = document.getElementById('estimate');
              var r = finalForm ? finalForm.getBoundingClientRect() : null;
              var formInView = r && r.top < innerHeight && r.bottom > 0;
              self.showBar = p >= 0.3 && !formInView;
              var current = '';
              ids.forEach(function (id) {
                var el = document.getElementById(id);
                if (!el) return; var rr = el.getBoundingClientRect(); if (rr.top < innerHeight * 0.4 && rr.bottom > innerHeight * 0.4) current = id;
              });
              self.active = current;
            });
          };
          addEventListener('scroll', onScroll, { passive: true });
          addEventListener('resize', onScroll, { passive: true });
          onScroll();
          var lock = function () { document.documentElement.style.overflow = self.menu || self.modal ? 'hidden' : ''; };
          this.$watch('menu', lock);
          this.$watch('modal', lock);

          /* Every "#estimate" CTA opens the popup form (plain link stays as no-JS fallback) */
          document.addEventListener('click', function (e) {
            var a = e.target.closest('a[href="#estimate"]');
            if (!a || e.metaKey || e.ctrlKey || e.shiftKey) return;
            e.preventDefault();
            self.openModal(a.getAttribute('data-location') || 'cta');
          });

          /* Auto popup: on every page load (after 3s), then again 60s after each close. Stops once a lead is sent. */
          this.scheduleAuto(3000);
        },
        autoTimer: null,
        autoOk: function () {
          if (window.__ragLeadSent || this.modal || this.menu) return false;
          var a = document.activeElement;
          if (a && a.closest && a.closest('form')) return false; // visitor is typing in a form
          var r = document.getElementById('estimate').getBoundingClientRect();
          return !(r.top < innerHeight && r.bottom > 0); // bottom form already on screen
        },
        scheduleAuto: function (ms) {
          var self = this;
          clearTimeout(this.autoTimer);
          if (window.__ragLeadSent) return;
          this.autoTimer = setTimeout(function () {
            if (self.autoOk()) self.openModal('timer'); else self.scheduleAuto(60000);
          }, ms);
        },
        openModal: function (trigger) {
          var self = this;
          clearTimeout(this.autoTimer);
          this.lastFocus = document.activeElement;
          this.menu = false;
          this.modal = true;
          track('popup_open', { trigger: trigger });
          this.$nextTick(function () { self.$refs.dialog.focus({ preventScroll: true }); });
        },
        closeModal: function () {
          this.modal = false;
          this.scheduleAuto(60000);
          if (this.lastFocus && this.lastFocus.focus) this.lastFocus.focus({ preventScroll: true });
        },
        trap: function (e) {
          var els = Array.prototype.filter.call(
            this.$refs.dialog.querySelectorAll('a[href], button:not([disabled]), input:not([tabindex="-1"]), select, textarea'),
            function (el) { return el.offsetParent !== null; });
          if (!els.length) return;
          var first = els[0], last = els[els.length - 1];
          if (e.shiftKey && (document.activeElement === first || document.activeElement === this.$refs.dialog)) { e.preventDefault(); last.focus(); }
          else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        },
        toTop: function () { scrollTo({ top: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' }); },
      };
    });

    /* Lead form (one component, used in the final CTA and the popup) */
    Alpine.data('leadForm', function (formLocation) {
      return {
        loc: formLocation,
        state: 'idle', // idle | loading | done | error
        started: false,
        f: {
          full_name: '', work_email: '', country_code: '+971', phone: '', company: '',
          team_size: '', hq_country: '', roles: [], consent: false, website: '',
        },
        errors: {},
        teamSizes: ['1-10', '11-25', '26-50', '51-100', '100+'],
        hqCountries: ['UAE', 'Saudi Arabia', 'Qatar', 'Other Gulf country', 'USA', 'UK', 'Singapore', 'Other'],
        roleOptions: ['Finance and accounts', 'Customer support', 'IT and software', 'Data and analytics', 'HR and admin', 'Other'],
        codes: [
          ['+971', 'UAE'], ['+966', 'Saudi Arabia'], ['+974', 'Qatar'], ['+965', 'Kuwait'], ['+973', 'Bahrain'],
          ['+968', 'Oman'], ['+1', 'USA / Canada'], ['+44', 'UK'], ['+65', 'Singapore'], ['+91', 'India'],
          ['+61', 'Australia'], ['+49', 'Germany'], ['+33', 'France'],
        ],
        uid: function (n) { return 'lf-' + this.loc + '-' + n; },
        start: function () {
          if (this.started) return;
          this.started = true;
          track('form_start', { form_location: this.loc });
        },
        validate: function (only) {
          var f = this.f, e = {};
          if (!f.full_name.trim()) e.full_name = 'Please enter your full name.';
          if (!f.work_email.trim()) e.work_email = 'Please enter your work email.';
          else if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(f.work_email.trim())) e.work_email = 'Please enter a valid email address.';
          var digits = f.phone.replace(/[^\d]/g, '');
          if (!digits) e.phone = 'Please enter your phone or WhatsApp number.';
          else if (digits.length < 6 || digits.length > 14) e.phone = 'Please enter a valid phone number.';
          if (!f.company.trim()) e.company = 'Please enter your company name.';
          if (!f.team_size) e.team_size = 'Please choose a team size.';
          if (!f.consent) e.consent = 'Please agree so we can contact you.';
          if (only) { var o = Object.assign({}, this.errors); if (e[only]) o[only] = e[only]; else delete o[only]; this.errors = o; return !e[only]; }
          this.errors = e;
          return !Object.keys(e).length;
        },
        submit: async function () {
          if (this.state === 'loading') return;
          if (!this.validate()) {
            var self = this;
            this.$nextTick(function () {
              var first = self.$el.querySelector('[aria-invalid="true"]');
              if (first) first.focus();
            });
            return;
          }
          if (this.f.website) { this.state = 'done'; return; } // honeypot (bots: no flag, popup keeps its timer)
          this.state = 'loading';
          var payload = Object.assign({}, attribution, {
            full_name: this.f.full_name.trim(),
            work_email: this.f.work_email.trim(),
            phone: this.f.country_code + ' ' + this.f.phone.trim(),
            company: this.f.company.trim(),
            team_size: this.f.team_size,
            hq_country: this.f.hq_country,
            roles: this.f.roles.join(', '),
            consent: 'yes',
            form_location: this.loc,
            page_url: location.href.split('#')[0],
          });
          try {
            if (CONFIG.recaptchaSiteKey && window.grecaptcha) {
              payload.recaptcha_token = await new Promise(function (res) {
                grecaptcha.ready(function () { grecaptcha.execute(CONFIG.recaptchaSiteKey, { action: 'gcc_lead' }).then(res); });
              });
            }
            if (CONFIG.formEndpoint) {
              var r = await fetch(CONFIG.formEndpoint, {
                method: 'POST', credentials: 'same-origin',
                headers: {
                  'Content-Type': 'application/json', Accept: 'application/json',
                  'X-Requested-With': 'XMLHttpRequest',
                  'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') || {}).content || '',
                },
                body: JSON.stringify(payload),
              });
              if (!r.ok) throw new Error('HTTP ' + r.status);
            } else {
              await new Promise(function (res) { setTimeout(res, 900); });
              console.info('[RAG GCC] Demo mode, no endpoint set. Lead payload:', payload);
            }
            this.state = 'done';
            window.__ragLeadSent = true;
            track('generate_lead', { form_location: this.loc, team_size: payload.team_size, hq_country: payload.hq_country || 'not_given' });
            track('virtual_pageview', { page_path: CONFIG.thankYouPath });
          } catch (err) {
            console.error(err);
            this.state = 'error';
          }
        },
      };
    });

    /* Hero photo slider: photos and their text rotate together */
    Alpine.data('heroSlider', function (captions) {
      return {
        captions: captions, i: 0, dur: 6500, t: null,
        init: function () {
          var self = this;
          this.auto = !matchMedia('(prefers-reduced-motion: reduce)').matches;
          this.schedule();
          document.addEventListener('visibilitychange', function () { if (document.hidden) clearTimeout(self.t); else self.schedule(); });
        },
        schedule: function () {
          var self = this;
          clearTimeout(this.t);
          if (this.auto) this.t = setTimeout(function () { self.next(); }, this.dur);
        },
        go: function (k) { this.i = (k + this.captions.length) % this.captions.length; this.schedule(); },
        next: function () { this.go(this.i + 1); },
        prev: function () { this.go(this.i - 1); },
      };
    });

    /* Count-up numbers (run once) */
    Alpine.data('countUp', function (to) {
      return {
        n: 0, done: false,
        get text() { return Number(this.n).toLocaleString('en-US'); },
        run: function () {
          if (this.done) return; this.done = true;
          var self = this, start = performance.now(), dur = 1600;
          if (matchMedia('(prefers-reduced-motion: reduce)').matches) { self.n = to; return; }
          (function step(t) {
            var p = Math.min(1, (t - start) / dur), e = 1 - Math.pow(1 - p, 3);
            self.n = Math.round(to * e);
            if (p < 1) requestAnimationFrame(step);
          })(start);
        },
      };
    });

    /* Instagram reel facade: loads embed only on click */
    Alpine.data('reel', function () {
      return {
        playing: false,
        play: function () {
          this.playing = true;
          track('video_play', { video: 'cliff_house_reel' });
          this.$nextTick(function () {
            if (window.instgrm) { window.instgrm.Embeds.process(); return; }
            var s = document.createElement('script');
            s.src = 'https://www.instagram.com/embed.js'; s.async = true;
            document.body.appendChild(s);
          });
        },
      };
    });
  });

  /* ---------- Motion: reveals, split headings, photo wipes, parallax, hover polish ---------- */
  document.addEventListener('DOMContentLoaded', function () {
    var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    var fine = matchMedia('(pointer: fine)').matches;
    var hero = document.querySelector('[aria-label="Introduction"]');
    var outsideHero = function (el) { return !hero || !hero.contains(el); };

    /* Stagger sibling reveals (cards, steps, stats) unless a delay is set inline */
    document.querySelectorAll('.reveal').forEach(function (el) {
      if (el.style.getPropertyValue('--d')) return;
      var sibs = Array.prototype.filter.call(el.parentElement.children, function (c) { return c.classList.contains('reveal'); });
      var i = sibs.indexOf(el);
      if (sibs.length > 2 && i > 0) el.style.setProperty('--d', Math.min(i * 0.09, 0.45).toFixed(2) + 's');
    });

    /* Split section headings into masked words */
    if (!reduce) {
      document.querySelectorAll('h2.h2').forEach(function (h) {
        if (!outsideHero(h)) return;
        var walk = function (node, gold) {
          Array.prototype.slice.call(node.childNodes).forEach(function (n) {
            if (n.nodeType === 3) {
              var frag = document.createDocumentFragment();
              n.textContent.split(/(\s+)/).forEach(function (part) {
                if (!part) return;
                if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
                var w = document.createElement('span'); w.className = 'w';
                var inner = document.createElement('span'); inner.textContent = part;
                if (gold) inner.className = 'text-gold-grad';
                w.appendChild(inner); frag.appendChild(w);
              });
              n.parentNode.replaceChild(frag, n);
            } else if (n.nodeType === 1) {
              walk(n, gold || n.classList.contains('text-gold-grad'));
            }
          });
        };
        walk(h, false);
        h.querySelectorAll('.w > span').forEach(function (s, i) { s.style.setProperty('--wi', i); });
        h.classList.remove('reveal');
        h.classList.add('split-h');
      });

      /* Photos wipe open (hero excluded) */
      document.querySelectorAll('.photo').forEach(function (ph) {
        if (!outsideHero(ph)) return;
        ph.classList.add('clip-in');
        ph.addEventListener('transitionend', function (e) { if (e.propertyName === 'clip-path' && ph.classList.contains('is-in')) ph.classList.add('is-done'); });
        var img = ph.querySelector('img'); if (img) img.classList.add('px-img');
      });
    }

    /* One observer for everything that animates in */
    var targets = document.querySelectorAll('.reveal, .split-h, .clip-in, .draw-line');
    if (reduce || !('IntersectionObserver' in window)) {
      targets.forEach(function (el) { el.classList.add('is-in', 'is-done'); });
    } else {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (!en.isIntersecting) return;
          (en.target.__motion || [en.target]).forEach(function (t) { t.classList.add('is-in'); });
          io.unobserve(en.target);
        });
      }, { rootMargin: '0px 0px -10% 0px', threshold: 0.12 });
      /* Clipped or scaled-to-zero elements never count as visible, so watch their parent instead */
      targets.forEach(function (el) {
        var watch = (el.classList.contains('clip-in') || el.classList.contains('draw-line')) ? el.parentElement : el;
        if (watch !== el) {
          if (!watch.__motion) watch.__motion = watch.matches('.reveal, .split-h') ? [watch] : [];
          watch.__motion.push(el);
        } else if (watch.__motion) watch.__motion.push(el);
        io.observe(watch);
      });
    }
    if (reduce) return;

    /* Scroll-linked: parallax layers and the hero copy drifting out */
    var layers = Array.prototype.slice.call(document.querySelectorAll('[data-parallax], .px-img'));
    layers.forEach(function (el) { if (el.dataset.parallax) el.style.setProperty('--px-amt', el.dataset.parallax); });
    var heroOut = document.querySelector('[data-hero-out]');
    var ticking = false;
    var update = function () {
      ticking = false;
      var vh = innerHeight;
      layers.forEach(function (el) {
        var r = (el.classList.contains('px-img') ? el.parentElement : el).getBoundingClientRect();
        if (r.bottom < -100 || r.top > vh + 100) return;
        var p = ((r.top + r.height / 2) - vh / 2) / (vh / 2 + r.height / 2); // -1 (above) .. 1 (below)
        el.style.setProperty('--p', Math.max(-1, Math.min(1, -p)).toFixed(3));
      });
      if (heroOut) {
        var t = Math.min(scrollY / vh, 1);
        heroOut.style.transform = t ? 'translate3d(0,' + (t * 110).toFixed(1) + 'px,0)' : '';
        heroOut.style.opacity = t ? Math.max(0, 1 - t * 1.4).toFixed(3) : '';
      }
    };
    var onScroll = function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } };
    addEventListener('scroll', onScroll, { passive: true });
    addEventListener('resize', onScroll, { passive: true });
    update();

    if (!fine) return;

    /* Cards: spotlight follows the pointer */
    document.addEventListener('pointermove', function (e) {
      var c = e.target.closest && e.target.closest('.card, .card-dark');
      if (!c) return;
      var r = c.getBoundingClientRect();
      c.style.setProperty('--mx', (e.clientX - r.left) + 'px');
      c.style.setProperty('--my', (e.clientY - r.top) + 'px');
    }, { passive: true });

    /* Magnetic buttons */
    document.querySelectorAll('.btn-gold, .btn-glass').forEach(function (b) {
      b.addEventListener('pointermove', function (e) {
        var r = b.getBoundingClientRect();
        var x = (e.clientX - r.left - r.width / 2) * 0.18, y = (e.clientY - r.top - r.height / 2) * 0.3;
        b.style.translate = x.toFixed(1) + 'px ' + y.toFixed(1) + 'px';
      });
      b.addEventListener('pointerleave', function () { b.style.translate = ''; });
    });
  });
})();
