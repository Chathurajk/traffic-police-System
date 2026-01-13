<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';

// Check if user is logged in and is a user
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: ../login.php');
    exit();
}

// Fetch all notices
$query = "SELECT * FROM notices ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// Include header
include '../header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traffic Notices - User Dashboard</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --primary-color: #0a1e3c;
            --secondary-color: #1a3b6d;
            --accent-color: #2d5ba9;
            --text-light: #ffffff;
            --text-dark: #333333;
            --success-color: #00c853;
            --warning-color: #ffd600;
            --danger-color: #d50000;
            --transition: all 0.3s ease;
            --border-radius: 15px;
            --card-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            --gradient-dark: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            --gradient-light: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
        }

        body {
            background: var(--primary-color);
            color: var(--text-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .notices-container {
            padding: 2rem;
            margin-top: 60px;
            min-height: 100vh;
            background: var(--primary-color);
            position: relative;
            overflow: hidden;
        }

        .notices-container::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: url('../images/pattern.png');
            opacity: 0.03;
            pointer-events: none;
        }

        .notices-header {
            background: var(--gradient-light);
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-bottom: 2rem;
            color: var(--text-light);
            position: relative;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notices-header h2 {
            margin: 0;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .notices-header h2 i {
            font-size: 2rem;
            color: var(--accent-color);
        }

        .filter-container {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .filter-button {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-light);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 0.5rem 1.2rem;
            border-radius: 30px;
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .filter-button:hover, .filter-button.active {
            background: var(--accent-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(45, 91, 169, 0.3);
        }

        .filter-button i {
            font-size: 1.1rem;
        }

        .notices-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
        }

        .notice-card {
            background: rgba(255, 255, 255, 0.03);
            border-radius: var(--border-radius);
            overflow: hidden;
            transition: var(--transition);
            box-shadow: var(--card-shadow);
            border: 1px solid rgba(255, 255, 255, 0.1);
            height: 100%;
            display: flex;
            flex-direction: column;
            backdrop-filter: blur(10px);
        }

        .notice-card:hover {
            transform: translateY(-5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.05);
        }

        .notice-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
        }

        .notice-title {
            font-size: 1.3rem;
            margin: 0 0 0.5rem 0;
            color: var(--text-light);
            font-weight: 600;
        }

        .notice-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .notice-date {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .notice-category {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .notice-category.regulation {
            background: rgba(24, 144, 255, 0.1);
            color: #1890ff;
            border: 1px solid rgba(24, 144, 255, 0.3);
        }

        .notice-category.penalty {
            background: rgba(250, 140, 22, 0.1);
            color: #fa8c16;
            border: 1px solid rgba(250, 140, 22, 0.3);
        }

        .notice-category.announcement {
            background: rgba(82, 196, 26, 0.1);
            color: #52c41a;
            border: 1px solid rgba(82, 196, 26, 0.3);
        }

        .notice-content {
            padding: 1.5rem;
            flex-grow: 1;
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
            position: relative;
            overflow: hidden;
            max-height: 200px;
        }

        .notice-content::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background: linear-gradient(transparent, var(--primary-color));
            pointer-events: none;
        }

        .notice-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .read-more {
            color: var(--accent-color);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
            background: none;
            border: none;
            cursor: pointer;
        }

        .read-more:hover {
            transform: translateX(5px);
        }

        .notice-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 30, 60, 0.9);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
            padding: 2rem;
        }

        .notice-modal.active {
            display: flex;
        }

        .modal-content {
            background: var(--primary-color);
            border-radius: var(--border-radius);
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: var(--card-shadow);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: modalIn 0.3s ease;
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .modal-title {
            margin: 0;
            font-size: 1.8rem;
            color: var(--text-light);
            font-weight: 600;
            flex: 1;
            padding-right: 2rem;
        }

        .modal-close {
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.8rem;
            cursor: pointer;
            transition: var(--transition);
            padding: 0.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close:hover {
            color: var(--text-light);
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(90deg);
        }

        .modal-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        .modal-body {
            padding: 2rem 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.8;
        }

        .modal-footer {
            padding: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .empty-notices {
            text-align: center;
            padding: 3rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .empty-notices i {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
            color: var(--accent-color);
        }

        .empty-notices h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .important-notice {
            background: rgba(255, 217, 102, 0.1);
            border-left: 4px solid var(--warning-color);
            padding: 1rem 1.5rem;
            margin-top: 1rem;
            border-radius: var(--border-radius);
            font-style: italic;
            color: rgba(255, 255, 255, 0.9);
        }

        @media (max-width: 768px) {
            .notices-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .filter-container {
                overflow-x: auto;
                padding-bottom: 0.5rem;
                width: 100%;
            }

            .notices-grid {
                grid-template-columns: 1fr;
            }

            .notice-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>
</head>
<body>

<div class="notices-container">
    <div class="notices-header">
        <h2><i class='bx bxs-bell'></i> Traffic Notices</h2>
        <div class="filter-container">
            <button class="filter-button active" data-category="all"><i class='bx bx-list-ul'></i> All</button>
            <button class="filter-button" data-category="regulation"><i class='bx bxs-traffic'></i> Regulations</button>
            <button class="filter-button" data-category="penalty"><i class='bx bxs-error'></i> Penalties</button>
            <button class="filter-button" data-category="announcement"><i class='bx bxs-megaphone'></i> Announcements</button>
        </div>
    </div>

    <div class="important-notice">
        <p><strong>Important:</strong> All traffic violators are required to comply with regulations and pay fines promptly to avoid additional penalties. Stay informed about the latest traffic rules and regulations through these notices.</p>
    </div>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="notices-grid">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="notice-card" data-category="<?php echo htmlspecialchars($row['category']); ?>">
                    <div class="notice-header">
                        <h3 class="notice-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                        <div class="notice-meta">
                            <div class="notice-date">
                                <i class='bx bx-calendar'></i>
                                <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                            </div>
                            <span class="notice-category <?php echo htmlspecialchars($row['category']); ?>">
                                <?php echo ucfirst(htmlspecialchars($row['category'])); ?>
                            </span>
                        </div>
                    </div>
                    <div class="notice-content">
                        <?php echo substr(strip_tags($row['content']), 0, 300) . '...'; ?>
                    </div>
                    <div class="notice-footer">
                        <button class="read-more" onclick="showNoticeDetails(<?php echo $row['id']; ?>)">
                            Read Full Notice <i class='bx bx-right-arrow-alt'></i>
                        </button>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="empty-notices">
            <i class='bx bx-calendar-x'></i>
            <h3>No notices available</h3>
            <p>There are currently no traffic notices to display. Check back later for updates.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Notice Details Modal -->
<div class="notice-modal" id="noticeModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title" id="modalTitle"></h2>
            <button class="modal-close" onclick="closeModal()">
                <i class='bx bx-x'></i>
            </button>
        </div>
        <div class="modal-meta">
            <div class="notice-date" id="modalDate"></div>
            <span class="notice-category" id="modalCategory"></span>
        </div>
        <div class="modal-body" id="modalContent"></div>
        <div class="modal-footer">
            <button class="filter-button" onclick="closeModal()">
                <i class='bx bx-x'></i> Close
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filter functionality
        const filterButtons = document.querySelectorAll('.filter-button');
        const noticeCards = document.querySelectorAll('.notice-card');

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                const category = this.getAttribute('data-category');
                
                // Update active button
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
                // Filter cards
                noticeCards.forEach(card => {
                    if (category === 'all' || card.getAttribute('data-category') === category) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Close modal when clicking outside
        const modal = document.getElementById('noticeModal');
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('active')) {
                closeModal();
            }
        });
    });

    // Show notice details in modal
    function showNoticeDetails(noticeId) {
        fetch(`../admin/get-notice.php?id=${noticeId}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('modalTitle').textContent = data.title;
                document.getElementById('modalDate').innerHTML = `<i class='bx bx-calendar'></i> ${data.created_at}`;
                
                const categoryEl = document.getElementById('modalCategory');
                categoryEl.textContent = data.category.charAt(0).toUpperCase() + data.category.slice(1);
                categoryEl.className = `notice-category ${data.category}`;
                
                document.getElementById('modalContent').innerHTML = data.content;
                document.getElementById('noticeModal').classList.add('active');
            })
            .catch(error => {
                console.error('Error fetching notice details:', error);
            });
    }

    // Close modal
    function closeModal() {
        document.getElementById('noticeModal').classList.remove('active');
    }
</script>

</body>
</html> 