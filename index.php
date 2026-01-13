<?php include 'data_zoo.php'; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>地理特工基地</title>
    <link href="https://cdn.bootcdn.net/ajax/libs/twitter-bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.bootcdn.net/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; display: flex; flex-direction: column; font-family: 'Segoe UI', sans-serif; }
        .content-wrapper { flex: 1; display: flex; align-items: center; justify-content: center; padding: 20px 0; }
        .book-card { transition: all 0.3s; cursor: pointer; border: none; border-radius: 20px; overflow: hidden; position: relative; }
        .book-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }
        .book-card:active { transform: scale(0.98); }
        .icon-box { font-size: 3.5rem; margin-bottom: 10px; }
        .status-badge { position: absolute; top: 15px; right: 15px; font-size: 0.8rem; }
        footer { padding: 20px; text-align: center; opacity: 0.6; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="content-wrapper">
        <div class="container text-center">
        <h1 class="display-4 fw-bold">🌏 地理乐 Geo_Fun </h1>
        <p class="lead mt-3">疯狂动物城 & 哪吒传奇 & 彼得兔 & 爱宠 & 功夫熊猫地理培训基地</p>
            <div class="row justify-content-center g-3">
                <?php foreach($books as $id => $book): ?>
                <div class="col-6 col-md-4 col-lg-3 animate__animated animate__fadeInUp">
                    <div class="card book-card h-100 p-3" onclick="location.href='chapter_map.php?bid=<?php echo $id; ?>'" style="background: white;">
                        <div class="card-body p-2">
                            <?php if($book['status'] == 'active'): ?>
                                <span class="badge bg-success rounded-pill status-badge"></span>
                            <?php else: ?>
                                <span class="badge bg-secondary rounded-pill status-badge">开发中</span>
                            <?php endif; ?>
                            <div class="icon-box animate__animated animate__pulse animate__infinite"><?php echo $book['icon']; ?></div>
                            <h5 class="fw-bold mb-2" style="color: <?php echo $book['color']; ?>"><?php echo $book['title']; ?></h5>
                            <p class="text-muted small mb-0 d-none d-sm-block"><?php echo $book['desc']; ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <footer>© 2026 地理乐 GeoFun  | 全平台适配</footer>
</body>
</html>