<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAAN Staff Portal - Homepage</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Navigation Header -->
    <nav id="navbar" class="navbar">
        <div class="nav-container">
            <div class="nav-left">
                <div class="logo">
                    <svg class="plane-icon animate-float" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>
                    </svg>
                    <span class="logo-text">FAAN Portal</span>
                </div>
            </div>
            <div class="nav-right">
                <button class="nav-btn" id="notificationBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                    </svg>
                </button>
                <div class="user-info">
                    <div class="user-avatar">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>
                    <span class="user-name">John Adebayo</span>
                </div>
                <button class="nav-btn" onclick="logout()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16,17 21,12 16,7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content animate-fade-in-up">
                <h1 class="hero-title">Welcome to FAAN Staff Portal</h1>
                <p class="hero-subtitle">Federal Airports Authority of Nigeria - Your gateway to efficient airport operations and management</p>
                <div class="user-role-badge">
                    Logged in as: <span class="role-text">Airport Operations Manager</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card animate-slide-in-right" style="animation-delay: 0s;">
                    <div class="stat-content">
                        <div class="stat-info">
                            <p class="stat-label">Active Flights</p>
                            <p class="stat-value">247</p>
                        </div>
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="stat-card animate-slide-in-right" style="animation-delay: 0.1s;">
                    <div class="stat-content">
                        <div class="stat-info">
                            <p class="stat-label">Staff Online</p>
                            <p class="stat-value">1,234</p>
                        </div>
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="stat-card animate-slide-in-right" style="animation-delay: 0.2s;">
                    <div class="stat-content">
                        <div class="stat-info">
                            <p class="stat-label">Security Alerts</p>
                            <p class="stat-value">3</p>
                        </div>
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="stat-card animate-slide-in-right" style="animation-delay: 0.3s;">
                    <div class="stat-content">
                        <div class="stat-info">
                            <p class="stat-label">Daily Operations</p>
                            <p class="stat-value">98%</p>
                        </div>
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 3v18h18"/>
                                <path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Actions -->
    <section class="actions-section">
        <div class="container">
            <h2 class="section-title">Quick Actions</h2>
            <div class="actions-grid">
                <div class="action-card animate-pulse-hover" style="animation-delay: 0s;">
                    <div class="action-icon bg-blue">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>
                        </svg>
                    </div>
                    <h3 class="action-title">Flight Operations</h3>
                    <p class="action-description">Monitor and manage flight schedules</p>
                </div>
                <div class="action-card animate-pulse-hover" style="animation-delay: 0.1s;">
                    <div class="action-icon bg-green">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <h3 class="action-title">Staff Management</h3>
                    <p class="action-description">View staff schedules and assignments</p>
                </div>
                <div class="action-card animate-pulse-hover" style="animation-delay: 0.2s;">
                    <div class="action-icon bg-red">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <h3 class="action-title">Security Center</h3>
                    <p class="action-description">Access security protocols and alerts</p>
                </div>
                <div class="action-card animate-pulse-hover" style="animation-delay: 0.3s;">
                    <div class="action-icon bg-purple">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 3v18h18"/>
                            <path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"/>
                        </svg>
                    </div>
                    <h3 class="action-title">Analytics Dashboard</h3>
                    <p class="action-description">View operational reports and metrics</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Activity -->
    <section class="activity-section">
        <div class="container">
            <h2 class="section-title">Recent Activity</h2>
            <div class="activity-card">
                <div class="activity-list">
                    <div class="activity-item animate-fade-in-up" style="animation-delay: 0s;">
                        <div class="activity-dot bg-green"></div>
                        <span class="activity-time">10:30 AM</span>
                        <span class="activity-text">Flight AA123 departed on schedule</span>
                    </div>
                    <div class="activity-item animate-fade-in-up" style="animation-delay: 0.1s;">
                        <div class="activity-dot bg-blue"></div>
                        <span class="activity-time">10:15 AM</span>
                        <span class="activity-text">Security checkpoint 2 maintenance completed</span>
                    </div>
                    <div class="activity-item animate-fade-in-up" style="animation-delay: 0.2s;">
                        <div class="activity-dot bg-green"></div>
                        <span class="activity-time">09:45 AM</span>
                        <span class="activity-text">New staff member onboarded - Sarah Johnson</span>
                    </div>
                    <div class="activity-item animate-fade-in-up" style="animation-delay: 0.3s;">
                        <div class="activity-dot bg-yellow"></div>
                        <span class="activity-time">09:30 AM</span>
                        <span class="activity-text">Weather alert: Light rain expected at 2 PM</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p class="footer-text">© 2024 Federal Airports Authority of Nigeria. All rights reserved.</p>
                <p class="footer-subtext">Ensuring safe and efficient airport operations across Nigeria</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
