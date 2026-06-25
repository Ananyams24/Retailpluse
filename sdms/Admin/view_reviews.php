<?php
$pageTitle = "View Testimonials";
include("../conn.php");
include("includes/header.php");

// Fetch testimonials
$sql = "SELECT * FROM testimonials ORDER BY created_at ASC";
$result = mysqli_query($conn, $sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
   

<style>
    /* 3D Card Styling */
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        transform-style: preserve-3d;
        transition: all 0.5s ease;
        overflow: hidden;
        background: linear-gradient(145deg, #ffffff, #f8f9fa);
        perspective: 1000px;
    }
    
    .card:hover {
        transform: translateY(-10px) rotateX(3deg);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 20px;
        border-bottom: none;
        position: relative;
        overflow: hidden;
    }
    
    .card-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 70%);
        transform: rotate(30deg);
    }
    
    /* 3D Table Styling */
    .table {
        border-collapse: separate;
        border-spacing: 0 12px;
        margin: 0;
    }
    
    .table thead th {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border: none !important;
        color: #2c3e50;
        font-weight: 600;
        padding: 15px;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .table tbody tr {
        transition: all 0.3s ease;
        transform-style: preserve-3d;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border-radius: 10px;
        margin-bottom: 15px;
        background: white;
        position: relative;
    }
    
    .table tbody tr:hover {
        transform: scale(1.02) translateY(-5px) rotateY(2deg);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        z-index: 2;
    }
    
    .table td {
        padding: 15px;
        vertical-align: middle;
        border-top: none;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        position: relative;
    }
    
    .table td:first-child {
        border-radius: 10px 0 0 10px;
    }
    
    .table td:last-child {
        border-radius: 0 10px 10px 0;
    }
    
    /* Rating Stars */
    .rating-stars {
        font-size: 1.2rem;
        letter-spacing: 2px;
        color: #ffc107;
        text-shadow: 0 2px 5px rgba(255,193,7,0.3);
    }
    
    /* Make rating stars gold and visible */
table .rating-stars {
    font-size: 1.2rem;
    letter-spacing: 2px;
    color: #ffc107 !important;
    text-shadow: 0 2px 5px rgba(255,193,7,0.3);
} 

/* Filled stars (gold) */
.rating-stars .filled {
    color: #ffc107; /* gold */
}

/* Empty stars (black) */
.rating-stars .empty {
    color: #000; /* black */
}
    /* Empty State */
    .empty-state {
        transform-style: preserve-3d;
        perspective: 1000px;
        text-align: center;
        padding: 40px 0;
    }
    
    .empty-state i {
        font-size: 5rem;
        color: #667eea;
        opacity: 0.7;
        transform: rotateY(20deg);
        transition: all 1s ease;
        display: inline-block;
    }
    
    .empty-state:hover i {
        transform: rotateY(0deg) scale(1.1);
    }
    
    /* Floating Animation */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-8px); }
        100% { transform: translateY(0px); }
    }
    
    .floating {
        animation: float 4s ease-in-out infinite;
    }
    
    /* Message Cell */
    .message-cell {
        max-width: 300px;
        position: relative;
    }
    
    .message-cell::after {
        content: '';
        position: absolute;
        right: 0;
        top: 0;
        height: 100%;
        width: 20px;
        background: linear-gradient(90deg, rgba(255,255,255,0), rgba(255,255,255,1));
    }
    
    /* Responsive Table */
    @media (max-width: 768px) {
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table thead {
            display: none;
        }
        
        .table tbody tr {
            display: block;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: right;
            padding-left: 50%;
            position: relative;
            border-bottom: 1px solid #f1f1f1;
        }
        
        .table td::before {
            content: attr(data-label);
            position: absolute;
            left: 15px;
            width: 45%;
            padding-right: 15px;
            font-weight: bold;
            text-align: left;
        }
        
        .table td:first-child {
            border-radius: 10px 10px 0 0;
        }
        
        .table td:last-child {
            border-radius: 0 0 10px 10px;
            border-bottom: none;
        }
    }
</style>
</head>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

  

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">

      <div class="card floating">
        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-comments mr-2"></i>
            All Testimonials
          </h3>
          <div class="card-tools">
            <span class="badge badge-light"><?= mysqli_num_rows($result) ?> total</span>
          </div>
        </div>

        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Message</th>
                  <th>Rating</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                  <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                      <td data-label="ID"><?= $row['id'] ?></td>
                      <td data-label="Name"><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                      <td data-label="Email">
                        <?= $row['email'] ? htmlspecialchars($row['email']) : '<span class="text-muted">Not provided</span>' ?>
                      </td>
                      <td data-label="Message" class="message-cell">
                        <div style="max-height: 100px; overflow: hidden;">
                          <?= nl2br(htmlspecialchars($row['message'])) ?>
                        </div>
                      </td>
                      <td data-label="Rating" class="rating-stars">
                        <?php
                          echo str_repeat('<span class="filled">★</span>', $row['rating']);
                          echo str_repeat('<span class="empty">☆</span>', 5 - $row['rating']);
                        ?>
                      </td>
                      <td data-label="Date">
                        <?= date('M j, Y', strtotime($row['created_at'])) ?>
                        <small class="d-block text-muted"><?= date('g:i a', strtotime($row['created_at'])) ?></small>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="6" class="empty-state">
                      <i class="fas fa-comment-slash"></i>
                      <h4 class="mt-3">No testimonials yet</h4>
                      <p class="text-muted">Customer testimonials will appear here</p>
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="card-footer text-center"
          style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
          <div class="btn-group">
            <button class="btn btn-sm btn-outline-dark active">All</button>
            <button class="btn btn-sm btn-outline-warning"><i class="fas fa-star"></i> 5 Stars</button>
            <button class="btn btn-sm btn-outline-success"><i class="fas fa-star"></i> 4 Stars</button>
            <button class="btn btn-sm btn-outline-primary"><i class="fas fa-star"></i> 3 Stars</button>
            <button class="btn btn-sm btn-outline-info"><i class="fas fa-star"></i> 2 Stars</button>
            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-star"></i> 1 Star</button>
          </div>
        </div>
      </div>

  </div>
</section>
</div>
<!-- /.content-wrapper -->
<!-- /.content-wrapper -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Rating filter buttons
    const filterButtons = document.querySelectorAll('.card-footer .btn');
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            const filter = this.textContent.trim();
            const rows = document.querySelectorAll('.table tbody tr');

            rows.forEach(row => {
                if (filter === 'All') {
                    row.style.display = '';
                } else {
                    const rating = parseInt(filter);
                    const stars = row.querySelector('.rating-stars').textContent;
                    const starCount = (stars.match(/★/g) || []).length;
                    
                    if (starCount === rating) {
                        row.style.display = '';
                        row.style.animation = 'highlight 0.5s ease';
                        setTimeout(() => { row.style.animation = ''; }, 500);
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        });
    });
});
</script>


<?php include("includes/footer.php"); ?>