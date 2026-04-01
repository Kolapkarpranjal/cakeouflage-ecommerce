<?php /* Cakeouflage — Custom Cake Inquiry */ ?>
<main class="section" data-page="custom-cake-inquiry">
  <div class="container">
    <div class="section-header section-header--center">
      <div class="section-label">Bespoke Orders</div>
      <h1 class="section-title">Custom Cake Inquiry</h1>
      <p class="text-muted">Share your event details and our team will respond with design options and timeline guidance.</p>
    </div>

    <div class="card" style="max-width:860px; margin:0 auto; padding:var(--space-6)">
      <form class="form-grid" id="customCakeInquiryForm" novalidate>
        <div class="form-row-2">
          <label class="form-control">
            <span class="form-label">Full Name <span class="form-required">*</span></span>
            <input type="text" name="name" required placeholder="Priya Sharma">
          </label>
          <label class="form-control">
            <span class="form-label">Phone <span class="form-required">*</span></span>
            <input type="tel" name="phone" required placeholder="+91 98765 43210">
          </label>
        </div>

        <div class="form-row-2">
          <label class="form-control">
            <span class="form-label">Email <span class="form-required">*</span></span>
            <input type="email" name="email" required placeholder="you@email.com">
          </label>
          <label class="form-control">
            <span class="form-label">Occasion</span>
            <select name="occasion">
              <option value="">Select occasion...</option>
              <option value="birthday">Birthday</option>
              <option value="anniversary">Anniversary</option>
              <option value="baby_shower">Baby Shower</option>
              <option value="engagement">Engagement</option>
              <option value="wedding">Wedding</option>
              <option value="other">Other</option>
            </select>
          </label>
        </div>

        <div class="form-row-2">
          <label class="form-control">
            <span class="form-label">Event Date</span>
            <input type="date" name="event_date">
          </label>
          <label class="form-control">
            <span class="form-label">Approx Servings</span>
            <input type="text" name="servings" placeholder="20-25 guests">
          </label>
        </div>

        <label class="form-control">
          <span class="form-label">Budget Range</span>
          <input type="text" name="budget" placeholder="e.g. Rs 2500 - 4000">
        </label>

        <label class="form-control">
          <span class="form-label">Design Brief / Notes</span>
          <textarea name="message" rows="5" placeholder="Theme, flavor preference, color palette, references, dietary notes..."></textarea>
        </label>

        <button type="submit" class="btn btn--primary btn--lg">Submit Inquiry</button>
        <p id="customCakeInquiryStatus" class="form-feedback" aria-live="polite"></p>
      </form>
    </div>
  </div>
</main>
