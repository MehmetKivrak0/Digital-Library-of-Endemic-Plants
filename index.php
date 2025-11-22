<?php
require_once 'config.php';
require_once 'auth/session.php';

$current_user = getCurrentUser();

// Get all countries
$conn = getDBConnection();
$stmt = $conn->query("SELECT * FROM countries ORDER BY name ASC");
$countries = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library - Endemic Plants</title>
    <link rel="stylesheet" href="assets/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
    <div class="container">
        <header class="header">
            <!-- Top Navigation Bar -->
            <div class="header-nav">
                <!-- Search Bar - Left Side -->
                <div class="header-search-container">
                    <div class="header-search-box">
                        <svg class="header-search-icon" width="18" height="18" viewBox="0 0 20 20" fill="none">
                            <path d="M9 17A8 8 0 1 0 9 1a8 8 0 0 0 0 16zM19 19l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <input type="text" 
                               id="globalSearch" 
                               class="header-search-input" 
                               placeholder="Search countries or plants..."
                               autocomplete="off">
                        <button class="header-search-clear" id="clearSearch" style="display: none;">
                            <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                                <path d="M12 4L4 12M4 4l8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Search Results Dropdown -->
                    <div class="header-search-results" id="searchResults" style="display: none;">
                        <div class="search-results-content" id="searchResultsContent">
                            <!-- Results will be dynamically inserted here -->
                        </div>
                    </div>
                </div>
                
                <!-- User Menu - Right Side -->
                <div class="header-user-menu">
                    <?php if (isLoggedIn()): ?>
                        <?php if ($current_user['picture']): ?>
                            <img src="<?php echo htmlspecialchars($current_user['picture']); ?>" 
                                 alt="<?php echo htmlspecialchars($current_user['name']); ?>"
                                 class="user-avatar">
                        <?php endif; ?>
                        <span class="user-name">
                            <?php echo htmlspecialchars($current_user['name']); ?>
                            <?php if (isAdmin()): ?>
                                <span class="admin-badge">👑 Admin</span>
                            <?php endif; ?>
                        </span>
                        <a href="auth/logout.php" class="logout-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>
                            </svg>
                            Logout
                        </a>
                    <?php else: ?>
                        <a href="auth/login.php" class="login-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/>
                            </svg>
                            Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Header Content -->
            <div class="logo">🌿</div>
            <h1>Digital Library of Endemic Plants</h1>
            <p class="subtitle">Discover unique plant species from around the world</p>
        </header>

        <main class="main-content">
            <?php if (isAdmin()): ?>
                <div class="admin-panel">
                    <div class="admin-panel-content">
                        <div class="admin-panel-text">
                            <h3>👑 Admin Panel</h3>
                            <p>View and manage all plants across all countries</p>
                        </div>
                        <a href="admin/admin_plants.php" class="btn btn-admin">
                            📊 View All Plants
                        </a>
                    </div>
                </div>
            <?php endif; ?>
            
            <h2>Select a Country</h2>
            <div class="countries-grid">
                <?php foreach ($countries as $country): ?>
                    <a href="country.php?id=<?php echo $country['id']; ?>" class="country-card">
                        <div class="country-flag"><?php echo $country['flag_emoji']; ?></div>
                        <h3><?php echo htmlspecialchars($country['name']); ?></h3>
                        <p class="country-code"><?php echo htmlspecialchars($country['code']); ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </main>

        <footer class="footer">
            <p>&copy; 2025 Digital Library Project | Erasmus+ Program</p>
        </footer>
    </div>
    
    <script>
        // Global Search Functionality
        const searchInput = document.getElementById('globalSearch');
        const searchResults = document.getElementById('searchResults');
        const searchResultsContent = document.getElementById('searchResultsContent');
        const clearButton = document.getElementById('clearSearch');
        let searchTimeout;

        // Show/hide clear button
        searchInput.addEventListener('input', function() {
            clearButton.style.display = this.value.length > 0 ? 'block' : 'none';
            
            // Debounce search
            clearTimeout(searchTimeout);
            
            if (this.value.length === 0) {
                searchResults.style.display = 'none';
                return;
            }
            
            if (this.value.length < 1) {
                searchResults.style.display = 'none';
                return;
            }
            
            searchTimeout = setTimeout(() => {
                performSearch(this.value);
            }, 300);
        });

        // Clear search
        clearButton.addEventListener('click', function() {
            searchInput.value = '';
            searchInput.focus();
            clearButton.style.display = 'none';
            searchResults.style.display = 'none';
        });

        // Perform search via AJAX
        function performSearch(query) {
            fetch(`search.php?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    displayResults(data);
                })
                .catch(error => {
                    console.error('Search error:', error);
                });
        }

        // Display search results
        function displayResults(data) {
            if (data.countries.length === 0 && data.plants.length === 0) {
                searchResultsContent.innerHTML = `
                    <div class="search-empty">
                        <span class="search-empty-icon">🔍</span>
                        <p>No results found for "<strong>${escapeHtml(data.query)}</strong>"</p>
                    </div>
                `;
                searchResults.style.display = 'block';
                return;
            }

            let html = '';

            // Display countries
            if (data.countries.length > 0) {
                html += '<div class="search-section">';
                html += '<div class="search-section-title">🌍 Countries</div>';
                data.countries.forEach(country => {
                    html += `
                        <a href="country.php?id=${country.id}" class="search-item">
                            <span class="search-item-icon">${country.flag_emoji}</span>
                            <div class="search-item-content">
                                <div class="search-item-title">${highlightMatch(country.name, data.query)}</div>
                                <div class="search-item-subtitle">${country.code}</div>
                            </div>
                        </a>
                    `;
                });
                html += '</div>';
            }

            // Display plants
            if (data.plants.length > 0) {
                html += '<div class="search-section">';
                html += '<div class="search-section-title">🌿 Plants</div>';
                data.plants.forEach(plant => {
                    html += `
                        <a href="country.php?id=${plant.country_id}" class="search-item">
                            ${plant.image_path ? 
                                `<img src="uploads/${plant.image_path}" class="search-item-image" alt="${escapeHtml(plant.name)}">` :
                                '<span class="search-item-icon">🌱</span>'
                            }
                            <div class="search-item-content">
                                <div class="search-item-title">${highlightMatch(plant.name, data.query)}</div>
                                <div class="search-item-subtitle">
                                    ${plant.scientific_name ? `<em>${highlightMatch(plant.scientific_name, data.query)}</em> • ` : ''}
                                    ${plant.flag_emoji} ${plant.country_name}
                                </div>
                            </div>
                        </a>
                    `;
                });
                html += '</div>';
            }

            searchResultsContent.innerHTML = html;
            searchResults.style.display = 'block';
        }

        // Highlight matching text
        function highlightMatch(text, query) {
            if (!query) return escapeHtml(text);
            const regex = new RegExp(`(${escapeRegex(query)})`, 'gi');
            return escapeHtml(text).replace(regex, '<mark>$1</mark>');
        }

        // Escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Escape regex special characters
        function escapeRegex(text) {
            return text.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        // Close search results when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.style.display = 'none';
            }
        });

        // Keyboard navigation
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                searchResults.style.display = 'none';
                searchInput.blur();
            }
        });
    </script>
</body>
</html>

