<?php
$pageTitle = "All Shop Owners"; // <--- Set Page Title here

include("includes/header.php");
include("../conn.php");

// Fetch all shop owners (approved, pending, rejected)
$all_owners_query = "SELECT id, owner_name, shop_name, email, phone_number, address, status FROM shop_owners";
$all_owners_result = $conn->query($all_owners_query);
?>

<style>
    /* 3D Card Styling */
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transform-style: preserve-3d;
        transition: all 0.5s ease;
        overflow: hidden;
        background: linear-gradient(145deg, #ffffff, #f8f9fa);
    }
    
    .card:hover {
        transform: translateY(-5px) rotateX(2deg);
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    }
    
    .card-header {
        background: linear-gradient(135deg, #7d7981ff 0%, #2575fc 100%);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 15px 20px;
        border-bottom: none;
    }
    
    /* 3D Table Styling */
    .table {
        border-collapse: separate;
        border-spacing: 0 10px;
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
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border-radius: 10px;
        margin-bottom: 10px;
        background: white;
    }
    
    .table tbody tr:hover {
        transform: scale(1.01) translateY(-3px) rotateY(1deg);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        z-index: 2;
    }
    
    .table td {
        padding: 15px;
        vertical-align: middle;
        border-top: none;
        border-bottom: 1px solid #f1f1f1;
        position: relative;
    }
    
    .table td:first-child {
        border-radius: 10px 0 0 10px;
    }
    
    .table td:last-child {
        border-radius: 0 10px 10px 0;
    }
    
    /* Badge Styling */
    .badge {
        padding: 8px 12px;
        font-weight: 500;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        font-size: 0.7rem;
        border-radius: 50px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .badge:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    
    .bg-success {
        background: linear-gradient(135deg, #2ecc71, #27ae60);
    }
    
    .bg-warning {
        background: linear-gradient(135deg, #f39c12, #e67e22);
    }
    
    .bg-danger {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
    }
    
    /* Floating Animation */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-5px); }
        100% { transform: translateY(0px); }
    }
    
    .floating {
        animation: float 3s ease-in-out infinite;
    }
    
    /* Search Box Styling */
    .search-box {
        background: white;
        border-radius: 50px;
        padding: 8px 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .search-box:focus-within {
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        transform: translateY(-2px);
    }
    
    /* Status Filter Buttons */
    .status-filter .btn {
        border-radius: 50px;
        margin: 0 5px;
        padding: 8px 20px;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .status-filter .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    /* Empty State */
    .empty-state {
        transform-style: preserve-3d;
        perspective: 1000px;
    }
    
    .empty-state i {
        font-size: 5rem;
        color: #6c757d;
        opacity: 0.5;
        transform: rotateY(20deg);
        transition: all 1s ease;
    }
    
    .empty-state:hover i {
        transform: rotateY(0deg);
    }
</style>

<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">

            <!-- All Shop Owners -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card floating">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-store mr-2"></i>
                                All Shop Owners
                            </h3>
                            <div class="card-tools">
                                <div class="input-group input-group-sm search-box">
                                    <input type="text" class="form-control" placeholder="Search..." id="searchInput">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Owner Name</th>
                                            <th>Shop Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Address</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="allOwnersTable">
                                        <?php
                                        if ($all_owners_result->num_rows > 0) {
                                            $counter = 1;
                                            while ($row = $all_owners_result->fetch_assoc()) {
                                                echo "<tr>";
                                                echo "<td>" . $counter++ . ".</td>";
                                                echo "<td>" . htmlspecialchars($row['owner_name']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['shop_name']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                                                echo "<td><span class='badge " . 
                                                    ($row['status'] == 'approved' ? 'bg-success' : 
                                                    ($row['status'] == 'rejected' ? 'bg-danger' : 'bg-warning')) . "'>" . 
                                                    htmlspecialchars($row['status']) . "</span></td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo '<tr class="empty-state">
                                                <td colspan="7" class="text-center py-5">
                                                    <div>
                                                        <i class="fas fa-store-slash"></i>
                                                        <h4 class="mt-3">No shop owners found</h4>
                                                        <p class="text-muted">When new shop owners register, they will appear here</p>
                                                    </div>
                                                </td>
                                            </tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <div class="card-footer status-filter text-center">
                            <button class="btn btn-outline-primary active">All</button>
                            <button class="btn btn-outline-success">Approved</button>
                            <button class="btn btn-outline-warning">Pending</button>
                            <button class="btn btn-outline-danger">Rejected</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('#allOwnersTable tr');
    
    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        
        rows.forEach(row => {
            const rowText = row.textContent.toLowerCase();
            if (rowText.includes(searchTerm)) {
                row.style.display = '';
                // Add animation
                row.style.animation = 'highlight 0.5s ease';
                setTimeout(() => {
                    row.style.animation = '';
                }, 500);
            } else {
                row.style.display = 'none';
            }
        });
    });
    
    // Status filter buttons
    const filterButtons = document.querySelectorAll('.status-filter .btn');
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            const status = this.textContent.trim().toLowerCase();
            
            rows.forEach(row => {
                if (status === 'all') {
                    row.style.display = '';
                } else {
                    const rowStatus = row.querySelector('td:last-child span').textContent.toLowerCase();
                    if (rowStatus === status) {
                        row.style.display = '';
                        // Add animation
                        row.style.animation = 'highlight 0.5s ease';
                        setTimeout(() => {
                            row.style.animation = '';
                        }, 500);
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        });
    });
    
    // Add hover effects to table rows
    rows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.01) translateY(-3px) rotateY(1deg)';
            this.style.boxShadow = '0 8px 20px rgba(0,0,0,0.1)';
            this.style.zIndex = '2';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '0 4px 10px rgba(0,0,0,0.05)';
            this.style.zIndex = '';
        });
    });
    
    // Add animation for empty state
    const emptyState = document.querySelector('.empty-state i');
    if (emptyState) {
        setInterval(() => {
            emptyState.style.transform = `rotateY(${Math.random() * 40 - 20}deg)`;
        }, 3000);
    }
});

// Add highlight animation
const style = document.createElement('style');
style.textContent = `
    @keyframes highlight {
        0% { background-color: rgba(106, 17, 203, 0.1); }
        100% { background-color: transparent; }
    }
`;
document.head.appendChild(style);
</script>

<?php
include("includes/footer.php");
?>