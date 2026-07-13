<?php 
    $base_url = "http://localhost/niam/";
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $page_title ?? "NIAM — Nexus Investments &amp; Asset Management Group | Business &amp; Real Estate Management and Consulting, Pune"; ?></title>
        <meta name="description" content="<?php echo $meta_desc ?? 'NIAM is a Pune-based business & real estate management and consulting group working across India — co-living, student housing, senior living, plots & land sales, sales mandates and structured investor deals.' ?>">
        <meta name="keywords" content="<?php echo $meta_keyword ?? 'NIAM, real estate consulting Pune, asset management, co-living consulting, student housing consulting, senior living consulting, plots and land sales, real estate sales mandate, bulk investor deals, business consulting Pune' ?>">
        
        <meta property="og:title" content="<?php echo $page_title ??'NIAM — Nexus Investments & Asset Management Group' ?>">
        <meta property="og:description" content="<?php echo $meta_desc ?? 'Business & real estate management and consulting. Based in Pune, working across India.' ?>">
        <meta property="og:type" content="website">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Instrument+Sans:wght@400;500;600&family=Spline+Sans+Mono:wght@400;500&display=swap" rel="stylesheet">
        <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
        <link rel="canonical" href="">
        <meta name="robots" content="index, follow, max-image-preview:large">
        <meta name="author" content="NIAM — Nexus Investments & Asset Management Group">
        <meta name="theme-color" content="#081C38">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="NIAM">

        <meta property="og:title" content="<?php echo $page_title ?? 'NIAM — Nexus Investments & Asset Management Group | Business & Real Estate Consulting, Pune' ?> ">
        <meta property="og:description" content="<?php echo $meta_desc ?? 'Pune-based business & real estate management and consulting group working across India — co-living, student housing, senior living, plots & land sales, sales mandates and structured investor deals.' ?>">
        <meta property="og:url" content="">
        <meta property="og:image" content="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1200&q=80&auto=format&fit=crop">
        <meta property="og:locale" content="en_IN">
        <meta name="twitter:card" content="summary_large_image">

        <meta name="twitter:title" content="<?php echo $page_title ??'NIAM — Nexus Investments & Asset Management Group | Business & Real Estate Consulting, Pune' ?>">
        <meta name="twitter:description" content="<?php echo $meta_desc ?? 'Pune-based business & real estate management and consulting group working across India — co-living, student housing, senior living, plots & land sales, sales mandates and structured investor deals.' ?>">
        <meta name="twitter:image" content="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1200&q=80&auto=format&fit=crop">
        <link rel="manifest" href="<?php echo $base_url; ?>site.webmanifest">
        <link rel="alternate" href="" hreflang="en-in">
        <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">
        <?php if (isset($schema)) echo $schema; ?>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    </head>
<body>
    <nav class="site-nav" id="nav">
        <div class="wrap nav-inner">
            <a href="<?php echo $base_url; ?>" class="logo" aria-label="NIAM home">
                <strong>NIAM</strong>
                <span>Nexus Investments &amp;<br>Asset Management Group</span>
            </a>
            <div class="nav-links" id="navLinks">
                <a href="<?php echo $base_url; ?>about">About</a>
                <a href="<?php echo $base_url; ?>services">Services</a>
                <a href="<?php echo $base_url; ?>mandates">Sales Mandates</a>
                <a href="<?php echo $base_url; ?>investor-deals">Investor Deals</a>
                <a href="<?php echo $base_url; ?>blog/index">Insights</a>
                <a href="<?php echo $base_url; ?>contact" class="btn btn-brass">Book a Consultation</a>
            </div>
            <button class="burger" id="burger" aria-label="Toggle menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>