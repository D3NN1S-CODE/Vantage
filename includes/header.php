<?php
require_once 'config/db.php';

// Fetch unread notifications for the admin (using a global or specific logic)
$stmt = $pdo->query("SELECT n.*, c.first_name, c.last_name 
                    FROM notifications n 
                    JOIN customers c ON n.customer_id = c.id 
                    WHERE n.is_read = FALSE 
                    ORDER BY n.created_at DESC");
$unread_notifs = $stmt->fetchAll();
$unread_count = count($unread_notifs);

// If mark_read request comes via AJAX
if (isset($_GET['mark_read'])) {
    $pdo->query("UPDATE notifications SET is_read = TRUE");
    exit;
}
?>

<header class="main-header">
    <div class="header-user-info" style="display: flex; align-items: center; gap: 2.5rem;">
        
        <!-- Notification Bell System -->
        <div class="notification-container" style="position: relative; cursor: pointer;" id="notif-trigger">
            <div id="bell-icon" onclick="toggleNotifications()" style="display: flex; align-items: center; transition: 0.2s;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 22C13.1 22 14 21.1 14 20H10C10 21.1 10.9 22 12 22ZM18 16V11C18 7.93 16.37 5.36 13.5 4.68V4C13.5 3.17 12.83 2.5 12 2.5C11.17 2.5 10.5 3.17 10.5 4V4.68C7.64 5.36 6 7.92 6 11V16L4 18V19H20V18L18 16Z" fill="var(--primary-blue)"/>
                </svg>
                <?php if ($unread_count > 0): ?>
                    <span id="notif-badge" style="position: absolute; top: -5px; right: -5px; background-color: var(--danger-red); color: white; border-radius: 50%; width: 18px; height: 18px; font-size: 0.7rem; display: flex; justify-content: center; align-items: center; border: 2.5px solid white; font-weight: 800;">
                        <?php echo $unread_count; ?>
                    </span>
                <?php endif; ?>
            </div>
            
            <div id="notif-dropdown" class="notif-dropdown" style="display: none; position: absolute; top: 50px; right: -10px; width: 340px; background: white; box-shadow: 0 15px 40px rgba(0,0,0,0.12); border-radius: 20px; border: 1px solid #f0f0f0; overflow: hidden; z-index: 2000;">
                <div class="notif-header" style="padding: 1.5rem; border-bottom: 1px solid #f0f0f0; font-weight: 800; font-size: 1rem; display: flex; justify-content: space-between; align-items: center;">
                    Notifications
                    <?php if ($unread_count > 0): ?>
                        <span style="font-size: 0.75rem; color: var(--primary-blue); font-weight: 600; cursor: pointer;" onclick="markAllAsRead()">Mark all as read</span>
                    <?php endif; ?>
                </div>
                <div class="notif-list" id="notif-list" style="max-height: 400px; overflow-y: auto;">
                    <?php if ($unread_count > 0): ?>
                        <?php foreach ($unread_notifs as $n): ?>
                            <div class="notif-item" style="padding: 1.5rem; border-bottom: 1px solid #f9f9f9; transition: 0.2s;">
                                <p style="margin: 0; font-size: 0.9rem; font-weight: 700; color: var(--primary-black);"><?php echo htmlspecialchars($n['title']); ?></p>
                                <p style="margin: 0.4rem 0 0; font-size: 0.8rem; color: var(--text-grey); line-height: 1.4;"><?php echo htmlspecialchars($n['message']); ?></p>
                                <p style="margin: 0.6rem 0 0; font-size: 0.7rem; color: #ccc; font-weight: 600;"><?php echo date('M d, h:i A', strtotime($n['created_at'])); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="padding: 3rem 1.5rem; text-align: center; color: var(--text-grey); font-size: 0.9rem;">
                            No new notifications
                        </div>
                    <?php endif; ?>
                </div>
                <div class="notif-footer" style="padding: 1.25rem; text-align: center; border-top: 1px solid #f0f0f0; background: #fafafa;">
                    <a href="history.php" style="color: var(--primary-black); text-decoration: none; font-size: 0.85rem; font-weight: 700;">View full history</a>
                </div>
            </div>
        </div>

        <div class="user-profile" style="display: flex; align-items: center; gap: 1.25rem; padding: 0.6rem 0.6rem 0.6rem 1.5rem; border-radius: 50px; background: var(--primary-grey); border: 1px solid #eee;">
            <div class="greeting" style="font-size: 0.9rem; font-weight: 600; color: var(--text-grey);">
                Hello, <span style="color: var(--primary-black); font-weight: 800;"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
            </div>
            <div style="width: 40px; height: 40px; border-radius: 50%; background: #fff; overflow: hidden; border: 2.5px solid white; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['admin_name']); ?>&background=1D4ED8&color=fff&bold=true" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</header>

<style>
.notif-item:hover { background-color: #fbfbfb; }
.notif-list::-webkit-scrollbar { width: 6px; }
.notif-list::-webkit-scrollbar-thumb { background: #eee; border-radius: 10px; }
</style>

<script>
function toggleNotifications() {
    const dropdown = document.getElementById('notif-dropdown');
    const isVisible = dropdown.style.display === 'block';
    dropdown.style.display = isVisible ? 'none' : 'block';
}

function markAllAsRead() {
    fetch('includes/header.php?mark_read=1')
        .then(() => {
            const badge = document.getElementById('notif-badge');
            if (badge) badge.remove();
            document.getElementById('notif-list').innerHTML = `
                <div style="padding: 3rem 1.5rem; text-align: center; color: var(--text-grey); font-size: 0.9rem;">
                    No new notifications
                </div>`;
        });
}

window.onclick = function(event) {
    if (!event.target.closest('#notif-trigger')) {
        const dropdown = document.getElementById('notif-dropdown');
        if (dropdown) dropdown.style.display = 'none';
    }
}

// Search Suggestion Logic
document.addEventListener('DOMContentLoaded', () => {
    const searchInputs = document.querySelectorAll('.search-input');
    
    searchInputs.forEach(input => {
        const suggestionBox = input.nextElementSibling;
        const type = input.dataset.type;
        let debounceTimer;

        input.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            const query = input.value.trim();

            if (query.length < 2) {
                suggestionBox.style.display = 'none';
                return;
            }

            debounceTimer = setTimeout(() => {
                fetch(`api/search_suggest.php?q=${encodeURIComponent(query)}&type=${type}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.length > 0) {
                            suggestionBox.innerHTML = data.map(item => `
                                <div class="suggestion-item" data-id="${encodeURIComponent(String(item.id ?? ''))}" data-value="${encodeURIComponent(item.value)}" data-url="${encodeURIComponent(item.url || '')}" onclick="selectSuggestion(this)">
                                    <span class="suggestion-title">${item.title}</span>
                                    <span class="suggestion-subtitle">${item.subtitle}</span>
                                </div>
                            `).join('');
                            suggestionBox.style.display = 'block';
                        } else {
                            suggestionBox.style.display = 'none';
                        }
                    });
            }, 300);
        });

        // Close suggestions when clicking outside
        document.addEventListener('click', (e) => {
            if (!input.contains(e.target) && !suggestionBox.contains(e.target)) {
                suggestionBox.style.display = 'none';
            }
        });
    });
});

function selectSuggestion(el) {
    const url = decodeURIComponent(el.dataset.url || '');
    if (url) {
        window.location.href = url;
        return;
    }

    const value = decodeURIComponent(el.dataset.value || '');
    const input = el.closest('.search-box').querySelector('.search-input');
    input.value = value;

    const pickTarget = input.dataset.pickTarget;
    if (pickTarget) {
        const targetEl = document.querySelector(pickTarget);
        if (targetEl) {
            targetEl.value = decodeURIComponent(el.dataset.id || '');
        }
        const suggestionBox = input.nextElementSibling;
        if (suggestionBox) suggestionBox.style.display = 'none';
        return;
    }

    input.form.submit();
}
</script>
