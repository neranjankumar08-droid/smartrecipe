<?php
session_start();


// include DB
include "../backend/db.php";

// Ensure comments table exists (avoid fatal error when table missing)
$create_tbl_sql = "CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dish_name VARCHAR(255) NOT NULL,
    comment_text TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($create_tbl_sql);

// Fetch comments
$comments = $conn->query(
    "SELECT id, dish_name, comment_text, created_at FROM comments ORDER BY created_at DESC"
);
if ($comments === false) {
    $comments = null; // handle gracefully in template
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Comments</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap');
        :root{--accent-1:#e17055;--accent-2:#fdcb6e;--card:#ffffff;--muted:#6b6b6b}
        html,body{height:100%;}
        body{font-family:Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; margin:0; background: radial-gradient(600px 300px at 10% 10%, rgba(253,203,110,0.06), transparent 12%), radial-gradient(500px 250px at 90% 90%, rgba(225,112,85,0.04), transparent 10%); padding:28px}

        /* Hero header like project screenshot */
        .hero{width:100%;max-width:1180px;margin:0 auto 22px;background:linear-gradient(90deg,var(--accent-1),var(--accent-2));padding:34px;border-radius:14px;color:#fff;box-shadow:0 24px 60px rgba(225,112,85,0.08);position:relative}
        .hero-inner{max-width:980px;margin:0 auto;text-align:center}
        .hero-title{font-weight:800;font-size:44px;line-height:1.05;margin:0;color:#fff;text-shadow:0 6px 18px rgba(225,112,85,0.18)}
        .hero-accent{height:6px;width:140px;margin:12px auto 18px;border-radius:6px;background:linear-gradient(90deg,rgba(255,255,255,0.2),rgba(255,255,255,0.06))}
        .hero-nav{display:flex;justify-content:center;gap:22px;margin-top:6px}
        .hero-nav a{color:rgba(255,255,255,0.95);text-decoration:none;font-weight:600;padding:8px 6px;border-radius:6px;transition:opacity .15s ease}
        .hero-nav a:hover{opacity:0.9}
        .hero-cta{position:absolute;right:36px;top:30px;padding:10px 14px;border-radius:10px;background:linear-gradient(90deg,rgba(255,255,255,0.14),rgba(255,255,255,0.06));color:#fff;font-weight:700}

        .container{max-width:760px;margin:0 auto;background:linear-gradient(180deg, rgba(255,255,255,0.98), rgba(250,250,253,0.98));padding:22px;border-radius:16px;box-shadow:0 18px 40px rgba(225,112,85,0.06);border:1px solid rgba(255,255,255,0.6);position:relative;overflow:hidden}
        .container::before{content:'📝';position:absolute;right:18px;top:-18px;font-size:60px;opacity:0.08;transform:rotate(-12deg);pointer-events:none}

        h2{margin:0 0 12px;color:var(--accent-1);font-size:22px}

        .tabs{display:flex;gap:8px;margin-bottom:18px}
        .tab{padding:10px 14px;border-radius:12px;border:1px solid rgba(0,0,0,0.06);background:#fff;cursor:pointer;font-weight:600;color:var(--muted);transition:all .18s ease}
        .tab.active{background:linear-gradient(90deg,var(--accent-1),var(--accent-2));color:#fff;box-shadow:0 10px 28px rgba(225,112,85,0.08);border-color:transparent}

        .form-row{margin-bottom:14px}
        label{display:block;margin-bottom:6px;font-weight:700;color:#444}
        input[type=text], textarea{width:100%;padding:12px;border:1px solid rgba(0,0,0,0.06);border-radius:12px;background:#fbfbfb;font-size:15px;transition:box-shadow .15s ease}
        input:focus, textarea:focus{outline:none;box-shadow:0 8px 24px rgba(225,112,85,0.06)}

        button{padding:11px 16px;border-radius:12px;border:none;background:linear-gradient(90deg,var(--accent-1),var(--accent-2));color:#fff;font-weight:700;cursor:pointer;box-shadow:0 12px 30px rgba(225,112,85,0.12)}

        .comments-list{margin-top:20px}
        /* Instagram/Facebook-like comment item */
        .comments-list{margin-top:20px}
        .comment-item{display:flex;gap:12px;padding:12px;border-radius:12px;background:#fff;border:1px solid rgba(0,0,0,0.04);margin-bottom:12px;align-items:flex-start}
        .comment-avatar{width:44px;height:44px;border-radius:50%;background:linear-gradient(90deg,var(--accent-1),var(--accent-2));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;flex-shrink:0}
        .comment-content{flex:1}
        .comment-header{display:flex;align-items:center;gap:8px;margin-bottom:6px}
        .comment-author{font-weight:700;color:#222}
        .comment-time{color:var(--muted);font-size:13px}
        .comment-text{margin:0 0 8px;color:#333;line-height:1.35}
        .comment-actions{display:flex;gap:10px;align-items:center}
        .action-btn{border:none;background:transparent;color:var(--muted);cursor:pointer;padding:6px 8px;border-radius:8px;font-weight:600}
        .action-btn:hover{background:rgba(0,0,0,0.03);color:var(--accent-1)}
        .like-count{color:var(--muted);font-size:13px}
        .reply-box{margin-top:8px;display:flex;gap:8px}
        .reply-box input{flex:1;padding:8px;border-radius:10px;border:1px solid rgba(0,0,0,0.06);font-size:14px}
        .reply-box button{padding:8px 10px;border-radius:10px}
        .muted{color:var(--muted);font-size:13px}

        .success{color:green;margin-bottom:12px;font-weight:700}

        @media (max-width:640px){
            .header{flex-direction:column;align-items:flex-start;gap:8px}
            .container{padding:16px}
            h2{font-size:20px}
        }
    </style>
</head>
<body>


<div class="hero">
    <div class="hero-inner">
        <h1 class="hero-title">Smart Recipe Explore</h1>
        <div class="hero-accent"></div>
        <nav class="hero-nav">
            <a href="home.php">Home</a>
            <a href="history.php">Historys</a>
            <a href="favourite.php">Favourite</a>
           
            <a href="contact.php">Contact Us</a>
            
            <a href="review.php">review&rating</a>
            <a href="comment.php">Comments</a>
        </nav>
    </div>
    
</div>

<div class="container">
    <h2>Comments</h2>

    <?php if (isset($_SESSION['comment_success'])): ?>
        <div class="success"><?php echo $_SESSION['comment_success']; unset($_SESSION['comment_success']); ?></div>
    <?php endif; ?>

    <div class="tabs">
        <div id="tab-write" class="tab active">Comment Here</div>
        <div id="tab-list" class="tab">Comments</div>
    </div>

    <div id="panel-write">
        <form method="post" action="save_comment.php">
            <div class="form-row">
                <label>Enter dish name</label>
                <input type="text" name="dish_name" placeholder="Dish name" required />
            </div>
            <div class="form-row">
                <label>Comment your opinion</label>
                <textarea name="comment_text" rows="4" placeholder="Write your comment..." required></textarea>
            </div>
            <button type="submit">Submit</button>
        </form>
    </div>

    <div id="panel-list" style="display:none">
        <div class="comments-list">
            <?php if ($comments && $comments->num_rows > 0): ?>
                <?php while($row = $comments->fetch_assoc()): ?>
                    <div class="comment-item" data-id="<?php echo (int)$row['id']; ?>">
                        <div class="comment-avatar"><?php echo strtoupper(substr(htmlspecialchars($row['dish_name']),0,1)); ?></div>
                        <div class="comment-content">
                            <div class="comment-header">
                                <div class="comment-author"><?php echo htmlspecialchars($row['dish_name']); ?></div>
                                <div class="comment-time muted"><?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?></div>
                            </div>
                            <div class="comment-text"><?php echo nl2br(htmlspecialchars($row['comment_text'])); ?></div>
                            <div class="comment-actions">
                                <button class="action-btn like-btn" data-liked="false">Like</button>
                                <button class="action-btn reply-btn">Reply</button>
                                <div class="like-count" aria-hidden="true">0 likes</div>
                            </div>
                            <div class="reply-box" style="display:none">
                                <input type="text" placeholder="Write a reply..." />
                                <button>Send</button>
                            </div>
                            <div class="replies" style="margin-top:10px"></div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No comments yet.</p>
            <?php endif; ?>
        </div>
    </div>

</div>

<script>
    const tabWrite = document.getElementById('tab-write');
    const tabList = document.getElementById('tab-list');
    const panelWrite = document.getElementById('panel-write');
    const panelList = document.getElementById('panel-list');

    tabWrite.addEventListener('click', ()=>{
        tabWrite.classList.add('active');
        tabList.classList.remove('active');
        panelWrite.style.display = '';
        panelList.style.display = 'none';
    });
    tabList.addEventListener('click', ()=>{
        tabList.classList.add('active');
        tabWrite.classList.remove('active');
        panelList.style.display = '';
        panelWrite.style.display = 'none';
    });

    // Like and Reply interactions (client-side only)
    document.querySelector('.comments-list')?.addEventListener('click', function(e){
        const likeBtn = e.target.closest('.like-btn');
        const replyBtn = e.target.closest('.reply-btn');
        if (likeBtn){
            const item = likeBtn.closest('.comment-item');
            const likeCountEl = item.querySelector('.like-count');
            const liked = likeBtn.getAttribute('data-liked') === 'true';
            likeBtn.setAttribute('data-liked', liked ? 'false' : 'true');
            likeBtn.textContent = liked ? 'Like' : 'Liked';
            // simple client-side increment (no backend)
            let current = parseInt(likeCountEl.dataset.count || '0', 10);
            current = liked ? Math.max(0, current-1) : current+1;
            likeCountEl.dataset.count = current;
            likeCountEl.textContent = current + (current === 1 ? ' like' : ' likes');
        }
        if (replyBtn){
            const item = replyBtn.closest('.comment-item');
            const box = item.querySelector('.reply-box');
            box.style.display = box.style.display === 'none' ? 'flex' : 'none';
        }
    });

    // Handle clicking Send inside reply-box (delegated)
    document.querySelector('.comments-list')?.addEventListener('click', function(e){
        const sendBtn = e.target.closest('.reply-box button');
        if (!sendBtn) return;
        const box = sendBtn.closest('.reply-box');
        const input = box.querySelector('input');
        const text = input.value.trim();
        if (!text) return;
        const item = sendBtn.closest('.comment-item');
        const commentId = item.getAttribute('data-id');

        // optimistic UI: disable button while sending
        sendBtn.disabled = true;
        sendBtn.textContent = 'Sending...';

        fetch('save_reply.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ comment_id: commentId, reply_text: text })
        }).then(r => r.json()).then(data => {
            if (data && data.success && data.reply){
                const repliesEl = item.querySelector('.replies');
                const replyEl = document.createElement('div');
                replyEl.className = 'comment-reply';
                replyEl.style.padding = '8px 12px';
                replyEl.style.marginTop = '8px';
                replyEl.style.borderRadius = '10px';
                replyEl.style.background = '#fbfbfb';
                replyEl.innerHTML = '<strong class="comment-author">You</strong> <span class="comment-time muted"> ' +
                    (new Date(data.reply.created_at)).toLocaleString() + '</span><div class="comment-text">' +
                    escapeHtml(data.reply.reply_text).replace(/\n/g,'<br>') + '</div>';
                repliesEl.appendChild(replyEl);
                input.value = '';
                box.style.display = 'none';
            } else {
                alert('Could not save reply');
            }
        }).catch(()=>{
            alert('Network error');
        }).finally(()=>{
            sendBtn.disabled = false;
            sendBtn.textContent = 'Send';
        });
    });

    // small helper to escape HTML
    function escapeHtml(s){
        return String(s).replace(/[&<>\"']/g, function(c){
            return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[c];
        });
    }
</script>

</body>
</html>
