<?php /* Cakeouflage — Contact Page */ ?>

<section class="page-hero page-hero--contact" aria-label="Contact hero" data-page="contact">
  <div class="container">
    <div class="page-hero__inner">
  
      <h1 class="page-hero__title">Contact Us</h1>
      <p class="page-hero__subtitle">Let’s make your next celebration sweeter—custom cakes, delivery questions, and party planning are always welcome.</p>
    </div>
  </div>
</section>

<section class="section section--white contact-section" aria-label="Contact">
  <div class="container">
    <div class="contact-panel">
      <div class="contact-panel__grid">
        <div class="contact-panel__aside">
          <div class="section-intro contact-intro">
            
            <h2 class="section-title">Reach our bakery team</h2>
            <p class="section-copy">We’re here to help with wedding cakes, custom orders, tastings and same-day delivery from Nashik.</p>
          </div>

          <div class="contact-info-grid">
            <article class="contact-card contact-card--highlight">
              <div class="contact-card__icon">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                  <circle cx="12" cy="10" r="3"/>
                </svg>
              </div>
              <div>
                <h3 class="contact-card__title">Visit Our Bakery</h3>
                <p class="contact-card__text">Cakeouflage, Nashik, Maharashtra</p>
                <p class="contact-card__subtext">Delivery within 30 km radius</p>
              </div>
            </article>

            <article class="contact-card">
              <div class="contact-card__icon">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                </svg>
              </div>
              <div>
                <h3 class="contact-card__title">Call or WhatsApp</h3>
                <a href="tel:+919999999999" class="contact-card__link">+91 99999 99999</a>
              </div>
            </article>

            <article class="contact-card">
              <div class="contact-card__icon">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                  <polyline points="22,6 12,13 2,6"/>
                </svg>
              </div>
              <div>
                <h3 class="contact-card__title">Email Us</h3>
                <a href="mailto:hello@cakeouflage.com" class="contact-card__link">hello@cakeouflage.com</a>
              </div>
            </article>

            <article class="contact-card">
              <div class="contact-card__icon">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="10"/>
                  <polyline points="12,6 12,12 16,14"/>
                </svg>
              </div>
              <div>
                <h3 class="contact-card__title">Business Hours</h3>
                <p class="contact-card__text">Mon–Sat: 9 AM – 8 PM</p>
                <p class="contact-card__text">Sunday: 10 AM – 6 PM</p>
              </div>
            </article>
          </div>
        </div>

        <div class="contact-panel__form">
          <div class="contact-form-card">
            <div class="contact-form-header">
              <h2 class="contact-form-title">Send a Message</h2>
              <p class="contact-form-subtitle">Fill out the form below and we'll get back to you within 24 hours.</p>
            </div>

            <form class="contact-form" id="contactForm" novalidate>
              <div class="form-row-two">
                <div class="form-group">
                  <label class="form-label" for="contactName">
                    Your Name <span class="form-required">*</span>
                  </label>
                  <input
                    type="text"
                    name="name"
                    id="contactName"
                    class="form-input"
                    required
                    placeholder="Priya Sharma"
                  >
                </div>
                <div class="form-group">
                  <label class="form-label" for="contactPhone">Phone</label>
                  <input
                    type="tel"
                    name="phone"
                    id="contactPhone"
                    class="form-input"
                    placeholder="+91 98765 43210"
                  >
                </div>
              </div>

              <div class="form-group">
                <label class="form-label" for="contactEmail">
                  Email <span class="form-required">*</span>
                </label>
                <input
                  type="email"
                  name="email"
                  id="contactEmail"
                  class="form-input"
                  required
                  placeholder="priya@email.com"
                >
              </div>

              <div class="form-group">
                <label class="form-label" for="contactSubject">Subject</label>
                <select name="subject" id="contactSubject" class="form-select">
                  <option value="">Select subject…</option>
                  <option>Custom Cake Enquiry</option>
                  <option>Order Query</option>
                  <option>Cake Workshop Enquiry</option>
                  <option>B2B / Corporate Ordering</option>
                  <option>Feedback</option>
                  <option>Other</option>
                </select>
              </div>

              <div class="form-group">
                <label class="form-label" for="contactMessage">
                  Message <span class="form-required">*</span>
                </label>
                <textarea
                  name="message"
                  id="contactMessage"
                  class="form-textarea"
                  rows="5"
                  required
                  placeholder="Tell us about your occasion, order, or question…"
                ></textarea>
              </div>

              <button class="btn btn--primary btn--lg btn--full" type="submit">
                <span>Send Message</span>
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="22" y1="2" x2="11" y2="13"/>
                  <polygon points="22,2 15,22 11,13 2,9"/>
                </svg>
              </button>

              <div id="contactStatus" class="form-feedback" aria-live="polite"></div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section contact-map-section" aria-label="Map">
  <div class="container">
    <div class="contact-map">
      <div class="contact-map__header">
        <h2 class="contact-map__title">Find us in Nashik</h2>
        <p class="contact-map__text">Visit our bakery for cake tastings, pickups and custom consultations.</p>
      </div>
      <iframe
        class="contact-map__iframe"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d46607.89916162384!2d73.73211263508482!3d19.99807138602037!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd8d17d921e517b%3A0x2d01ed22798e4e4a!2sNashik%2C%20Maharashtra%2C%20India!5e0!3m2!1sen!2sin!4v1680000000000"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
      ></iframe>
    </div>
  </div>
</section>

<section class="section contact-cta-section">
  <div class="container">
    <div class="contact-cta">
      <p class="contact-cta__eyebrow">Order your custom cake today</p>
      <h2 class="contact-cta__title">Create a memorable cake for your next celebration</h2>
      <a href="/shop" class="btn btn--primary btn--lg contact-cta__button">Order Now</a>
    </div>
  </div>
</section>

