@extends("layouts.layout")

@section("title", "Dashboard Page")

@section("content")

<style>
    /* Dashboard Welcome Section */
h2 {
    color: #2c3e50;
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 20px;
    padding: 25px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    background-clip: text;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: slideInLeft 0.6s ease-out;
    line-height: 1.4;
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Dashboard Paragraph */
p {
    color: #555;
    font-size: 16px;
    line-height: 1.8;
    margin-bottom: 20px;
    padding: 20px 25px;
    background-color: #f8f9fa;
    border-left: 4px solid #667eea;
    border-radius: 6px;
    animation: fadeInUp 0.7s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Dashboard Container Styling */
.body-content .container {
    position: relative;
}

/* Optional: Add a welcome card style */
.dashboard-welcome {
    background: white;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    margin-bottom: 30px;
}

.dashboard-welcome h2 {
    padding: 0;
    margin-bottom: 15px;
}

.dashboard-welcome p {
    padding: 0;
    background: none;
    border: none;
    margin-bottom: 0;
}

/* User Name Highlight */
h2::first-line {
    font-size: 28px;
}

/* Alternative Style: Card-based Welcome Section */
.welcome-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    margin-bottom: 30px;
    animation: scaleIn 0.5s ease-out;
}

@keyframes scaleIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.welcome-card h2 {
    color: white;
    -webkit-text-fill-color: white;
    background: none;
    padding: 0;
    margin-bottom: 15px;
    font-size: 28px;
}

.welcome-card p {
    color: rgba(255, 255, 255, 0.95);
    background: rgba(255, 255, 255, 0.1);
    border-left: 4px solid white;
    padding: 15px 20px;
    border-radius: 8px;
    margin: 0;
}

/* Info Box Style */
.info-box {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.info-item {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
    border-top: 4px solid #667eea;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.info-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
}

.info-item h3 {
    color: #667eea;
    font-size: 20px;
    margin-bottom: 10px;
}

.info-item p {
    color: #666;
    font-size: 14px;
    padding: 0;
    background: none;
    border: none;
    margin: 0;
}

/* Responsive Design */
@media (max-width: 768px) {
    h2 {
        font-size: 24px;
        padding: 20px;
    }

    p {
        font-size: 15px;
        padding: 15px 20px;
    }

    .dashboard-welcome {
        padding: 25px;
    }

    .welcome-card {
        padding: 30px 20px;
    }

    .welcome-card h2 {
        font-size: 22px;
    }

    .info-box {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .info-item {
        padding: 20px;
    }
}

@media (max-width: 480px) {
    h2 {
        font-size: 20px;
        padding: 15px;
        line-height: 1.3;
    }

    p {
        font-size: 14px;
        padding: 12px 15px;
    }

    .dashboard-welcome {
        padding: 20px 15px;
        border-radius: 8px;
    }

    .welcome-card {
        padding: 25px 15px;
        border-radius: 10px;
    }

    .welcome-card h2 {
        font-size: 19px;
    }
}

/* Loading Animation for Dashboard */
@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.7;
    }
}

.loading {
    animation: pulse 1.5s ease-in-out infinite;
}

/* Optional: Add icon support */
.welcome-icon {
    display: inline-block;
    margin-right: 10px;
    font-size: 32px;
    vertical-align: middle;
}

/* Optional: Status Badge */
.status-badge {
    display: inline-block;
    padding: 5px 15px;
    background-color: #28a745;
    color: white;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    margin-left: 10px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
</style>

<h2> This is  '{{ auth()->user()->role }}' user </h2>
<h2>Hi "{{ auth()->user()->fname }} {{ auth()->user()->lname }}", Welcome to the Dashboard</h2>
<p>This is the body content of your dashboard. You can add your own content here.</p>

@endsection
