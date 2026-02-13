<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M.M.K Bicycle Services Platform</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --accent: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4cc9f0;
            --warning: #ffd166;
            --danger: #ef476f;
            --gray: #adb5bd;
        }

        body {
            background-color: #f5f7ff;
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Header */
        header {
            background-color: var(--secondary);
            color: #fff;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from { transform: translateY(-100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        header h2 {
            font-size: 1.5rem;
            transition: transform 0.3s;
        }

        header h2:hover {
            transform: scale(1.05);
        }

        /* Nav - large screens */
        nav {
            display: flex;
            gap: 15px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 5px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        nav a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        nav a:hover::before {
            left: 100%;
        }

        nav a:hover {
            background-color: var(--primary);
            border-radius: 20px;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        /* Hamburger - small screens */
        .hamburger {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .hamburger:hover {
            transform: scale(1.1);
        }

        /* Slide nav */
        .side-nav {
            height: 100%;
            width: 0;
            position: fixed;
            top: 0;
            right: 0;
            background-color: var(--primary);
            overflow-x: hidden;
            transition: 0.3s;
            padding-top: 60px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            box-shadow: -5px 0 15px rgba(0,0,0,0.1);
        }

        .side-nav a {
            padding: 15px 25px;
            text-decoration: none;
            color: #fff;
            font-size: 18px;
            transition: background 0.3s, transform 0.3s;
            opacity: 0;
            transform: translateX(20px);
        }

        .side-nav.open a {
            animation: slideInRight 0.5s forwards;
        }

        .side-nav a:nth-child(2) { animation-delay: 0.1s; }
        .side-nav a:nth-child(3) { animation-delay: 0.2s; }
        .side-nav a:nth-child(4) { animation-delay: 0.3s; }
        .side-nav a:nth-child(5) { animation-delay: 0.4s; }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .side-nav a:hover {
            background-color: var(--secondary);
            transform: translateX(5px);
        }

        /* Close button */
        .side-nav .closebtn {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 30px;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .side-nav .closebtn:hover {
            transform: rotate(90deg);
        }

        .user-actions {
            display: flex;
            align-items: center;
        }

        .cart-icon {
            position: relative;
            margin-right: 20px;
            font-size: 20px;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .cart-icon:hover {
            transform: scale(1.1);
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--accent);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .btn {
            padding: 10px 20px;
            border-radius: 30px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .btn::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }

        .btn:focus:not(:active)::after {
            animation: ripple 1s ease-out;
        }

        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }
            100% {
                transform: scale(20, 20);
                opacity: 0;
            }
        }

        .btn-primary {
            background-color: var(--accent);
            color: white;
        }

        .btn-primary:hover {
            background-color: #e51276;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(229, 18, 118, 0.4);
        }

        /* Hero Section */
        .hero {
            padding: 80px 0;
            background: linear-gradient(rgba(67, 97, 238, 0.9), rgba(58, 12, 163, 0.9)), url('https://images.unsplash.com/photo-1511994298241-608e28f14fde?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=870&q=80') no-repeat center center/cover;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(67, 97, 238, 0.3), rgba(58, 12, 163, 0.3));
            z-index: -1;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
            animation: fadeInUp 1s ease-out;
        }

        .hero p {
            font-size: 20px;
            max-width: 700px;
            margin: 0 auto 30px;
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .hero .btn {
            animation: fadeInUp 1s ease-out 0.4s both;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Products Section */
        .section-title {
            text-align: center;
            margin: 50px 0 30px;
            font-size: 32px;
            color: var(--secondary);
            position: relative;
            padding-bottom: 15px;
            animation: fadeIn 1s ease-out;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--accent);
            border-radius: 2px;
        }

        /* Search and Filter Section */
        .search-filter-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin: 30px auto;
            max-width: 1000px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .search-filter-form {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }

        .search-group, .filter-group {
            display: flex;
            flex-direction: column;
        }

        .search-group label, .filter-group label {
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
        }

        .search-input, .filter-select {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-input:focus, .filter-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .btn-search {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            height: 44px;
        }

        .btn-search:hover {
            background: var(--secondary);
            transform: translateY(-2px);
        }

        /* Category Tabs */
        .category-tabs {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin: 30px 0;
        }

        .category-tab {
            padding: 12px 24px;
            background: white;
            border: 2px solid var(--primary);
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            color: var(--primary);
        }

        .category-tab.active {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .category-tab:hover:not(.active) {
            background: rgba(67, 97, 238, 0.1);
            transform: translateY(-2px);
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .product-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.5s ease-out forwards;
        }

        .product-card:nth-child(1) { animation-delay: 0.1s; }
        .product-card:nth-child(2) { animation-delay: 0.2s; }
        .product-card:nth-child(3) { animation-delay: 0.3s; }
        .product-card:nth-child(4) { animation-delay: 0.4s; }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .product-image {
            height: 200px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .product-info {
            padding: 20px;
        }

        .product-title {
            font-size: 18px;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .product-price {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .product-category {
            display: inline-block;
            background: var(--success);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .product-actions {
            display: flex;
            justify-content: space-between;
        }

        /* Services Section */
        .services-section {
            padding: 80px 0;
            background-color: var(--light);
        }

        .services {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .service-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: all 0.3s;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.5s ease-out forwards;
        }

        .service-card:nth-child(1) { animation-delay: 0.1s; }
        .service-card:nth-child(2) { animation-delay: 0.2s; }
        .service-card:nth-child(3) { animation-delay: 0.3s; }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .service-icon {
            font-size: 50px;
            color: var(--primary);
            margin-bottom: 20px;
        }

        /* Updated Testimonials Section */
        .testimonials-section {
            padding: 80px 0;
            background: linear-gradient(rgba(67, 97, 238, 0.05), rgba(58, 12, 163, 0.05));
            position: relative;
            overflow: hidden;
        }

        .testimonials-container {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            background: white;
        }

        .testimonials-wrapper {
            position: relative;
            height: 300px;
            overflow: hidden;
        }

        .testimonials {
            display: flex;
            transition: transform 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            height: 100%;
        }

        .testimonial {
            min-width: 100%;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .testimonial.active {
            opacity: 1;
            transform: translateX(0);
            position: relative;
        }

        .testimonial.next {
            transform: translateX(100%);
            opacity: 0;
        }

        .testimonial.prev {
            transform: translateX(-100%);
            opacity: 0;
        }

        .testimonial-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 20px;
            overflow: hidden;
            border: 3px solid var(--primary);
            transition: transform 0.3s;
        }

        .testimonial.active .testimonial-avatar {
            animation: bounceIn 0.6s ease-out;
        }

        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }

        .testimonial-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            font-size: 18px;
            line-height: 1.6;
            transition: all 0.5s;
        }

        .testimonial.active .testimonial-text {
            animation: slideInUp 0.6s ease-out 0.3s both;
        }

        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .testimonial-author {
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 5px;
            transition: all 0.5s;
        }

        .testimonial.active .testimonial-author {
            animation: slideInUp 0.6s ease-out 0.5s both;
        }

        .testimonial-role {
            color: var(--gray);
            font-size: 14px;
            transition: all 0.5s;
        }

        .testimonial.active .testimonial-role {
            animation: slideInUp 0.6s ease-out 0.7s both;
        }

        .testimonial-controls {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 30px;
            gap: 15px;
        }

        .testimonial-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--gray);
            cursor: pointer;
            transition: all 0.3s;
        }

        .testimonial-dot.active {
            background: var(--primary);
            transform: scale(1.2);
        }

        .testimonial-arrow {
            background: var(--primary);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .testimonial-arrow:hover {
            background: var(--secondary);
            transform: scale(1.1);
        }

        /* About Us Section */
        .about-section {
            padding: 80px 0;
            background-color: white;
        }

        .about-container {
            display: flex;
            align-items: center;
            gap: 50px;
        }

        .about-content {
            flex: 1;
            animation: fadeInLeft 1s ease-out;
        }

        .about-image {
            flex: 1;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            animation: fadeInRight 1s ease-out;
            position: relative;
        }

        .about-image img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s;
        }

        .about-image:hover img {
            transform: scale(1.05);
        }

        .about-image::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(67, 97, 238, 0.1), rgba(247, 37, 133, 0.1));
            z-index: 1;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .about-image:hover::after {
            opacity: 1;
        }

        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .about-content h2 {
            font-size: 36px;
            color: var(--secondary);
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 15px;
        }

        .about-content h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 4px;
            background: var(--accent);
            border-radius: 2px;
        }

        .about-content p {
            margin-bottom: 20px;
            font-size: 18px;
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }

        .feature {
            flex: 1 1 200px;
            padding: 20px;
            background: var(--light);
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s;
            animation: fadeInUp 0.5s ease-out;
        }

        .feature:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .feature i {
            font-size: 40px;
            color: var(--primary);
            margin-bottom: 15px;
        }

        /* Team Section */
        .team-section {
            padding: 80px 0;
            background-color: var(--light);
        }

        .team {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .team-member {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.5s ease-out forwards;
        }

        .team-member:nth-child(1) { animation-delay: 0.1s; }
        .team-member:nth-child(2) { animation-delay: 0.2s; }
        .team-member:nth-child(3) { animation-delay: 0.3s; }

        .team-member:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .member-image {
            height: 250px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .team-member:hover .member-image {
            transform: scale(1.05);
        }

        .member-info {
            padding: 20px;
            text-align: center;
        }

        .member-name {
            font-size: 22px;
            margin-bottom: 5px;
            color: var(--secondary);
        }

        .member-role {
            font-size: 16px;
            color: var(--primary);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .member-rank {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 15px;
        }

        .member-bio {
            font-size: 14px;
            color: var(--dark);
        }

        /* Stats Section */
        .stats-section {
            padding: 80px 0;
            background: linear-gradient(rgba(67, 97, 238, 0.9), rgba(58, 12, 163, 0.9));
            color: white;
            text-align: center;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }

        .stat {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.5s ease-out forwards;
        }

        .stat:nth-child(1) { animation-delay: 0.1s; }
        .stat:nth-child(2) { animation-delay: 0.2s; }
        .stat:nth-child(3) { animation-delay: 0.3s; }
        .stat:nth-child(4) { animation-delay: 0.4s; }

        .stat-number {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .stat-text {
            font-size: 18px;
        }

        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 60px 0 20px;
            margin-top: 50px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-section {
            animation: fadeInUp 0.5s ease-out;
        }

        .footer-section:nth-child(1) { animation-delay: 0.1s; }
        .footer-section:nth-child(2) { animation-delay: 0.2s; }
        .footer-section:nth-child(3) { animation-delay: 0.3s; }
        .footer-section:nth-child(4) { animation-delay: 0.4s; }

        .footer-section h3 {
            font-size: 22px;
            margin-bottom: 25px;
            color: var(--accent);
            position: relative;
            padding-bottom: 10px;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--primary);
            border-radius: 2px;
        }

        .footer-section p {
            margin-bottom: 20px;
            font-size: 16px;
            line-height: 1.7;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
            transition: transform 0.3s;
        }

        .footer-links li:hover {
            transform: translateX(5px);
        }

        .footer-links a {
            color: var(--light);
            text-decoration: none;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-links a i {
            font-size: 14px;
            color: var(--primary);
            transition: transform 0.3s;
        }

        .footer-links a:hover {
            color: var(--accent);
        }

        .footer-links a:hover i {
            transform: translateX(3px);
        }

        .contact-info {
            list-style: none;
        }

        .contact-info li {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .contact-info i {
            color: var(--primary);
            font-size: 18px;
            margin-top: 3px;
            transition: transform 0.3s;
        }

        .contact-info li:hover i {
            transform: scale(1.2);
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-link:hover {
            background: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
        }

        .newsletter-form {
            display: flex;
            margin-top: 20px;
        }

        .newsletter-input {
            flex: 1;
            padding: 12px 15px;
            border: none;
            border-radius: 5px 0 0 5px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-size: 14px;
        }

        .newsletter-input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .newsletter-btn {
            padding: 12px 20px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
            transition: all 0.3s;
        }

        .newsletter-btn:hover {
            background: var(--accent);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            animation: fadeIn 0.5s ease-out 0.5s both;
        }

        .footer-bottom p {
            margin-bottom: 10px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
        }

        .footer-legal {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 15px;
        }

        .footer-legal a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 13px;
            transition: color 0.3s;
        }

        .footer-legal a:hover {
            color: var(--accent);
        }

        /* Back to Top Button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
            opacity: 0;
            visibility: hidden;
            z-index: 99;
        }

        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            background: var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(247, 37, 133, 0.4);
        }

        /* Responsive */
        @media (max-width: 768px) {
            nav {
                display: none;
            }

            .hamburger {
                display: block;
            }

            .user-actions {
                margin-top: 15px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero p {
                font-size: 18px;
            }

            .search-filter-form {
                grid-template-columns: 1fr;
            }

            .category-tabs {
                flex-direction: column;
                align-items: center;
            }

            .category-tab {
                width: 200px;
                text-align: center;
            }

            .about-container {
                flex-direction: column;
            }

            .about-content, .about-image {
                width: 100%;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .footer-legal {
                flex-direction: column;
                gap: 10px;
            }

            .newsletter-form {
                flex-direction: column;
                gap: 10px;
            }

            .newsletter-input, .newsletter-btn {
                border-radius: 5px;
                width: 100%;
            }

            .testimonials-wrapper {
                height: 400px;
            }

            .testimonial {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
  
<!-- Header -->
<header>
   <h2>Bicycle Service</h2>
   <nav>
       <a href="login.php">Login</a>
       <a href="register.php">Register</a>
       <a href="#about">About Us</a>
       <a href="#services">Services</a>
       <a href="#team">Our Team</a>
   </nav>
   <span class="hamburger" onclick="openNav()">&#9776;</span>
</header>

<!-- Slide Nav -->
<div id="mySidenav" class="side-nav">
   <span class="closebtn" onclick="closeNav()">&times;</span>
   
   <a href="login.php" onclick="closeNav()">Login</a>
   <a href="register.php" onclick="closeNav()">Register</a>
   <a href="#about" onclick="closeNav()">About Us</a>
   <a href="#services" onclick="closeNav()">Services</a>
   <a href="#team" onclick="closeNav()">Our Team</a>
</div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
         <h1>Welcome to <i>M.M.K Bicycle Service Platform</i> </h1>
         <p>Book services, shop products, and manage your orders easily!</p>
         
            <a href="register.php" class="cta-btn">   <button class="btn btn-primary">Shop Now</button></a>
        </div>
    </section>

    <!-- Products Section -->
    <section class="container">
        <h2 class="section-title" id="Features" >Featured Products</h2>
        
        <!-- Search and Filter Section -->
        <div class="search-filter-container">
            <form class="search-filter-form" id="searchForm">
                <div class="search-group">
                    <label for="search">Search Products</label>
                    <input type="text" class="search-input" id="search" name="search" 
                           placeholder="Search by name or description...">
                </div>
                <div class="filter-group">
                    <label for="category">Filter by Category</label>
                    <select class="filter-select" id="category" name="category">
                        <option value="">All Categories</option>
                        <option value="bicycles">Bicycles</option>
                        <option value="spare-parts">Spare Parts</option>
                        <option value="new-parts">New Parts</option>
                        <option value="repair-parts">Repair Parts</option>
                        <option value="booking-parts">Booking Parts</option>
                    </select>
                </div>
                <button type="button" class="btn-search" onclick="filterProducts()">
                    <i class="fas fa-search"></i> Search
                </button>
            </form>
        </div>

        <!-- Category Tabs -->
        <div class="category-tabs" id="categoryTabs">
            <div class="category-tab active" data-category="all">All Products</div>
            <div class="category-tab" data-category="bicycles">Bicycles</div>
            <div class="category-tab" data-category="spare-parts">Spare Parts</div>
            <div class="category-tab" data-category="new-parts">New Parts</div>
            <div class="category-tab" data-category="repair-parts">Repair Parts</div>
            <div class="category-tab" data-category="booking-parts">Booking Parts</div>
        </div>

        <div class="products" id="productsContainer">
            <!-- Product 1 - Bicycle -->
            <div class="product-card" data-category="bicycles">
                <img src="images/kit.jpg" alt="Kids Bike" class="product-image">
                <div class="product-info">
                    <span class="product-category">Bicycles</span>
                    <h3 class="product-title">Kids Bike</h3>
                    <p class="product-price">₦7000.99</p>
                    <div class="product-actions">
                     <a href="register.php"> <button class="btn btn-primary">Add to Cart</button></a>
                    </div>
                </div>
            </div>

            <!-- Product 2 - Bicycle -->
            <div class="product-card" data-category="bicycles">
                <img src="images/road.jpg" alt="Road Bike" class="product-image">
                <div class="product-info">
                    <span class="product-category">Bicycles</span>
                    <h3 class="product-title">Road Bike</h3>
                    <p class="product-price">₦29000.99</p>
                    <div class="product-actions">
                        <button class="btn btn-primary">Add to Cart</button>
                    </div>
                </div>
            </div>

            <!-- Product 3 - Bicycle -->
            <div class="product-card" data-category="bicycles">
                <img src="images/kashegardi.jpg" alt="Kashe Gardi" class="product-image">
                <div class="product-info">
                    <span class="product-category">Bicycles</span>
                    <h3 class="product-title">Kashe Gardi</h3>
                    <p class="product-price">₦2224.99</p>
                    <div class="product-actions">
                        <button class="btn btn-primary">Add to Cart</button>
                    </div>
                </div>
            </div>

            <!-- Product 4 - Bicycle -->
            <div class="product-card" data-category="bicycles">
                <img src="images/mount.jpg" alt="Mountain Bike" class="product-image">
                <div class="product-info">
                    <span class="product-category">Bicycles</span>
                    <h3 class="product-title">Mountain Bike</h3>
                    <p class="product-price">₦2309.99</p>
                    <div class="product-actions">
                        <button class="btn btn-primary">Add to Cart</button>
                    </div>
                </div>
            </div>

            <!-- Product 5 - Spare Parts -->
            <div class="product-card" data-category="spare-parts">
                <img src="images/chain.jpg" alt="Bicycle Chain" class="product-image">
                <div class="product-info">
                    <span class="product-category">Spare Parts</span>
                    <h3 class="product-title">Bicycle Chain</h3>
                    <p class="product-price">₦3500.99</p>
                    <div class="product-actions">
                        <button class="btn btn-primary">Add to Cart</button>
                    </div>
                </div>
            </div>

            <!-- Product 6 - Spare Parts -->
            <div class="product-card" data-category="spare-parts">
                <img src="images/tire.jpg" alt="Bicycle Tire" class="product-image">
                <div class="product-info">
                    <span class="product-category">Spare Parts</span>
                    <h3 class="product-title">Bicycle Tire</h3>
                    <p class="product-price">₦7200.99</p>
                    <div class="product-actions">
                        <button class="btn btn-primary">Add to Cart</button>
                    </div>
                </div>
            </div>

            <!-- Product 7 - New Parts -->
            <div class="product-card" data-category="new-parts">
                <img src="images/gear.jpg" alt="New Gear Set" class="product-image">
                <div class="product-info">
                    <span class="product-category">New Parts</span>
                    <h3 class="product-title">New Gear Set</h3>
                    <p class="product-price">₦7500.99</p>
                    <div class="product-actions">
                        <button class="btn btn-primary">Add to Cart</button>
                    </div>
                </div>
            </div>

            <!-- Product 8 - Repair Parts -->
            <div class="product-card" data-category="repair-parts">
                <img src="images/brake.jpg" alt="Brake Pads" class="product-image">
                <div class="product-info">
                    <span class="product-category">Repair Parts</span>
                    <h3 class="product-title">Brake Pads</h3>
                    <p class="product-price">₦3000.99</p>
                    <div class="product-actions">
                        <button class="btn btn-primary">Add to Cart</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section" id="services">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <div class="services">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <h3>Bicycle Tune-ups</h3>
                    <p>Complete inspection and adjustment of all components to ensure optimal performance.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-wrench"></i>
                    </div>
                    <h3>Repairs & Overhauls</h3>
                    <p>Expert repair services for all types of bicycles, from minor fixes to complete overhauls.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-bicycle"></i>
                    </div>
                    <h3>Custom Builds</h3>
                    <p>Custom bicycle builds tailored to your specific needs and riding style.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <h2 class="section-title">What Our Customers Say</h2>
            <div class="testimonials-container">
                <div class="testimonials-wrapper">
                    <div class="testimonials" id="testimonials">
                        <div class="testimonial active">
                            <div class="testimonial-avatar">
                                <img src="images/sarauta.jpg" alt="Customer">
                            </div>
                            <p class="testimonial-text">"The team at M.M.K completely transformed my old bicycle. It rides like new now! Their attention to detail is exceptional."</p>
                            <p class="testimonial-author">Sarauta</p>
                            <p class="testimonial-role">Regular Customer</p>
                        </div>
                        <div class="testimonial">
                            <div class="testimonial-avatar">
                                <img src="images/panss.jpg" alt="Customer">
                            </div>
                            <p class="testimonial-text">"I've been using M.M.K for all my bicycle needs for over 3 years. Their service is consistently excellent and their prices are fair."</p>
                            <p class="testimonial-author">Suleiman Muhammad Musa</p>
                            <p class="testimonial-role">Cycling Enthusiast</p>
                        </div>
                        <div class="testimonial">
                            <div class="testimonial-avatar">
                                <img src="images/malaye.jpg" alt="Customer">
                            </div>
                            <p class="testimonial-text">"The custom build service is amazing! They helped me create the perfect bike for my daily commute. Couldn't be happier!"</p>
                            <p class="testimonial-author">Aminu Suleiman Aji</p>
                            <p class="testimonial-role">Commuter</p>
                        </div>
                        <div class="testimonial">
                            <div class="testimonial-avatar">
                                <img src="images/malam.jpg" alt="Customer">
                            </div>
                            <p class="testimonial-text">"Quick service and professional work. My bike was ready the same day and has been running smoothly ever since!"</p>
                            <p class="testimonial-author">Ajaye Buba Kulere</p>
                            <p class="testimonial-role">Mountain Biker</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-controls">
                    <button class="testimonial-arrow prev" onclick="changeTestimonial(-1)">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <div class="testimonial-dot active" data-index="0"></div>
                    <div class="testimonial-dot" data-index="1"></div>
                    <div class="testimonial-dot" data-index="2"></div>
                    <div class="testimonial-dot" data-index="3"></div>
                    <button class="testimonial-arrow next" onclick="changeTestimonial(1)">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section" id="team">
        <div class="container">
            <h2 class="section-title">Meet Our Team</h2>
            <div class="team">
                <div class="team-member">
                    <img src="images/malaye.jpg" alt="Founder" class="member-image">
                    <div class="member-info">
                        <h3 class="member-name">Mustapha (Ba'ana Malayeh)</h3>
                        <p class="member-role">Founder & CEO</p>
                        <p class="member-rank">Industry Leader for 15+ years</p>
                        <p class="member-bio">Mustapha founded M.M.K with a vision to revolutionize bicycle services. With over 15 years in the industry, he's a recognized expert in bicycle mechanics and business innovation.</p>
                    </div>
                </div>
                <div class="team-member">
                    <img src="images/malam.jpg" alt="Head Mechanic" class="member-image">
                    <div class="member-info">
                        <h3 class="member-name">Salihu Umar (Malam Malam)</h3>
                        <p class="member-role">Head Mechanic</p>
                        <p class="member-rank">Certified Master Technician</p>
                        <p class="member-bio">Sarah brings 12 years of experience as a certified master technician. He specializes in complex repairs and custom builds, with numerous industry certifications.</p>
                    </div>
                </div>
                <div class="team-member">
                    <img src="images/man.jpg" alt="Operations Manager" class="member-image">
                    <div class="member-info">
                        <h3 class="member-name">Muhammad A Idriss </h3>
                        <p class="member-role">Operations Manager</p>
                        <p class="member-rank">Service Excellence Award Winner</p>
                        <p class="member-bio">Muhammad ensures our operations run smoothly and customers receive exceptional service. He has received multiple industry awards for service excellence and customer satisfaction.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Us Section -->
    <section class="about-section" id="about">
        <div class="container">
            <div class="about-container">
                <div class="about-content">
                    <h2>About M.M.K Bicycle Services</h2>
                    <p>Founded in 2015, M.M.K Bicycle Services has been at the front of providing exceptional bicycle maintenance, repair, and sales services to cycling enthusiasts across the region. Our passion for cycling drives everything we do.</p>
                    <p>With a team of certified mechanics and cycling experts, we offer comprehensive services from basic tune-ups to complete overhauls, ensuring your bike performs at its best.</p>
                    <p>We believe in sustainable transportation and are committed to promoting cycling as a healthy, eco-friendly alternative to motorized transport.</p>
                    
                    <div class="features">
                        <div class="feature">
                            <i class="fas fa-tools"></i>
                            <h3>Expert Repairs</h3>
                            <p>Certified mechanics with years of experience</p>
                        </div>
                        <div class="feature">
                            <i class="fas fa-bolt"></i>
                            <h3>Quick Service</h3>
                            <p>Same-day service for most repairs</p>
                        </div>
                        <div class="feature">
                            <i class="fas fa-shield-alt"></i>
                            <h3>Quality Parts</h3>
                            <p>Only genuine and high-quality components</p>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <img src="images/shop.jpg" alt="Our Bicycle Workshop">
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats">
                <div class="stat">
                    <div class="stat-number" data-count="5000">0</div>
                    <div class="stat-text">Happy Customers</div>
                </div>
                <div class="stat">
                    <div class="stat-number" data-count="12000">0</div>
                    <div class="stat-text">Bikes Serviced</div>
                </div>
                <div class="stat">
                    <div class="stat-number" data-count="10">0</div>
                    <div class="stat-text">Years Experience</div>
                </div>
                <div class="stat">
                    <div class="stat-number" data-count="15">0</div>
                    <div class="stat-text">Expert Mechanics</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>M.M.K Bicycle Services</h3>
                    <p>Your trusted partner for all bicycle services and accessories. We're committed to providing exceptional quality and customer satisfaction.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Home</a></li>
                        <li><a href="#about"><i class="fas fa-chevron-right"></i> About Us</a></li>
                        <li><a href="#services"><i class="fas fa-chevron-right"></i> Services</a></li>
                        <li><a href="#team"><i class="fas fa-chevron-right"></i> Our Team</a></li>
                        <li><a href="#Features"><i class="fas fa-chevron-right"></i> Products</a></li>
                        <li><a href="testimonials.html"><i class="fas fa-chevron-right"></i> Testimonials</a></li>
                        <li><a href="contact.html"><i class="fas fa-chevron-right"></i> Contact</a></li>
                        <li><a href="support.html"><i class="fas fa-chevron-right"></i>Support</a></li>
                        <li><a href="faq.html"><i class="fas fa-chevron-right"></i> FAQ</a></li>  <li><a href="sitemap.html"><i class="fas fa-chevron-right"></i> Map</a></li>
                    </ul>
                </div>
             
                <div class="footer-section">
                    <h3>Our Services</h3>
                    <ul class="footer-links">
                        <li><a href="bicycle-repairs.html"><i class="fas fa-wrench"></i> Bicycle Repairs</a></li>
                        <li><a href="tuneups-maintenance.html"><i class="fas fa-cog"></i> Tune-ups & Maintenance</a></li>
                        <li><a href="custom-builds.html"><i class="fas fa-bicycle"></i> Custom Builds</a></li>
                        <li><a href="parts-accessories.html"><i class="fas fa-shopping-cart"></i> Parts & Accessories</a></li>
                        <li><a href="emergency-services.html"><i class="fas fa-tools"></i> Emergency Services</a></li>
                        <li><a href="mobile-services.html"><i class="fas fa-home"></i> Mobile Services</a></li>
                        <li><a href="warranty-services.html"><i class="fas fa-certificate"></i> Warranty Services</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <ul class="contact-info">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Our Location</strong>
                                <p>   Beside (GSM) Market Hausari Ward,Damaturu Yobe State. MMK Bicycle Service Center.</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <div>
                                <strong>Call Us</strong>
                                <p>(+234) 080-6720-6486</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <div>
                                <strong>Email Us</strong>
                                <p>support@mmkbicycles.com</p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <div>
                                <strong>Opening Hours</strong>
                                <p>Mon - Sat: 8:00 AM - 8:00 PM</p>
                                <p>Sunday: 10:00 AM - 6:00 PM</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2023 M.M.K Bicycle Services. All rights reserved.</p>
                <div class="footer-legal">
                    <a href="privacy-policy.html">Privacy Policy</a>
                    <a href="terms-of-service.html">Terms of Service</a>
                    <a href="cookie-policy.html">Cookie Policy</a>
                    <a href="sitemap.html">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script>
        // Navigation functions
        function openNav() {
            const sideNav = document.getElementById("mySidenav");
            sideNav.style.width = "250px";
            sideNav.classList.add("open");
        }

        function closeNav() {
            document.getElementById("mySidenav").style.width = "0";
            document.getElementById("mySidenav").classList.remove("open");
        }

        // Close nav when clicking outside
        window.addEventListener('click', function(e){
            const sideNav = document.getElementById('mySidenav');
            if(e.target !== document.querySelector('.hamburger') && !sideNav.contains(e.target)){
                closeNav();
            }
        });

        // Product Filtering and Search
        function filterProducts() {
            const searchTerm = document.getElementById('search').value.toLowerCase();
            const categoryFilter = document.getElementById('category').value;
            const products = document.querySelectorAll('.product-card');
            
            products.forEach(product => {
                const productName = product.querySelector('.product-title').textContent.toLowerCase();
                const productDesc = product.querySelector('.product-category').textContent.toLowerCase();
                const productCategory = product.getAttribute('data-category');
                
                const matchesSearch = productName.includes(searchTerm) || productDesc.includes(searchTerm);
                const matchesCategory = !categoryFilter || productCategory === categoryFilter;
                
                if (matchesSearch && matchesCategory) {
                    product.style.display = 'block';
                    product.style.animation = 'fadeInUp 0.5s ease-out forwards';
                } else {
                    product.style.display = 'none';
                }
            });
        }

        // Category Tabs
        document.querySelectorAll('.category-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                // Remove active class from all tabs
                document.querySelectorAll('.category-tab').forEach(t => t.classList.remove('active'));
                
                // Add active class to clicked tab
                this.classList.add('active');
                
                const category = this.getAttribute('data-category');
                const products = document.querySelectorAll('.product-card');
                
                products.forEach(product => {
                    if (category === 'all' || product.getAttribute('data-category') === category) {
                        product.style.display = 'block';
                        product.style.animation = 'fadeInUp 0.5s ease-out forwards';
                    } else {
                        product.style.display = 'none';
                    }
                });
                
                // Update dropdown filter
                document.getElementById('category').value = category === 'all' ? '' : category;
            });
        });

        // Testimonial Slider
        let currentTestimonial = 0;
        const testimonials = document.querySelectorAll('.testimonial');
        const dots = document.querySelectorAll('.testimonial-dot');
        const totalTestimonials = testimonials.length;

        function showTestimonial(index) {
            testimonials.forEach(testimonial => testimonial.classList.remove('active', 'prev', 'next'));
            dots.forEach(dot => dot.classList.remove('active'));
            
            // Set new current testimonial
            currentTestimonial = index;
            
            // Add classes for animation
            testimonials[index].classList.add('active');
            dots[index].classList.add('active');
            
            // Set previous and next for smooth transitions
            const prevIndex = index === 0 ? totalTestimonials - 1 : index - 1;
            const nextIndex = index === totalTestimonials - 1 ? 0 : index + 1;
            
            testimonials[prevIndex].classList.add('prev');
            testimonials[nextIndex].classList.add('next');
        }

        function changeTestimonial(direction) {
            let newIndex = currentTestimonial + direction;
            
            if (newIndex < 0) {
                newIndex = totalTestimonials - 1;
            } else if (newIndex >= totalTestimonials) {
                newIndex = 0;
            }
            
            showTestimonial(newIndex);
        }

        // Dot click functionality
        dots.forEach(dot => {
            dot.addEventListener('click', function() {
                const index = parseInt(this.getAttribute('data-index'));
                showTestimonial(index);
            });
        });

        // Auto-rotate testimonials
        let testimonialInterval = setInterval(() => {
            changeTestimonial(1);
        }, 5000);

        // Pause auto-rotation on hover
        const testimonialsContainer = document.querySelector('.testimonials-container');
        testimonialsContainer.addEventListener('mouseenter', () => {
            clearInterval(testimonialInterval);
        });

        testimonialsContainer.addEventListener('mouseleave', () => {
            testimonialInterval = setInterval(() => {
                changeTestimonial(1);
            }, 5000);
        });

        // Initialize first testimonial
        showTestimonial(0);

        // Add animation to elements on scroll
        const animatedElements = document.querySelectorAll('.product-card, .service-card, .team-member, .stat, .footer-section');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        
        animatedElements.forEach(element => {
            element.style.animationPlayState = 'paused';
            observer.observe(element);
        });
        
        // Add ripple effect to buttons
        const buttons = document.querySelectorAll('.btn');
        buttons.forEach(button => {
            button.addEventListener('click', function(e) {
                const x = e.clientX - e.target.getBoundingClientRect().left;
                const y = e.clientY - e.target.getBoundingClientRect().top;
                
                const ripple = document.createElement('span');
                ripple.classList.add('ripple');
                ripple.style.left = `${x}px`;
                ripple.style.top = `${y}px`;
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });
        
        // Animate stats counter
        const stats = document.querySelectorAll('.stat-number');
        const statsSection = document.querySelector('.stats-section');
        
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    stats.forEach(stat => {
                        const target = parseInt(stat.getAttribute('data-count'));
                        const duration = 2000; // 2 seconds
                        const step = target / (duration / 16); // 60fps
                        let current = 0;
                        
                        const timer = setInterval(() => {
                            current += step;
                            if (current >= target) {
                                current = target;
                                clearInterval(timer);
                            }
                            stat.textContent = Math.floor(current);
                        }, 16);
                    });
                    
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        statsObserver.observe(statsSection);
        
        // Back to top button
        const backToTopBtn = document.getElementById('backToTop');
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopBtn.classList.add('visible');
            } else {
                backToTopBtn.classList.remove('visible');
            }
        });
        
        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Close mobile nav if open
                    closeNav();
                }
            });
        });

        // Search functionality
        document.getElementById('search').addEventListener('input', filterProducts);
        document.getElementById('category').addEventListener('change', filterProducts);
    </script>
</body>
</html>