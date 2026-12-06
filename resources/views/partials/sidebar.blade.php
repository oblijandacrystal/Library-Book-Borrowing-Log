<aside class="sidebar" id="sidebar">

    <div class="sidebar-header">
        <div class="sidebar-brand">
            <span class="brand-icon">📚</span>
            <span class="brand-name">LIBRARY LOG</span>
        </div>

        <button type="button" class="sidebar-toggle" id="sidebarToggle">
            ☰
        </button>
    </div>

    <nav class="sidebar-nav">

        <p class="sidebar-label">MAIN MENU</p>

        <a href="{{ route('books.index') }}"
           class="sidebar-link {{ request()->routeIs('books.index') ? 'active' : '' }}">
            <span class="nav-icon">📖</span>
            <span class="nav-text">Book List</span>
        </a>

        <a href="{{ route('books.create') }}"
           class="sidebar-link {{ request()->routeIs('books.create') ? 'active' : '' }}">
            <span class="nav-icon">➕</span>
            <span class="nav-text">Add Book</span>
        </a>

        <a href="{{ route('borrowings.index') }}"
           class="sidebar-link {{ request()->routeIs('borrowings.index') ? 'active' : '' }}">
            <span class="nav-icon">📋</span>
            <span class="nav-text">Borrowing Logs</span>
        </a>

    </nav>

    <div class="sidebar-footer">
        <span class="footer-text">LIBRARY MANAGEMENT SYSTEM</span>
    </div>

</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>