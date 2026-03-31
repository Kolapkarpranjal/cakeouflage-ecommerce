<section class="section section--compact" data-page="admin-finance-dashboard">
  <div class="admin-kpi-grid" id="financeSummaryGrid">
    <article class="admin-kpi card"><h3>Total Invoices</h3><p id="finTotalInvoices">-</p></article>
    <article class="admin-kpi card"><h3>Paid Invoices</h3><p id="finPaidInvoices">-</p></article>
    <article class="admin-kpi card"><h3>Unpaid Invoices</h3><p id="finUnpaidInvoices">-</p></article>
    <article class="admin-kpi card"><h3>Overdue Invoices</h3><p id="finOverdueInvoices">-</p></article>
    <article class="admin-kpi card"><h3>Part-Paid Invoices</h3><p id="finPartPaidInvoices">-</p></article>
    <article class="admin-kpi card"><h3>Total Receivables</h3><p id="finTotalReceivables">-</p></article>
    <article class="admin-kpi card"><h3>Retail Receivables</h3><p id="finRetailReceivables">-</p></article>
    <article class="admin-kpi card"><h3>B2B Receivables</h3><p id="finB2bReceivables">-</p></article>
  </div>

  <article class="card" style="margin-top: var(--space-4);">
    <div class="admin-table-header">
      <h2>Ageing Report</h2>
      <a class="btn btn--secondary" href="/admin/invoices">Open Invoices</a>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-table" id="financeAgeingTable">
        <thead>
          <tr>
            <th>Bucket</th>
            <th>Invoice Count</th>
            <th>Balance Due</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </article>
</section>
