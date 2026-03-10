<!DOCTYPE html>
<html lang="en-US">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Elysian Logic - Strategic Consulting & First Principles Innovation</title>
  <meta name="description" content="Unlock exponential growth with Elysian Logic. We specialize in First Principles analysis, business model innovation, and market entry strategies.">
  <link rel="icon" href="favicon.ico" type="image/x-icon">
  <style>
    :root {
      --background-primary: #1a1a2e;
      --background-secondary: #16213e;
      --text-primary: #f8f9fa;
      --text-secondary: #a0a4b8;
      --accent-primary: #1ee0c6;
      --accent-light: #78ecdd;
      --accent-dark: #159d8a;
      --border-color: #159d8a;
      --border-radius-cards: 24px;
      --border-radius-icons: 12px;
      --border-radius-buttons: 999px;
      --section-spacing: 96px 0;
      --font-body: 'Libre Baskerville', serif;
      --font-heading: 'Libre Baskerville', serif;
    }

    body {
      margin: 0;
      font-family: var(--font-body);
      color: var(--text-primary);
      background-color: var(--background-primary);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    h1, h2, h3, h4, h5, h6 {
      font-family: var(--font-heading);
      color: var(--text-primary);
      font-weight: 600;
      margin-top: 0;
      margin-bottom: 0.5em;
    }

    a {
      color: var(--accent-primary);
      text-decoration: none;
      transition: color 0.3s ease;
    }

    a:hover {
      color: var(--accent-light);
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 1.5rem;
    }

    section {
      padding: var(--section-spacing);
      position: relative;
    }

    .header-nav {
      background-color: var(--background-secondary);
      padding: 1rem 0;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    .header-nav .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .header-nav .logo {
      font-size: 1.75rem;
      font-weight: 700;
      color: var(--text-primary);
      display: flex;
      align-items: center;
    }

    .header-nav .logo svg {
        margin-right: 10px;
        fill: var(--accent-primary);
    }

    .header-nav .nav-links {
      display: flex;
      gap: 1.5rem;
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .header-nav .nav-links a {
      color: var(--text-secondary);
      font-size: 1rem;
      transition: color 0.3s ease;
    }

    .header-nav .nav-links a:hover {
      color: var(--accent-primary);
    }

    .header-nav .cta-button {
      background-color: var(--accent-primary);
      color: var(--background-primary);
      padding: 0.75rem 1.5rem;
      border-radius: var(--border-radius-buttons);
      font-weight: 600;
      transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .header-nav .cta-button:hover {
      background-color: var(--accent-light);
      transform: translateY(-2px);
    }

    /* Mobile navigation */
    .nav-toggle {
        display: none;
        background: none;
        border: none;
        color: var(--accent-primary);
        font-size: 2rem;
        cursor: pointer;
        padding: 0;
    }

    @media (max-width: 768px) {
        .header-nav .nav-links, .header-nav .cta-button {
            display: none;
            flex-basis: 100%;
            text-align: center;
        }
        .header-nav .nav-links.active, .header-nav .cta-button.active {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 1rem;
        }
        .header-nav .nav-links.active a {
            padding: 0.5rem 0;
        }
        .header-nav .nav-links.active .cta-button {
            width: fit-content;
            margin: 1rem auto;
        }
        .nav-toggle {
            display: block;
        }
    }

    .hero-section {
      position: relative;
      background-color: var(--background-primary); /* Fallback */
      color: var(--text-primary);
      text-align: center;
      padding: 15vw 0; /* Responsive padding */
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 70vh;
      overflow: hidden;
    }

    .hero-background {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-size: cover;
      background-position: center;
      z-index: 1;
      animation: zoomFade 20s infinite alternate; /* Gentle zoom and fade */
    }

    .hero-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(26,26,46,0.92), rgba(22,33,62,0.85)); /* From JSON */
      z-index: 2;
    }

    .hero-content {
      position: relative;
      z-index: 3;
      max-width: 900px;
      margin: 0 auto;
      padding: 0 1.5rem;
    }

    .hero-content h1 {
      font-size: clamp(2.5rem, 5vw, 4.5rem);
      margin-bottom: 1rem;
      line-height: 1.1;
      text-shadow: 0 4px 8px rgba(0, 0, 0, 0.4);
    }

    .hero-content p {
      font-size: clamp(1.2rem, 2.5vw, 1.75rem);
      color: var(--text-secondary);
      margin-bottom: 2.5rem;
      max-width: 700px;
      margin-left: auto;
      margin-right: auto;
    }

    .hero-ctas {
      display: flex;
      flex-wrap: wrap; /* Allow wrapping on small screens */
      justify-content: center;
      gap: 1.5rem;
    }

    .hero-ctas .button {
      padding: 1rem 2.5rem;
      border-radius: var(--border-radius-buttons);
      font-weight: 600;
      font-size: 1.1rem;
      transition: background-color 0.3s ease, color 0.3s ease, transform 0.3s ease;
      display: inline-block;
      white-space: nowrap;
    }

    .hero-ctas .button-primary {
      background-color: var(--accent-primary);
      color: var(--background-primary);
      border: 2px solid var(--accent-primary);
    }

    .hero-ctas .button-primary:hover {
      background-color: var(--accent-light);
      border-color: var(--accent-light);
      transform: translateY(-3px);
    }

    .hero-ctas .button-secondary {
      background-color: transparent;
      color: var(--accent-primary);
      border: 2px solid var(--accent-primary);
    }

    .hero-ctas .button-secondary:hover {
      background-color: var(--accent-primary);
      color: var(--background-primary);
      transform: translateY(-3px);
    }

    @media (max-width: 600px) {
        .hero-ctas {
            flex-direction: column;
            align-items: center;
        }
        .hero-ctas .button {
            width: 80%;
        }
    }

    .content-split {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 3rem;
        padding: var(--section-spacing);
        background-color: var(--background-secondary);
        border-bottom: 1px solid var(--border-color);
        border-top: 1px solid var(--border-color);
    }

    .content-split .container {
        display: flex;
        flex-direction: column; /* Mobile first: column */
        align-items: center;
        gap: 3rem;
        text-align: center;
    }

    @media (min-width: 992px) {
        .content-split .container {
            flex-direction: row; /* Desktop: row */
            text-align: left;
            justify-content: space-between;
        }
        .content-split .text-content, .content-split .media-content {
            flex: 1;
            max-width: 48%; /* Adjust for spacing */
        }
    }

    .content-split h2 {
        font-size: clamp(2rem, 4vw, 3.5rem);
        color: var(--accent-primary);
        word-wrap: break-word; /* Ensure long words break */
    }

    .content-split p {
        font-size: 1.15rem;
        color: var(--text-secondary);
        margin-bottom: 1rem;
    }

    .content-split .media-content img {
        max-width: 100%;
        height: auto;
        border-radius: var(--border-radius-cards);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
        transition: transform 0.4s ease-in-out;
    }

    .content-split .media-content img:hover {
        transform: scale(1.02);
    }

    .grid-3-column {
      background-color: var(--background-primary);
      padding: var(--section-spacing);
      text-align: center;
    }

    .grid-3-column h2 {
      font-size: clamp(2rem, 4vw, 3.5rem);
      color: var(--text-primary);
      margin-bottom: 1rem;
    }

    .grid-3-column .subheading {
      font-size: clamp(1.1rem, 2vw, 1.4rem);
      color: var(--text-secondary);
      margin-bottom: 4rem;
      max-width: 800px;
      margin-left: auto;
      margin-right: auto;
    }

    .grid-cards {
      display: grid;
      grid-template-columns: 1fr;
      gap: 2rem;
    }

    @media (min-width: 768px) {
      .grid-cards {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (min-width: 1024px) {
      .grid-cards {
        grid-template-columns: repeat(3, 1fr);
      }
    }

    .card-item {
      background-color: var(--background-secondary);
      padding: 2rem;
      border-radius: var(--border-radius-cards);
      border: 1px solid var(--border-color);
      transition: background-color 0.3s ease, border-color 0.3s ease, transform 0.3s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
    }

    .card-item:hover {
      background-color: #1b284d; /* Slightly lighter for hover */
      border-color: var(--accent-light);
      transform: translateY(-5px);
    }

    .card-item .icon {
        width: 96px; /* Adjusted icon size to be slightly smaller than specified 128 to match overall aesthetic */
        height: 96px;
        margin-bottom: 1.5rem;
        background-color: var(--background-primary);
        border-radius: var(--border-radius-icons);
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
    }

    .card-item .icon img {
        width: 75%; /* Make image fill icon container */
        height: 75%;
        object-fit: contain;
    }

    .card-item h3 {
      font-size: 1.6rem;
      color: var(--accent-primary);
      margin-bottom: 0.75rem;
    }

    .card-item p {
      font-size: 1rem;
      color: var(--text-secondary);
    }

    .timeline-section {
        background-color: var(--background-secondary);
        padding: var(--section-spacing);
        text-align: center;
        border-top: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
    }

    .timeline-section h2 {
        font-size: clamp(2rem, 4vw, 3.5rem);
        color: var(--text-primary);
        margin-bottom: 4rem;
        position: relative;
    }

    .timeline-section h2::after {
        content: '';
        display: block;
        width: 80px;
        height: 3px;
        background-color: var(--accent-primary);
        margin: 1rem auto 0;
    }

    .timeline {
        position: relative;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Vertical line for timeline */
    .timeline::before {
        content: '';
        position: absolute;
        width: 3px;
        background-color: var(--accent-dark);
        top: 0;
        bottom: 0;
        left: 50%; /* Center the line */
        transform: translateX(-50%);
        z-index: 0;
    }

    /* Adjust for mobile - line on the left */
    @media (max-width: 768px) {
        .timeline::before {
            left: 15px; /* Move to the left edge */
            transform: none;
        }
    }

    .timeline-item {
        margin-bottom: 3rem;
        position: relative;
        display: flex;
        align-items: center;
    }

    /* Circle markers */
    .timeline-item::before {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background-color: var(--accent-primary);
        border: 4px solid var(--background-secondary); /* Matches item background or primary for contrast */
        z-index: 1;
        left: 50%;
        transform: translateX(-50%);
        top: 50%; /* Center vertically with text block */
        margin-top: -10px; /* Half of height/width for exact centering */
        transition: background-color 0.3s ease, border-color 0.3s ease;
    }

    .timeline-item div {
        background-color: var(--background-primary);
        padding: 1.5rem;
        border-radius: var(--border-radius-cards);
        flex: 1;
        border: 1px solid var(--border-color);
        text-align: left; /* Default text alignment */
        transition: background-color 0.3s ease, border-color 0.3s ease, transform 0.3s ease;
    }

    .timeline-item:hover div {
        background-color: #1f2a51; /* Slightly lighter for hover */
        border-color: var(--accent-light);
        transform: translateY(-3px);
    }

    .timeline-item:hover::before {
        background-color: var(--accent-light);
        border-color: #1f2a51;
    }

    .timeline-item .phase-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--accent-dark);
        margin-bottom: 0.5rem;
    }

    .timeline-item h3 {
        font-size: 1.8rem;
        color: var(--accent-primary);
        margin-bottom: 0.75rem;
    }

    .timeline-item p {
        font-size: 1.1rem;
        color: var(--text-secondary);
    }


    /* Layout for desktop timeline */
    @media (min-width: 769px) {
        .timeline-item {
            justify-content: space-between;
        }
        .timeline-item:nth-child(odd) { /* Left aligned items */
            padding-right: calc(50% + 2rem); /* Space for the line and right content */
        }
        .timeline-item:nth-child(even) { /* Right aligned items */
            padding-left: calc(50% + 2rem); /* Space for the line and left content */
            flex-direction: row-reverse; /* Reverses content order for right alignment */
        }
        .timeline-item:nth-child(odd) div {
            text-align: right;
        }
        .timeline-item:nth-child(even) div {
            text-align: left;
        }
    }

    /* Mobile adjustments for timeline */
    @media (max-width: 768px) {
        .timeline-item {
            padding-left: 50px; /* Space for the line and circle */
            justify-content: flex-start; /* Align content to start */
        }
        .timeline-item::before {
            left: 15px; /* Align with the line */
        }
        .timeline-item div {
            width: 100%; /* Full width */
            text-align: left;
        }
    }

    .impact-section {
      background-color: var(--background-primary);
      padding: var(--section-spacing);
      text-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .impact-section .quote-box {
      background-color: var(--background-secondary);
      border-radius: var(--border-radius-cards);
      padding: 3rem;
      border: 1px solid var(--border-color);
      max-width: 900px;
      margin-bottom: 3rem;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .impact-section blockquote {
      font-size: clamp(1.4rem, 2.8vw, 2rem);
      font-style: italic;
      color: var(--text-primary);
      line-height: 1.5;
      margin: 0 0 1.5rem;
      position: relative;
    }

    .impact-section blockquote::before {
        content: "“";
        font-size: 5rem;
        line-height: 1;
        color: var(--accent-dark);
        position: absolute;
        top: -20px;
        left: -30px;
        opacity: 0.6;
        z-index: 0;
    }

    .impact-section .author-info {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 1rem;
    }

    .impact-section .author-image {
      width: 128px;
      height: 128px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 1rem;
      border: 4px solid var(--accent-primary);
      transition: transform 0.4s ease;
    }

    .impact-section .author-image:hover {
        transform: scale(1.05); /* Gentle zoom on hover */
    }

    .impact-section .author-name {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--accent-primary);
      margin: 0;
    }

    .impact-section .author-title {
      font-size: 1.1rem;
      color: var(--text-secondary);
      margin: 0;
    }

    .contact-section {
        background-color: var(--background-secondary);
        padding: var(--section-spacing);
        color: var(--text-primary);
        border-top: 1px solid var(--border-color);
    }

    .contact-section .container {
        display: flex;
        flex-direction: column;
        gap: 3rem;
    }

    @media (min-width: 992px) {
        .contact-section .container {
            flex-direction: row;
            justify-content: space-between;
        }
        .contact-section .contact-form,
        .contact-section .contact-details {
            flex: 1;
            max-width: 48%; /* Adjust for spacing */
        }
    }

    .contact-section h2 {
        font-size: clamp(2rem, 4vw, 3.5rem);
        color: var(--text-primary);
        margin-bottom: 1rem;
    }

    .contact-section .subheading {
        font-size: clamp(1.1rem, 2vw, 1.4rem);
        color: var(--text-secondary);
        margin-bottom: 2.5rem;
    }

    .contact-form form {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        background-color: var(--background-primary);
        padding: 2.5rem;
        border-radius: var(--border-radius-cards);
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .contact-form input,
    .contact-form textarea,
    .contact-form select {
        padding: 1rem 1.25rem;
        border: 1px solid var(--border-color);
        border-radius: 8px; /* Slightly smaller radius for inputs */
        background-color: var(--background-secondary);
        color: var(--text-primary);
        font-size: 1rem;
        width: 100%;
        box-sizing: border-box;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .contact-form input::placeholder,
    .contact-form textarea::placeholder,
    .contact-form select {
        color: var(--text-secondary);
    }

    .contact-form input:focus,
    .contact-form textarea:focus,
    .contact-form select:focus {
        border-color: var(--accent-primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(30, 224, 198, 0.3);
    }

    .contact-form textarea {
        min-height: 150px;
        resize: vertical;
    }

    .contact-form button {
        background-color: var(--accent-primary);
        color: var(--background-primary);
        padding: 1rem 2.5rem;
        border: none;
        border-radius: var(--border-radius-buttons);
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.3s ease;
        align-self: flex-start; /* Aligns button to the left */
    }

    .contact-form button:hover {
        background-color: var(--accent-light);
        transform: translateY(-2px);
    }

    .contact-details {
        display: flex;
        flex-direction: column;
        gap: 2rem;
        text-align: center;
        margin-top: 2rem; /* Spacing for mobile */
    }

    @media (min-width: 992px) {
        .contact-details {
            text-align: left;
            margin-top: 0;
        }
    }


    .contact-details h3 {
        font-size: 2rem;
        color: var(--accent-primary);
        margin-bottom: 1rem;
    }

    .contact-details p {
        font-size: 1.15rem;
        color: var(--text-secondary);
        margin-bottom: 0.5rem;
    }

    .contact-details a {
        color: var(--accent-light);
    }

    .contact-details a:hover {
        text-decoration: underline;
    }

    .contact-map {
        margin-top: 2rem;
        border-radius: var(--border-radius-cards);
        overflow: hidden;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    }

    .contact-map iframe {
        width: 100%;
        height: 350px;
        border: none;
        display: block;
    }

    .footer {
      background-color: #212529; /* Dark background from example */
      color: #ffffff; /* Light text from example */
      padding: 4rem 0 2rem;
      text-align: center;
      font-size: 0.9rem;
    }

    .footer .container {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 1.5rem;
    }

    .footer .brand-text {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--accent-primary);
      margin-bottom: 1rem;
    }

    .footer .copyright {
      color: #cccccc;
      max-width: 800px;
      margin-bottom: 1rem;
    }

    .footer .footer-links {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 1.5rem;
    }

    .footer .footer-links a {
      color: #ffffff;
      transition: color 0.3s ease;
    }

    .footer .footer-links a:hover {
      color: var(--accent-light);
    }

    /* Accessibility for reduced motion */
    @media (prefers-reduced-motion: reduce) {
        .hero-background {
            animation: none;
        }
        .hero-ctas .button:hover,
        .card-item:hover,
        .content-split .media-content img:hover,
        .contact-form button:hover,
        .impact-section .author-image:hover,
        .timeline-item:hover div,
        .timeline-item:hover::before {
            transform: none;
        }
    }

    @keyframes zoomFade {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.05); opacity: 0.9; }
        100% { transform: scale(1); opacity: 1; }
    }

    /* Cookie Consent */
    #cookieConsent {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background-color: var(--background-secondary);
        color: var(--text-primary);
        padding: 1.5rem 1rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.4);
        z-index: 10000;
        font-size: 0.95rem;
        text-align: center;
    }

    #cookieConsent p {
        margin: 0;
        line-height: 1.4;
        max-width: 800px;
        color: var(--text-secondary);
    }

    #cookieConsent button {
        background-color: var(--accent-primary);
        color: var(--background-primary);
        padding: 0.75rem 2rem;
        border: none;
        border-radius: var(--border-radius-buttons);
        cursor: pointer;
        font-weight: 600;
        transition: background-color 0.3s ease, transform 0.3s ease;
    }

    #cookieConsent button:hover {
        background-color: var(--accent-light);
        transform: translateY(-2px);
    }

    @media (min-width: 768px) {
        #cookieConsent {
            flex-direction: row;
            justify-content: center;
            padding: 1rem 2rem;
        }
        #cookieConsent p {
            margin-right: 1.5rem;
            text-align: left;
        }
    }
  </style>
</head>
<body>
  <header class="header-nav">
    <div class="container">
      <a href="#" class="logo">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 2L2 22H22L12 2ZM12 5.23L19.28 20H4.72L12 5.23ZM11 10V16H13V10H11ZM11 18V20H13V18H11Z" fill="var(--accent-primary)"/>
        </svg>
        Elysian Logic
      </a>
      <button class="nav-toggle" aria-label="Toggle navigation">☰</button>
      <nav>
        <ul class="nav-links">
          <li><a href="#about">About</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#methodology">Methodology</a></li>
          <li><a href="#impact">Client Impact</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </nav>
      <a href="#contact" class="cta-button">Engage Us</a>
    </div>
  </header>
<main>
    <section id="home" class="hero-section">
      <div class="hero-background" style="background-image: url('images/hero-new-york-skyline.jpeg');"></div>
      <div class="hero-overlay"></div>
      <div class="hero-content">
        <h1>Deconstruct Complexity. Engineer Success.</h1>
        <p>Elysian Logic utilizes First Principles analysis to rebuild your business models and market entry strategies from the ground up, ensuring resilient, future-proof growth.</p>
        <div class="hero-ctas">
          <a href="#methodology" class="button button-primary">Explore Our Approach</a>
          <a href="#contact" class="button button-secondary">Schedule a Consultation</a>
        </div>
      </div>
    </section>

    <section id="about" class="content-split">
      <div class="container">
        <div class="text-content">
          <h2>Thinking Beyond Analogy: The Elysian Logic Difference</h2>
          <p>At Elysian Logic, we reject standard industry analogies and conventional wisdom. Our approach is rooted in First Principles thinking – stripping complex corporate challenges down to their fundamental, undeniable truths.</p>
          <p>Operating from our strategic hub in New York, we partner with visionary leaders like you to dismantle assumptions and rebuild from first principles. Our deep expertise in executive coaching and organizational design doesn't just offer solutions; it empowers your leadership team to innovate autonomously, ensuring structural resilience and sustained competitive advantage in today's volatile global markets.</p>
        </div>
        <div class="media-content">
          <img src="images/first-principles-diagram.jpeg" width="768" height="512" alt="An abstract diagram illustrating complex problems being broken down into fundamental, simple building blocks.">
        </div>
      </div>
    </section>

    <section id="services" class="grid-3-column">
      <div class="container">
        <h2>Strategic Capabilities</h2>
        <p class="subheading">Our bespoke interventions are engineered to deliver market dominance and exponential growth, tailored precisely to your unique challenges and ambitions.</p>
        <div class="grid-cards">
          <div class="card-item">
            <div class="icon">
                <img src="images/icon-analysis.jpeg" width="96" height="96" alt="Icon representing data analysis and breakdown">
            </div>
            <h3>First Principles Analysis</h3>
            <p>Deconstructing your core challenges into undeniable facts to reconstruct innovative, disruption-proof solutions that redefine your industry.</p>
          </div>
          <div class="card-item">
            <div class="icon">
                <img src="images/icon-innovation.jpeg" width="96" height="96" alt="Icon representing business model innovation">
            </div>
            <h3>Business Model Innovation</h3>
            <p>Pivoting existing models or inventing entirely new paradigms to capture untapped value streams and drive hyper-growth in dynamic markets.</p>
          </div>
          <div class="card-item">
            <div class="icon">
                <img src="images/icon-market.jpeg" width="96" height="96" alt="Icon representing global market entry strategies">
            </div>
            <h3>Market Entry Strategies</h3>
            <p>Crafting calculated, risk-mitigated blueprints for successful expansion into new territories or the launch of groundbreaking product lines.</p>
          </div>
          <div class="card-item">
            <div class="icon">
                <img src="images/icon-organization.jpeg" width="96" height="96" alt="Icon representing organizational structure">
            </div>
            <h3>Organizational Design</h3>
            <p>Strategically restructuring corporate hierarchies and optimizing workflows to enhance agility, foster seamless communication, and maximize output efficiency.</p>
          </div>
          <div class="card-item">
            <div class="icon">
                <img src="images/icon-coaching.jpeg" width="96" height="96" alt="Icon representing executive coaching and mentorship">
            </div>
            <h3>Executive Coaching</h3>
            <p>Cultivating elite leadership mindsets, sharpening decision-making capabilities, and refining strategic vision for sustained top-tier performance.</p>
          </div>
        </div>
      </div>
    </section>

    <section id="methodology" class="timeline-section">
      <div class="container">
        <h2>The Elysian Logic Framework: Precision by Design</h2>
        <div class="timeline">
          <div class="timeline-item">
            <div>
              <span class="phase-number">01</span>
              <h3>Deconstruct</h3>
              <p>We systematically strip away assumptions, conventional wisdom, and inherited complexities, isolating the fundamental elements of your challenge from perceived constraints.</p>
            </div>
          </div>
          <div class="timeline-item">
            <div>
              <span class="phase-number">02</span>
              <h3>Verify</h3>
              <p>Through rigorous data analysis, scientific inquiry, and logic-based interrogation, we validate foundational truths, leaving no stone unturned in our pursuit of core principles.</p>
            </div>
          </div>
          <div class="timeline-item">
            <div>
              <span class="phase-number">03</span>
              <h3>Reconstruct</h3>
              <p>Utilizing only these verified truths, we engineer novel, resilient, and effective solutions, rebuilding your strategy from the ground up for unparalleled competitive advantage.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="impact" class="impact-section">
      <div class="container">
        <div class="quote-box">
          <blockquote>Elysian Logic didn't just give us a strategy; they reprogrammed how our entire C-suite approaches problem-solving. We entered a fully saturated market and captured 15% share within a year by leveraging their First Principles methodology. Their impact was profound and continues to resonate through our operational fabric.</blockquote>
          <div class="author-info">
            <img src="images/client-portrait-sarah.jpeg" class="author-image" width="256" height="256" alt="Portrait of Sarah Jenkins, CEO of Horizon Tech Innovators">
            <p class="author-name">Sarah Jenkins</p>
            <p class="author-title">CEO, Horizon Tech Innovators</p>
          </div>
        </div>
      </div>
    </section>

    <section id="contact" class="contact-section">
      <div class="container">
        <div class="contact-form">
          <h2>Initiate a Transformation</h2>
          <p class="subheading">Partner with Elysian Logic to architect your next strategic leap. Tell us about your challenge.</p>
          <form action="#" method="POST">
            <input type="text" placeholder="Executive Name" required>
            <input type="email" placeholder="Corporate Email" required>
            <select>
              <option value="" disabled selected hidden>Area of Interest</option>
              <option value="First Principles Analysis">First Principles Analysis</option>
              <option value="Business Model Innovation">Business Model Innovation</option>
              <option value="Market Entry Strategies">Market Entry Strategies</option>
              <option value="Organizational Design">Organizational Design</option>
              <option value="Executive Coaching">Executive Coaching</option>
              <option value="Other">Other</option>
            </select>
            <textarea placeholder="Brief outline of your strategic challenge..." required></textarea>
            <button type="submit">Request Discovery Session</button>
          </form>
        </div>
        <div class="contact-details">
          <h3>Connect with Our Strategists</h3>
           <p>We are ready to empower your enterprise with strategic clarity and innovative solutions.</p>
          <address>
            <p><strong>Elysian Logic Headquarters</strong></p>
            <p>Saint Anne Avenue, New York,</p>
            <p>New York, 11377, USA</p>
          </address>
          <p>Phone: <a href="tel:+14728895733">+1 (472) 889-5733</a></p>
          <p>Email: <a href="mailto:info@elysianlogic.com">info@elysianlogic.com</a></p>
          <div class="contact-map">
            <iframe
              src="https://www.google.com/maps?q=Saint%20Anne%20Avenue%2C%20New%20York%2C%20USA&z=14&output=embed"
              allowfullscreen="" loading="lazy"></iframe>
          </div>
        </div>
      </div>
    </section>
  </main>
<footer class="footer">
    <div class="container">
      <div class="brand-text">Elysian Logic</div>
      <p class="copyright">© 2024 Elysian Logic. All rights reserved. Strategic Consulting tailored for exponential scaling.</p>
      <ul class="footer-links">
        <li><a href="./privacy.html">Privacy Policy</a></li>
        <li><a href="./tos.html">Terms of Service</a></li>
      </ul>
    </div>
  </footer>

  <div id="cookieConsent" style="display: none;">
    <p>This website uses cookies to ensure you get the best experience on our website. By using our site, you agree to our use of cookies.</p>
    <button id="acceptCookies">Accept</button>
  </div>

  <script>
    // Mobile navigation toggle
    document.addEventListener('DOMContentLoaded', () => {
      const navToggle = document.querySelector('.nav-toggle');
      const navLinks = document.querySelector('.nav-links');
      const ctaButton = document.querySelector('.header-nav .cta-button');

      navToggle.addEventListener('click', () => {
        navLinks.classList.toggle('active');
        ctaButton.classList.toggle('active'); // Toggle CTA button for mobile
      });

      // Close mobile nav when a link is clicked
      navLinks.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
          if (navLinks.classList.contains('active')) {
            navLinks.classList.remove('active');
            ctaButton.classList.remove('active');
          }
        });
      });

      // Cookie Consent Logic
      const cookieConsent = document.getElementById('cookieConsent');
      const acceptCookiesButton = document.getElementById('acceptCookies');
      const cookieName = 'consent_Elysian Logic_cookies'; // Unique cookie name

      function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
      }

      function setCookie(name, value, days) {
        const d = new Date();
        d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));
        const expires = `expires=${d.toUTCString()}`;
        document.cookie = `${name}=${value};${expires};path=/;SameSite=Lax`;
      }

      const userConsent = getCookie(cookieName);

      if (!userConsent) {
        cookieConsent.style.display = 'flex';
      }

      acceptCookiesButton.addEventListener('click', () => {
        setCookie(cookieName, 'true', 365); // Consent for 1 year
        cookieConsent.style.display = 'none';
      });

      // Simple scroll-based animation for content-split image
      const splitImage = document.querySelector('.content-split .media-content img');
      const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.2 // Trigger when 20% of the image is in view
      };

      const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'scale(1)';
            entry.target.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
            observer.unobserve(entry.target);
          }
        });
      }, observerOptions);

      if (splitImage) {
        splitImage.style.opacity = '0';
        splitImage.style.transform = 'scale(0.95)';
        imageObserver.observe(splitImage);
      }
    });

  </script>
</body>
</html>