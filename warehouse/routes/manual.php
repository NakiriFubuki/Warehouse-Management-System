<?php
require_once dirname(__DIR__) . '/lib/utils.php';
require_once dirname(__DIR__) . '/lib/auth.php';
?>
<div class="manual">
	<h2>User Manual</h2>
	<p class="muted">Step-by-step guide to using the Warehouse Management System.</p>
	<p class="muted"><strong>Copyright © 2026 Eng Choon Hao. All Rights Reserved.</strong></p>
	<?php if (!auth_user()): ?>
		<p><a class="btn" href="<?= e(base_url('/login.php')) ?>">Back to Login</a></p>
	<?php endif; ?>

	<nav class="manual-toc">
		<a href="#overview">Overview</a>
		<a href="#accounts">Accounts</a>
		<a href="#login">Login</a>
		<a href="#items">Items</a>
		<a href="#stock">Stock In/Out</a>
		<a href="#history">History</a>
		<a href="#reports">Reports</a>
		<a href="#dashboard">Dashboard</a>
		<a href="#logout">Logout</a>
		<a href="#tips">Tips</a>
	</nav>

	<section id="overview" class="manual-section">
		<h3>1. What This System Does</h3>
		<ol>
			<li>Manage warehouse items (code, name, category, location, quantity).</li>
			<li>Record stock in and stock out movements.</li>
			<li>Search items and review movement history.</li>
			<li>Generate stock movement reports.</li>
			<li>Monitor low-stock items on the admin dashboard.</li>
		</ol>
	</section>

	<section id="accounts" class="manual-section">
		<h3>2. Roles and Default Accounts</h3>
		<table>
			<thead>
				<tr>
					<th>Role</th>
					<th>Username</th>
					<th>Password</th>
					<th>Permissions</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td>Admin</td>
					<td><code>admin</code></td>
					<td><code>admin123</code></td>
					<td>Full access: add/edit/delete items, stock in/out, dashboard</td>
				</tr>
				<tr>
					<td>User</td>
					<td><code>user</code></td>
					<td><code>user123</code></td>
					<td>View items, history, and reports</td>
				</tr>
			</tbody>
		</table>
	</section>

	<section id="login" class="manual-section">
		<h3>3. How to Log In</h3>
		<ol>
			<li>Open the login page.</li>
			<li>Enter username and password (defaults may already be filled).</li>
			<li>Click <strong>Login</strong>.</li>
			<li>You will land on the Item List page.</li>
		</ol>
	</section>

	<section id="items" class="manual-section">
		<h3>4. Using Items</h3>
		<h4>Browse items</h4>
		<ol>
			<li>Click <strong>Items</strong> in the top menu.</li>
			<li>Review the item table (code, name, category, location, quantity, unit).</li>
			<li>A red <span class="badge low">Low</span> badge means quantity is below 10.</li>
		</ol>

		<h4>Search items</h4>
		<ol>
			<li>Enter Name, Code, and/or Category in the search boxes.</li>
			<li>Click <strong>Search</strong>.</li>
		</ol>

		<h4>View item details</h4>
		<ol>
			<li>Click the item name or the <strong>Details</strong> button.</li>
			<li>Review full item info and recent movements.</li>
			<li>Click <strong>Back to List</strong> to return.</li>
		</ol>

		<?php if (auth_is_admin()): ?>
		<h4>Add an item (Admin)</h4>
		<ol>
			<li>On Item List, click <strong>Add Item</strong>.</li>
			<li>Fill required fields: Code, Name, Unit.</li>
			<li>Optionally fill Category, Location, Quantity, Reorder Level.</li>
			<li>Click <strong>Save</strong>.</li>
		</ol>

		<h4>Edit an item (Admin)</h4>
		<ol>
			<li>Click <strong>Edit</strong> for the item.</li>
			<li>Update fields as needed.</li>
			<li>Click <strong>Save</strong>.</li>
		</ol>

		<h4>Delete an item (Admin)</h4>
		<ol>
			<li>Click <strong>Delete</strong> for the item.</li>
			<li>Confirm the action.</li>
			<li>Click <strong>Confirm Delete</strong>.</li>
		</ol>
		<p class="muted">Deleting an item also removes its related stock movements.</p>
		<?php else: ?>
		<p class="muted">Add / Edit / Delete are available only for admin accounts.</p>
		<?php endif; ?>
	</section>

	<section id="stock" class="manual-section">
		<h3>5. Stock In / Stock Out</h3>
		<?php if (auth_is_admin()): ?>
		<ol>
			<li>On Item List, click <strong>Stock In/Out</strong> for an item.</li>
			<li>Choose <strong>Stock In</strong> (increase) or <strong>Stock Out</strong> (decrease).</li>
			<li>Enter a quantity greater than 0.</li>
			<li>Optionally add a note.</li>
			<li>Click <strong>Save</strong>.</li>
		</ol>
		<p><strong>Rule:</strong> Stock Out is rejected if it would make quantity negative.</p>
		<?php else: ?>
		<p class="muted">Stock In / Stock Out is available only for admin accounts.</p>
		<?php endif; ?>
	</section>

	<section id="history" class="manual-section">
		<h3>6. Movement History</h3>
		<ol>
			<li>On Item List, click <strong>History</strong>.</li>
			<li>Review past Stock In and Stock Out records.</li>
			<li>Filter by date range and type if needed.</li>
			<li>Click <strong>Filter</strong>.</li>
		</ol>
	</section>

	<section id="reports" class="manual-section">
		<h3>7. Reports</h3>
		<ol>
			<li>Click <strong>Reports</strong> in the top menu.</li>
			<li>Set From / To dates, type, and item filters.</li>
			<li>Click <strong>Search</strong>.</li>
			<li>Review the movement list and Total In / Total Out.</li>
		</ol>
	</section>

	<section id="dashboard" class="manual-section">
		<h3>8. Dashboard (Admin Only)</h3>
		<?php if (auth_is_admin()): ?>
		<ol>
			<li>Click <strong>Dashboard</strong> in the top menu.</li>
			<li>Check Total Items and Low Stock list.</li>
			<li>From a low-stock row, use <strong>Stock In</strong> or <strong>Edit</strong>.</li>
		</ol>
		<?php else: ?>
		<p class="muted">Dashboard is available only for admin accounts.</p>
		<?php endif; ?>
	</section>

	<section id="logout" class="manual-section">
		<h3>9. How to Log Out</h3>
		<ol>
			<li>Click <strong>Logout</strong> on the right side of the navigation bar.</li>
			<li>You will return to the login page.</li>
		</ol>
	</section>

	<section id="tips" class="manual-section">
		<h3>10. Quick Tips</h3>
		<ol>
			<li>Run the install script once before first use: <code>.../warehouse/db/install.php</code>.</li>
			<li>Use unique item codes so records stay organized.</li>
			<li>Check Reports regularly to track warehouse activity.</li>
			<li>Watch the Low badge and Dashboard for items that need restocking.</li>
		</ol>
	</section>
</div>
