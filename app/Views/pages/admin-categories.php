<section class="section section--compact" data-page="admin-categories">
  <div class="admin-panel-grid admin-panel-grid--two">
    <article class="card">
      <h2>Add Category</h2>
      <form id="adminCategoryForm" class="form-grid" novalidate>
        <label class="form-control"><span>Name</span><input type="text" name="name" required /></label>
        <label class="form-control"><span>Slug</span><input type="text" name="slug" required /></label>
        <label class="form-control"><span>Type</span><select name="category_type"><option value="core">Core</option><option value="occasion">Occasion</option><option value="small_bakes">Small Bakes</option><option value="gifting">Gifting</option><option value="course">Course</option><option value="b2b">B2B</option></select></label>
        <label class="form-control"><span>Parent Category</span><select name="parent_id" id="adminParentCategory"><option value="">None</option></select></label>
        <label class="form-control"><span>Description</span><textarea name="description" rows="3"></textarea></label>
        <label class="form-control"><span>Sort Order</span><input type="number" name="sort_order" min="0" step="1" value="0" /></label>
        <button class="btn btn--primary" type="submit">Save Category</button>
      </form>
      <p id="adminCategoryStatus" class="text-muted"></p>
    </article>

    <article class="card">
      <h2>Category List</h2>
      <div class="admin-table-wrap">
        <table class="admin-table" id="adminCategoryTable">
          <thead>
            <tr>
              <th>Name</th>
              <th>Slug</th>
              <th>Type</th>
              <th>Parent</th>
              <th>Active</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </article>
  </div>
</section>
