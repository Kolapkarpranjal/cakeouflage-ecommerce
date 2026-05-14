<?php
$pageTitle = "Categories";
include "layout.php";


$conn = new mysqli("localhost","root","","cakeouflage");

// Fetch all categories
$result = $conn->query("SELECT * FROM categories WHERE deleted_at IS NULL ORDER BY sort_order ASC, id ASC");

// store in array
$categories = [];
while($row = $result->fetch_assoc()){
    $categories[] = $row;
}

// Check if a category has children
function hasChildren($categories, $parent_id) {
    foreach ($categories as $cat) {
        if ($cat['parent_id'] == $parent_id) return true;
    }
    return false;
}

// function to render tree
function renderCategories($categories, $parent_id = NULL, $level = 0) {
    foreach ($categories as $cat) {

        if ($cat['parent_id'] == $parent_id) {

            // indent
            $indent = str_repeat("&nbsp;&nbsp;&nbsp;&nbsp;", $level);

            $isParent = ($level == 0);
            $hasKids  = hasChildren($categories, $cat['id']);
            $rowClass = $isParent ? 'cat-row cat-row--parent' : 'cat-row cat-row--child';
            $dataAttr = (!$isParent && $parent_id !== NULL) ? "data-parent-id=\"{$parent_id}\"" : '';
            $dataId   = "data-cat-id=\"{$cat['id']}\"";

            echo "<tr class=\"{$rowClass}\" {$dataId} {$dataAttr}>";

            // ID
            echo "<td class=\"cat-id\">{$cat['id']}</td>";

            // Name with tree indent
            echo "<td class=\"cat-name\">";
            if ($level > 0) {
                echo "<span class=\"cat-connector\"></span>";
            }
            if ($hasKids) {
                echo "<button class=\"cat-toggle\" data-target=\"{$cat['id']}\" title=\"Toggle children\">
                        <svg width='12' height='12' viewBox='0 0 12 12' fill='none'>
                          <path d='M2 4L6 8L10 4' stroke='currentColor' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/>
                        </svg>
                      </button>";
            }
            if ($isParent) {
                echo "<span class=\"cat-label cat-label--parent\">{$cat['name']}</span>";
            } else {
                echo "<span class=\"cat-label cat-label--child\">{$cat['name']}</span>";
            }
            echo "</td>";

            // Image
            echo "<td class=\"cat-img-cell\">";
            if ($cat['image']) {
                echo "<div class=\"cat-img-wrap\"><img src='{$cat['image']}' alt='{$cat['name']}'></div>";
            } else {
                echo "<div class=\"cat-img-placeholder\"><svg width='20' height='20' viewBox='0 0 24 24' fill='none'><rect x='3' y='3' width='18' height='18' rx='4' stroke='#c4b0b7' stroke-width='1.5'/><path d='M3 16l5-5 4 4 3-3 6 6' stroke='#c4b0b7' stroke-width='1.5' stroke-linecap='round'/><circle cx='8.5' cy='8.5' r='1.5' fill='#c4b0b7'/></svg><span>No Image</span></div>";
            }
            echo "</td>";

            // Actions

            $isActive = $cat['is_active'] ? 'checked' : '';
            echo "<td class=\"cat-actions\">
            
                    <label style='display:flex;align-items:center;gap:5px;'>
            <input type='checkbox' class='toggle-status' data-id='{$cat['id']}' $isActive>
            <span style='font-size:12px;'>Active</span>
        </label>
                    <a href='edit-category.php?id={$cat['id']}' class='cat-btn cat-btn--edit'>
                      <svg width='13' height='13' viewBox='0 0 24 24' fill='none'><path d='M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7' stroke='currentColor' stroke-width='2' stroke-linecap='round'/><path d='M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z' stroke='currentColor' stroke-width='2' stroke-linecap='round'/></svg>
                      Edit
                    </a>
                    <a href='delete-category.php?id={$cat['id']}' class='cat-btn cat-btn--delete' onclick='return confirm(\"Delete this category?\")'>
                      <svg width='13' height='13' viewBox='0 0 24 24' fill='none'><polyline points='3 6 5 6 21 6' stroke='currentColor' stroke-width='2' stroke-linecap='round'/><path d='M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6' stroke='currentColor' stroke-width='2' stroke-linecap='round'/><path d='M10 11v6M14 11v6' stroke='currentColor' stroke-width='2' stroke-linecap='round'/><path d='M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2' stroke='currentColor' stroke-width='2'/></svg>
                      Delete
                    </a>
                  </td>";

            echo "</tr>";

            // recursive call for child
            renderCategories($categories, $cat['id'], $level + 1);
        }
    }
}
?>

<style>
/* ── Page Layout ─────────────────────────────────────── */
.cat-page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 28px;
}
.cat-page-title {
  font-family: 'DM Serif Display', serif;
  font-size: 1.75rem;
  color: #80001F;
  margin: 0;
  line-height: 1.2;
}
.cat-page-subtitle {
  font-size: 0.82rem;
  color: #a07585;
  margin: 4px 0 0;
  font-family: 'Poppins', sans-serif;
}
.cat-add-btn {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  background: linear-gradient(135deg, #80001F 0%, #a3002a 100%);
  color: #fff;
  padding: 10px 20px;
  border-radius: 12px;
  text-decoration: none;
  font-family: 'Poppins', sans-serif;
  font-size: 0.88rem;
  font-weight: 600;
  letter-spacing: 0.02em;
  box-shadow: 0 4px 14px rgba(128,0,31,0.28);
  transition: transform 0.22s ease, box-shadow 0.22s ease, background 0.22s ease;
}
.cat-add-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 7px 20px rgba(128,0,31,0.38);
  background: linear-gradient(135deg, #6b0019 0%, #8c0021 100%);
}

/* ── Card ────────────────────────────────────────────── */
.cat-card {
  background: #fff;
  border-radius: 20px;
  border: 1px solid rgba(128,0,31,0.08);
  box-shadow: 0 4px 24px rgba(128,0,31,0.07), 0 1px 4px rgba(0,0,0,0.04);
  overflow: hidden;
}

/* ── Table ───────────────────────────────────────────── */
.cat-table-wrap {
  overflow-x: auto;
}
.cat-table {
  width: 100%;
  border-collapse: collapse;
  font-family: 'Poppins', sans-serif;
  font-size: 0.88rem;
}
.cat-table thead tr {
  background: linear-gradient(90deg, #80001F 0%, #a3002a 100%);
}
.cat-table thead th {
  color: #fff;
  font-weight: 600;
  font-size: 0.78rem;
  letter-spacing: 0.07em;
  text-transform: uppercase;
  padding: 14px 20px;
  text-align: left;
  white-space: nowrap;
}

/* ── Rows ────────────────────────────────────────────── */
.cat-row {
  border-bottom: 1px solid #fbe8ed;
  transition: background 0.2s ease;
}
.cat-row--parent {
  background: #fffafb;
}
.cat-row--child {
  background: #fff;
}
.cat-row:nth-child(even) {
  background: #fff8fa;
}
.cat-row--child:nth-child(even) {
  background: #fff5f8;
}
.cat-row:hover {
  background: #fdeef2 !important;
}
.cat-row td {
  padding: 13px 20px;
  vertical-align: middle;
  color: #3d2030;
}

/* ── ID cell ─────────────────────────────────────────── */
.cat-id {
  font-weight: 600;
  color: #a07585 !important;
  font-size: 0.82rem;
  width: 60px;
}

/* ── Name cell ───────────────────────────────────────── */
.cat-name {
  display: flex;
  align-items: center;
  gap: 8px;
  min-width: 200px;
}
.cat-connector {
  display: inline-block;
  width: 20px;
  height: 2px;
  background: linear-gradient(90deg, rgba(128,0,31,0.25) 0%, rgba(128,0,31,0.08) 100%);
  border-radius: 2px;
  flex-shrink: 0;
  margin-left: 12px;
}
.cat-label--parent {
  font-weight: 700;
  font-size: 0.93rem;
  color: #80001F;
  letter-spacing: 0.01em;
}
.cat-label--child {
  font-weight: 500;
  color: #5a3040;
  font-size: 0.88rem;
}

/* ── Toggle button ───────────────────────────────────── */
.cat-toggle {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 24px;
  height: 24px;
  background: rgba(128,0,31,0.08);
  border: 1px solid rgba(128,0,31,0.18);
  border-radius: 6px;
  cursor: pointer;
  color: #80001F;
  padding: 0;
  transition: background 0.2s, transform 0.25s ease;
  flex-shrink: 0;
}
.cat-toggle:hover {
  background: rgba(128,0,31,0.16);
}
.cat-toggle.is-collapsed svg {
  transform: rotate(-90deg);
}
.cat-toggle svg {
  transition: transform 0.25s ease;
}

/* ── Image cell ──────────────────────────────────────── */
.cat-img-cell {
  width: 80px;
}
.cat-img-wrap {
  width: 50px;
  height: 50px;
  border-radius: 10px;
  overflow: hidden;
  border: 2px solid #f5d6de;
  box-shadow: 0 2px 8px rgba(128,0,31,0.1);
  transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.cat-img-wrap:hover {
  transform: scale(1.12);
  box-shadow: 0 5px 16px rgba(128,0,31,0.2);
}
.cat-img-wrap img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
.cat-img-placeholder {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 4px;
  width: 50px;
  height: 50px;
  border-radius: 10px;
  background: #fdf0f3;
  border: 1.5px dashed #e0b0bc;
  justify-content: center;
}
.cat-img-placeholder span {
  font-size: 0.6rem;
  color: #c4a0ab;
  text-align: center;
  line-height: 1;
}

/* ── Action buttons ──────────────────────────────────── */
.cat-actions {
  display: flex;
  gap: 8px;
  align-items: center;
  white-space: nowrap;
}
.cat-btn {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 6px 13px;
  border-radius: 8px;
  font-size: 0.78rem;
  font-weight: 600;
  text-decoration: none;
  letter-spacing: 0.02em;
  transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
}
.cat-btn--edit {
  background: transparent;
  color: #80001F;
  border: 1.5px solid rgba(128,0,31,0.35);
}
.cat-btn--edit:hover {
  background: rgba(128,0,31,0.08);
  border-color: #80001F;
  transform: translateY(-1px);
}
.cat-btn--delete {
  background: transparent;
  color: #c0392b;
  border: 1.5px solid rgba(192,57,43,0.35);
}
.cat-btn--delete:hover {
  background: rgba(192,57,43,0.08);
  border-color: #c0392b;
  transform: translateY(-1px);
}

/* ── Empty state ─────────────────────────────────────── */
.cat-empty {
  text-align: center;
  padding: 48px 20px;
  color: #b09098;
  font-size: 0.9rem;
}
</style>

<!-- ── Page Header ─────────────────────────────────── -->
<div class="cat-page-header">
  <div>
    <h1 class="cat-page-title">Categories</h1>
    <p class="cat-page-subtitle">Manage product categories &amp; hierarchy</p>
  </div>
  <a href="add-category.php" class="cat-add-btn">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
    Add Category
  </a>
</div>

<!-- ── Table Card ──────────────────────────────────── -->
<div class="cat-card">
  <div class="cat-table-wrap">
    <table class="cat-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Image</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php renderCategories($categories); ?>
      </tbody>
    </table>
  </div>
</div>

<script>
// Expand / collapse child rows
document.querySelectorAll('.cat-toggle').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var parentId = this.dataset.target;
    var collapsed = this.classList.toggle('is-collapsed');
    toggleChildren(parentId, collapsed);
  });
});

function toggleChildren(parentId, hide) {
  document.querySelectorAll('[data-parent-id="' + parentId + '"]').forEach(function(row) {
    row.style.display = hide ? 'none' : '';
    // Also collapse nested children
    var childId = row.dataset.catId;
    if (childId) {
      var childToggle = row.querySelector('.cat-toggle');
      if (childToggle && !hide) {
        // keep nested state as-is on expand
      } else if (hide) {
        toggleChildren(childId, true);
        var t = row.querySelector('.cat-toggle');
        if (t) t.classList.add('is-collapsed');
      }
    }
  });
}

// Update category active/inactive without page reload
document.querySelectorAll('.toggle-status').forEach(function(checkbox) {
  checkbox.addEventListener('change', function() {
    var categoryId = this.dataset.id;
    var status = this.checked ? 1 : 0;
    var currentCheckbox = this;

    var body = 'id=' + encodeURIComponent(categoryId) + '&status=' + encodeURIComponent(status);

    fetch('update-category-status.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
      },
      body: body
    })
      .then(function(response) {
        return response.json();
      })
      .then(function(data) {
        if (!data.success) {
          currentCheckbox.checked = !currentCheckbox.checked;
          alert(data.message || 'Failed to update category status');
        }
      })
      .catch(function() {
        currentCheckbox.checked = !currentCheckbox.checked;
        alert('Network error while updating status');
      });
  });
});
</script>

</div>
</div>

</body>
</html>