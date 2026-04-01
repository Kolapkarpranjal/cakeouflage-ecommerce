<?php /* Cakeouflage — Contact Page */ ?>
<section class="page-hero page-hero--contact" aria-label="Contact hero" data-page="contact">
  <div class="container">
    <div class="page-hero__inner">
      <span class="page-hero__eyebrow">✦ Get in Touch</span>
      <h1 class="page-hero__title">We'd Love to Hear<br>From You</h1>
      <p class="page-hero__subtitle">Custom cakes, delivery queries, workshop bookings — we're here for it all.</p>
    </div>
  </div>
</section>
<section class="section section--white" aria-label="Contact">
  <div class="container">
    <div class="contact-layout">
      <aside class="contact-info-panel">
        <h2 class="contact-info-panel__title">Find Us</h2>
        <div class="contact-detail"><span class="contact-detail__icon">📍</span>
          <div><strong>Location</strong><br>Cakeouflage, Nashik, Maharashtra<br><small class="text-muted">Delivery within 30 km radius</small></div>
        </div>
        <div class="contact-detail"><span class="contact-detail__icon">📞</span>
          <div><strong>Phone / WhatsApp</strong><br><a href="tel:+919999999999">+91 99999 99999</a></div>
        </div>
        <div class="contact-detail"><span class="contact-detail__icon">✉️</span>
          <div><strong>Email</strong><br><a href="mailto:hello@cakeouflage.com">hello@cakeouflage.com</a></div>
        </div>
        <div class="contact-detail"><span class="contact-detail__icon">🕐</span>
          <div><strong>Hours</strong><br>Mon–Sat: 9 AM – 8 PM<br>Sunday: 10 AM – 6 PM</div>
        </div>
        <a href="https://wa.me/919999999999?text=Hi%20Cakeouflage!%20I'd%20like%20to%20place%20a%20cake%20order." class="btn btn--whatsapp btn--block" target="_blank" rel="noopener" style="margin-top:var(--space-6)">
          💬 Order via WhatsApp
        </a>
      </aside>
      <div class="contact-form-panel">
        <h2 class="contact-form-panel__title">Send a Message</h2>
        <form class="form-grid" id="contactForm" novalidate>
          <div class="form-row-2">
            <label class="form-control">
              <span class="form-label">Your Name <span class="form-required">*</span></span>
              <input type="text" name="name" id="contactName" required placeholder="Priya Sharma">
            </label>
            <label class="form-control">
              <span class="form-label">Phone</span>
              <input type="tel" name="phone" placeholder="+91 98765 43210">
            </label>
          </div>
          <label class="form-control">
            <span class="form-label">Email <span class="form-required">*</span></span>
            <input type="email" name="email" id="contactEmail" required placeholder="priya@email.com">
          </label>
          <label class="form-control">
            <span class="form-label">Subject</span>
            <select name="subject">
              <option value="">Select subject…</option>
              <option>Custom Cake Enquiry</option>
              <option>Order Query</option>
              <option>Cake Workshop Enquiry</option>
              <option>B2B / Corporate Ordering</option>
              <option>Feedback</option>
              <option>Other</option>
            </select>
          </label>
          <label class="form-control">
            <span class="form-label">Message <span class="form-required">*</span></span>
            <textarea name="message" rows="5" required placeholder="Tell us about your occasion, order, or question…"></textarea>
          </label>
          <button class="btn btn--primary btn--lg" type="submit">Send Message</button>
          <p id="contactStatus" class="form-feedback" aria-live="polite"></p>
        </form>
      </div>
    </div>
  </div>
</section>
