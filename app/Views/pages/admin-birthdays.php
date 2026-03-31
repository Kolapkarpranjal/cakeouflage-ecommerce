<section class="section section--compact" data-page="admin-birthdays">
  <article class="card">
    <div class="admin-table-header">
      <h2>Upcoming Birthdays</h2>
      <form id="birthdayFilterForm" class="product-card__actions" novalidate>
        <label class="form-control" style="min-width: 140px;">
          <span>Days Ahead</span>
          <input type="number" name="days" value="30" min="1" max="90" />
        </label>
        <button class="btn btn--secondary" type="submit">Refresh</button>
      </form>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-table" id="birthdaysTable">
        <thead>
          <tr>
            <th>Customer</th>
            <th>Email</th>
            <th>Phone</th>
            <th>DOB</th>
            <th>Next Birthday</th>
            <th>Days Left</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
    <p id="birthdayStatus" class="text-muted"></p>
  </article>
</section>
