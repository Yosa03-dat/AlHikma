<?php 
require 'include/config.php';
include('include/header.php');
// Get search query from URL
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Pagination variables
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 15; // Number of opportunities per page
$offset = ($page - 1) * $perPage;

// Base query to fetch opportunities
$query = "SELECT * FROM project";

// Add search filter if a search term is provided
if (!empty($search)) {
    $query .= " AND (p_name LIKE '%$search%')";
}

// Add sorting and pagination
$query .= " ORDER BY created_at DESC LIMIT $perPage OFFSET $offset";

// Execute the query
$result = mysqli_query($conn, $query);

// Count total opportunities for pagination
$countQuery = "SELECT COUNT(*) as total FROM project";
if (!empty($search)) {
    $countQuery .= " AND (p_name LIKE '%$search%')";
}
$countResult = mysqli_query($conn, $countQuery);
$totalRows = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalRows / $perPage);
?>
<br><br>
<section id="search">
<nav class="navbar bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand">Search projects by name</a>
    <form class="d-flex" role="search" action="activities.php" method="GET">
      <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"  name="search" value="<?= htmlspecialchars($search) ?>">
      <button class="btn btn-outline-danger" type="submit">Search</button>
    </form>
  </div>
</nav>
</section>
<hr>
<section id="opportunities">
    <h2>Past Projects</h2>
    <div class="row"> 
    <?php
        if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $id = $row['p_id'];

    ?>
        <div class="col-md-4 mb-4">
            <img src="">
            <div class="card border-1" style="height: 300px;">
                <div class="card-body">
                    <h5 class="card-title"><?= $row['p_name'] ?></h5>
                    
                </div>
                <div class = "card-footer"><a href="activities_detailed.php?id=<?= $id?>" class="btn btn-outline-success">Read more</a></div>
            </div>
        </div>
    <?php
            }
        } else {
            echo "<p>No opportunities found.</p>";
        }
    ?>
    </div> 

    <!-- Pagination -->
    <div class="pagination">
        <?php
        for ($i = 1; $i <= $totalPages; $i++) {
            $activeClass = ($i == $page) ? 'active' : '';
            echo "<a href='opprtunities.php?page=$i&search=" . urlencode($search) . "' class='btn btn-primary $activeClass'>$i</a> ";
        }
        ?>
</div>
<br><br>
<?php 
include('include/footer.php');
include('include/script.php');
?>