// MovieHub Interactive JavaScript Controller
document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initLiveSearch();
    initServerSwitcher();
    initTrailerModal();
    initFavoritesToggle();
});

// Dark / Light Theme Handler
function initThemeToggle() {
    const btn = document.getElementById('themeToggleBtn');
    if (!btn) return;

    const currentTheme = localStorage.getItem('moviehub_theme') || 'dark';
    document.documentElement.setAttribute('data-theme', currentTheme);
    updateThemeIcon(btn, currentTheme);

    btn.addEventListener('click', () => {
        const theme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('moviehub_theme', theme);
        updateThemeIcon(btn, theme);
    });
}

function updateThemeIcon(btn, theme) {
    btn.innerHTML = theme === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
}

// Live Search Autosuggest
function initLiveSearch() {
    const input = document.getElementById('searchInput');
    const container = document.getElementById('searchSuggestions');
    if (!input || !container) return;

    let debounceTimer;

    input.addEventListener('input', (e) => {
        clearTimeout(debounceTimer);
        const query = e.target.value.trim();

        if (query.length < 2) {
            container.style.display = 'none';
            container.innerHTML = '';
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(`${window.location.origin}/api/search.php?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.length > 0) {
                        container.innerHTML = data.map(item => `
                            <a href="${window.location.origin}/index.php?page=movie&slug=${item.slug}" class="suggestion-item">
                                <img src="${item.poster || 'assets/images/default-poster.jpg'}" alt="${item.title}">
                                <div>
                                    <div style="font-weight:600; color:var(--text-bright); font-size:0.9rem;">${item.title}</div>
                                    <div style="font-size:0.75rem; color:var(--text-muted);">${item.year || ''} • ${item.quality || 'HD'} • ⭐ ${item.rating || 'N/A'}</div>
                                </div>
                            </a>
                        `).join('');
                        container.style.display = 'block';
                    } else {
                        container.innerHTML = '<div style="padding:1rem; text-align:center; color:var(--text-muted);">No movies found</div>';
                        container.style.display = 'block';
                    }
                })
                .catch(() => {
                    container.style.display = 'none';
                });
        }, 300);
    });

    document.addEventListener('click', (e) => {
        if (!input.contains(e.target) && !container.contains(e.target)) {
            container.style.display = 'none';
        }
    });
}

// Video Server Selector
function initServerSwitcher() {
    const buttons = document.querySelectorAll('.server-btn');
    const iframe = document.getElementById('videoPlayerIframe');
    if (!buttons.length || !iframe) return;

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const embedUrl = btn.getAttribute('data-url');
            if (embedUrl) {
                iframe.src = embedUrl;
            }
        });
    });
}

// Modal Trailer Lightbox
function initTrailerModal() {
    const trigger = document.getElementById('openTrailerBtn');
    const modal = document.getElementById('trailerModal');
    const closeBtn = document.getElementById('closeTrailerBtn');
    const iframe = document.getElementById('trailerIframe');

    if (!trigger || !modal || !iframe) return;

    trigger.addEventListener('click', () => {
        const trailerUrl = trigger.getAttribute('data-trailer');
        if (trailerUrl) {
            iframe.src = trailerUrl;
            modal.style.display = 'flex';
        }
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            iframe.src = '';
            modal.style.display = 'none';
        });
    }

    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            iframe.src = '';
            modal.style.display = 'none';
        }
    });
}

// Dynamic AJAX Favorite Toggle
function initFavoritesToggle() {
    const btn = document.getElementById('favoriteToggleBtn');
    if (!btn) return;

    btn.addEventListener('click', () => {
        const movieId = btn.getAttribute('data-id');
        if (!movieId) return;

        fetch(`${window.location.origin}/api/favorites.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `movie_id=${encodeURIComponent(movieId)}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                if (data.is_favorite) {
                    btn.classList.add('active');
                    btn.innerHTML = '<i class="fas fa-heart" style="color:var(--accent);"></i> In Favorites';
                } else {
                    btn.classList.remove('active');
                    btn.innerHTML = '<i class="far fa-heart"></i> Add to Favorites';
                }
            } else if (data.message) {
                alert(data.message);
            }
        });
    });
}
