<?php 
include 'data_zoo.php'; 
$bid = $_GET['bid'] ?? 'b1';

if ($bid == 'b2') { $current_projects = $research_projects_b2; $theme_color = '#d35400'; $title_prefix = '🔥 必修二'; }
elseif ($bid == 'xb1') { $current_projects = $research_projects_xb1; $theme_color = '#27ae60'; $title_prefix = '🐶 选必一'; }
elseif ($bid == 'xb2') { $current_projects = $research_projects_xb2; $theme_color = '#9b59b6'; $title_prefix = '🐰 选必二'; }
elseif ($bid == 'xb3') { $current_projects = $research_projects_xb3; $theme_color = '#e74c3c'; $title_prefix = '🐼 选必三'; }
else { $current_projects = $research_projects_b1; $theme_color = '#3498db'; $title_prefix = '🌍 必修一'; }
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>问题研究 - <?php echo $title_prefix; ?></title>
    <link href="https://cdn.bootcdn.net/ajax/libs/twitter-bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.bootcdn.net/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; padding-bottom: 60px; }
        .header-section { 
            background: linear-gradient(135deg, <?php echo $theme_color; ?> 0%, #2c3e50 100%); 
            color: white; padding: 20px; border-radius: 0 0 25px 25px; margin-bottom: 30px; 
        }
        .nav-scroller { overflow-x: auto; white-space: nowrap; margin-bottom: 15px; -webkit-overflow-scrolling: touch; }
        .nav-scroller a { color: rgba(255,255,255,0.8); text-decoration: none; margin-right: 10px; border: 1px solid rgba(255,255,255,0.3); padding: 4px 10px; border-radius: 15px; display: inline-block; font-size: 0.85rem; }
        .nav-scroller a.active { background: white; color: <?php echo $theme_color; ?>; font-weight: bold; }
        
        .project-card { border: none; border-radius: 15px; margin-bottom: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .accordion-button { background-color: white; color: #2c3e50; font-weight: bold; font-size: 1rem; padding: 15px; border-radius: 15px !important; }
        .accordion-button:not(.collapsed) { background-color: #f8f9fa; color: <?php echo $theme_color; ?>; box-shadow: none; }
        .accordion-button:focus { box-shadow: none; }
        .content-box { background: #fff; padding: 20px; border-top: 2px solid <?php echo $theme_color; ?>; }
        .label-tag { display: inline-block; padding: 3px 10px; border-radius: 15px; font-size: 0.8rem; font-weight: bold; margin-bottom: 8px; background: #e9ecef; color: #495057; }
    </style>
</head>
<body>
    <div class="header-section animate__animated animate__fadeInDown">
        <div class="nav-scroller">
            <a href="project_research.php?bid=b1" class="<?php echo $bid=='b1'?'active':''; ?>">必1</a>
            <a href="project_research.php?bid=b2" class="<?php echo $bid=='b2'?'active':''; ?>">必2</a>
            <a href="project_research.php?bid=xb1" class="<?php echo $bid=='xb1'?'active':''; ?>">选1</a>
            <a href="project_research.php?bid=xb2" class="<?php echo $bid=='xb2'?'active':''; ?>">选2</a>
            <a href="project_research.php?bid=xb3" class="<?php echo $bid=='xb3'?'active':''; ?>">选3</a>
        </div>
        <h2 class="fw-bold mb-1"><?php echo $title_prefix; ?> 问题研究</h2>
        <p class="opacity-75 small mb-0">深度探究 · 拓展思维</p>
    </div>
    
    <div class="container" style="max-width: 900px;">
        <div class="accordion" id="projectAccordion">
            <?php foreach($current_projects as $index => $proj): ?>
            <div class="accordion-item project-card animate__animated animate__fadeInUp" style="animation-delay: <?php echo $index * 0.05; ?>s;">
                <h2 class="accordion-header" id="heading<?php echo $index; ?>">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $index; ?>">
                        <span class="me-3 fs-3"><?php echo $proj['icon']; ?></span>
                        <?php echo $proj['title']; ?>
                    </button>
                </h2>
                <div id="collapse<?php echo $index; ?>" class="accordion-collapse collapse" data-bs-parent="#projectAccordion">
                    <div class="accordion-body content-box">
                        <div class="mb-3">
                            <span class="label-tag">💡 核心观点</span>
                            <div class="text-secondary small mt-1"><?php echo $proj['points']; ?></div>
                        </div>
                        <div>
                            <span class="label-tag">📈 价值</span>
                            <div class="text-secondary small mt-1"><?php echo $proj['value']; ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-secondary rounded-pill px-4 mx-2 btn-sm">🏠 首页</a>
            <a href="chapter_map.php?bid=<?php echo $bid; ?>" class="btn btn-primary rounded-pill px-4 mx-2 btn-sm shadow" style="background:<?php echo $theme_color; ?>;border:none;">🗺️ 地图</a>
        </div>
    </div>
    <script src="https://cdn.bootcdn.net/ajax/libs/twitter-bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
    <script>
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            const openIdx = urlParams.get('open');
            if (openIdx !== null) {
                const target = document.getElementById('collapse' + openIdx);
                const btn = document.querySelector(`button[data-bs-target="#collapse${openIdx}"]`);
                if (target && btn) {
                    target.classList.add('show');
                    btn.classList.remove('collapsed');
                    btn.setAttribute('aria-expanded', 'true');
                    setTimeout(() => btn.scrollIntoView({ behavior: 'smooth', block: 'center' }), 300);
                }
            }
        };
    </script>
</body>
</html>