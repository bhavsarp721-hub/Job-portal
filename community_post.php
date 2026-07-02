<?php
include("db.php");
include("header.php");

// Fetch community posts
$sql = "SELECT p.*, u.name, u.role 
        FROM posts p 
        JOIN users u ON p.user_id = u.id 
        ORDER BY p.created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Community Posts</title>

    <style>
        /* ===== RESET ===== */
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body{
            background:#f4f6f8;
            color:#1f2937;
        }

        /* ===== CONTAINER ===== */
        .community-container{
            max-width:900px;
            margin:40px auto;
            padding:0 20px;
        }

        .community-title{
            font-size:28px;
            font-weight:700;
            color:#0a66c2;
        }

        .community-subtitle{
            color:#6b7280;
            margin:10px 0 25px;
        }

        /* ===== CREATE POST ===== */
        .create-post-box{
            text-align:right;
            margin-bottom:25px;
        }

        .create-post-btn{
            background:linear-gradient(135deg,#0a66c2,#004182);
            color:#fff;
            padding:10px 18px;
            border-radius:8px;
            font-weight:600;
            text-decoration:none;
        }

        /* ===== POST CARD ===== */
        .post-card{
            background:#fff;
            border-radius:12px;
            padding:20px;
            margin-bottom:20px;
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
        }

        .post-header{
            display:flex;
            align-items:center;
            gap:15px;
        }

        .avatar{
            width:45px;
            height:45px;
            background:#0a66c2;
            color:#fff;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:20px;
            font-weight:bold;
        }

        .post-header h4{
            margin:0;
            font-size:16px;
        }

        .role-tag{
            display:inline-block;
            font-size:11px;
            padding:3px 8px;
            border-radius:12px;
            margin-top:3px;
        }

        .job_seeker{
            background:#e0f2fe;
            color:#0369a1;
        }

        .recruiter{
            background:#dcfce7;
            color:#166534;
        }

        .post-content{
            margin-top:15px;
            font-size:15px;
            line-height:1.6;
        }

        .post-footer{
            margin-top:15px;
            font-size:12px;
            color:#6b7280;
            text-align:right;
        }

        .no-posts{
            background:#fff;
            padding:40px;
            border-radius:12px;
            text-align:center;
            color:#6b7280;
        }
    </style>
</head>

<body>

<div class="community-container">

    <h2 class="community-title">Community Feed</h2>
   

    

    <?php if(mysqli_num_rows($result) > 0){ ?>
        <?php while($post = mysqli_fetch_assoc($result)){ ?>
            <div class="post-card">

                <div class="post-header">
                    <div class="avatar">
                        <?php echo strtoupper(substr($post['name'],0,1)); ?>
                    </div>
                    <div>
                        <h4><?php echo htmlspecialchars($post['name']); ?></h4>
                        <span class="role-tag <?php echo $post['role']; ?>">
                            <?php echo ucfirst($post['role']); ?>
                        </span>
                    </div>
                </div>

                <div class="post-content">
                    <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                </div>

                <div class="post-footer">
                    <?php echo date("d M Y", strtotime($post['created_at'])); ?>
                </div>

            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="no-posts">No community posts yet.</div>
    <?php } ?>

</div>

<?php include("footer.php"); ?>
</body>
</html>
