<?php
include("conn.php");
$basePath = "/sdms";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<h2>Invalid blog ID.</h2>"; exit;
}
$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM blogs WHERE id = ? AND status = 'published'");
$stmt->bind_param("i", $id); 
$stmt->execute();
$blog = $stmt->get_result()->fetch_assoc();

if (!$blog) { echo "<h2>Blog not found.</h2>"; exit; }

$moreStmt = $conn->prepare("SELECT id, title, image, content FROM blogs WHERE status = 'published' AND id != ? ORDER BY created_at DESC LIMIT 12");
$moreStmt->bind_param("i", $id); 
$moreStmt->execute();
$moreBlogs = $moreStmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Hero background style (fallback if no image)
$heroImage = !empty($blog['image']) ? ($basePath . "/uploads/blogs/" . htmlspecialchars($blog['image'])) : null;
$heroStyle = $heroImage
  ? "background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)), url('{$heroImage}') center/cover no-repeat;"
  : "background: linear-gradient(135deg, rgba(30,136,229,0.8), rgba(20,20,20,0.85));";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title><?= htmlspecialchars($blog['title']) ?> - Blog</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;600;700&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    :root{
      --brand:#1e88e5;
      --text:#2b2b2b;
      --muted:#6b7280;
      --card:#fafafa;
      --ring:#e5e7eb;
      --shadow:0 8px 30px rgba(0,0,0,0.08);
      --shadow-lg:0 14px 40px rgba(0,0,0,0.15);
    }
    *{box-sizing:border-box}
  body {
  background: linear-gradient(120deg, #b3c866ff, #928dab);
}





    /* Floating Back button (pill) */
    .back-btn{
      position:fixed;
      top:20px; left:20px;
      background:#ffffff;
      border:1px solid var(--ring);
      padding:10px 18px;
      border-radius:999px;
      font-size:.95rem;
      font-weight:600;
      text-decoration:none;
      color:#2b2b2b;
      box-shadow:0 4px 12px rgba(0,0,0,0.08);
      z-index:1000;
      transition:.25s ease;
    }
    .back-btn:hover{ background:var(--brand); color:#fff; border-color:var(--brand); }

    /* Hero Section */
    .hero-header{
      height:70vh;
      display:flex;
      justify-content:center;
      align-items:center;
      text-align:center;
      color:#fff;
      padding:0 20px;
      <?= $heroStyle ?>
    }
    .hero-inner{
      max-width:980px;
      width:100%;
    }
    .hero-title{
      font-size:clamp(1.9rem, 4vw, 3.2rem);
      font-weight:700;
      line-height:1.2;
      margin:0 0 12px 0;
      text-shadow:0 10px 30px rgba(0,0,0,0.35);
    }
    .hero-meta{
      font-size:.98rem;
      opacity:.9;
    }

    /* Content card */
    .content{
      max-width:1560px;
      margin:-60px auto 80px;
      background:var(--card);
      padding:42px 34px;
      border-radius:20px;
      box-shadow:var(--shadow);
      border:1px solid var(--ring);
      
    }
    .content p{
      margin-bottom:1.1rem;
      font-size:1.08rem;
      line-height:1.85;
      color:#444;
    }
    .content img{
      max-width:100%;
      height:auto;
      border-radius:12px;
      display:block;
      margin:18px auto;
      box-shadow:0 6px 18px rgba(0,0,0,0.09);
    }
    .content h2,.content h3,.content h4{
      color:#111; margin:1.6rem 0 .8rem;
    }
    .content blockquote{
      padding:16px 22px;
      margin:24px 0;
      border-left:5px solid var(--brand);
      background:#f3f8ff;
      font-style:italic;
      color:#333;
      border-radius:12px;
    }
    .content ul, .content ol{
      margin:0 0 1.1rem 1.2rem;
      line-height:1.85;
    }

    /* More Blogs (carousel-like scroller) */
    .carousel-section{
      max-width:1180px;
      margin:0 auto 100px;
      padding:0 20px;
      position:relative;
    }
    .carousel-section h3{
      text-align:center;
      font-size:1.9rem;
      font-weight:700;
      margin-bottom:32px;
    }
    .carousel-wrapper{
      display:flex;
      overflow-x:auto;
      gap:20px;
      scroll-behavior:smooth;
      padding:10px 2px 10px 2px;
    }
    .carousel-wrapper::-webkit-scrollbar{ display:none; }
    .carousel-card{
      flex:0 0 auto;
      width:280px;
      background:#fff;
      border-radius:16px;
      box-shadow:var(--shadow);
      border:1px solid var(--ring);
      overflow:hidden;
      transition:transform .25s ease, box-shadow .25s ease;
    }
    .carousel-card:hover{
      transform:translateY(-6px);
      box-shadow:var(--shadow-lg);
    }
    .carousel-card img{
      width:100%;
      height:180px;
      object-fit:cover;
      display:block;
    }
    .carousel-card .card-body{
      padding:16px;
    }
    .carousel-card .card-title{
      font-size:1.02rem;
      font-weight:600;
      margin:0 0 8px;
      color:#222;
      display:-webkit-box;
      -webkit-line-clamp:2;
      -webkit-box-orient:vertical;
      overflow:hidden;
    }
    .carousel-card .card-text{
      font-size:.92rem;
      color:var(--muted);
      display:-webkit-box;
      -webkit-line-clamp:3;
      -webkit-box-orient:vertical;
      overflow:hidden;
      min-height:60px;
    }
    .carousel-card a{
      margin-top:10px;
      display:inline-block;
      font-weight:600;
      color:var(--brand);
      font-size:.92rem;
      text-decoration:none;
    }
    .carousel-card a:hover{ text-decoration:underline; }

    .carousel-btn{
      position:absolute;
      top:50%;
      transform:translateY(-50%);
      z-index:10;
      font-size:1.6rem;
      color:var(--brand);
      background:#fff;
      border:1px solid var(--ring);
      border-radius:50%;
      width:44px; height:44px;
      text-align:center; line-height:42px;
      cursor:pointer;
      box-shadow:0 4px 10px rgba(0,0,0,0.12);
      transition:.25s ease;
    }
    .carousel-btn:hover{ background:var(--brand); color:#fff; border-color:var(--brand); }
    .carousel-left{ left:8px; }
    .carousel-right{ right:8px; }

    @media (max-width: 768px){
      .content{ padding:28px 20px; margin:-40px 12px 70px; }
      .carousel-card{ width:240px; }
      .carousel-left,.carousel-right{ display:none; }
    }
  </style>
</head>
<body>

  <!-- Back to Blog List -->
  <a href="index.php" class="back-btn">← Back</a>

  <!-- Hero -->
  <header class="hero-header">
    <div class="hero-inner">
      <h1 class="hero-title"><?= htmlspecialchars($blog['title']) ?></h1>
      <div class="hero-meta">Published on <?= date("F j, Y", strtotime($blog['created_at'])) ?></div>
    </div>
  </header>
<br><br>
  <!-- Blog Content -->
  <main class="content">
    <?= nl2br($blog['content']) ?>
  </main>

  <!-- More Blogs -->
  <?php if (!empty($moreBlogs)): ?>
  <section class="carousel-section">
    <h3>More Blogs You May Like</h3>

    <button class="carousel-btn carousel-left" id="scrollLeft" aria-label="Scroll left">&#8249;</button>
    <button class="carousel-btn carousel-right" id="scrollRight" aria-label="Scroll right">&#8250;</button>

    <div class="carousel-wrapper" id="blogCarousel">
      <?php foreach ($moreBlogs as $mb): ?>
        <article class="carousel-card">
          <?php if (!empty($mb['image'])): ?>
            <img src="<?= $basePath ?>/uploads/blogs/<?= htmlspecialchars($mb['image']) ?>" alt="<?= htmlspecialchars($mb['title']) ?>">
          <?php endif; ?>
          <div class="card-body">
            <h4 class="card-title"><?= htmlspecialchars($mb['title']) ?></h4>
            <p class="card-text"><?= htmlspecialchars(mb_substr(strip_tags($mb['content']), 0, 110)) ?>...</p>
            <a href="blog.php?id=<?= intval($mb['id']) ?>">Read More →</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <script>
    const scroller = document.getElementById('blogCarousel');
    const leftBtn = document.getElementById('scrollLeft');
    const rightBtn = document.getElementById('scrollRight');
    if (scroller && leftBtn && rightBtn) {
      const scrollAmount = 320;
      leftBtn.addEventListener('click', () => scroller.scrollBy({ left: -scrollAmount, behavior: 'smooth' }));
      rightBtn.addEventListener('click', () => scroller.scrollBy({ left: scrollAmount, behavior: 'smooth' }));
    }
  </script>
</body>
</html>
