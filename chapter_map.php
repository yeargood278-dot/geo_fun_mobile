<?php include 'data_zoo.php'; 
$bid = $_GET['bid'] ?? 'b1';
if ($bid == 'b2') $current_mindmap = $b2_mindmap;
elseif ($bid == 'xb1') $current_mindmap = $xb1_mindmap;
elseif ($bid == 'xb2') $current_mindmap = $xb2_mindmap;
elseif ($bid == 'xb3') $current_mindmap = $xb3_mindmap;
else $current_mindmap = $b1_mindmap;
$current_title = $books[$bid]['title'];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"> 
    <title>作战地图 - <?php echo $current_title; ?></title>
    <link href="https://cdn.bootcdn.net/ajax/libs/twitter-bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.bootcdn.net/ajax/libs/mermaid/10.9.0/mermaid.min.js"></script>
    <style>
        body { background: #f8f9fa; height: 100vh; display: flex; flex-direction: column; overflow: hidden; }
        .navbar { z-index: 10; flex-shrink: 0; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .map-viewport { flex: 1; overflow: auto; display: flex; justify-content: center; padding: 20px; background-image: radial-gradient(#dee2e6 1px, transparent 1px); background-size: 20px 20px; -webkit-overflow-scrolling: touch; }
        .nav-btn-group { display: flex; overflow-x: auto; white-space: nowrap; -webkit-overflow-scrolling: touch; padding-bottom: 2px; }
        .nav-btn-group a { margin-left: 5px; flex-shrink: 0; }
        /* 隐藏滚动条 */
        .nav-btn-group::-webkit-scrollbar { display: none; }
    </style>
</head>
<body>
    <nav class="navbar navbar-light bg-white px-2 justify-content-between">
        <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill me-2">🏠</a>
        <span class="navbar-brand fw-bold fs-6 text-truncate" style="max-width: 120px;"><?php echo $current_title; ?></span>
        <div class="nav-btn-group">
            <a href="chapter_map.php?bid=b1" class="btn btn-sm btn-outline-primary rounded-pill">必1</a>
            <a href="chapter_map.php?bid=b2" class="btn btn-sm btn-outline-warning rounded-pill">必2</a>
            <a href="chapter_map.php?bid=xb1" class="btn btn-sm btn-outline-success rounded-pill">选1</a>
            <a href="chapter_map.php?bid=xb2" class="btn btn-sm btn-outline-secondary rounded-pill" style="color:#9b59b6;border-color:#9b59b6;">选2</a>
            <a href="chapter_map.php?bid=xb3" class="btn btn-sm btn-outline-danger rounded-pill">选3</a>
        </div>
    </nav>
    <div class="map-viewport">
        <div class="mermaid">
            <?php echo $current_mindmap; ?>
        </div>
    </div>
    <script>
        mermaid.initialize({ 
            startOnLoad: true, 
            theme: 'base', 
            securityLevel: 'loose',
            flowchart: { useMaxWidth: false, htmlLabels: true, curve: 'basis' } 
        });
    </script>
</body>
</html>
